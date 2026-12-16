<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegulatoryBadgeResource\Pages;
use App\Models\RegulatoryBadge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RegulatoryBadgeResource extends Resource
{
    protected static ?string $model = RegulatoryBadge::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $modelLabel = 'Badge Regulator (Footer)';
    protected static ?string $pluralModelLabel = 'Badge Regulator (Footer)';
    protected static ?string $navigationGroup = 'Pengaturan Web';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image_path')->helperText('Rekomendasi ukuran: Bebas, gunakan PNG transparan.')
                    ->label('Logo')
                    ->helperText('Rekomendasi ukuran: 200 x 80 px (atau proporsional), format PNG transparan.')
                    ->image()
                    ->maxSize(5120)
                    ->disk('public')
                    ->directory('regulatory-badges')
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required(),
                Forms\Components\TextInput::make('link_url')
                    ->label('Link (opsional)')
                    ->url()
                    ->maxLength(255)
                    ->nullable(),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(fn () => (\App\Models\RegulatoryBadge::max('sort_order') ?? -1) + 1),
                Forms\Components\Toggle::make('is_active')->default(true)
                    ->label('Aktif')
                    ->helperText('Badge baru tidak langsung tampil di footer sampai kamu aktifkan sendiri.')
                    ->default(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Logo')
                    ->checkFileExistence(false),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('link_url')
                    ->label('Link')
                    ->limit(30),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegulatoryBadges::route('/'),
            'create' => Pages\CreateRegulatoryBadge::route('/create'),
            'edit' => Pages\EditRegulatoryBadge::route('/{record}/edit'),
        ];
    }
}
