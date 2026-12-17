<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Support\WebsiteImages;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $first = $data['image_path'] ?? null;
        if ($first !== $this->record->image_path) {
            $data['original_image_path'] = $first;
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

    /**
     * Server-side crop, always sourced from `original_image_path` (never from
     * whatever is currently displayed) so re-cropping never degrades or
     * drifts. See resources/views/filament/forms/recrop-button.blade.php.
     */
    public function recropImage(int $x, int $y, int $width, int $height): void
    {
        $record = $this->record;
        $source = $record->cropSource();

        if (! $source || ! Storage::disk(WebsiteImages::disk($source))->exists($source)) {
            Notification::make()->title('Foto asli tidak ditemukan')->danger()->send();

            return;
        }

        $newPath = WebsiteImages::Product->crop($source, $x, $y, $width, $height);

        $record->update(['original_image_path' => $source, 'image_path' => $newPath]);
        $this->form->fill(array_merge($this->data, ['image_path' => $newPath]));

        Notification::make()->title('Foto berhasil di-crop ulang')->success()->send();
    }
}
