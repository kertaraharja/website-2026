<?php

namespace App\Filament\Resources\BoardMemberResource\Pages;

use App\Filament\Resources\BoardMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBoardMember extends EditRecord
{
    protected static string $resource = BoardMemberResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (blank($data['type'] ?? null)) {
            $data['type'] = BoardMemberResource::deriveType($data['position'] ?? null);
        }

        if (blank($data['sort_order'] ?? null)) {
            $data['sort_order'] = BoardMemberResource::deriveSortOrder($data['position'] ?? null);
        }

        return $data;
    }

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
