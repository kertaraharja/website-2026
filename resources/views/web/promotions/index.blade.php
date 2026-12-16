<x-layout.app>
    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_PROMO);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('images/promo-header.webp');
    @endphp
    <x-page-header 
        :title="$banner?->title ?: 'Promo & Penawaran'" 
        :subtitle="$banner?->subtitle ?: 'Nikmati berbagai promo menarik dari kami.'" 
        :bg-image="$bgImage" 
    />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                x-data="promotionsFilter()"
                x-init="init()"
                data-promotions-index-url="{{ route('promotions.index') }}"
                x-on:click="handleClick($event)"
                x-on:submit="handleSubmit($event)"
            >
                <div
                    x-ref="content"
                    id="promotions-filter-content"
                    class="transition-opacity duration-200 ease-out"
                    :class="loading ? 'opacity-40' : 'opacity-100'"
                >
                    @include('web.promotions._filter-content', compact('promotions', 'search'))
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function promotionsFilter() {
                return {
                    loading: false,
                    baseUrl: '',

                    init() {
                        this.baseUrl = this.$root.dataset.promotionsIndexUrl;
                        window.addEventListener('popstate', () => this.load(location.href, false));
                    },

                    // Only intercept links/forms that stay on the /promo index
                    // (pagination) — promo cards link to /promo/{slug}, a
                    // different path, so those still navigate normally.
                    handleClick(event) {
                        const link = event.target.closest('a');
                        if (!link) return;

                        let url;
                        try {
                            url = new URL(link.href, window.location.origin);
                        } catch (e) {
                            return;
                        }

                        const basePath = new URL(this.baseUrl, window.location.origin).pathname;
                        if (url.pathname !== basePath) return;

                        event.preventDefault();
                        this.load(link.href);
                    },

                    handleSubmit(event) {
                        const form = event.target.closest('[data-promotions-filter-form]');
                        if (!form) return;

                        event.preventDefault();
                        const params = new URLSearchParams(new FormData(form)).toString();
                        this.load(form.action + (params ? '?' + params : ''));
                    },

                    load(url, pushState = true) {
                        if (this.loading) return;
                        this.loading = true;

                        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                            .then((response) => response.text())
                            .then((html) => {
                                const fresh = new DOMParser()
                                    .parseFromString(html, 'text/html')
                                    .getElementById('promotions-filter-content');

                                if (!fresh) {
                                    window.location.href = url;
                                    return;
                                }

                                setTimeout(() => {
                                    this.$refs.content.innerHTML = fresh.innerHTML;
                                    this.loading = false;

                                    if (pushState) {
                                        history.pushState({}, '', url);
                                    }

                                    this.$refs.content.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                }, 150);
                            })
                            .catch(() => {
                                window.location.href = url;
                            });
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
