<x-layout.app>
    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_LAPORAN);
        $bgImage = $banner ? $banner->image_url : asset('images/reports-header.webp');
    @endphp
    <!-- Hero -->
    <section class="premium-gradient min-h-[350px] md:min-h-[400px] lg:min-h-[calc(72px+31.25vw)] flex flex-col justify-center pt-24 pb-12 px-6 md:px-12 relative overflow-hidden">
        <!-- Background Image with Overlay -->
        {{-- top-[72px]: the fixed site header (72px tall) floats over content instead of
             pushing it down, so the image would otherwise render invisibly underneath it.
             The section's min-height above already reserves that same 72px on top of the
             16:5 (1920x600) aspect height, so this shows the full image, uncropped. --}}
        <div class="absolute inset-x-0 bottom-0 top-[72px] z-0">
            @if($bgImage)
                <img src="{{ $bgImage }}" alt="Laporan Keuangan" class="absolute inset-0 w-full h-full object-cover object-center opacity-35" loading="lazy">
            @endif
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-white/5 blur-[120px] rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 blur-[100px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>

        <div class="max-w-[1200px] mx-auto relative z-10 w-full mt-6 md:mt-10">
            <div class="max-w-2xl">
                <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">Laporan Keuangan</h1>
                <p class="text-white/75 leading-relaxed max-w-xl">
                    Laporan keuangan resmi PT BPR Kerta Raharja Perseroda, diaudit dan dipublikasikan sesuai ketentuan OJK.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-20 bg-[#f7faf9]">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">

            @if ($reportsByYear->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 bg-white rounded-lg border border-gray-100">
                    <svg class="w-14 h-14 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <p class="text-center text-gray-500 font-medium">Belum ada laporan keuangan tersedia.</p>
                </div>
            @else
                <div
                    x-data="{
                        q: '',
                        year: 'all',
                        items: [],
                        init() {
                            this.items = Array.from(this.$refs.grid.children).map(el => ({
                                el,
                                year: el.dataset.year,
                                search: el.dataset.search,
                            }));
                        },
                        visible(el) {
                            const item = this.items.find(i => i.el === el);
                            if (!item) return true;
                            return (this.year === 'all' || item.year === this.year)
                                && (this.q.trim() === '' || item.search.includes(this.q.toLowerCase()));
                        },
                        get visibleCount() {
                            return this.items.filter(i =>
                                (this.year === 'all' || i.year === this.year)
                                && (this.q.trim() === '' || i.search.includes(this.q.toLowerCase()))
                            ).length;
                        }
                    }"
                    x-init="init()"
                >
                    <!-- Headline -->
                    <div class="mb-10 md:mb-12 max-w-[640px]">
                        <h2 class="font-sans text-3xl md:text-[40px] font-extrabold tracking-tight text-primary-900 leading-[1.1]">
                            Semua Laporan Keuangan
                        </h2>
                        <p class="mt-3 text-gray-600 text-sm md:text-base leading-relaxed">
                            Cari dan unduh laporan keuangan triwulanan kami berdasarkan tahun atau kata kunci.
                        </p>
                    </div>

                    <!-- Toolbar: search + year filter -->
                    <div class="flex flex-col md:flex-row md:items-center gap-4 mb-6">
                        <div class="relative flex-1 max-w-md">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <input
                                type="text"
                                x-model="q"
                                placeholder="Cari nama laporan atau periode..."
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-shadow"
                            >
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="year = 'all'"
                                :class="year === 'all' ? 'bg-primary text-white border-primary' : 'bg-white text-gray-600 border-gray-200 hover:border-primary-300 hover:bg-primary-50'"
                                class="px-4 py-2 rounded-md text-xs font-bold border transition-colors"
                            >
                                Semua Tahun
                            </button>
                            @foreach ($reportsByYear->keys() as $y)
                                <button
                                    type="button"
                                    @click="year = '{{ $y }}'"
                                    :class="year === '{{ $y }}' ? 'bg-primary text-white border-primary' : 'bg-white text-gray-600 border-gray-200 hover:border-primary-300 hover:bg-primary-50'"
                                    class="px-4 py-2 rounded-md text-xs font-bold border transition-colors"
                                >
                                    {{ $y }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="bg-white rounded-lg border border-gray-100 overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-700">
                                <thead>
                                    <tr class="bg-[#f1f5f4] border-b border-gray-200">
                                        <th scope="col" class="px-6 py-4 font-semibold text-gray-600 text-sm">Nama Laporan</th>
                                        <th scope="col" class="px-6 py-4 font-semibold text-gray-600 text-sm w-28">Tahun</th>
                                        <th scope="col" class="px-6 py-4 font-semibold text-gray-600 text-sm text-center w-32">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody x-ref="grid" class="divide-y divide-gray-100">
                                    @foreach ($reportsByYear as $year => $reports)
                                        @foreach ($reports as $index => $report)
                                            <tr
                                                data-year="{{ $year }}"
                                                data-search="{{ strtolower($report->title . ' ' . $report->period) }}"
                                                x-show="visible($el)"
                                                class="group hover:bg-gray-50 transition-colors"
                                            >
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3.5">
                                                        <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 text-gray-500 flex items-center justify-center shrink-0 group-hover:bg-white group-hover:border-primary-200 group-hover:text-primary transition-colors">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                        </div>
                                                        <div class="min-w-0">
                                                            <p class="font-semibold text-gray-900 group-hover:text-primary-700 transition-colors truncate">{{ $report->title }}</p>
                                                            @if ($report->period)
                                                                <p class="text-xs text-gray-500 mt-0.5">{{ $report->period }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center rounded-md bg-gray-100 border border-gray-200 text-gray-600 text-xs font-bold px-2.5 py-1">
                                                        {{ $year }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                                    @if ($url = $report->downloadUrl())
                                                        <a href="{{ $url }}" download="{{ $report->downloadName() }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 hover:border-primary-300 hover:bg-primary-50 hover:text-primary-700 rounded-xl font-bold text-xs shadow-sm hover:shadow transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                                            Unduh
                                                        </a>
                                                    @else
                                                        <span class="text-xs text-gray-500">Belum tersedia</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- No-results state -->
                        <div x-show="visibleCount === 0" x-cloak class="flex flex-col items-center justify-center py-20 bg-gray-50/50">
                            <div class="w-16 h-16 bg-white rounded-lg shadow-sm border border-gray-100 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <p class="text-gray-500 font-medium text-sm">Tidak ada laporan yang cocok dengan pencarian.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
