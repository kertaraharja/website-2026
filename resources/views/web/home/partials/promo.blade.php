@if ($promotions->isNotEmpty())
<!-- Offers Section -->
<section class="bg-white px-6 py-24 md:px-12 md:py-28 relative overflow-hidden" id="promo">

    <div class="max-w-[1200px] mx-auto relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between mb-14">
            <div>
                <span class="inline-block font-script text-4xl md:text-5xl text-primary-600 mb-1">Promo</span>
                <h2 class="text-[36px] md:text-[44px] font-sans font-black text-primary-900 m-0 max-w-xl leading-[1.05] tracking-tight">Penawaran &amp; <span class="text-primary-600">Hadiah Terbaru</span></h2>
                <p class="text-gray-600 font-sans text-sm md:text-base mt-3 max-w-xl">
                    Nikmati kemudahan, keuntungan menarik, dan promo eksklusif khusus nasabah Bank Kerta Raharja.
                </p>
            </div>
            <a href="{{ route('promotions.index') }}"
               class="inline-flex items-center justify-center whitespace-nowrap bg-white border border-outline text-primary-700 hover:border-primary/30 px-6 py-2.5 rounded font-bold text-sm transition-colors shrink-0">
                Lihat semua promo
            </a>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($promotions as $index => $promo)
            @php $shareUrl = route('promotions.show', $promo->slug); @endphp
            <div class="group relative flex flex-col sm:flex-row bg-white rounded-lg overflow-hidden border border-outline-variant transition-all duration-500 hover:shadow-[0_20px_40px_rgba(0,61,61,0.14)] hover:-translate-y-1">

                <a href="{{ $shareUrl }}" class="absolute inset-0 z-0 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600" aria-label="{{ $promo->title }}"></a>

                <!-- Left: Image -->
                <div class="w-full sm:w-[40%] h-[220px] sm:h-auto relative overflow-hidden bg-gray-100 shrink-0">
                    <x-smart-image :path="$promo->thumbnail_path ?: $promo->image_path" :src="$promo->thumbnail_url" alt="{{ $promo->title }}"
                        img-class="object-[center_25%] transition-transform duration-700 ease-out-expo group-hover:scale-105" />
                </div>

                <!-- Right: Content -->
                <div class="flex flex-1 flex-col p-6 sm:p-8 justify-center">
                    @if ($promo->start_date || $promo->end_date)
                        <div class="flex items-center gap-1.5 text-gray-900 text-[13px] font-bold mb-2.5">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"></path>
                            </svg>
                            <span>{{ optional($promo->start_date)->translatedFormat('d M Y') ?? 'Sekarang' }} &ndash; {{ optional($promo->end_date)->translatedFormat('d M Y') ?? 'Selesai' }}</span>
                        </div>
                    @endif

                    <h3 class="text-[20px] font-sans font-bold text-gray-900 m-0 line-clamp-2 leading-snug">{{ $promo->title }}</h3>
                    @if ($promo->description)
                        <p class="text-sm text-gray-600 mt-2 line-clamp-2 leading-relaxed">{{ \App\Support\FormatHelper::excerpt($promo->description, 100) }}</p>
                    @endif

                    <!-- Share -->
                    <div class="relative z-10 flex items-center gap-2 mt-4">
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($promo->title) }}"
                           target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke X"
                           class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-black hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"></path></svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                           target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke Facebook"
                           class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#1877F2] hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"></path></svg>
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($promo->title) }}%20{{ urlencode($shareUrl) }}"
                           target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp"
                           class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                        </a>
                        <div x-data="{ copied: false }" class="relative">
                            <button type="button"
                                    @click.stop.prevent="navigator.clipboard.writeText(@js($shareUrl)); copied = true; setTimeout(() => copied = false, 2000)"
                                    aria-label="Salin link untuk dibagikan di Instagram"
                                    class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#E4405F] hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.036 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.487.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>
                            </button>
                            <div x-show="copied" x-cloak x-transition
                                 class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[220px] text-center bg-gray-900 text-white text-xs rounded-lg px-3 py-2 shadow-lg z-20">
                                Link disalin — tempel manual di Story/DM
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex items-center text-[13px] text-gray-500 font-bold gap-1 group-hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Selengkapnya
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
