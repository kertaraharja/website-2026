<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;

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
            Actions\Action::make('fill_default')
                ->label('Isi Data Bawaan (HUT Bank)')
                ->color('info')
                ->icon('heroicon-o-document-text')
                ->action(function () {
                    $this->form->fill([
                        'title' => 'Peringatan HUT Bank Kerta Raharja ke-50',
                        'slug' => 'hut-bank-kerta-raharja-ke-50',
                        'category_id' => \App\Models\Category::firstOrCreate(['slug' => 'berita-ekonomi'], ['name' => 'Berita Ekonomi'])->id,
                        'content' => '<p>Bank Kerta Raharja merayakan hari jadinya yang ke-50 dengan semangat baru untuk terus melayani masyarakat Kabupaten Bandung.</p>',
                        'excerpt' => 'Bank Kerta Raharja merayakan hari jadinya yang ke-50.',
                        'published_at' => now()->format('Y-m-d H:i:s'),
                        'is_active' => true,
                        'show_on_home' => false,
                    ]);
                }),
            Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
