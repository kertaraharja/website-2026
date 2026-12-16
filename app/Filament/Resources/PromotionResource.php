<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Filament\Resources\PromotionResource\RelationManagers;
use App\Models\Promotion;
use App\Support\WebpImageEncoder;
use Filament\Forms;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Arr;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PromotionResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Promotion'));
    }

    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $modelLabel = 'Promo';
    protected static ?string $pluralModelLabel = 'Promo';
    protected static ?string $navigationGroup = 'Manajemen Konten';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                Forms\Components\Hidden::make('slug')
                    ->unique(\App\Models\Promotion::class, 'slug', ignoreRecord: true),
                Forms\Components\RichEditor::make('description')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('additional_images')
                    ->label('Gambar (Upload hingga 4 gambar)')
                    ->image()
                    ->maxSize(5120)
                    ->multiple()
                    ->maxFiles(4)
                    ->disk('public')
                    ->directory('promotions/images')
                    ->id('promotion-images-upload')
                    ->extraAttributes(['class' => 'relative'])
                    ->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file): ?string {
                        $filename = pathinfo($component->getUploadedFileNameForStorage($file), PATHINFO_FILENAME).'.webp';
                        $path = trim($component->getDirectory().'/'.$filename, '/');
                        $component->getDisk()->put($path, WebpImageEncoder::encodeFromPath($file->getRealPath()));

                        return $path;
                    })
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        // Guard against the live/reactive state firing with a
                        // raw upload object instead of a resolved storage
                        // path — persisting that would silently stringify to
                        // a temp OS path (e.g. C:\...\AppData\Local\Temp\
                        // phpXXXX.tmp) that no longer exists a moment later,
                        // permanently breaking "Crop Ulang" for that record.
                        $first = is_array($state) ? Arr::first($state) : $state;

                        if (is_string($first)) {
                            $set('original_image_path', $first);
                        }
                    })
                    ->helperText('Rekomendasi ukuran: 800x600px (Lanskap, rasio 4:3). Upload dulu lalu simpan; ikon pensil di pojok foto pertama untuk crop ulang.'),
                Forms\Components\Hidden::make('original_image_path'),
                Forms\Components\ViewField::make('recrop_action')
                    ->view('filament.forms.recrop-button', ['aspectRatio' => 4 / 3, 'aspectRatioLabel' => '4:3', 'targetId' => 'promotion-images-upload'])
                    ->label(false)
                    ->extraFieldWrapperAttributes(['class' => 'hidden'])
                    ->visible(fn (?Promotion $record) => filled($record?->original_image_path))
                    ->dehydrated(false),
                Forms\Components\FileUpload::make('thumbnail_path')
                    ->label('Thumbnail Kartu (Opsional)')
                    ->image()
                    ->maxSize(5120)
                    ->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file): ?string {
                        $filename = pathinfo($component->getUploadedFileNameForStorage($file), PATHINFO_FILENAME).'.webp';
                        $path = trim($component->getDirectory().'/'.$filename, '/');
                        $component->getDisk()->put($path, WebpImageEncoder::encodeFromPath($file->getRealPath()));

                        return $path;
                    })
                    ->helperText('Kosongkan untuk otomatis pakai foto pertama di atas. Isi ini kalau mau framing beda khusus untuk kartu di halaman daftar promo (rasio 4:3).'),
                Forms\Components\DatePicker::make('start_date')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->afterOrEqual('start_date'),
                Forms\Components\Toggle::make('is_active')->default(true)
                    ->required(),
                Forms\Components\Toggle::make('show_on_home')
                    ->label('Tampilkan di Beranda (Banner Utama)')
                    ->helperText('Hanya 1 Berita/Promo yang bisa tampil di Beranda. Mengaktifkan ini akan otomatis menonaktifkan Berita/Promo lain yang sedang tampil.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->checkFileExistence(false),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\IconColumn::make('show_on_home')
                    ->boolean()
                    ->label('Beranda'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}
