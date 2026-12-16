<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($data['key'] ?? null) === 'company_logo') {
            $data['logo_upload'] = $data['value'] ?? null;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // 'key' is disabledOn('edit'), and Filament's disabled() implies
        // dehydrated(false) — $data['key'] is never present here, so the
        // record's own key must be used instead.
        if ($this->record->key === 'company_logo' && filled($data['logo_upload'] ?? null)) {
            $data['value'] = $data['logo_upload'];
        }

        unset($data['logo_upload']);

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
