<x-layout.app>

    @php
        $bgImage = $service->banner && $service->banner->image_path ? $service->banner->image_url : null;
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
                <img src="{{ $bgImage }}" alt="{{ $service->title }}" class="w-full h-full object-cover opacity-35" loading="lazy">
            @endif
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-white/5 blur-[120px] rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 blur-[100px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <a href="{{ route('layanan.index') }}" class="inline-block text-sm font-bold text-white/60 hover:text-white transition-colors mb-10 border-b border-white/20 hover:border-white/60">
                Kembali ke Layanan
            </a>

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div>
                    <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">{{ $service->title }}</h1>
                    @if($service->hero_subtitle)
                    <p class="text-xl font-sans text-white font-semibold mb-4 leading-snug">
                        {{ $service->hero_subtitle }}
                    </p>
                    @endif
                    <p class="text-white/75 leading-relaxed mb-8 max-w-lg">
                        {{ $service->description }}
                    </p>
                    <a href="tel:{{ \App\Support\PhoneFormatter::format(app(\App\Services\SettingService::class)->get('company_phone', config('bank.contact.phone'))) }}" class="inline-flex items-center gap-3 bg-white text-primary px-7 py-3.5 rounded-xl font-bold hover:bg-gray-50 transition-all shadow-xl hover:-translate-y-0.5">
                        Hubungi Kami Sekarang
                    </a>
                </div>

                @if($service->show_hero_section && $service->hero_features && is_array($service->hero_features) && count($service->hero_features) > 0)
                <div class="relative">
                    <div class="rounded-[2rem] bg-white/[0.07] border border-white/15 shadow-2xl relative overflow-hidden backdrop-blur-sm p-8 md:p-10">
                        <h3 class="font-sans text-white font-bold text-xl mb-2">Keunggulan Layanan</h3>
                        <p class="text-white/75 text-sm leading-relaxed">Nilai lebih yang akan Anda dapatkan bersama BPR KR.</p>

                        <div class="h-px bg-white/15 my-7"></div>

                        <div class="space-y-5">
                            @foreach($service->hero_features as $feature)
                            <div class="flex items-center gap-4">
                                @if(!empty($feature['icon']))
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <x-dynamic-component :component="$feature['icon']" class="w-5 h-5 text-secondary-300" />
                                </div>
                                @endif
                                <span class="text-sm text-white/85 font-medium">{{ $feature['text'] ?? '' }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="absolute inset-0 border-2 border-white/10 rounded-[2rem] -translate-x-3 translate-y-3 -z-10"></div>
                </div>
                @endif
            </div>
        </div>
    </section>

    @if($service->show_why_choose && $service->why_choose_title && $service->why_choose_features && is_array($service->why_choose_features) && count($service->why_choose_features) > 0)
    <!-- Kenapa Memilih -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-gray-50 via-white to-white relative overflow-hidden">
        <div class="absolute top-40 right-0 w-[550px] h-[550px] bg-primary/[0.05] blur-[110px] rounded-full translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.06] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="mb-8 max-w-xl">
                <h2 class="font-sans text-2xl md:text-3xl font-extrabold text-gray-900">{{ $service->why_choose_title }}</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                @foreach($service->why_choose_features as $feature)
                    @php
                        $mod = $loop->index % 4;
                        $colSpanClass = ($mod === 0 || $mod === 3) ? 'lg:col-span-2' : 'lg:col-span-1';
                    @endphp
                    <div class="{{ $colSpanClass }} bg-gradient-to-br from-white to-primary-50/60 p-8 lg:p-10 rounded-[2rem] border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.06)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.14)] transition-all duration-500 hover:-translate-y-1">
                        <div class="flex items-center gap-4 mb-6">
                            @if(!empty($feature['icon']))
                            <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                                <x-dynamic-component :component="$feature['icon']" class="w-7 h-7 text-primary" />
                            </div>
                            @endif
                            <h3 class="text-2xl font-bold font-sans text-gray-900">{{ $feature['title'] ?? '' }}</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">{{ $feature['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($service->show_how_it_works && $service->how_it_works_title && $service->how_it_works_steps && is_array($service->how_it_works_steps) && count($service->how_it_works_steps) > 0)
    <!-- Cara Kerja -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-secondary-50 via-secondary-50/40 to-white relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[400px] bg-primary/[0.06] blur-[110px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[400px] bg-secondary/[0.08] blur-[100px] rounded-full translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="mb-12 max-w-xl">
                <h2 class="font-sans text-2xl md:text-3xl font-extrabold text-gray-900">{{ $service->how_it_works_title }}</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
                @foreach ($service->how_it_works_steps as $index => $step)
                    <div class="group relative pt-8 text-center">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-16 h-16 rounded-full bg-white border-2 border-primary/15 shadow-md flex items-center justify-center text-primary font-black z-10 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-300">
                            0{{ $index + 1 }}
                        </div>
                        <div class="h-full bg-gradient-to-br from-white to-gray-50 border border-gray-100 rounded-lg pt-11 pb-6 px-5 shadow-sm group-hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                @if(!empty($step['icon']))
                                <x-dynamic-component :component="$step['icon']" class="w-5 h-5 text-primary shrink-0" stroke-width="1.5" />
                                @endif
                                <h4 class="font-bold font-sans text-gray-900">{{ $step['title'] ?? '' }}</h4>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $step['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Contact CTA -->
            <div class="mt-16 relative bg-primary rounded-[2rem] p-8 md:p-12 shadow-2xl overflow-hidden group">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-colors duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-secondary/30 rounded-full blur-3xl group-hover:bg-secondary/40 transition-colors duration-700 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-white">
                    <div class="text-center md:text-left space-y-3">
                        <h4 class="text-2xl md:text-3xl font-bold font-sans">Hubungi Layanan Customer Care Kami</h4>
                        <p class="text-white/80 text-base max-w-lg">
                            Tim kami siap menjawab semua pertanyaan dan membantu kebutuhan finansial Anda dengan cepat.
                        </p>
                    </div>
                    @php
                        $phone = app(\App\Services\SettingService::class)->get('company_phone', config('bank.contact.phone'));
                        $phoneHref = \App\Support\PhoneFormatter::format($phone);
                    @endphp
                    <a href="tel:{{ $phoneHref }}" class="inline-flex items-center justify-center gap-3 bg-white text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 transform shrink-0">
                        <x-heroicon-s-phone class="w-5 h-5 text-secondary" />
                        {{ $phone }}
                    </a>
                </div>
            </div>

        </div>
    </section>
    @endif
</x-layout.app>
