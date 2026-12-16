<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use App\Support\SettingLabels;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_Setting'));
    }

    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $modelLabel = 'Pengaturan';
    protected static ?string $pluralModelLabel = 'Pengaturan';
    protected static ?string $navigationGroup = 'Pengaturan Web';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('key')
                    ->label('Pengaturan')
                    ->options(SettingLabels::options())
                    ->searchable()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->live()
                    ->disabledOn('edit')
                    ->helperText('Menentukan bagian mana di header/footer yang dipakai nilai ini.'),
                Forms\Components\FileUpload::make('logo_upload')->helperText('Rekomendasi ukuran: Bebas, gunakan PNG transparan.')
                    ->label('Logo')
                    ->image()
                    ->maxSize(5120)
                    ->disk('public')
                    ->directory('company')
                    ->visible(fn (Forms\Get $get): bool => $get('key') === 'company_logo'),
                Forms\Components\Textarea::make('value')
                    ->label('Value')
                    ->columnSpanFull()
                    ->visible(fn (Forms\Get $get): bool => $get('key') !== 'company_logo')
                    ->rules([
                        fn (Forms\Get $get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                            $urlKeys = [
                                'company_social_facebook', 'company_social_instagram',
                                'company_social_whatsapp', 'company_social_youtube',
                                'company_social_tiktok', 'company_social_twitter',
                                'bds_pay_playstore_url', 'bpr_kr_playstore_url',
                            ];
                            if (in_array($get('key'), $urlKeys) && ! filter_var($value, FILTER_VALIDATE_URL)) {
                                $fail('Nilai untuk pengaturan ini harus berupa URL/Link yang valid (harus mengandung http:// atau https://).');
                            }
                        },
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label('Pengaturan')
                    ->formatStateUsing(fn (string $state): string => SettingLabels::label($state))
                    ->description(fn (Setting $record): string => $record->key)
                    ->searchable(),
                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai Saat Ini')
                    ->formatStateUsing(function (?string $state, Setting $record): string {
                        if (blank($state)) {
                            return '— (kosong)';
                        }

                        return $record->key === 'company_logo' ? basename($state) : $state;
                    })
                    ->limit(50),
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
