<?php

namespace App\Filament\Resources\PromotionResource\Pages;

use App\Filament\Resources\PromotionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\File;
use App\Support\WebsiteImages;

class CreatePromotion extends CreateRecord
{
    protected static string $resource = PromotionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $first = $data['additional_images'][0] ?? null;
        if ($first) {
            $data['original_image_path'] = $first;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('fill_default')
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
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
