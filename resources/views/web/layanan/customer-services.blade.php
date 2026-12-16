<x-layout.app>

    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_LAYANAN_CS);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('media/gapura-soreang.webp');
        
        // Mengambil data dari CMS (Settings) — key yang benar adalah 'company_phone'
        // dan 'company_social_whatsapp' (dipakai juga oleh header/footer), bukan
        // 'phone'/'whatsapp' yang tidak pernah diisi lewat CMS mana pun.
        $settings = app(\App\Services\SettingService::class);
        $phone = $settings->get('company_phone', config('bank.contact.phone'));
        $phoneHref = \App\Support\PhoneFormatter::format($phone);
        $whatsappUrl = $settings->get('company_social_whatsapp', config('bank.social.whatsapp'));
    @endphp
    <!-- Hero -->
    <section class="premium-gradient min-h-[350px] md:min-h-[400px] lg:min-h-[calc(72px+31.25vw)] pt-32 md:pt-40 pb-20 md:pb-28 px-6 md:px-12 relative overflow-hidden">
        <!-- Background Image with Overlay -->
        {{-- top-[72px]: the fixed site header (72px tall) floats over content instead of
             pushing it down, so the image would otherwise render invisibly underneath it.
             The section's min-height above already reserves that same 72px on top of the
             16:5 (1920x600) aspect height, so this shows the full image, uncropped. --}}
        <div class="absolute inset-x-0 bottom-0 top-[72px] z-0">
            @if($bgImage)
                <img src="{{ $bgImage }}" alt="Customer Services" class="w-full h-full object-cover opacity-35" loading="lazy">
            @endif
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-white/5 blur-[120px] rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 blur-[100px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <a href="{{ route('home') }}#layanan" class="inline-block text-base font-semibold text-primary-100 hover:text-white transition-colors mb-10 border-b border-primary-100/60 hover:border-white pb-0.5">
                Kembali ke Beranda
            </a>

            <div class="max-w-2xl">
                <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">Customer Services</h1>
                <p class="text-white/75 leading-relaxed max-w-xl text-lg">
                    Layanan prima dari BPR Kerta Raharja siap membantu segala kebutuhan informasi dan transaksi perbankan Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- Pilihan Layanan -->
    <section class="py-20 md:py-32 px-6 md:px-12 bg-gradient-to-b from-gray-50/50 via-white to-white relative overflow-hidden flex items-center justify-center">
        <!-- Dekorasi Background -->
        <div class="absolute top-1/2 right-0 w-[550px] h-[550px] bg-primary/[0.03] blur-[120px] rounded-full -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.03] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="w-full max-w-4xl mx-auto relative z-10">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 md:gap-10">
                <!-- Hallo BKR -->
                <a href="tel:{{ $phoneHref }}" class="bg-white p-10 md:p-12 rounded-lg shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_50px_rgb(0,0,0,0.08)] transition-all duration-500 hover:-translate-y-1 block border border-gray-100/50 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-lg bg-gray-50 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform duration-300">
                        <x-heroicon-o-phone class="w-7 h-7 text-primary" stroke-width="1.75" />
                    </div>
                    <h3 class="font-sans text-[1.35rem] font-bold mb-3 text-gray-900 tracking-tight">Hallo BKR</h3>
                    <p class="font-sans text-gray-500 leading-relaxed">
                        Informasi lengkap dan solusi tentang keuangan Anda melalui telepon.
                    </p>
                </a>

                <!-- WhatsApp BKR -->
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="bg-white p-10 md:p-12 rounded-lg shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_50px_rgb(0,0,0,0.08)] transition-all duration-500 hover:-translate-y-1 block border border-gray-100/50 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-lg bg-gray-50 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform duration-300">
                        <x-heroicon-o-chat-bubble-left-right class="w-7 h-7 text-primary" stroke-width="1.75" />
                    </div>
                    <h3 class="font-sans text-[1.35rem] font-bold mb-3 text-gray-900 tracking-tight">WhatsApp BKR</h3>
                    <p class="font-sans text-gray-500 leading-relaxed">
                        Layanan bantuan perbankan cukup dengan chat.
                    </p>
                </a>
            </div>
        </div>
    </section>

</x-layout.app>
