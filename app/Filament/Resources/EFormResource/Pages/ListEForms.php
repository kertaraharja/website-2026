<?php

namespace App\Filament\Resources\EFormResource\Pages;

use App\Filament\Resources\EFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEForms extends ListRecords
{
    protected static string $resource = EFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
