<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#10676b">

    @php
        $seoTitle = trim($__env->yieldContent('title')) ?: config('seo.default_title');
        $seoDescription = trim($__env->yieldContent('meta_description')) ?: config('seo.default_description');
        $seoImageRaw = trim($__env->yieldContent('meta_image')) ?: config('seo.default_image');
        $seoImage = str_starts_with($seoImageRaw, 'http') ? $seoImageRaw : asset(ltrim($seoImageRaw, '/'));
        // Per-page override: @section('robots', 'noindex, nofollow') before
        // extending this layout. Defaults to indexable — every current
        // public page is meant to be found by search engines.
        $seoRobots = trim($__env->yieldContent('robots')) ?: 'index, follow';
        // Same idea for canonical — override with @section('canonical', ...)
        // for pages where the "preferred" URL isn't just the current one
        // (e.g. a specific pagination/filter page). url()->current() is
        // already query-string-free, so filtered listing URLs
        // (/berita?kategori=x) canonicalize to their unfiltered base by
        // default, which is what we want.
        $seoCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('seo.site_name') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="icon" type="image/png" href="{{ asset('images/KertaRaharja-cropped.png') }}">

    {{-- Structured data (schema.org) — helps Google understand this is a
         real financial institution: NAP (name/address/phone) consistency,
         social profile links, and a shot at richer search result cards
         (logo, contact links) instead of a plain blue link. --}}
    @php
        $ldSocial = array_values(array_filter([
            config('bank.social.facebook'),
            config('bank.social.instagram'),
            config('bank.social.youtube'),
            config('bank.social.tiktok'),
            config('bank.social.twitter'),
        ]));
    @endphp
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BankOrCreditUnion',
            'name' => config('bank.legal_name'),
            'alternateName' => config('bank.short_name'),
            'url' => url('/'),
            'logo' => asset(ltrim(config('bank.logo'), '/')),
            'image' => $seoImage,
            'telephone' => config('bank.contact.phone'),
            'email' => config('bank.contact.email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => config('bank.contact.address'),
                'addressCountry' => 'ID',
            ],
            'sameAs' => $ldSocial,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <!-- Preconnect to Google Fonts for faster load -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Google Fonts with display=swap for non-blocking -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&family=Allura&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <!-- Material Icons with display=swap for non-blocking -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&family=Allura&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    </noscript>

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Inline Styles for specific template elements -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #0a1a1a;
        }
        .font-sans {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-script {
            font-family: 'Allura', cursive;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .premium-gradient {
            background: radial-gradient(circle at top right, #00d8be 0%, #0a0b30 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-balance {
            text-wrap: balance;
        }
        /* Custom smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        .reveal-active {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        img {
            /* Images load efficiently with lazy loading attributes */
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased selection:bg-primary/20 selection:text-primary">

    <x-layout.header />

    <main>
        {{ $slot }}
    </main>

    <x-layout.footer />

    @stack('scripts')
</body>
</html>
