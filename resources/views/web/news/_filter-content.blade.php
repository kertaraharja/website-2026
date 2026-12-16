<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-10 w-full">
    @if ($categories->isNotEmpty())
        <div class="inline-flex p-1 bg-gray-100 rounded-xl gap-1 overflow-x-auto max-w-full">
            <a href="{{ route('news.index', ['cari' => $search, 'tahun' => $year]) }}" data-news-filter
               class="px-4 py-2 text-sm font-semibold rounded-lg transition-all whitespace-nowrap {{ !$activeCategory ? 'bg-white text-primary-900 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50' }}">
                Semua
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('news.index', ['kategori' => $cat->slug, 'cari' => $search, 'tahun' => $year]) }}" data-news-filter
                   class="px-4 py-2 text-sm font-semibold rounded-lg transition-all whitespace-nowrap {{ $activeCategory === $cat->slug ? 'bg-white text-primary-900 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('news.index') }}" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto shrink-0 ml-auto md:ml-0" data-news-filter-form>
        @if ($activeCategory)
            <input type="hidden" name="kategori" value="{{ $activeCategory }}">
        @endif
        @if ($years->isNotEmpty())
            <select name="tahun" onchange="this.form.requestSubmit()"
                    class="rounded-lg border-gray-300 bg-white pl-3 pr-8 py-2.5 text-sm focus:border-primary-500 focus:ring-primary-500 shadow-sm">
                <option value="">Semua Tahun</option>
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                @endforeach
            </select>
        @endif
        <div class="relative w-full md:w-80">
            <input type="text" name="cari" value="{{ $search }}" placeholder="Cari berita..."
                   class="w-full rounded-lg border-gray-300 bg-white pl-10 pr-4 py-2.5 text-sm focus:border-primary-500 focus:ring-primary-500 shadow-sm">
            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </form>
</div>

@if ($news->isEmpty())
    <p class="text-center text-gray-500 py-10">
        @if ($search && $year)
            Tidak ada berita yang cocok dengan pencarian "{{ $search }}" di tahun {{ $year }}.
        @elseif ($search)
            Tidak ada berita yang cocok dengan pencarian "{{ $search }}".
        @elseif ($year)
            Tidak ada berita yang diterbitkan pada tahun {{ $year }}.
        @else
            Belum ada berita yang dipublikasikan.
        @endif
    </p>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        @foreach ($news as $item)
            <a href="{{ route('news.show', $item->slug) }}" class="rounded-lg overflow-hidden shadow-lg border border-gray-100 block hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="aspect-[4/3] relative overflow-hidden bg-gray-50">
                    <x-smart-image :path="$item->thumbnail_path ?: $item->image_path" :src="$item->thumbnail_url" alt="{{ $item->title }}" img-class="object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105" />
                </div>
                <div class="p-6">
                    @if ($item->published_at)
                        <p class="text-xs text-gray-400 mb-2">{{ $item->published_at->translatedFormat('d F Y') }}</p>
                    @endif
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ \App\Support\FormatHelper::excerpt($item->excerpt ?: $item->content, 100) }}</p>
                    <span class="text-primary-600 font-semibold text-sm">
                        Baca Selengkapnya
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <div data-news-filter-pagination>
        {{ $news->links() }}
    </div>
@endif
