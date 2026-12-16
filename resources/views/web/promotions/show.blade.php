@section('title', $promotion->seo_title)
@section('meta_description', $promotion->seo_description)
@section('meta_image', $promotion->image_url)

<x-layout.app>
    @php
        $breadcrumb = [
            ['label' => 'Promo', 'url' => route('promotions.index')],
            $promotion->title,
        ];
    @endphp

    <x-page-header :title="$promotion->title" :breadcrumb="$breadcrumb" />

    <section class="py-14 bg-background-alt">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('promotions.index') }}" class="inline-block text-sm font-semibold text-secondary hover:text-primary transition-colors mb-8 border-b border-secondary/60 hover:border-primary pb-0.5">
                Kembali ke Promo
            </a>

            @php
                $images = [];
                if (!empty($promotion->additional_images) && is_array($promotion->additional_images)) {
                    foreach ($promotion->additional_images as $additionalImage) {
                        $images[] = ['path' => $additionalImage, 'url' => \App\Support\ImageUrlResolver::resolve($additionalImage)];
                    }
                } elseif ($promotion->image_path) {
                    $images[] = ['path' => $promotion->image_path, 'url' => $promotion->image_url];
                }
                $shareUrl = urlencode(url()->current());
                $shareText = urlencode($promotion->title);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-[1.1fr_0.9fr] gap-6 items-start mb-6">
                <!-- Foto -->
                <div id="detail-photo-box" class="relative rounded-lg overflow-hidden border border-outline-variant shadow-[0_20px_50px_rgba(0,0,0,0.06)] aspect-[4/3] bg-gray-100">
                    <span class="absolute top-4 left-4 z-10 bg-primary text-white text-xs font-bold px-3.5 py-1.5 rounded">Promo</span>
                    @if(count($images) > 1)
                        <div class="swiper promo-swiper rounded-lg overflow-hidden relative h-full">
                            <div class="swiper-wrapper">
                                @foreach($images as $img)
                                    <div class="swiper-slide relative h-full overflow-hidden">
                                        <x-smart-image :path="$img['path']" :src="$img['url']" alt="{{ $promotion->title }}" ratio="4/3" img-class="object-top" />
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev !text-white !bg-black/30 !p-6 !rounded-full"></div>
                            <div class="swiper-button-next !text-white !bg-black/30 !p-6 !rounded-full"></div>
                            <div class="swiper-pagination"></div>
                        </div>

                        @push('styles')
                            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
                            <style>.promo-swiper { --swiper-theme-color: #fff; }</style>
                        @endpush

                        @push('scripts')
                            <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    new Swiper(".promo-swiper", {
                                        loop: true,
                                        autoplay: { delay: 3000, disableOnInteraction: false },
                                        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
                                        pagination: { el: ".swiper-pagination", clickable: true },
                                    });
                                });
                            </script>
                        @endpush
                    @else
                        <x-smart-image :path="$promotion->image_path" :src="$promotion->image_url" alt="{{ $promotion->title }}" ratio="4/3" img-class="object-top" />
                    @endif
                </div>

                <!-- Informasi & CTA -->
                <div id="detail-info-column" class="flex flex-col gap-6">
                    <div class="bg-white border border-outline-variant rounded-lg p-7">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Informasi Promo</h2>
                        <dl class="flex flex-col gap-3 m-0">
                            <div class="flex justify-between text-sm pb-3 border-b border-gray-100">
                                <dt class="text-gray-500">Kategori</dt>
                                <dd class="m-0 font-semibold text-gray-900">Promo</dd>
                            </div>
                            @if ($promotion->start_date || $promotion->end_date)
                                <div class="flex justify-between text-sm pb-3 border-b border-gray-100 gap-4">
                                    <dt class="text-gray-500 shrink-0">Periode</dt>
                                    <dd class="m-0 font-semibold text-gray-900 text-right">{{ optional($promotion->start_date)->translatedFormat('d M Y') }} s/d {{ optional($promotion->end_date)->translatedFormat('d M Y') }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between text-sm pb-3 border-b border-gray-100">
                                <dt class="text-gray-500">Tanggal</dt>
                                <dd class="m-0 font-semibold text-gray-900">{{ $promotion->created_at->translatedFormat('d F, Y') }}</dd>
                            </div>
                            <div class="text-[13px] break-all">
                                <dt class="text-gray-500 mb-1">Informasi URL</dt>
                                <dd class="m-0"><a href="{{ url()->current() }}" class="text-secondary hover:text-primary transition-colors">{{ request()->path() }}</a></dd>
                            </div>
                        </dl>
                        @if (!empty($promotion->button_1_label))
                            <a href="{{ $promotion->button_1_url ?? '#' }}" class="block text-center mt-6 bg-primary text-white py-3.5 rounded font-bold text-sm hover:bg-on-secondary-container transition-colors">
                                {{ $promotion->button_1_label }}
                            </a>
                        @endif
                        @if (!empty($promotion->button_2_label))
                            <a href="{{ $promotion->button_2_url ?? '#' }}" class="block text-center mt-3 border border-outline text-gray-700 py-3.5 rounded font-bold text-sm hover:border-primary hover:text-primary transition-colors">
                                {{ $promotion->button_2_label }}
                            </a>
                        @endif
                    </div>

                    <div class="bg-white border border-outline-variant rounded-lg px-7 py-5 mt-auto">
                        <p class="text-[13px] font-bold text-gray-900 mb-3">Bagikan</p>
                        <div class="flex items-center gap-2.5">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke Facebook"
                               class="w-9 h-9 rounded bg-surface-variant text-gray-600 hover:bg-[#1877F2] hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke X"
                               class="w-9 h-9 rounded bg-surface-variant text-gray-600 hover:bg-black hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.873 11.633Z"/></svg>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke WhatsApp"
                               class="w-9 h-9 rounded bg-surface-variant text-gray-600 hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                            </a>
                            <div x-data="{ copied: false }" class="relative">
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js(url()->current())); copied = true; setTimeout(() => copied = false, 2000)"
                                        aria-label="Salin link untuk dibagikan di Instagram"
                                        class="w-9 h-9 rounded bg-surface-variant text-gray-600 hover:bg-[#E4405F] hover:text-white flex items-center justify-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.036 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.487.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>
                                </button>
                                <div x-show="copied" x-cloak x-transition
                                     class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[220px] text-center bg-gray-900 text-white text-xs rounded-lg px-3 py-2 shadow-lg z-10">
                                    Link disalin — Instagram tidak bisa share otomatis, tempel manual di Story/DM
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi lebih lengkap -->
            <div class="flex flex-col gap-6">
                @if ($promotion->description)
                    <div class="bg-white border border-outline-variant rounded-lg p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Deskripsi</h2>
                        <div class="prose max-w-none text-gray-500 leading-relaxed prose-sm sm:prose-base prose-p:text-gray-500">{!! $promotion->description !!}</div>
                    </div>
                @endif
                @if (!empty($promotion->features))
                    <div class="bg-white border border-outline-variant rounded-lg p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Keunggulan</h2>
                        <ul class="m-0 pl-5 flex flex-col gap-2">
                            @foreach ($promotion->features as $item)
                                @if (!empty($item['feature']))
                                    <li class="text-[15px] text-gray-500 leading-relaxed">{{ $item['feature'] }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var photo = document.getElementById('detail-photo-box');
                var info = document.getElementById('detail-info-column');
                if (!photo || !info) return;

                function syncHeight() {
                    // Reset first so we measure each side's natural height, not a stale forced one.
                    photo.style.height = '';
                    info.style.minHeight = '';

                    // Below md, the grid stacks to 1 column — let both flow naturally.
                    if (window.innerWidth < 768) return;

                    // Whichever side is naturally taller (photo's aspect-ratio box, or the
                    // info+bagikan cards) wins — the other side is grown to match, so the
                    // bottom edges align without ever shrinking/squishing content. Capped so
                    // a big mismatch (e.g. a very tall photo box) doesn't force a giant gap.
                    var maxStretch = 140;
                    var shorter = Math.min(photo.offsetHeight, info.offsetHeight);
                    var taller = Math.max(photo.offsetHeight, info.offsetHeight);
                    var target = Math.min(taller, shorter + maxStretch);
                    photo.style.height = target + 'px';
                    info.style.minHeight = target + 'px';
                }

                syncHeight();
                window.addEventListener('resize', syncHeight);
            });
        </script>
    @endpush
</x-layout.app>
