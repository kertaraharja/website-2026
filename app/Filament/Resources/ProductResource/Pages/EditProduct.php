<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Support\WebpImageEncoder;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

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

        if (! $record->original_image_path || ! Storage::disk('public')->exists($record->original_image_path)) {
            Notification::make()->title('Foto asli tidak ditemukan')->danger()->send();

            return;
        }

        $newPath = WebpImageEncoder::cropAndStore($record->original_image_path, $x, $y, $width, $height, 'products');

        if ($record->image_path && $record->image_path !== $record->original_image_path) {
            Storage::disk('public')->delete($record->image_path);
        }

        $record->update(['image_path' => $newPath]);
        $this->form->fill(array_merge($this->data, ['image_path' => $newPath]));

        Notification::make()->title('Foto berhasil di-crop ulang')->success()->send();
    }
}
