<section class="premium-gradient pt-28 md:pt-32 lg:pt-36 pb-20 md:pb-28 relative overflow-hidden">
<div class="absolute top-0 right-0 w-[700px] h-[700px] bg-primary/25 blur-[130px] rounded-full -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
<div class="absolute bottom-0 left-0 w-[520px] h-[520px] bg-secondary/20 blur-[120px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>

<div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
<div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

<div class="lg:col-span-7 space-y-8">
    <div class="space-y-6">
        <h1 class="font-sans text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold text-white leading-[1.05] tracking-tight max-w-2xl text-balance">
            {{ $heroInfo?->title ?? 'Selamat Datang di Bank Kerta Raharja' }}
        </h1>
        @if(!empty($heroInfo?->description))
        <p class="font-sans text-base md:text-lg text-white/70 max-w-xl leading-relaxed">
            {{ $heroInfo->description }}
        </p>
        @endif
    </div>

    @if(!empty($heroInfo?->features) && count($heroInfo->features) > 0)
    <dl class="grid grid-cols-2 gap-x-8 gap-y-6 max-w-md border-t border-white/15 pt-7">
        @foreach($heroInfo->features as $item)
        <div class="flex items-start gap-2.5">
            <svg class="w-4 h-4 mt-0.5 text-primary-fixed-dim flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
            <dd class="font-sans text-white/85 text-sm leading-snug">{{ $item['feature'] ?? '' }}</dd>
        </div>
        @endforeach
    </dl>
    @endif

    @if(!empty($heroInfo?->button_1_label) || !empty($heroInfo?->button_2_label))
    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        @if(!empty($heroInfo?->button_1_label))
            <a href="{{ $heroInfo->button_1_url ?? '#' }}" class="bg-primary text-white border border-white/15 px-9 py-4 rounded font-bold text-sm shadow-lg hover:bg-on-secondary-container hover:border-transparent transition-colors flex items-center justify-center gap-3 w-fit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                {{ $heroInfo->button_1_label }}
            </a>
        @endif

        @if(!empty($heroInfo?->button_2_label))
            <a href="{{ $heroInfo->button_2_url ?? '#' }}" class="border border-white/15 text-white px-9 py-4 rounded font-bold text-sm hover:bg-white/10 transition-colors flex items-center justify-center gap-3 w-fit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                {{ $heroInfo->button_2_label }}
            </a>
        @endif
    </div>
    @endif
</div>

<div class="lg:col-span-5 relative mt-4 lg:mt-0">
    <div class="relative z-10 aspect-[4/5] rounded-lg overflow-hidden border border-white/15 shadow-[0_24px_70px_rgba(0,0,0,0.4)] transition-transform duration-500 hover:-translate-y-1">
        <x-smart-image :path="$heroInfo?->image_path" :src="$heroInfo?->image_url ?? asset('media/hero-default.webp')" alt="{{ $heroInfo?->title ?? 'Bank Kerta Raharja' }}" ratio="4/5" preload />
    </div>
</div>

</div>
</div>
</section>
