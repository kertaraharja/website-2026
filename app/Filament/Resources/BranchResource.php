<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BranchResource\Pages;
use App\Filament\WebsiteImageUpload;
use App\Models\Branch;
use App\Support\WebsiteImages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BranchResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Branch'));
    }

    protected static ?string $model = Branch::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $modelLabel = 'Kantor Cabang';
    protected static ?string $pluralModelLabel = 'Kantor Cabang';
    protected static ?string $navigationGroup = 'Tentang Kami';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required(),
                Forms\Components\TextInput::make('type')
                    ->required(),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(fn () => (Branch::max('sort_order') ?? -1) + 1)
                    ->required(),
                Forms\Components\Textarea::make('address')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('phone')
                    ->tel(),
                Forms\Components\TextInput::make('email')
                    ->email(),
                Forms\Components\Textarea::make('map_url')
                    ->columnSpanFull(),
                WebsiteImageUpload::make(WebsiteImages::Branch, 'image_url')
                    ->helperText('Rekomendasi 800 × 600 piksel (4:3). Simpan foto lalu klik ikon pensil untuk crop ulang.')
                    ->label('Foto Cabang')
                    ->image()
                    ->maxSize(5120)
                    ->id('branch-photo-upload')
                    ->extraAttributes(['class' => 'relative'])
                    ->columnSpanFull(),
                Forms\Components\ViewField::make('recrop_action')
                    ->view('filament.forms.recrop-button', [
                        'aspectRatio' => 4 / 3,
                        'aspectRatioLabel' => '4:3',
                        'targetId' => 'branch-photo-upload',
                    ])
                    ->label(false)
                    ->extraFieldWrapperAttributes(['class' => 'hidden'])
                    ->visible(fn (?Branch $record) => filled($record?->cropSource()))
                    ->dehydrated(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image_url')
                    ->getStateUsing(fn (Branch $record) => $record->photoUrl())
                    ->label('Foto')
                    ->circular()
                    ->checkFileExistence(false),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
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
            'index' => Pages\ListBranches::route('/'),
            'create' => Pages\CreateBranch::route('/create'),
            'edit' => Pages\EditBranch::route('/{record}/edit'),
        ];
    }
}
