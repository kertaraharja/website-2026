<?php

namespace App\Filament\Resources\BranchResource\Pages;

use App\Filament\Resources\BranchResource;
use App\Support\WebsiteImages;
use Filament\Actions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Filament\Resources\Pages\EditRecord;

class EditBranch extends EditRecord
{
    protected static string $resource = BranchResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (array_key_exists('image_url', $data) && $data['image_url'] !== $this->record->image_url) {
            $data['original_image_path'] = $data['image_url'];
        }

        return $data;
    }

    public function recropImage(int $x, int $y, int $width, int $height): void
    {
        $record = $this->record;
        $source = $record->cropSource();
        if (! $source || ! Storage::disk(WebsiteImages::disk($source))->exists($source)) {
            Notification::make()->title('Foto asli tidak ditemukan')->danger()->send();

            return;
        }

        $record->recropPhoto($x, $y, $width, $height);
        $this->form->fill(array_merge($this->data, ['image_url' => $record->image_url]));
        Notification::make()->title('Foto berhasil di-crop ulang')->success()->send();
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
