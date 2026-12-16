<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Guava\FilamentIconPicker\Forms\IconPicker;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Service'));
    }

    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $modelLabel = 'Layanan';
    protected static ?string $pluralModelLabel = 'Layanan';
    protected static ?string $navigationGroup = 'Produk & Layanan';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Layanan Details')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Informasi Dasar')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->columnSpanFull(),
                                Forms\Components\Radio::make('icon_type')
                                    ->label('Tipe Ikon')
                                    ->options([
                                        'image' => 'Upload Gambar',
                                        'svg' => 'Pilih Ikon SVG',
                                    ])
                                    ->default('image')
                                    ->live()
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('icon')->helperText('Rekomendasi ukuran: 500x500px (Persegi).')
                                    ->label('Thumbnail (Gambar)')
                                    ->image()
                                    ->maxSize(5120)
                                    ->disk('public')
                                    ->directory('services/icons')
                                    ->helperText('Rekomendasi ukuran: 256x256 px')
                                    ->visible(fn (Forms\Get $get) => $get('icon_type') === 'image'),
                                IconPicker::make('svg_icon')
                                    ->label('Pilih Ikon SVG')
                                    ->columns([
                                        'default' => 3,
                                        'md' => 4,
                                        'lg' => 5,
                                    ])
                                    ->visible(fn (Forms\Get $get) => $get('icon_type') === 'svg'),
                                Forms\Components\TextInput::make('sort_order')
                                    ->required()
                                    ->numeric()
                                    ->default(fn () => (\App\Models\Service::max('sort_order') ?? -1) + 1),
                                Forms\Components\Toggle::make('is_active')->default(true)
                                    ->label('Aktif')
                                    ->default(true),
                                Forms\Components\Toggle::make('show_hero_section')
                                    ->label('Tampilkan Keunggulan Utama (Atas)')
                                    ->default(true),
                                Forms\Components\Toggle::make('show_why_choose')
                                    ->label('Tampilkan Fitur & Kelebihan')
                                    ->default(true),
                                Forms\Components\Toggle::make('show_how_it_works')
                                    ->label('Tampilkan Langkah-langkah')
                                    ->default(true),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Keunggulan Utama (Atas)')
                            ->schema([
                                Forms\Components\TextInput::make('hero_subtitle')
                                    ->label('Subtitle Hero')
                                    ->columnSpanFull(),
                                Forms\Components\Repeater::make('hero_features')
                                    ->label('Fitur Hero (Aman & Terpercaya)')
                                    ->schema([
                                        IconPicker::make('icon')->helperText('Rekomendasi ukuran: 500x500px (Persegi).')
                                            ->preload()
                                            ->columns([
                                                'default' => 3,
                                                'md' => 4,
                                                'lg' => 5,
                                            ]),
                                        Forms\Components\TextInput::make('text')->required(),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Fitur & Kelebihan')
                            ->schema([
                                Forms\Components\TextInput::make('why_choose_title')
                                    ->label('Judul Bagian')
                                    ->default('Kenapa Memilih Layanan Ini?')
                                    ->columnSpanFull(),
                                Forms\Components\Repeater::make('why_choose_features')
                                    ->label('Kartu Fitur')
                                    ->schema([
                                        IconPicker::make('icon')->helperText('Rekomendasi ukuran: 500x500px (Persegi).')
                                            ->columns([
                                                'default' => 3,
                                                'md' => 4,
                                                'lg' => 5,
                                            ]),
                                        Forms\Components\TextInput::make('title')->required(),
                                        Forms\Components\Textarea::make('description')->required(),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Langkah-langkah (Cara Kerja)')
                            ->schema([
                                Forms\Components\TextInput::make('how_it_works_title')
                                    ->label('Judul Bagian')
                                    ->default('Cara Kerja')
                                    ->columnSpanFull(),
                                Forms\Components\Repeater::make('how_it_works_steps')
                                    ->label('Langkah-Langkah')
                                    ->schema([
                                        IconPicker::make('icon')->helperText('Rekomendasi ukuran: 500x500px (Persegi).')
                                            ->columns([
                                                'default' => 3,
                                                'md' => 4,
                                                'lg' => 5,
                                            ]),
                                        Forms\Components\TextInput::make('title')->required(),
                                        Forms\Components\Textarea::make('description')->required(),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Gambar Latar (Banner Atas)')
                            ->schema([
                                Forms\Components\Group::make()
                                    ->relationship('banner')
                                    ->schema([
                                        Forms\Components\FileUpload::make('image_path')->helperText('Rekomendasi ukuran: 800x600px (Lanskap).')
                                            ->label('Banner Image')
                                            ->image()
                                            ->maxSize(5120)
                                            ->directory('banners')
                                            ->columnSpanFull(),
                                    ])->columns(1)
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('icon')
                    ->label('Thumbnail')
                    ->checkFileExistence(false)
                    ->visible(fn ($record) => ($record?->icon_type ?? 'image') === 'image'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
