<?php

namespace App\Filament\Resources\RegulatoryBadgeResource\Pages;

use App\Filament\Resources\RegulatoryBadgeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRegulatoryBadges extends ListRecords
{
    protected static string $resource = RegulatoryBadgeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
