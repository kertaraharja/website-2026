<?php

namespace App\Filament\Resources\PublicationReportResource\Pages;

use App\Filament\Resources\PublicationReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPublicationReports extends ListRecords
{
    protected static string $resource = PublicationReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
