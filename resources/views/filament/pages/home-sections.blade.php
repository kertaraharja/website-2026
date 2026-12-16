<x-filament-panels::page>
    <div class="space-y-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Urutan di bawah ini persis sama dengan urutan section di halaman utama situs, dari atas ke bawah.
        </p>

        @foreach ($this->getSections() as $section)
            <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex gap-4">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 font-bold text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                            {{ $section['number'] }}
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                                {{ $section['name'] }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $section['description'] }}
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2 sm:pl-4">
                        @foreach ($section['actions'] as $action)
                            <a href="{{ $action['url'] }}"
                               class="fi-btn inline-flex items-center justify-center gap-1 rounded-lg bg-primary-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-primary-500 whitespace-nowrap">
                                {{ $action['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div class="fi-section rounded-xl bg-amber-50 ring-1 ring-amber-600/10 dark:bg-amber-500/10 dark:ring-amber-500/20">
            <div class="p-6">
                <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-400">Catatan</h3>
                <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-amber-700 dark:text-amber-400/80">
                    @foreach ($this->getNotes() as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-filament-panels::page>
