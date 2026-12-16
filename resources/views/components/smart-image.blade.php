@props([
    'path' => null,
    'src',
    'alt' => '',
    'ratio' => null,
    'imgClass' => '',
    'preload' => false,
])

@php
    $letterbox = $path ? \App\Support\ImageFit::shouldLetterbox($path, $ratio) : false;
    $loading = $preload ? 'eager' : 'lazy';
@endphp

@if ($letterbox)
    <div class="relative w-full h-full overflow-hidden">
        <img src="{{ $src }}" alt="" aria-hidden="true" loading="lazy"
             class="absolute inset-0 w-full h-full object-cover blur-2xl scale-110 opacity-60 saturate-150">
        <div class="absolute inset-0 bg-black/10"></div>
        <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $loading }}" @if($preload) fetchpriority="high" @endif
             class="relative z-[1] w-full h-full object-contain {{ $imgClass }}">
    </div>
@else
    <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $loading }}" @if($preload) fetchpriority="high" @endif
         class="w-full h-full object-cover {{ $imgClass }}">
@endif
