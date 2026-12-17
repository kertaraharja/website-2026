<?php

namespace App\Filament\Resources\PromotionResource\Pages;

use App\Filament\Resources\PromotionResource;
use App\Support\WebsiteImages;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class EditPromotion extends EditRecord
{
    protected static string $resource = PromotionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $first = $data['additional_images'][0] ?? null;
        if ($first && $first !== $this->record->image_path) {
            $data['original_image_path'] = $first;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('fill_default')
                ->label('Isi Data Bawaan (BDS Pay)')
                ->color('info')
                ->icon('heroicon-o-document-text')
                ->action(function () {
                    $source = public_path('media/iklan.webp');
                    $imagePath = File::exists($source) ? WebsiteImages::Promotion->store(File::get($source)) : null;

                    $this->form->fill([
                        'title' => 'Nikmati kemudahan pembukaan rekening Bank Kerta Raharja melalui aplikasi BDS Pay',
                        'slug' => 'nikmati-kemudahan-bds-pay',
                        'description' => 'Proses cepat, praktis, dan aman — buka rekening kapan saja, cukup lewat smartphone kamu.',
                        'additional_images' => $imagePath ? [$imagePath] : null,
                        'is_active' => true,
                        'show_on_home' => true,
                        'features' => [
                            ['feature' => 'Proses mudah & nyaman'],
                            ['feature' => 'Kapan & di mana saja'],
                            ['feature' => 'Cukup via smartphone'],
                            ['feature' => 'Perbankan digital'],
                        ],
                        'button_1_label' => 'Pembukaan Rekening',
                        'button_1_url' => '/buka-rekening',
                        'button_2_label' => 'Pelajari BDS Pay',
                        'button_2_url' => '#about',
                    ]);
                }),
            Actions\Action::make('back')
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
     * drifts. Only the first/primary gallery image (additional_images[0]) is
     * covered — image_path is then re-derived automatically by Promotion's
     * boot()::saving() hook. See resources/views/filament/forms/recrop-button.blade.php.
     */
    public function recropImage(int $x, int $y, int $width, int $height): void
    {
        $record = $this->record;
        $source = $record->cropSource();

        if (! $source || ! Storage::disk(WebsiteImages::disk($source))->exists($source)) {
            Notification::make()->title('Foto asli tidak ditemukan')->danger()->send();

            return;
        }

        $newPath = WebsiteImages::Promotion->crop($source, $x, $y, $width, $height);

        $images = array_values($record->additional_images ?? []);
        $images[0] = $newPath;

        $record->update(['original_image_path' => $source, 'additional_images' => $images]);
        $this->form->fill(array_merge($this->data, ['additional_images' => $images, 'image_path' => $newPath]));

        Notification::make()->title('Foto berhasil di-crop ulang')->success()->send();
    }
}
