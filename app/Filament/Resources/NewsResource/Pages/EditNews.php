<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use App\Support\WebsiteImages;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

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
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Server-side crop, always sourced from `original_image_path` (never from
     * whatever is currently displayed) so re-cropping never degrades or
     * drifts. Only the first/primary gallery image (additional_images[0]) is
     * covered — image_path is then re-derived automatically by News's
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

        $newPath = WebsiteImages::News->crop($source, $x, $y, $width, $height);

        $images = array_values($record->additional_images ?? []);
        $images[0] = $newPath;

        $record->update(['original_image_path' => $source, 'additional_images' => $images]);
        $this->form->fill(array_merge($this->data, ['additional_images' => $images, 'image_path' => $newPath]));

        Notification::make()->title('Foto berhasil di-crop ulang')->success()->send();
    }
}
