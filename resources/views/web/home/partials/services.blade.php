@php
    $serviceList = collect();
    $hardcodedLinks = [
        'jemput dana' => route('layanan.jemput-dana'),
        'customer services' => route('layanan.customer-services'),
        'customer service' => route('layanan.customer-services'),
        'jaringan cabang' => route('branches.index'),
    ];

    if ($services->isNotEmpty()) {
        $serviceList = $services->map(function($item) use ($hardcodedLinks) {
            $titleLower = strtolower(trim($item->title));
            if (isset($hardcodedLinks[$titleLower])) {
                $item->link = $hardcodedLinks[$titleLower];
            } else {
                $item->link = route('layanan.show', $item->slug);
            }
            return $item;
        });
    } else {
        $serviceList = collect([
            (object) ['icon' => 'truck', 'title' => 'Jemput Dana', 'description' => 'Layanan jemput dana untuk Anda yang super sibuk.', 'link' => route('layanan.jemput-dana')],
            (object) ['icon' => 'chat-bubble-left-right', 'title' => 'Customer Services', 'description' => 'Memberikan layanan prima untuk debitur serta informasi dan layanan perbankan.', 'link' => route('layanan.customer-services')],
            (object) ['icon' => 'building-office-2', 'title' => 'Jaringan Cabang', 'description' => 'Kantor cabang kami tersebar di beberapa daerah Kabupaten Bandung.', 'link' => route('branches.index')],
        ]);
    }

@endphp
<!-- Services -->
<section id="layanan" class="py-24 md:py-28 px-6 md:px-12 bg-white border-t border-outline-variant/60 scroll-mt-20">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-2xl mb-14">
            <span class="inline-block font-script text-4xl md:text-5xl text-primary-600 mb-1">Kemudahan</span>
            <h2 class="text-[36px] md:text-[44px] font-sans font-black text-gray-900 leading-[1.05] tracking-tight">Layanan <span class="text-primary-600">Individu</span></h2>
        </div>

        <div class="flex flex-wrap justify-center gap-6">
            @foreach ($serviceList as $service)
                <a href="{{ $service->link ?? '#' }}"
                   class="w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] max-w-[380px] group relative flex flex-col gap-5 min-h-[260px] p-6 md:p-7 rounded-lg bg-[radial-gradient(120%_100%_at_0%_0%,#f4f8f7_0%,#fff_55%)] border border-outline-variant hover:border-[#8fc2bd] hover:shadow-[0_20px_40px_rgba(0,61,61,0.16)] hover:-translate-y-1.5 transition-all duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-[60px] h-[60px] rounded bg-gradient-to-br from-primary to-secondary shadow-[0_10px_22px_rgba(0,61,61,0.28),0_0_0_6px_#eef6f5] flex items-center justify-center shrink-0">
                        @if (!empty($service->icon_type) && $service->icon_type === 'svg' && !empty($service->svg_icon))
                            <x-dynamic-component :component="$service->svg_icon" class="w-7 h-7 text-white" stroke-width="1.5" />
                        @elseif (!empty($service->icon))
                            @if(str_contains($service->icon, '/') || str_contains($service->icon, '.'))
                                <img src="{{ \App\Support\ImageUrlResolver::resolve($service->icon) }}" class="w-8 h-8 object-contain" alt="{{ $service->title }}" />
                            @else
                                <x-dynamic-component :component="str_starts_with($service->icon, 'heroicon-') ? $service->icon : 'heroicon-o-'.$service->icon" class="w-7 h-7 text-white" stroke-width="1.5" />
                            @endif
                        @else
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="2" y="6" width="20" height="13" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        @endif
                    </div>

                    <div>
                        <h4 class="font-sans font-bold text-gray-900 group-hover:text-primary transition-colors mb-1.5 leading-snug">{{ $service->title }}</h4>
                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-3">{{ $service->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
