<?php

namespace App\Filament\Resources\PromotionResource\Pages;

use App\Filament\Resources\PromotionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CreatePromotion extends CreateRecord
{
    protected static string $resource = PromotionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('fill_default')
                ->label('Isi Data Bawaan (BDS Pay)')
                ->color('info')
                ->icon('heroicon-o-document-text')
                ->action(function () {
                    // 'image_path' is derived from additional_images[0] by
                    // Promotion's boot()::saving() hook — must fill
                    // additional_images instead. Unlike a plain seeder, this
                    // fills a LIVE Filament form: the FileUpload field renders
                    // its own preview via Storage::disk($disk)->url($path)
                    // (vendor/filament/forms/src/Components/BaseFileUpload.php),
                    // which has no asset-path fallback like HasImage does — so
                    // this one genuinely needs the file uploaded to the
                    // 'public' disk (S3/Supabase) first, not just an asset path.
                    $imagePath = null;
                    $source = public_path('media/iklan.webp');

                    if (File::exists($source)) {
                        $imagePath = 'promotions/images/iklan.webp';

                        if (! Storage::disk('public')->exists($imagePath)) {
                            Storage::disk('public')->put($imagePath, File::get($source));
                        }
                    }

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
