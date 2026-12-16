<x-layout.app>

    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_LAYANAN_JEMPUT);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('media/pemkab-bandung.webp');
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
                <img src="{{ $bgImage }}" alt="Kantor Bupati Bandung" class="w-full h-full object-cover opacity-35" loading="lazy">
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

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div>
                    <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">Jemput Dana</h1>
                    <p class="text-xl font-sans text-white font-semibold mb-4 leading-snug">
                        Fokus pada bisnis Anda, biarkan kami yang mengurus setorannya.
                    </p>
                    <p class="text-white/75 leading-relaxed mb-8 max-w-lg">
                        BPR KR memahami kebutuhan Anda yang membutuhkan layanan pengambilan atau penjemputan uang tunai dari lokasi Anda. <strong class="text-white">Jemput Dana</strong> adalah jasa eksklusif yang diberikan kepada Nasabah berupa layanan penjemputan uang tunai langsung dari lokasi Anda untuk disetorkan secara aman dan dibukukan tepat waktu pada rekening Anda.
                    </p>
                    <a href="tel:0225893334" class="inline-flex items-center gap-3 bg-white text-primary px-7 py-3.5 rounded-xl font-bold hover:bg-gray-50 transition-all shadow-xl hover:-translate-y-0.5">
                        Hubungi Kami Sekarang
                    </a>
                </div>

                <div class="relative">
                    <div class="rounded-lg bg-white/[0.07] border border-white/15 shadow-2xl relative overflow-hidden backdrop-blur-sm p-8 md:p-10">
                        <h3 class="font-sans text-white font-bold text-xl mb-2">Aman &amp; Terpercaya</h3>
                        <p class="text-white/75 text-sm leading-relaxed">Setiap proses penjemputan dilindungi dan tercatat resmi.</p>

                        <div class="h-px bg-white/15 my-7"></div>

                        <div class="space-y-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <x-heroicon-o-shield-check class="w-5 h-5 text-secondary-300" />
                                </div>
                                <span class="text-sm text-white/85 font-medium">Dana dijamin asuransi Cash in Transit</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <x-heroicon-o-clock class="w-5 h-5 text-secondary-300" />
                                </div>
                                <span class="text-sm text-white/85 font-medium">Jadwal penjemputan sesuai kesepakatan</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <x-heroicon-o-lock-closed class="w-5 h-5 text-secondary-300" />
                                </div>
                                <span class="text-sm text-white/85 font-medium">Dikawal oleh Petugas Pengamanan resmi</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                                    <x-heroicon-o-clipboard-document-check class="w-5 h-5 text-secondary-300" />
                                </div>
                                <span class="text-sm text-white/85 font-medium">Dibuktikan dengan Berita Acara Serah Terima</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute inset-0 border-2 border-white/10 rounded-lg -translate-x-3 translate-y-3 -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kemudahan & Persyaratan -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-gray-50 via-white to-white relative overflow-hidden">
        <div class="absolute top-40 right-0 w-[550px] h-[550px] bg-primary/[0.05] blur-[110px] rounded-full translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.06] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="mb-8 max-w-xl">
                <h2 class="font-sans text-2xl md:text-3xl font-extrabold text-gray-900">Kenapa Memilih Jemput Dana?</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Kemudahan (large) -->
                <div class="lg:col-span-2 bg-gradient-to-br from-white to-primary-50/60 p-8 lg:p-10 rounded-lg border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.06)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.14)] transition-all duration-500 hover:-translate-y-1">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                            <x-heroicon-o-hand-thumb-up class="w-7 h-7 text-primary" />
                        </div>
                        <h3 class="text-2xl font-bold font-sans text-gray-900">Kemudahan Operasional</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Pelaksanaan Jemput Dana dilakukan oleh Kantor Cabang BPR KR terdekat, sehingga proses setoran hasil penjualan Nasabah &mdash; termasuk UMKM &mdash; berjalan cepat, akurat, dan efisien.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm text-gray-600">
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 shrink-0"></span>
                            <span>Kantor Cabang tersebar di berbagai daerah Kabupaten Bandung.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 shrink-0"></span>
                            <span>Rekonsiliasi hasil penjualan berjalan realtime.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 shrink-0"></span>
                            <span>Mempercepat proses setoran ke dalam rekening.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 shrink-0"></span>
                            <span>Meminimalkan biaya operasional Nasabah.</span>
                        </div>
                    </div>
                </div>

                <!-- Keamanan Berlapis (accent) -->
                <div class="bg-primary p-8 rounded-lg shadow-lg text-white flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -bottom-16 -right-16 w-56 h-56 bg-secondary/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-lg bg-white/10 flex items-center justify-center mb-6">
                            <x-heroicon-o-finger-print class="w-7 h-7 text-secondary-300" />
                        </div>
                        <h3 class="text-2xl font-bold font-sans mb-3">Keamanan Berlapis</h3>
                        <p class="text-white/85 leading-relaxed">
                            Uang yang dijemput wajib dicover asuransi Cash in Transit, dikawal oleh Petugas Pengamanan resmi, dan disertai Berita Acara Serah Terima yang ditandatangani kedua belah pihak.
                        </p>
                    </div>
                </div>

                <!-- Transparansi -->
                <div class="bg-gradient-to-br from-white to-secondary-50/60 p-8 rounded-lg border border-secondary-100 shadow-[0_8px_30px_rgb(0,102,137,0.06)] hover:shadow-[0_20px_45px_rgb(0,102,137,0.14)] transition-all duration-500 hover:-translate-y-1">
                    <div class="w-14 h-14 rounded-lg bg-secondary/10 flex items-center justify-center mb-6">
                        <x-heroicon-o-eye class="w-7 h-7 text-secondary" />
                    </div>
                    <h3 class="text-2xl font-bold font-sans text-gray-900 mb-3">Transparansi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Setiap penyerahan dana dicatat dalam Berita Acara Serah Terima dan dibukukan sesuai isian slip setoran.
                    </p>
                </div>

                <!-- Metode Penghitungan (wide) -->
                <div class="lg:col-span-2 bg-gradient-to-br from-white to-primary-50/60 p-8 rounded-lg border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.06)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.14)] transition-all duration-500 hover:-translate-y-1">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                            <x-heroicon-o-calculator class="w-7 h-7 text-primary" />
                        </div>
                        <h3 class="text-2xl font-bold font-sans text-gray-900">Metode Penghitungan &amp; Jadwal</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Pelaksanaan dapat dilakukan secara periode, setiap hari kerja perbankan atau kalender, berdasarkan kesepakatan. Ada tiga metode penghitungan di lokasi Nasabah:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-gray-600">
                        <div class="bg-white/70 border border-primary-100 rounded-xl p-4">
                            <strong class="text-gray-900 block mb-1">Count on Site</strong>
                            Uang dihitung di lokasi nasabah secara rinci untuk semua denominasi.
                        </div>
                        <div class="bg-white/70 border border-primary-100 rounded-xl p-4">
                            <strong class="text-gray-900 block mb-1">Said to Contain</strong>
                            Uang dimasukkan ke wadah terkunci/disegel, serah terima tanpa hitung fisik.
                        </div>
                        <div class="bg-white/70 border border-primary-100 rounded-xl p-4">
                            <strong class="text-gray-900 block mb-1">Global Count</strong>
                            Uang disusun rapi per bundle, dihitung berdasarkan jumlah bundle.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-secondary-50 via-secondary-50/40 to-white relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[400px] bg-primary/[0.06] blur-[110px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[400px] bg-secondary/[0.08] blur-[100px] rounded-full translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="mb-12 max-w-xl">
                <h2 class="font-sans text-2xl md:text-3xl font-extrabold text-gray-900">Cara Kerja Jemput Dana</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
                @php
                    $steps = [
                        ['icon' => 'chat-bubble-left-right', 'title' => 'Hubungi Kami', 'desc' => 'Ajukan permintaan Jemput Dana melalui Kantor Cabang terdekat atau Customer Service.'],
                        ['icon' => 'calendar-days', 'title' => 'Jadwalkan Kunjungan', 'desc' => 'Sepakati waktu dan lokasi penjemputan sesuai kebutuhan operasional Anda.'],
                        ['icon' => 'map-pin', 'title' => 'Petugas Datang', 'desc' => 'Petugas resmi kami datang ke lokasi dengan pengawalan keamanan penuh.'],
                        ['icon' => 'check-badge', 'title' => 'Dana Tersetor', 'desc' => 'Uang dihitung, dicatat dalam Berita Acara, lalu langsung dibukukan ke rekening Anda.'],
                    ];
                @endphp

                @foreach ($steps as $index => $step)
                    <div class="group relative pt-8 text-center">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-16 h-16 rounded-full bg-white border-2 border-primary/15 shadow-md flex items-center justify-center text-primary font-black z-10 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-300">
                            0{{ $index + 1 }}
                        </div>
                        <div class="h-full bg-gradient-to-br from-white to-gray-50 border border-gray-100 rounded-lg pt-11 pb-6 px-5 shadow-sm group-hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <x-dynamic-component :component="'heroicon-o-' . $step['icon']" class="w-5 h-5 text-primary shrink-0" stroke-width="1.5" />
                                <h4 class="font-bold font-sans text-gray-900">{{ $step['title'] }}</h4>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Contact CTA -->
            <div class="mt-16 relative bg-primary rounded-lg p-8 md:p-12 shadow-2xl overflow-hidden group">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-colors duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-secondary/30 rounded-full blur-3xl group-hover:bg-secondary/40 transition-colors duration-700 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-white">
                    <div class="text-center md:text-left space-y-3">
                        <h4 class="text-2xl md:text-3xl font-bold font-sans">Hubungi Layanan Customer Care Kami</h4>
                        <p class="text-white/80 text-base max-w-lg">
                            Tim kami siap menjawab semua pertanyaan dan membantu kebutuhan finansial Anda dengan cepat.
                        </p>
                    </div>
                    <a href="tel:0225893334" class="inline-flex items-center justify-center gap-3 bg-white text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 transform shrink-0">
                        <x-heroicon-s-phone class="w-5 h-5 text-secondary" />
                        (022) 589 3334
                    </a>
                </div>
            </div>

        </div>
    </section>
</x-layout.app>
