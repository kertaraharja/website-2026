@props(['title', 'subtitle' => null, 'bgImage' => null, 'breadcrumb' => null])

<section class="relative text-white min-h-[350px] md:min-h-[400px] lg:min-h-[calc(72px+31.25vw)] flex flex-col justify-center pt-24 pb-12 px-4 sm:px-6 lg:px-8 overflow-hidden premium-gradient">
    @if($bgImage)
        {{-- top-[72px] instead of inset-0/top-0: the site header is `fixed` (id="main-header",
             h-[72px]) and floats over page content instead of pushing it down, so anything
             starting at the very top of this section would render underneath it, invisible.
             Starting the image 72px down — combined with the section's min-height above, which
             already reserves that same 72px on top of the 16:5 (1920x600) aspect-ratio height —
             means the full banner image is shown with zero crop AND zero nav overlap at once. --}}
        <div class="absolute inset-x-0 bottom-0 top-[72px] z-0">
            <img src="{{ $bgImage }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-35" loading="lazy">
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>
    @endif
    <div class="relative w-full max-w-7xl mx-auto z-10 mt-6 md:mt-10">
        @if($breadcrumb)
            <div class="flex items-center flex-wrap gap-x-2 text-[13px] text-white/60 mb-4">
                @foreach ($breadcrumb as $crumb)
                    @if (!$loop->first)<span>/</span>@endif
                    @if (is_array($crumb) && !empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-white' : '' }}">{{ is_array($crumb) ? $crumb['label'] : $crumb }}</span>
                    @endif
                @endforeach
            </div>
        @endif
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-3 text-primary-100 max-w-2xl text-lg">{!! $subtitle !!}</p>
        @endif
    </div>
</section>
