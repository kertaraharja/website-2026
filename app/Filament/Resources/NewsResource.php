<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Filament\Resources\NewsResource\RelationManagers;
use App\Models\News;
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

class NewsResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_News'));
    }

    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $modelLabel = 'Berita';
    protected static ?string $pluralModelLabel = 'Berita';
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
                    ->unique(News::class, 'slug', ignoreRecord: true),
                Forms\Components\Textarea::make('excerpt')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('additional_images')
                    ->label('Gambar (Upload hingga 4 gambar)')
                    ->image()
                    ->maxSize(5120)
                    ->multiple()
                    ->maxFiles(4)
                    ->disk('public')
                    ->directory('news/images')
                    ->id('news-images-upload')
                    ->extraAttributes(['class' => 'relative'])
                    ->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file): ?string {
                        $filename = pathinfo($component->getUploadedFileNameForStorage($file), PATHINFO_FILENAME).'.webp';
                        $path = trim($component->getDirectory().'/'.$filename, '/');
                        $component->getDisk()->put($path, WebpImageEncoder::encodeFromPath($file->getRealPath()));

                        return $path;
                    })
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        // See PromotionResource's identical guard: skip
                        // persisting anything but an already-resolved string
                        // storage path, to avoid silently corrupting
                        // original_image_path with an ephemeral temp OS path.
                        $first = is_array($state) ? Arr::first($state) : $state;

                        if (is_string($first)) {
                            $set('original_image_path', $first);
                        }
                    })
                    ->helperText('Rekomendasi ukuran: 800x600px (Lanskap, rasio 4:3). Upload dulu lalu simpan; ikon pensil di pojok foto pertama untuk crop ulang.'),
                Forms\Components\Hidden::make('original_image_path'),
                Forms\Components\ViewField::make('recrop_action')
                    ->view('filament.forms.recrop-button', ['aspectRatio' => 4 / 3, 'aspectRatioLabel' => '4:3', 'targetId' => 'news-images-upload'])
                    ->label(false)
                    ->extraFieldWrapperAttributes(['class' => 'hidden'])
                    ->visible(fn (?News $record) => filled($record?->original_image_path))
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
                    ->helperText('Kosongkan untuk otomatis pakai foto pertama di atas. Isi ini kalau mau framing beda khusus untuk kartu di halaman daftar berita (rasio 4:3).'),
                Forms\Components\DateTimePicker::make('published_at')
                    ->required(),
                Forms\Components\Toggle::make('is_active')->default(true)
                    ->required()
                    ->label('Status Aktif'),
                Forms\Components\Toggle::make('show_on_home')
                    ->label('Tampilkan di Beranda')
                    ->helperText('Hanya 1 Berita/Promo yang bisa tampil di Beranda. Mengaktifkan ini akan otomatis menonaktifkan Berita/Promo lain yang sedang tampil.'),
                Forms\Components\Select::make('user_id')
                    ->relationship('author', 'name')
                    ->default(auth()->id())
                    ->label('Penulis (Author)')
                    ->required(),
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori')
                    ->required(),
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
                Tables\Columns\TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),
                Tables\Columns\IconColumn::make('show_on_home')
                    ->boolean()
                    ->label('Beranda'),
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Penulis')
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->numeric()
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
