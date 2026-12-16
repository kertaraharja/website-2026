<x-layout.app>
    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_LAYANAN_CABANG);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('images/branches-header.webp');
    @endphp
    <x-page-header title="Jaringan Kantor Cabang" subtitle="Kunjungi kantor kami yang tersebar di berbagai wilayah." :bg-image="$bgImage" />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($branches->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 bg-white rounded-lg shadow-sm border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <p class="text-center text-gray-500 font-medium text-lg">Data jaringan kantor cabang belum tersedia.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($branches as $branch)
                        <div class="group bg-white rounded-lg shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border border-primary/10 overflow-hidden flex flex-col h-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            
                            <!-- Branch Image -->
                            <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                                @if(isset($branch->image_url) && $branch->image_url)
                                    <img src="{{ Storage::disk('public')->url($branch->image_url) }}" alt="{{ $branch->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-50">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wide bg-white/90 text-primary shadow-sm backdrop-blur-sm border border-white/50">
                                        {{ $branch->type ?? 'Cabang' }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="p-6 flex flex-col flex-grow">
                                <h3 class="text-xl font-extrabold text-gray-900 mb-2 group-hover:text-primary transition-colors">{{ $branch->name }}</h3>
                                <p class="text-sm text-gray-600 mb-4 flex-grow leading-relaxed flex items-start gap-2">
                                    <svg class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $branch->address }}
                                </p>
                                
                                <div class="space-y-3 py-4 border-t border-gray-100 mt-2">
                                    @if ($branch->phone)
                                        <div class="flex items-center gap-3 text-sm text-gray-600">
                                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            </div>
                                            <span class="font-medium">{{ $branch->phone }}</span>
                                        </div>
                                    @endif
                                    @if ($branch->email)
                                        <div class="flex items-center gap-3 text-sm text-gray-600">
                                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <span class="font-medium truncate" title="{{ $branch->email }}">{{ $branch->email }}</span>
                                        </div>
                                    @endif
                                </div>
                                
                                @if ($branch->map_url)
                                    <div class="mt-2">
                                        <a href="{{ $branch->map_url }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 px-4 py-3 bg-gray-50 hover:bg-primary hover:text-white rounded-lg text-primary font-bold text-sm transition-colors duration-300">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                            Lihat di Peta
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
