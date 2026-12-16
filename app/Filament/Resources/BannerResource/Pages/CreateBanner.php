<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\Filament\Resources\BannerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBanner extends CreateRecord
{
    protected static string $resource = BannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('fill_default')
                ->label('Gunakan Gambar Bawaan')
                ->color('info')
                ->icon('heroicon-o-photo')
                ->action(function () {
                    $position = $this->data['position'] ?? null;
                    $defaults = [
                        'header_pengurus' => ['type' => 'local', 'path' => public_path('media/siluet.webp'), 'filename' => 'siluet.webp'],
                        'header_layanan_cs' => ['type' => 'local', 'path' => public_path('media/gapura-soreang.webp'), 'filename' => 'gapura-soreang.webp'],
                        'header_layanan_jemput' => ['type' => 'local', 'path' => public_path('media/pemkab-bandung.webp'), 'filename' => 'pemkab-bandung.webp'],
                        'header_pinjaman' => ['type' => 'url', 'url' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=80', 'filename' => 'pinjaman-bg.jpg'],
                        'header_simpanan' => ['type' => 'url', 'url' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1920&q=80', 'filename' => 'simpanan-bg.jpg'],
                        'header_laporan' => ['type' => 'url', 'url' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=2070&q=80', 'filename' => 'laporan-bg.jpg'],
                    ];
                    
                    if ($position && array_key_exists($position, $defaults)) {
                        $default = $defaults[$position];
                        $targetPath = 'banners/default_' . time() . '_' . $default['filename'];
                        $disk = \Illuminate\Support\Facades\Storage::disk('public');
                        
                        if ($default['type'] === 'local' && file_exists($default['path'])) {
                            $disk->put($targetPath, file_get_contents($default['path']));
                        } elseif ($default['type'] === 'url') {
                            $content = @file_get_contents($default['url']);
                            if ($content) {
                                $disk->put($targetPath, $content);
                            }
                        }

                        if ($disk->exists($targetPath)) {
                            $this->form->fill(array_merge($this->data, ['image_path' => $targetPath]));
                            \Filament\Notifications\Notification::make()
                                ->title('Berhasil')
                                ->body('Gambar bawaan berhasil diterapkan, silakan klik Simpan.')
                                ->success()
                                ->send();
                            return;
                        }
                    }
                    
                    $this->form->fill(array_merge($this->data, ['image_path' => null]));
                    \Filament\Notifications\Notification::make()
                        ->title('Info')
                        ->body('Tidak ada gambar bawaan untuk posisi ini. Background akan menggunakan warna solid.')
                        ->info()
                        ->send();
                }),
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
