<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PublicationReportResource\Pages;
use App\Support\ReportPdf;
use App\Models\PublicationReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PublicationReportResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_PublicationReport'));
    }

    protected static ?string $model = PublicationReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $modelLabel = 'Laporan Publikasi';
    protected static ?string $pluralModelLabel = 'Laporan Publikasi';
    protected static ?string $navigationGroup = 'Tentang Kami';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required(),
                Forms\Components\TextInput::make('year')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('period'),
                Forms\Components\FileUpload::make('pdf_path')
                    ->label('File Laporan (PDF)')
                    ->acceptedFileTypes(['application/pdf'])
                    ->disk('s3')
                    ->visibility('private')
                    ->fetchFileInformation(false)
                    ->getUploadedFileUsing(function (string $file): array {
                        $disk = Storage::disk(ReportPdf::disk($file));

                        return [
                            'name' => basename($file),
                            'size' => $disk->exists($file) ? $disk->size($file) : 0,
                            'type' => 'application/pdf',
                            'url' => ReportPdf::url($file),
                        ];
                    })
                    ->openable()
                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file) => ReportPdf::store($file))
                    ->maxSize(20480) // 20MB (dalam KB)
                    ->helperText('Maksimal ukuran file 20MB.')
                    ->required(),
                Forms\Components\DateTimePicker::make('published_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pdf_path')
                    ->searchable(),
                Tables\Columns\TextColumn::make('published_at')
                    ->dateTime()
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
            'index' => Pages\ListPublicationReports::route('/'),
            'create' => Pages\CreatePublicationReport::route('/create'),
            'edit' => Pages\EditPublicationReport::route('/{record}/edit'),
        ];
    }
}
