<?php

namespace App\Filament\Resources\PublicationReportResource\Pages;

use App\Filament\Resources\PublicationReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePublicationReport extends CreateRecord
{
    protected static string $resource = PublicationReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
