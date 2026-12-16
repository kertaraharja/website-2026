<?php

namespace App\Filament\Resources\RegulatoryBadgeResource\Pages;

use App\Filament\Resources\RegulatoryBadgeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRegulatoryBadge extends EditRecord
{
    protected static string $resource = RegulatoryBadgeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
            Actions\DeleteAction::make(),
        ];
    }
}
