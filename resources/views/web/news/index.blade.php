<x-layout.app>
    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_BERITA);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('images/news-header.webp');
    @endphp
    <x-page-header title="Berita & Informasi" subtitle="Kabar terbaru seputar layanan dan kegiatan kami." :bg-image="$bgImage" />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                x-data="newsFilter()"
                x-init="init()"
                data-news-index-url="{{ route('news.index') }}"
                x-on:click="handleClick($event)"
                x-on:submit="handleSubmit($event)"
            >
                <div
                    x-ref="content"
                    id="news-filter-content"
                    class="transition-opacity duration-200 ease-out"
                    :class="loading ? 'opacity-40' : 'opacity-100'"
                >
                    @include('web.news._filter-content', compact('categories', 'activeCategory', 'search', 'news', 'year', 'years'))
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function newsFilter() {
                return {
                    loading: false,
                    baseUrl: '',

                    init() {
                        this.baseUrl = this.$root.dataset.newsIndexUrl;
                        window.addEventListener('popstate', () => this.load(location.href, false));
                    },

                    // Only intercept links that stay on the /berita index (category
                    // tabs, pagination) — article cards link to /berita/{slug}, a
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
                        const form = event.target.closest('[data-news-filter-form]');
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
                                    .getElementById('news-filter-content');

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
