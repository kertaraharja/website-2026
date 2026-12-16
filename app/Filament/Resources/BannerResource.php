<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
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

class BannerResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Banner'));
    }

    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $modelLabel = 'Banner';
    protected static ?string $pluralModelLabel = 'Banner';
    protected static ?string $navigationGroup = 'Pengaturan Web';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Banner')
                    ->description('Atur teks dan posisi untuk banner ini.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->maxLength(255)
                            ->placeholder('Masukkan judul banner'),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('Deskripsi')
                            ->maxLength(255)
                            ->placeholder('Masukkan deskripsi banner'),
                        Forms\Components\Select::make('position')
                            ->options(function () {
                                $baseOptions = collect(\App\Enums\BannerPosition::cases())
                                    ->mapWithKeys(fn ($enum) => [$enum->value => $enum->getLabel()])
                                    ->toArray();
                                
                                $dynamicOptions = \App\Models\Banner::whereNotNull('service_id')
                                    ->pluck('position')
                                    ->mapWithKeys(fn ($pos) => [$pos => 'Layanan: ' . str_replace('header_layanan_', '', $pos)])
                                    ->toArray();
                                    
                                return array_merge($baseOptions, $dynamicOptions);
                            })
                            ->required()
                            ->searchable()
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Media & Status')
                    ->description('Unggah gambar dan atur status visibilitas.')
                    ->schema([
                        Forms\Components\FileUpload::make('image_path')
                            ->label('Gambar Banner')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:5',
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->maxSize(5120)
                            ->directory('banners')
                            ->id('banner-image-upload')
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
                            ->helperText('Rekomendasi: 1920x600px (Lanskap Lebar, rasio 16:5). Upload dulu lalu simpan, baru gunakan ikon pensil di pojok foto untuk memotong ulang.')
                            ->columnSpanFull(),
                        Forms\Components\Hidden::make('original_image_path'),
                        Forms\Components\ViewField::make('recrop_action')
                            ->view('filament.forms.recrop-button', ['aspectRatio' => 16 / 5, 'aspectRatioLabel' => '16:5', 'targetId' => 'banner-image-upload'])
                            ->label(false)
                            ->extraFieldWrapperAttributes(['class' => 'hidden'])
                            ->visible(fn (?Banner $record) => filled($record?->original_image_path))
                            ->dehydrated(false),
                        Forms\Components\Toggle::make('is_active')->default(true)
                            ->label('Aktifkan Banner?')
                            ->required()
                            ->default(true),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subtitle')
                    ->label('Deskripsi')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->checkFileExistence(false),
                Tables\Columns\TextColumn::make('position')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
