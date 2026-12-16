@if ($pengurus->isNotEmpty())
<!-- Team Section -->
<section id="pengurus" class="py-24 md:py-28 px-6 md:px-12 bg-primary-container relative overflow-hidden scroll-mt-32">
@php
    // Images are dynamically pulled from $person->image_url
    $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_PENGURUS);
    $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('media/siluet.webp');
@endphp
<!-- Abstract background elements -->
<div class="absolute inset-0 z-0">
    <img src="{{ $bgImage }}" alt="Siluet Kabupaten Bandung" class="w-full h-full object-cover opacity-60" loading="lazy">
    <div class="absolute inset-0 bg-primary-container/60 mix-blend-multiply"></div>
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:40px_40px] opacity-10"></div>
    <div class="absolute bottom-0 left-0 w-full h-1/3 bg-gradient-to-t from-primary-container to-transparent"></div>
</div>
<div class="max-w-7xl mx-auto relative z-10">
<div class="max-w-2xl mb-14">
<h2 class="text-[36px] md:text-[44px] font-sans font-black text-white leading-[1.05] tracking-tight">Dewan Komisaris dan Direksi</h2>
</div>
{{--
    Satu grid gabungan (bukan 2 blok Komisaris/Direksi terpisah) supaya
    barisnya rapi 3-3 sesuai jumlah pengurus saat ini (2 Komisaris + 4
    Direksi = 6 orang). $pengurus sudah terurut sort_order dari
    BoardMemberService::getAll(), jadi Komisaris tetap tampil duluan.
--}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
    @foreach ($pengurus as $person)
    <div class="bg-white/5 backdrop-blur-md rounded-lg overflow-hidden group border border-white/10 transition-all duration-300 hover:border-white/25 hover:-translate-y-1">
        <div class="aspect-[4/5] relative overflow-hidden">
            <x-smart-image :path="$person->image_path" :src="$person->image_url" alt="{{ $person->name }}" ratio="4/5"
                img-class="object-top transition-transform duration-1000" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
        <div class="p-8 text-center">
            <h4 class="font-sans text-lg font-bold text-white mb-2 leading-tight">{{ $person->name }}</h4>
            <p class="text-primary-fixed-dim text-xs font-bold">{{ $person->position }}</p>
        </div>
    </div>
    @endforeach
</div>
</div>
</section>
@endif
