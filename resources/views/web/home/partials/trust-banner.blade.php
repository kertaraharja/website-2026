@php
    $badges = $trustBadges ?? collect();
@endphp
@if ($badges->isNotEmpty())
<!-- Trust Banner -->
<div class="bg-primary border-y border-white/10 py-6 px-6 md:px-12 z-20 relative">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-center md:justify-between items-center gap-6">
        @foreach ($badges as $badge)
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                    <x-dynamic-component :component="'heroicon-o-'.$badge->icon" class="w-6 h-6 text-secondary-fixed-dim" stroke-width="2" />
                </div>
                <div>
                    <p class="text-white font-bold font-sans text-sm md:text-base">{{ $badge->title }}</p>
                    <p class="text-white/70 text-xs md:text-sm">{{ $badge->description }}</p>
                </div>
            </div>

            @if (!$loop->last)
                <div class="hidden md:block w-px h-10 bg-white/10"></div>
            @endif
        @endforeach
    </div>
</div>
@endif
