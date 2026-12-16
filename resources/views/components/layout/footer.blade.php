<footer class="bg-on-background relative pt-20 pb-10 border-t border-white/5 overflow-x-hidden">
    <!-- Dekorasi Cahaya Tipis -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary/10 blur-[100px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-80 h-80 bg-[#00a2ed]/5 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">

        <!-- Aplikasi Kami -->
        @php
            $ourApps = collect([
                ['label' => 'BDS Pay', 'url' => $company['bds_pay_playstore_url'] ?? null],
                ['label' => 'BPR KR Digital', 'url' => $company['bpr_kr_playstore_url'] ?? null],
            ])->filter(fn ($app) => filled($app['url']));
        @endphp
        <div class="mb-20 mt-20">
            <div class="relative">
                <!-- Main Banner Container with custom dark teal background -->
                <div class="bg-[#063a38] rounded-lg pr-6 pl-6 py-5 md:py-6 flex relative border border-white/20 overflow-visible min-h-[150px] shadow-2xl">

                    <!-- Decorative Elements -->
                    <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute inset-0 rounded-lg pointer-events-none opacity-[0.04]" style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 16px 16px; color: #fff;"></div>

                    <!-- Phone mockups (Left, sticking out at the TOP) -->
                    <!-- h-[110%] of the card keeps it always poking above the top by design. Only shown from lg up — below that there isn't room for both a full-size phone and readable text. -->
                    <div class="hidden lg:block absolute left-4 bottom-0 h-[110%] z-20 pointer-events-none">
                        <img src="{{ asset('images/mockup HP.png') }}"
                             class="h-full w-auto object-contain object-bottom drop-shadow-2xl"
                             alt="Tampilan aplikasi">
                    </div>

                    <!-- Right Content (Clean Text + Buttons) -->
                    <div class="w-full relative z-10 flex flex-col justify-center pl-0 lg:pl-[48%] xl:pl-[25%] space-y-4 md:space-y-6">
                        
                        <!-- Block 1: BPR KR Digital -->
                        <div class="flex flex-col xl:flex-row items-start xl:items-center justify-between gap-4">
                            <div class="flex-1 pr-0 xl:pr-4">
                                <h4 class="text-white text-base md:text-lg font-semibold mb-1.5">BPR KR Digital</h4>
                                <p class="text-white/90 text-[11px] md:text-xs leading-relaxed mb-0">
                                    {!! $company['bpr_kr_playstore_desc'] ?? 'Layanan perbankan dalam genggaman. Kelola rekening Anda dengan lebih praktis melalui satu aplikasi. Nikmati kemudahan <strong class="text-white font-semibold">Cek Saldo, Mutasi Rekening, dan Akses 24 Jam</strong> kapan saja.' !!}
                                </p>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ $company['bpr_kr_playstore_url'] ?? '#' }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 bg-transparent border border-white/50 hover:bg-white/10 rounded-lg px-3 py-2 transition-all">
                                    <svg class="h-5 w-auto text-white fill-current" viewBox="0 0 512 512">
                                        <path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1zM47 0C34 6.8 25.3 19.2 25.3 35.3v441.3c0 16.1 8.7 28.5 21.7 35.3l256.6-256L47 0zm425.2 225.6l-58.9-34.1-65.7 64.5 65.7 64.5 60.1-34.1c18-14.3 18-46.5-1.2-60.8zM104.6 499l280.8-161.2-60.1-60.1L104.6 499z"/>
                                    </svg>
                                    <div class="flex flex-col items-start text-white">
                                        <span class="text-[8px] uppercase font-bold tracking-widest leading-none mb-0.5">Download di</span>
                                        <span class="text-xs font-semibold leading-none tracking-wide">Google Play</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Separator line (subtle) -->
                        <div class="w-full h-px bg-white/10"></div>

                        <!-- Block 2: BDS Pay -->
                        <div class="flex flex-col xl:flex-row items-start xl:items-center justify-between gap-4">
                            <div class="flex-1 pr-0 xl:pr-4">
                                <h4 class="text-white text-base md:text-lg font-semibold mb-1.5">BDS Pay</h4>
                                <p class="text-white/90 text-[11px] md:text-xs leading-relaxed mb-0">
                                    {!! $company['bds_pay_playstore_desc'] ?? 'Solusi pembayaran praktis dalam satu aplikasi. <strong class="text-white font-semibold">Transfer member gratis, pembayaran dengan QRIS, serta pembelian pulsa & paket data.</strong> #CepatAmanDanPraktis' !!}
                                </p>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ $company['bds_pay_playstore_url'] ?? '#' }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 bg-transparent border border-white/50 hover:bg-white/10 rounded-lg px-3 py-2 transition-all">
                                    <svg class="h-5 w-auto text-white fill-current" viewBox="0 0 512 512">
                                        <path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1zM47 0C34 6.8 25.3 19.2 25.3 35.3v441.3c0 16.1 8.7 28.5 21.7 35.3l256.6-256L47 0zm425.2 225.6l-58.9-34.1-65.7 64.5 65.7 64.5 60.1-34.1c18-14.3 18-46.5-1.2-60.8zM104.6 499l280.8-161.2-60.1-60.1L104.6 499z"/>
                                    </svg>
                                    <div class="flex flex-col items-start text-white">
                                        <span class="text-[8px] uppercase font-bold tracking-widest leading-none mb-0.5">Download di</span>
                                        <span class="text-xs font-semibold leading-none tracking-wide">Google Play</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN FLEX CONTAINER (Menggunakan inline style agar kebal terhadap isu Tailwind yang tidak dicompile) -->
        <div style="display: flex; flex-wrap: wrap; gap: 3rem; margin-bottom: 3rem;">
            
            <!-- KOLOM 1: Profil, Kontak, dan Regulasi -->
            <div style="flex: 1 1 35%; min-width: 280px; display: flex; flex-direction: column; gap: 2rem;">
                
                <!-- Bagian Atas Kiri: Profil & Kontak -->
                <div class="space-y-6">
                    <!-- LOGO & TITLE -->
                    <div class="flex items-center gap-4 mb-2">
                        <div class="bg-white shadow-xl shadow-black/20 shrink-0 flex items-center justify-center transition-transform duration-300 hover:scale-105 rounded-lg" style="width: 64px; height: 64px; padding: 4px;">
                            <img src="{{ $company['logo'] }}" alt="Logo {{ $company['legal_name'] }}" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h2 class="font-sans font-black text-xl md:text-2xl text-white tracking-tight" style="padding-top: 10px;">{{ $company['legal_name'] }}</h2>
                        </div>
                    </div>

                    <!-- ALAMAT & KONTAK -->
                    <ul class="space-y-3 leading-relaxed text-white/70" style="font-size: 14px;">
                        @if (!empty($company['address']))
                        <li class="flex items-start gap-3">
                            <svg class="shrink-0 mt-0.5 text-[#00a2ed]" style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{!! nl2br(e($company['address'])) !!}</span>
                        </li>
                        @endif
                        @if (!empty($company['phone']))
                        <li class="flex items-center gap-3">
                            <svg class="shrink-0 text-[#00a2ed]" style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>{{ $company['phone'] }}</span>
                        </li>
                        @endif
                        @if (!empty($company['email']))
                        <li class="flex items-center gap-3">
                            <svg class="shrink-0 text-[#00a2ed]" style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:{{ $company['email'] }}" class="hover:text-[#00a2ed] transition-colors break-all">{{ $company['email'] }}</a>
                        </li>
                        @endif
                    </ul>

                    <!-- SOSIAL MEDIA -->
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if (!empty($company['social']['facebook']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#1877F2] transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['facebook'] }}" target="_blank" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                        </a>
                        @endif
                        @if (!empty($company['social']['twitter']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-black transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['twitter'] }}" target="_blank" aria-label="X (Twitter)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.873 11.633Z"/></svg>
                        </a>
                        @endif
                        @if (!empty($company['social']['instagram']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#E4405F] transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['instagram'] }}" target="_blank" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.036 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546-.453-.92.598-.28.11-.704.24-1.487.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>
                        </a>
                        @endif
                        @if (!empty($company['social']['whatsapp']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#25D366] transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['whatsapp'] }}" target="_blank" aria-label="WhatsApp">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                        </a>
                        @endif
                        @if (!empty($company['social']['youtube']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#FF0000] transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['youtube'] }}" target="_blank" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.052-.072 1.99-.015.212-.086 1.092-.227 1.503a2.015 2.015 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z"/></svg>
                        </a>
                        @endif
                        @if (!empty($company['social']['tiktok']))
                        <a class="bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#000000] transition-all hover:text-white shrink-0 rounded-full shadow-lg text-white/70" style="width: 44px; height: 44px;" href="{{ $company['social']['tiktok'] }}" target="_blank" aria-label="TikTok">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

            </div>

            <!-- KOLOM 2: Layanan Kami -->
            <div style="flex: 1 1 20%; min-width: 200px; display: flex; flex-direction: column; gap: 1rem; padding-top: 0.5rem;">
                <h4 class="font-sans font-black text-lg text-white mb-2 flex items-center gap-3 tracking-tight" style="padding-top: 10px;">
                    <span class="tracking-wide">Layanan Kami</span>
                </h4>
                <ul class="space-y-3 font-medium" style="font-size: 14.5px;">
                    @foreach ($footerLinks ?? [] as $link)
                        <li>
                            <a href="{{ $link->url }}" class="hover:text-white flex items-center gap-3 transition-all group text-white/70">
                                <span class="text-white/70 group-hover:text-white transition-colors">›</span> {{ $link->label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- KOLOM 3: Map -->
            <div style="flex: 1 1 30%; min-width: 280px; display: flex; flex-direction: column; gap: 1rem; padding-top: 0.5rem;">
                <div style="height: 250px; margin-top: 10px;" class="w-full rounded-lg overflow-hidden border border-white/10 shadow-2xl relative bg-white/5 flex items-center justify-center">
                    <iframe src="{!! $company['footer_map_iframe'] !!}" width="100%" height="100%" class="absolute inset-0 border-0" allowfullscreen="" loading="lazy"></iframe>
                    <span class="text-white/30 text-xs absolute z-[-1]">Memuat Peta...</span>
                </div>
            </div>
        </div>

        <!-- ==========================================
             BARIS REGULASI (Tengah/Bawah)
             ========================================== -->
        <div class="bg-white/5 rounded-lg p-6 border border-white/10 shadow-inner w-full" style="margin-bottom: 3rem;">
            <div style="display: flex; flex-wrap: wrap; gap: 2rem; align-items: center; justify-content: space-between;">
                <p class="leading-relaxed text-justify text-white/70" style="font-size: 13.5px; flex: 1 1 60%; min-width: 280px; margin: 0;">
                    {!! $company['footer_regulatory_text'] !!}
                </p>
                <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
                    @foreach ($regulatoryBadges ?? [] as $badge)
                        <div class="shrink-0 flex items-center justify-center" style="height: 56px;">
                            @if (!empty($badge->link_url))
                                <a href="{{ $badge->link_url }}" target="_blank">
                                    <img src="{{ $badge->image_url }}" alt="{{ $badge->name }}" class="bg-white rounded-lg p-1" style="height: 56px; width: auto; object-fit: contain;">
                                </a>
                            @else
                                <img src="{{ $badge->image_url }}" alt="{{ $badge->name }}" class="bg-white rounded-lg p-1" style="height: 56px; width: auto; object-fit: contain;">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==========================================
             BARIS BAWAH: HAK CIPTA
             ========================================== -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 pt-8 border-t border-white/10 font-medium text-white/40" style="font-size: 13.5px;">
            <p>&copy; {{ date('Y') }} {{ $company['footer_copyright_text'] }}</p>
            <p>Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </div>
</footer>
