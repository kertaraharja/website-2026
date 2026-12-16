<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use App\Support\WebpImageEncoder;
use Filament\Forms;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProductResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Product'));
    }

    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $modelLabel = 'Produk';
    protected static ?string $pluralModelLabel = 'Produk';
    protected static ?string $navigationGroup = 'Produk & Layanan';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('Jenis Produk')
                    ->options([
                        'loan' => 'Pinjaman',
                        'saving' => 'Simpanan',
                    ])
                    ->live()
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nama Produk')
                    ->required(),
                Forms\Components\Toggle::make('allows_minor')
                    ->label('Boleh Dibuka untuk Anak-anak / Pelajar')
                    ->helperText('Khusus produk simpanan pelajar (mis. Simpel, Kotak Mas). Kalau aktif, formulir Buka Rekening di halaman publik akan menurunkan syarat usia minimal jadi 6 tahun untuk produk ini.')
                    ->default(false)
                    ->visible(fn (Forms\Get $get) => $get('type') === 'saving'),
                Forms\Components\Hidden::make('slug'),
                Forms\Components\RichEditor::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('features')
                    ->label('Fitur Unggulan')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('requirements')
                    ->label('Persyaratan')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('terms')
                    ->label('Syarat & Ketentuan')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image_path')
                    ->label('Gambar Produk')
                    ->image()
                    ->maxSize(5120)
                    ->id('product-image-upload')
                    ->extraAttributes(['class' => 'relative'])
                    ->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file): ?string {
                        $filename = pathinfo($component->getUploadedFileNameForStorage($file), PATHINFO_FILENAME).'.webp';
                        $path = trim($component->getDirectory().'/'.$filename, '/');
                        $component->getDisk()->put($path, WebpImageEncoder::encodeFromPath($file->getRealPath()));

                        return $path;
                    })
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        // See PromotionResource's identical guard for why this
                        // only accepts an already-resolved string path.
                        if (is_string($state)) {
                            $set('original_image_path', $state);
                        }
                    })
                    ->helperText('Rekomendasi ukuran: 800x600px (Lanskap, rasio 4:3). Upload dulu lalu simpan, baru gunakan ikon pensil di pojok foto untuk memotong ulang.'),
                Forms\Components\Hidden::make('original_image_path'),
                Forms\Components\ViewField::make('recrop_action')
                    ->view('filament.forms.recrop-button', ['aspectRatio' => 4 / 3, 'aspectRatioLabel' => '4:3', 'targetId' => 'product-image-upload'])
                    ->label(false)
                    ->extraFieldWrapperAttributes(['class' => 'hidden'])
                    ->visible(fn (?Product $record) => filled($record?->original_image_path))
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
                    ->helperText('Kosongkan untuk otomatis pakai Gambar Produk di atas. Isi ini kalau mau framing beda khusus untuk kartu di halaman daftar produk (rasio 4:3).'),
                Forms\Components\Toggle::make('is_active')->default(true)
                    ->label('Aktif')
                    ->required(),
                Forms\Components\Select::make('user_id')
                    ->relationship('author', 'name')
                    ->default(auth()->id())
                    ->label('Dibuat oleh')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(fn (?\App\Enums\ProductType $state): string => match ($state?->value) {
                        'loan' => 'Pinjaman',
                        'saving' => 'Simpanan',
                        default => (string) $state?->value,
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->checkFileExistence(false),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allows_minor')
                    ->label('Anak-anak/Pelajar')
                    ->boolean(),
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Dibuat oleh')
                    ->sortable(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
