<x-layout.app>
    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_INFORMASI);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('images/news-header.webp');
    @endphp
    <x-page-header 
        :title="$banner?->title ?: 'Informasi'" 
        :subtitle="$banner?->subtitle ?: 'Pusat informasi seputar layanan dan publikasi kami.'" 
        :bg-image="$bgImage" 
    />

    <section class="py-16 md:py-24 bg-gray-50/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-16 md:gap-20">
            
            <!-- Berita Ekonomi Section -->
            <div class="relative bg-white rounded-lg border border-gray-200/60 p-6 pt-12 md:p-10 md:pt-14 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <!-- Badge -->
                <div class="absolute -top-4 left-6 md:left-10 inline-flex items-center justify-center px-6 py-2 rounded-lg border-2 border-white bg-primary text-white font-bold text-sm shadow-md">
                    Berita Ekonomi
                </div>
                
                @if ($ekonomiNews->isEmpty())
                    <p class="text-center text-gray-500 py-10 font-medium">Belum ada berita ekonomi.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                        @foreach ($ekonomiNews as $item)
                            <a href="{{ route('news.show', $item->slug) }}" class="group flex flex-col bg-white rounded-lg overflow-hidden border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                <div class="w-full h-48 md:h-52 overflow-hidden bg-gray-50">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105">
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    @if ($item->published_at)
                                        <span class="text-xs font-bold text-primary-400 mb-2">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                                    @endif
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors">{{ $item->title }}</h3>
                                    <p class="text-sm text-gray-600 line-clamp-2 flex-1">{{ \App\Support\FormatHelper::excerpt($item->excerpt ?: $item->content, 100) }}</p>
                                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center text-primary-600 font-semibold text-sm group-hover:text-primary-700">
                                        Baca Selengkapnya
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Berita Publik Section -->
            <div class="relative bg-white rounded-lg border border-gray-200/60 p-6 pt-12 md:p-10 md:pt-14 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <!-- Badge -->
                <div class="absolute -top-4 left-6 md:left-10 inline-flex items-center justify-center px-6 py-2 rounded-lg border-2 border-white bg-primary text-white font-bold text-sm shadow-md">
                    Berita Publik
                </div>
                
                @if ($publikNews->isEmpty())
                    <p class="text-center text-gray-500 py-10 font-medium">Belum ada berita publik.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                        @foreach ($publikNews as $item)
                            <a href="{{ route('news.show', $item->slug) }}" class="group flex flex-col bg-white rounded-lg overflow-hidden border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                <div class="w-full h-48 md:h-52 overflow-hidden bg-gray-50">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105">
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    @if ($item->published_at)
                                        <span class="text-xs font-bold text-primary-400 mb-2">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                                    @endif
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors">{{ $item->title }}</h3>
                                    <p class="text-sm text-gray-600 line-clamp-2 flex-1">{{ \App\Support\FormatHelper::excerpt($item->excerpt ?: $item->content, 100) }}</p>
                                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center text-primary-600 font-semibold text-sm group-hover:text-primary-700">
                                        Baca Selengkapnya
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Promosi Section -->
            <div class="relative bg-white rounded-lg border border-gray-200/60 p-6 pt-12 md:p-10 md:pt-14 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <!-- Badge -->
                <div class="absolute -top-4 left-6 md:left-10 inline-flex items-center justify-center px-6 py-2 rounded-lg border-2 border-white bg-primary text-white font-bold text-sm shadow-md">
                    Promosi Spesial
                </div>
                
                @if ($promotions->isEmpty())
                    <p class="text-center text-gray-500 py-10 font-medium">Belum ada promosi saat ini.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                        @foreach ($promotions as $index => $promo)
                            <a href="{{ route('promotions.show', $promo->slug) }}" class="group flex flex-col bg-white rounded-lg overflow-hidden border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                <div class="w-full aspect-[4/3] overflow-hidden bg-gray-50 border-b border-gray-100">
                                    <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105">
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition-colors">{{ $promo->title }}</h3>
                                    @if ($promo->start_date || $promo->end_date)
                                        <div class="flex items-center gap-1.5 text-gray-500 text-xs font-medium mb-4">
                                            <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ optional($promo->start_date)->translatedFormat('d M Y') ?? 'Sekarang' }} &ndash; {{ optional($promo->end_date)->translatedFormat('d M Y') ?? 'Selesai' }}</span>
                                        </div>
                                    @endif
                                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-primary-600 font-semibold text-sm group-hover:text-primary-700">
                                        Cek Detail Promo
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </section>
</x-layout.app>
