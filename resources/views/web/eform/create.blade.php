<x-layout.app>

    @php
        // Disamakan dengan page Simpanan (banner header_simpanan) — buka
        // rekening = alur pembukaan produk simpanan, jadi background-nya
        // sengaja dibuat konsisten & ikut ke-update otomatis kalau admin
        // ganti banner Simpanan.
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_SIMPANAN);
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('media/pasar-soreang.webp');
    @endphp

    <!-- Hero -->
    <section class="premium-gradient min-h-[350px] md:min-h-[400px] lg:min-h-[calc(72px+31.25vw)] pt-32 md:pt-40 pb-20 md:pb-28 px-6 md:px-12 relative overflow-hidden">
        {{-- top-[72px]: the fixed site header (72px tall) floats over content instead of
             pushing it down, so the image would otherwise render invisibly underneath it.
             The section's min-height above already reserves that same 72px on top of the
             16:5 (1920x600) aspect height, so this shows the full image, uncropped. --}}
        <div class="absolute inset-x-0 bottom-0 top-[72px] z-0">
            <img src="{{ $bgImage }}" alt="Pembukaan Rekening" class="w-full h-full object-cover opacity-35" loading="lazy">
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">eForm Pembukaan Rekening</h1>
            <p class="text-white/75 leading-relaxed max-w-xl">
                Proses cepat, mudah, dan terjamin aman oleh PT BPR Kerta Raharja Perseroda.
            </p>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-b from-gray-50 via-white to-white min-h-screen relative overflow-hidden">
        <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-primary/[0.04] blur-[110px] rounded-full translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.05] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            @if ($errors->any())
                <x-result-modal type="error" title="Mohon Periksa Kembali Inputan Anda" :errors="$errors->all()" />
            @endif

            @if ($products->isEmpty())
                <div class="bg-white rounded-lg p-12 text-center shadow-sm border border-gray-200">
                    <p class="text-gray-500">Belum ada produk yang tersedia untuk diajukan saat ini.</p>
                </div>
            @else
                <!-- Form Card -->
                <div class="bg-white rounded-lg shadow-[0_20px_60px_rgba(0,61,61,0.08)] border border-gray-100 overflow-hidden relative -mt-8">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary"></div>

                    <!-- Progress Tabs -->
                    <div class="flex border-b border-gray-100 bg-gray-50/50">
                        <button type="button" onclick="goToStep(1)" id="tab-1" class="step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-primary border-b-2 border-primary bg-white">
                            <span class="step-tab-number w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span class="font-bold">Data Pribadi</span>
                        </button>
                        <button type="button" onclick="attemptGoToStep(2)" id="tab-2" class="step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-gray-400 hover:text-gray-600">
                            <span class="step-tab-number w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <span class="font-bold">Informasi Kontak</span>
                        </button>
                        <button type="button" onclick="attemptGoToStep(3)" id="tab-3" class="step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-gray-400 hover:text-gray-600">
                            <span class="step-tab-number w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <span class="font-bold">Data Pekerjaan</span>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('eform.store') }}" enctype="multipart/form-data" id="eform" class="p-8 md:p-10">
                        @csrf

                        <!-- STEP 1: DATA PRIBADI -->
                        <div id="step-1-content" class="step-content space-y-6 step-visible">

                            <!-- Produk diajukan lewat halaman produk / CTA, jadi cukup dikirim tersembunyi di sini -->
                            <input type="hidden" name="type" value="{{ old('type', $selectedProduct?->type->value ?? 'saving') }}">
                            <input type="hidden" name="product_id" value="{{ old('product_id', $selectedProduct?->id) }}">

                            <p class="text-gray-500 text-sm mb-2">Informasi ini akan memberi tahu kami lebih banyak tentang Anda.</p>

                            <div class="flex items-center gap-2.5">
                                <x-heroicon-o-identification class="w-5 h-5 text-primary" />
                                <h3 class="font-bold text-gray-900">Foto &amp; Identitas</h3>
                            </div>
                            <div class="flex flex-col md:flex-row gap-6 items-start">
                                <div id="selfie_picker" class="flex flex-col items-center gap-2 shrink-0 mx-auto md:mx-0">
                                    <label for="selfie_file" class="cursor-pointer group">
                                        <div class="w-28 h-28 rounded-full bg-gray-100 border-2 border-dashed border-gray-300 group-hover:border-primary flex items-center justify-center overflow-hidden transition-colors">
                                            <img id="photo_preview" alt="Preview foto" class="w-full h-full object-cover hidden">
                                            <x-heroicon-o-camera id="photo_placeholder_icon" class="w-8 h-8 text-gray-400" />
                                        </div>
                                    </label>
                                    <input type="file" id="selfie_file" name="selfie_file" accept="image/jpeg,image/png" required data-highlight="selfie_picker" class="hidden" onchange="previewPhoto(this)">
                                    <span class="text-xs font-bold text-gray-500 text-center">Foto <span class="text-red-500">(wajib diisi)</span></span>
                                    <span class="text-[11px] text-gray-400 text-center">JPG/PNG, maks 5MB</span>
                                    <span id="selfie_file_error" class="text-[11px] text-red-500 text-center"></span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 flex-1 w-full">
                                    <x-eform-select name="kewarganegaraan" label="Kewarganegaraan"
                                        :options="collect(\App\Enums\Kewarganegaraan::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                                    <x-eform-select name="jenis_identitas" label="Jenis Identitas"
                                        :options="collect(\App\Enums\JenisIdentitas::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                                    <div class="sm:col-span-2"
                                         x-data="{
                                            open: false,
                                            search: '',
                                            selectedId: '{{ old('branch_id') }}',
                                            selectedName: '{{ old('branch_id') ? addslashes(optional($branches->firstWhere('id', (int) old('branch_id')))->name) : '' }}',
                                            branches: {{ $branches->map(fn ($b) => ['id' => (string) $b->id, 'name' => $b->name])->values()->toJson() }},
                                            get filtered() {
                                                return this.branches.filter(b => b.name.toLowerCase().includes(this.search.toLowerCase()));
                                            },
                                            select(b) {
                                                this.selectedId = b.id;
                                                this.selectedName = b.name;
                                                this.open = false;
                                                this.search = '';
                                            }
                                         }">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kantor Cabang Terdekat <span class="text-red-500">*</span></label>
                                        <div id="branch_picker" class="relative">
                                            <input type="hidden" name="branch_id" :value="selectedId" required data-highlight="branch_picker">
                                            <button type="button" @click="open = !open"
                                                    class="w-full flex items-center justify-between rounded-xl border border-gray-300 bg-gray-50 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                                <span x-text="selectedName || '-- pilih kantor terdekat --'" :class="selectedName ? 'text-gray-900' : 'text-gray-400'"></span>
                                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>
                                            <div x-show="open" x-cloak @click.outside="open = false"
                                                 x-transition
                                                 class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                                <div class="p-2 border-b border-gray-100">
                                                    <input type="text" x-model="search" placeholder="Cari kantor cabang..." autofocus
                                                           class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                                </div>
                                                <ul class="max-h-56 overflow-y-auto">
                                                    <template x-for="b in filtered" :key="b.id">
                                                        <li @click="select(b)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="b.name"></li>
                                                    </template>
                                                    <li x-show="filtered.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-6 mt-2 flex items-center gap-2.5">
                                <x-heroicon-o-user class="w-5 h-5 text-secondary" />
                                <h3 class="font-bold text-gray-900">Data Diri</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">No Identitas <span class="text-red-500">*</span></label>
                                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <div>
                                    @php
                                        $eformMinAge = $selectedProduct?->allows_minor ? 6 : 17;
                                    @endphp
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                           max="{{ now()->subYears($eformMinAge)->toDateString() }}"
                                           onchange="handleBirthDateChange(this)"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Nasabah <span class="text-red-500">*</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                           pattern="[^0-9]*" title="Nama tidak boleh mengandung angka"
                                           oninput="this.value = this.value.replace(/[0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Lahir <span class="text-red-500">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                                           pattern="[^0-9]*" title="Tempat lahir tidak boleh mengandung angka"
                                           oninput="this.value = this.value.replace(/[0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ibu Kandung <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung') }}" required
                                           pattern="[^0-9]*" title="Nama tidak boleh mengandung angka"
                                           oninput="this.value = this.value.replace(/[0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <x-eform-select name="jenis_kelamin" label="Jenis Kelamin"
                                    :options="collect(\App\Enums\JenisKelamin::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                                <x-eform-select name="pendidikan_terakhir" label="Pendidikan Terakhir"
                                    :options="collect(\App\Enums\PendidikanTerakhir::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />

                                <x-eform-select name="agama" label="Agama"
                                    :options="collect(\App\Enums\Agama::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                                <x-eform-select name="status_perkawinan" label="Status Perkawinan"
                                    :options="collect(\App\Enums\StatusPerkawinan::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto KTP Asli <span class="text-red-500">*</span></label>
                                    <label for="ktp_file" id="ktp_picker" class="flex items-center gap-4 cursor-pointer group border border-dashed border-gray-300 group-hover:border-primary rounded-xl bg-gray-50 hover:bg-gray-100/60 px-4 py-3.5 transition-colors">
                                        <div class="w-10 h-10 rounded-lg bg-white border border-gray-200 flex items-center justify-center shrink-0">
                                            <x-heroicon-o-document-text id="ktp_file_placeholder_icon" class="w-5 h-5 text-gray-400" />
                                            <x-heroicon-o-check-circle id="ktp_file_check_icon" class="w-5 h-5 text-green-500 hidden" />
                                        </div>
                                        <div class="min-w-0">
                                            <span id="ktp_file_name" class="block text-sm font-semibold text-gray-700 truncate">Klik untuk unggah foto KTP</span>
                                            <span class="block text-[11px] text-gray-400">Format JPG atau PNG, ukuran maksimal 5MB.</span>
                                        </div>
                                    </label>
                                    <input type="file" id="ktp_file" name="ktp_file" accept="image/jpeg,image/png" required data-highlight="ktp_picker" class="hidden" onchange="validateKtpFile(this)">
                                    <span id="ktp_file_error" class="text-[11px] text-red-500"></span>
                                </div>
                            </div>

                            <div class="pt-6 flex justify-end">
                                <button type="button" onclick="attemptGoToStep(2)" class="px-8 py-3 bg-primary hover:bg-primary-700 text-white font-bold rounded-xl transition-colors">
                                    Selanjutnya
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2: INFORMASI KONTAK -->
                        <div id="step-2-content" class="step-content hidden step-hidden space-y-6">

                            <div class="flex items-center gap-2.5">
                                <x-heroicon-o-map-pin class="w-5 h-5 text-primary" />
                                <h3 class="font-bold text-gray-900">Alamat Domisili</h3>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Sesuai Identitas <span class="text-red-500">*</span></label>
                                <textarea name="address" rows="3" required class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">{{ old('address') }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6" x-data="regionPicker(@js(old('provinsi', '')), @js(old('kota', '')), @js(old('kecamatan', '')), @js(old('kelurahan', '')))">
                                    <input type="hidden" name="provinsi" :value="provinceName" required data-highlight="provinsi_picker">
                                    <input type="hidden" name="kota" :value="regencyName" required data-highlight="kota_picker">
                                    <input type="hidden" name="kecamatan" :value="districtName" required data-highlight="kecamatan_picker">
                                    <input type="hidden" name="kelurahan" :value="villageName" required data-highlight="kelurahan_picker">

                                    <p x-show="regionError" x-cloak x-text="regionError" class="md:col-span-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2"></p>

                                    <div id="provinsi_picker" class="relative">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Provinsi <span class="text-red-500">*</span></label>
                                        <button type="button" @click="openProvince = !openProvince" @click.outside="openProvince = false"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 bg-gray-50 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="provinceName || '-- pilih provinsi --'" :class="provinceName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openProvince }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openProvince" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchProvince" placeholder="Cari provinsi..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="p in filteredProvinces" :key="p.id">
                                                    <li @click="selectProvince(p)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="p.name"></li>
                                                </template>
                                                <li x-show="filteredProvinces.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kota_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kota/Kabupaten <span class="text-red-500">*</span></span>
                                            <span x-show="loadingRegency" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="provinceId && (openRegency = !openRegency)" @click.outside="openRegency = false"
                                                :class="provinceId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="regencyName || '-- pilih kota/kabupaten --'" :class="regencyName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openRegency }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openRegency" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchRegency" placeholder="Cari kota/kabupaten..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="r in filteredRegencies" :key="r.id">
                                                    <li @click="selectRegency(r)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="r.name"></li>
                                                </template>
                                                <li x-show="filteredRegencies.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kecamatan_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kecamatan <span class="text-red-500">*</span></span>
                                            <span x-show="loadingDistrict" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="regencyId && (openDistrict = !openDistrict)" @click.outside="openDistrict = false"
                                                :class="regencyId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="districtName || '-- pilih kecamatan --'" :class="districtName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openDistrict }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openDistrict" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchDistrict" placeholder="Cari kecamatan..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="d in filteredDistricts" :key="d.id">
                                                    <li @click="selectDistrict(d)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="d.name"></li>
                                                </template>
                                                <li x-show="filteredDistricts.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kelurahan_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kelurahan/Desa <span class="text-red-500">*</span></span>
                                            <span x-show="loadingVillage" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="districtId && (openVillage = !openVillage)" @click.outside="openVillage = false"
                                                :class="districtId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="villageName || '-- pilih kelurahan --'" :class="villageName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openVillage }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openVillage" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchVillage" placeholder="Cari kelurahan..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="v in filteredVillages" :key="v.id">
                                                    <li @click="selectVillage(v)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="v.name"></li>
                                                </template>
                                                <li x-show="filteredVillages.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Pos <span class="text-red-500">*</span></label>
                                    <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" required
                                           inputmode="numeric" maxlength="10" pattern="[0-9]*" title="Kode pos hanya boleh berisi angka"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <x-eform-select name="status_tempat_tinggal" label="Status Tempat Tinggal"
                                    :options="collect(\App\Enums\StatusTempatTinggal::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                            </div>

                            <div class="border-t border-gray-100 pt-6 mt-2 flex items-center gap-2.5">
                                <x-heroicon-o-device-phone-mobile class="w-5 h-5 text-secondary" />
                                <h3 class="font-bold text-gray-900">Kontak</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Telpon Seluler <span class="text-red-500">*</span></label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required
                                           inputmode="numeric" maxlength="20" pattern="[0-9]*" title="Nomor telepon hanya boleh berisi angka"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                            </div>

                            <div class="pt-6 flex justify-between">
                                <button type="button" onclick="goToStep(1)" class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-colors">
                                    Kembali
                                </button>
                                <button type="button" onclick="attemptGoToStep(3)" class="px-8 py-3 bg-primary hover:bg-primary-700 text-white font-bold rounded-xl transition-colors">
                                    Selanjutnya
                                </button>
                            </div>
                        </div>

                        <!-- STEP 3: DATA PEKERJAAN & SUBMIT -->
                        <div id="step-3-content" class="step-content hidden step-hidden space-y-6">

                            <p id="minor_employment_notice" class="hidden text-xs text-gray-500 italic bg-gray-50 border border-gray-200 rounded-xl px-4 py-3">
                                Data pekerjaan &amp; perusahaan di bawah ini dinonaktifkan otomatis karena pemohon belum memasuki usia kerja (di bawah 17 tahun).
                            </p>

                            <div id="employment-fields" class="space-y-6 transition-opacity duration-200">

                            <div class="flex items-center gap-2.5">
                                <x-heroicon-o-briefcase class="w-5 h-5 text-primary" />
                                <h3 class="font-bold text-gray-900">Informasi Pekerjaan</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <x-eform-select name="occupation" label="Pekerjaan Sekarang" placeholder="-- Pilih Pekerjaan --" dispatches="occupation-changed"
                                        :options="collect(\App\Enums\PekerjaanSekarang::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />
                                    <p id="pelajar_job_notice" class="hidden mt-2 text-xs text-gray-500 italic">
                                        Data pekerjaan &amp; perusahaan di bawah ini boleh dikosongkan untuk Mahasiswa/Pelajar (mis. pembukaan Simpanan Pelajar).
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bidang Pekerjaan <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="text" name="bidang_pekerjaan" value="{{ old('bidang_pekerjaan') }}" required data-required-toggle="job"
                                           pattern="[^0-9]*" title="Bidang pekerjaan tidak boleh mengandung angka"
                                           oninput="this.value = this.value.replace(/[0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="text" name="jabatan" value="{{ old('jabatan') }}" required data-required-toggle="job"
                                           pattern="[^0-9]*" title="Jabatan tidak boleh mengandung angka"
                                           oninput="this.value = this.value.replace(/[0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <x-eform-select name="penghasilan_per_bulan" label="Penghasilan per Bulan" placeholder="-- Pilih Penghasilan --" requiredToggleGroup="job"
                                    :options="collect(\App\Enums\PenghasilanRange::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->all()" />

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Mulai Bekerja <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="number" name="tahun_mulai_kerja" value="{{ old('tahun_mulai_kerja') }}" min="1950" max="{{ now()->year }}" required data-required-toggle="job" class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-6 mt-2 flex items-center gap-2.5">
                                <x-heroicon-o-building-office-2 class="w-5 h-5 text-secondary" />
                                <h3 class="font-bold text-gray-900">Perusahaan / Usaha</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Perusahaan/Instansi <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" required data-required-toggle="job" class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Perusahaan/Instansi/Lokasi Usaha <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="text" name="alamat_perusahaan" value="{{ old('alamat_perusahaan') }}" required data-required-toggle="job" class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6" x-data="regionPicker(@js(old('provinsi_perusahaan', '')), @js(old('kota_perusahaan', '')), @js(old('kecamatan_perusahaan', '')), @js(old('kelurahan_perusahaan', '')))">
                                    <input type="hidden" name="provinsi_perusahaan" :value="provinceName" required data-required-toggle="job" data-highlight="provinsi_perusahaan_picker">
                                    <input type="hidden" name="kota_perusahaan" :value="regencyName" required data-required-toggle="job" data-highlight="kota_perusahaan_picker">
                                    <input type="hidden" name="kecamatan_perusahaan" :value="districtName" required data-required-toggle="job" data-highlight="kecamatan_perusahaan_picker">
                                    <input type="hidden" name="kelurahan_perusahaan" :value="villageName" required data-required-toggle="job" data-highlight="kelurahan_perusahaan_picker">

                                    <p x-show="regionError" x-cloak x-text="regionError" class="md:col-span-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2"></p>

                                    <div id="provinsi_perusahaan_picker" class="relative">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Provinsi Tempat Kerja <span class="text-red-500 job-required-marker">*</span></label>
                                        <button type="button" @click="openProvince = !openProvince" @click.outside="openProvince = false"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 bg-gray-50 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="provinceName || '-- pilih provinsi --'" :class="provinceName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openProvince }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openProvince" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchProvince" placeholder="Cari provinsi..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="p in filteredProvinces" :key="p.id">
                                                    <li @click="selectProvince(p)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="p.name"></li>
                                                </template>
                                                <li x-show="filteredProvinces.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kota_perusahaan_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kota/Kabupaten Tempat Kerja <span class="text-red-500 job-required-marker">*</span></span>
                                            <span x-show="loadingRegency" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="provinceId && (openRegency = !openRegency)" @click.outside="openRegency = false"
                                                :class="provinceId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="regencyName || '-- pilih kota/kabupaten --'" :class="regencyName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openRegency }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openRegency" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchRegency" placeholder="Cari kota/kabupaten..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="r in filteredRegencies" :key="r.id">
                                                    <li @click="selectRegency(r)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="r.name"></li>
                                                </template>
                                                <li x-show="filteredRegencies.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kecamatan_perusahaan_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kecamatan Tempat Kerja <span class="text-red-500 job-required-marker">*</span></span>
                                            <span x-show="loadingDistrict" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="regencyId && (openDistrict = !openDistrict)" @click.outside="openDistrict = false"
                                                :class="regencyId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="districtName || '-- pilih kecamatan --'" :class="districtName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openDistrict }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openDistrict" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchDistrict" placeholder="Cari kecamatan..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="d in filteredDistricts" :key="d.id">
                                                    <li @click="selectDistrict(d)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="d.name"></li>
                                                </template>
                                                <li x-show="filteredDistricts.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="kelurahan_perusahaan_picker" class="relative">
                                        <label class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Kelurahan/Desa Tempat Kerja <span class="text-red-500 job-required-marker">*</span></span>
                                            <span x-show="loadingVillage" class="text-xs text-gray-400 italic">loading data..</span>
                                        </label>
                                        <button type="button" @click="districtId && (openVillage = !openVillage)" @click.outside="openVillage = false"
                                                :class="districtId ? 'bg-gray-50' : 'bg-gray-100 cursor-not-allowed opacity-60'"
                                                class="w-full flex items-center justify-between rounded-xl border border-gray-300 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                            <span x-text="villageName || '-- pilih kelurahan --'" :class="villageName ? 'text-gray-900' : 'text-gray-400'"></span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-180': openVillage }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div x-show="openVillage" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                                            <div class="p-2 border-b border-gray-100">
                                                <input type="text" x-model="searchVillage" placeholder="Cari kelurahan..." class="w-full rounded-lg border-gray-200 text-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>
                                            <ul class="max-h-56 overflow-y-auto">
                                                <template x-for="v in filteredVillages" :key="v.id">
                                                    <li @click="selectVillage(v)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="v.name"></li>
                                                </template>
                                                <li x-show="filteredVillages.length === 0" class="px-4 py-2.5 text-sm text-gray-400">Tidak ditemukan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Pos Tempat Kerja <span class="text-red-500 job-required-marker">*</span></label>
                                    <input type="text" name="kode_pos_perusahaan" value="{{ old('kode_pos_perusahaan') }}" required data-required-toggle="job"
                                           inputmode="numeric" maxlength="10" pattern="[0-9]*" title="Kode pos hanya boleh berisi angka"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 px-4 text-sm focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                            </div>
                            </div><!-- /#employment-fields -->

                                <div class="md:col-span-2 mt-4">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dokumen Pendukung Lainnya (Opsional)</label>
                                    <label for="supporting_file" class="flex items-center gap-4 cursor-pointer group border border-dashed border-gray-300 group-hover:border-primary rounded-xl bg-gray-50 hover:bg-gray-100/60 px-4 py-3.5 transition-colors">
                                        <div class="w-10 h-10 rounded-lg bg-white border border-gray-200 flex items-center justify-center shrink-0">
                                            <x-heroicon-o-paper-clip id="supporting_file_placeholder_icon" class="w-5 h-5 text-gray-400" />
                                            <x-heroicon-o-check-circle id="supporting_file_check_icon" class="w-5 h-5 text-green-500 hidden" />
                                        </div>
                                        <div class="min-w-0">
                                            <span id="supporting_file_name" class="block text-sm font-semibold text-gray-700 truncate">Klik untuk unggah dokumen tambahan</span>
                                            <span class="block text-[11px] text-gray-400">Opsional, maks 8MB.</span>
                                        </div>
                                    </label>
                                    <input type="file" id="supporting_file" name="supporting_file" accept="image/jpeg,image/png,application/pdf" class="hidden" onchange="previewFileName(this, 'supporting_file_name', 'supporting_file_placeholder_icon', 'supporting_file_check_icon')">
                                </div>

                            <!-- Syarat & Ketentuan -->
                            <div class="mt-6 flex items-start gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
                                <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1" required class="mt-1 border-gray-300 rounded text-primary focus:ring-primary">
                                <label for="terms_accepted" class="text-sm text-gray-600">
                                    Saya menyatakan bahwa seluruh data yang diisi adalah benar, sah, dan menyetujui seluruh syarat & ketentuan pembukaan rekening yang berlaku di PT BPR Kerta Raharja Perseroda.
                                </label>
                            </div>

                            <div class="pt-6 flex justify-between">
                                <button type="button" onclick="goToStep(2)" class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-colors">
                                    Kembali
                                </button>
                                <button type="submit" class="px-8 py-3 bg-primary hover:bg-primary-700 text-white font-bold rounded-xl transition-colors">
                                    Kirim Pengajuan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>

    <!-- Toast notification (kept outside the section so the scroll-reveal effect on `section > div` doesn't touch it) -->
    <div id="step-toast" class="fixed bottom-6 right-6 z-50 max-w-sm w-[calc(100%-3rem)] sm:w-auto translate-y-4 opacity-0 pointer-events-none transition-all duration-300">
        <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl shadow-lg p-4">
            <x-heroicon-s-exclamation-triangle class="w-5 h-5 text-red-500 shrink-0 mt-0.5" />
            <span id="step-toast-message" class="text-sm font-medium"></span>
        </div>
    </div>

    <style>
        /* Step transition animation */
        .step-content {
            transition: opacity 0.3s ease-out, transform 0.3s ease-out;
        }
        .step-hidden {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
        }
        .step-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Field invalid state - plain red ring, no motion */
        .field-invalid {
            border-color: #f87171 !important;
            box-shadow: 0 0 0 2px #fca5a5;
        }

        /* Smooth scroll offset for sticky header */
        html {
            scroll-padding-top: 120px;
        }
    </style>

    <script>
        const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png'];
        const MAX_IMAGE_SIZE_MB = 5;

        let currentStep = 1;

        // ── Image Validation ──

        function validateImageInput(input, errorElId) {
            const errorEl = document.getElementById(errorElId);
            const file = input.files && input.files[0];
            if (errorEl) errorEl.textContent = '';
            if (!file) return true;
            if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
                if (errorEl) errorEl.textContent = 'Format file harus JPG atau PNG.';
                input.value = '';
                return false;
            }
            if (file.size > MAX_IMAGE_SIZE_MB * 1024 * 1024) {
                if (errorEl) errorEl.textContent = 'Ukuran file maksimal ' + MAX_IMAGE_SIZE_MB + 'MB.';
                input.value = '';
                return false;
            }
            return true;
        }

        function validateKtpFile(input) {
            const valid = validateImageInput(input, 'ktp_file_error');
            previewFileName(input, 'ktp_file_name', 'ktp_file_placeholder_icon', 'ktp_file_check_icon', valid ? null : 'Klik untuk unggah foto KTP');
        }

        function previewFileName(input, nameElId, placeholderIconId, checkIconId, resetLabel) {
            const nameEl = document.getElementById(nameElId);
            const placeholderIcon = document.getElementById(placeholderIconId);
            const checkIcon = document.getElementById(checkIconId);
            const file = input.files && input.files[0];
            if (!file) {
                if (nameEl && resetLabel) nameEl.textContent = resetLabel;
                if (placeholderIcon) placeholderIcon.classList.remove('hidden');
                if (checkIcon) checkIcon.classList.add('hidden');
                return;
            }
            if (nameEl) nameEl.textContent = file.name;
            if (placeholderIcon) placeholderIcon.classList.add('hidden');
            if (checkIcon) checkIcon.classList.remove('hidden');
        }

        function previewPhoto(input) {
            const preview = document.getElementById('photo_preview');
            const placeholderIcon = document.getElementById('photo_placeholder_icon');
            if (!validateImageInput(input, 'selfie_file_error')) {
                preview.classList.add('hidden');
                placeholderIcon.classList.remove('hidden');
                return;
            }
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholderIcon.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // ── Field Validity Helpers ──

        function isFieldFilled(field) {
            if (!field) return false;
            if (field.disabled) return true; // field dinonaktifkan (mis. di bawah usia kerja) → dilewati dari validasi
            if (field.type === 'checkbox') return field.checked;
            if (field.type === 'hidden') return field.value.trim() !== '';
            if (field.type === 'file') return field.files && field.files.length > 0;
            if (field.tagName === 'SELECT') return field.value !== '' && field.value !== null;
            return field.checkValidity();
        }

        function highlightTargetFor(field) {
            const highlightId = field.dataset ? field.dataset.highlight : null;
            const container = highlightId ? document.getElementById(highlightId) : field;
            if (!container || container === field) return field;
            return container.querySelector('button') || container.querySelector('select, input, textarea') || container;
        }

        // ── Pekerjaan Sekarang = Mahasiswa/Pelajar → field pekerjaan & perusahaan jadi opsional ──
        // (mis. pembukaan Simpanan Pelajar, di mana pemohon belum bekerja)

        function setJobFieldsRequired(required) {
            document.querySelectorAll('[data-required-toggle="job"]').forEach(function (field) {
                if (required) {
                    field.setAttribute('required', 'required');
                } else {
                    field.removeAttribute('required');
                }
            });
            document.querySelectorAll('.job-required-marker').forEach(function (marker) {
                marker.classList.toggle('hidden', !required);
            });
            const notice = document.getElementById('pelajar_job_notice');
            if (notice) notice.classList.toggle('hidden', required);
        }

        let isUnderWorkingAge = false;

        window.addEventListener('occupation-changed', function (event) {
            if (isUnderWorkingAge) return; // dikunci — lihat applyEmploymentLock()
            setJobFieldsRequired(event.detail.value !== 'mahasiswa_pelajar');
        });

        // ── Di bawah usia kerja (dihitung dari Tanggal Lahir) → seluruh field ──
        // pekerjaan & perusahaan (termasuk "Pekerjaan Sekarang") dinonaktifkan,
        // bukan dipisah ke alur KTP/wali sendiri.

        const WORKING_AGE_THRESHOLD = 17;

        function calculateAge(dateStr) {
            if (!dateStr) return null;
            const birthDate = new Date(dateStr);
            if (isNaN(birthDate.getTime())) return null;
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }

        function applyEmploymentLock(underWorkingAge) {
            isUnderWorkingAge = underWorkingAge;

            const container = document.getElementById('employment-fields');
            if (container) {
                container.classList.toggle('opacity-50', underWorkingAge);
                container.classList.toggle('pointer-events-none', underWorkingAge);
                container.classList.toggle('select-none', underWorkingAge);
                container.querySelectorAll('input, textarea, button').forEach(function (field) {
                    field.disabled = underWorkingAge;
                });
            }

            const notice = document.getElementById('minor_employment_notice');
            if (notice) notice.classList.toggle('hidden', !underWorkingAge);

            if (underWorkingAge) {
                setJobFieldsRequired(false);
                // Notice "boleh dikosongkan untuk Mahasiswa/Pelajar" nggak perlu tampil di sini —
                // minor_employment_notice di atas sudah lebih akurat jelasin kenapa field-nya nonaktif.
                const pelajarNotice = document.getElementById('pelajar_job_notice');
                if (pelajarNotice) pelajarNotice.classList.add('hidden');
            } else {
                // Balik ke perilaku normal: wajib kecuali occupation-nya Mahasiswa/Pelajar
                const occupationInput = document.querySelector('#occupation_picker input[type="hidden"]');
                setJobFieldsRequired(!occupationInput || occupationInput.value !== 'mahasiswa_pelajar');
            }
        }

        function handleBirthDateChange(input) {
            const age = calculateAge(input.value);
            applyEmploymentLock(age !== null && age < WORKING_AGE_THRESHOLD);
        }

        // Terapkan langsung saat halaman dibuka — mis. setelah gagal validasi,
        // Tanggal Lahir sudah keisi lewat old() tapi listener onchange belum sempat jalan.
        (function () {
            const dobInput = document.querySelector('input[name="tanggal_lahir"]');
            if (dobInput && dobInput.value) handleBirthDateChange(dobInput);
        })();

        // ── Toast ──

        let toastTimeout;

        function showFormNotice(message) {
            const toast = document.getElementById('step-toast');
            const messageEl = document.getElementById('step-toast-message');
            messageEl.textContent = message;
            toast.classList.remove('translate-y-4', 'opacity-0', 'pointer-events-none');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(function () {
                toast.classList.add('translate-y-4', 'opacity-0', 'pointer-events-none');
            }, 4000);
        }

        // ── Step Navigation ──

        const CHECK_ICON_SVG = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';

        function goToStep(stepNumber) {
            const currentContent = document.getElementById('step-' + currentStep + '-content');
            const nextContent = document.getElementById('step-' + stepNumber + '-content');

            if (currentContent) {
                currentContent.classList.remove('step-visible');
                currentContent.classList.add('step-hidden', 'hidden');
            }

            if (nextContent) {
                nextContent.classList.remove('hidden');
                void nextContent.offsetWidth; // trigger reflow so the transition plays
                nextContent.classList.remove('step-hidden');
                nextContent.classList.add('step-visible');
            }

            currentStep = stepNumber;

            document.querySelectorAll('.step-tab').forEach(function (tab, idx) {
                const number = tab.querySelector('.step-tab-number');
                const isCompleted = idx + 1 < stepNumber;
                const isActive = idx + 1 === stepNumber;

                if (isActive) {
                    tab.className = "step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-primary border-b-2 border-primary bg-white";
                    number.className = "step-tab-number w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center shrink-0";
                    number.textContent = idx + 1;
                } else if (isCompleted) {
                    tab.className = "step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-gray-500 hover:text-gray-700 bg-gray-50/50";
                    number.className = "step-tab-number w-6 h-6 rounded-full bg-secondary text-white flex items-center justify-center shrink-0";
                    number.innerHTML = CHECK_ICON_SVG;
                } else {
                    tab.className = "step-tab flex-1 flex items-center justify-center gap-2.5 py-4 text-sm transition-colors text-gray-400 hover:text-gray-600 bg-gray-50/50";
                    number.className = "step-tab-number w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-xs font-bold flex items-center justify-center shrink-0";
                    number.textContent = idx + 1;
                }
            });

            window.scrollTo({ top: 150, behavior: 'smooth' });
        }

        // ── Step Validation (runs only on navigate/submit — no live nagging) ──

        function validateStep(stepNumber) {
            const stepEl = document.getElementById('step-' + stepNumber + '-content');
            if (!stepEl) return true;

            stepEl.querySelectorAll('.field-invalid').forEach(function (el) {
                el.classList.remove('field-invalid');
            });

            const fields = stepEl.querySelectorAll('[required]');
            let valid = true;
            let firstInvalidTarget = null;

            fields.forEach(function (field) {
                if (isFieldFilled(field)) return;
                valid = false;
                const target = highlightTargetFor(field);
                target.classList.add('field-invalid');
                if (!firstInvalidTarget) firstInvalidTarget = target;
            });

            if (!valid) {
                showFormNotice('Mohon lengkapi seluruh data yang wajib diisi sebelum melanjutkan.');
                if (firstInvalidTarget) {
                    firstInvalidTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof firstInvalidTarget.focus === 'function') firstInvalidTarget.focus();
                }
            }

            return valid;
        }

        function attemptGoToStep(targetStep) {
            for (let step = 1; step < targetStep; step++) {
                if (!validateStep(step)) {
                    goToStep(step);
                    return;
                }
            }
            goToStep(targetStep);
        }

        document.getElementById('eform').addEventListener('submit', function (event) {
            for (let step = 1; step <= 3; step++) {
                if (!validateStep(step)) {
                    goToStep(step);
                    event.preventDefault();
                    return;
                }
            }

            // Validation passed and the browser is now submitting the form for
            // real — disable the button so a double-click (or an impatient
            // second tap while the request/redirect is in flight) can't fire
            // a second, duplicate submission.
            var submitBtn = event.target.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }
        });

        function regionPicker(oldProvince = '', oldRegency = '', oldDistrict = '', oldVillage = '') {
            return {
                provinces: [], regencies: [], districts: [], villages: [],
                filteredProvinces: [], filteredRegencies: [], filteredDistricts: [], filteredVillages: [],

                provinceId: '', regencyId: '', districtId: '', villageId: '',
                provinceName: '', regencyName: '', districtName: '', villageName: '',

                openProvince: false, openRegency: false, openDistrict: false, openVillage: false,

                searchProvince: '', searchRegency: '', searchDistrict: '', searchVillage: '',

                loadingRegency: false, loadingDistrict: false, loadingVillage: false,
                regionError: '',

                async init() {
                    try {
                        const res = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                        const data = await res.json();
                        this.provinces = data;
                        this.filteredProvinces = data;
                        this.regionError = '';

                        // Setelah validasi gagal, old() cuma nyimpen NAMA (bukan id) —
                        // jadi cari ulang lewat API yang sama, berantai
                        // provinsi->kota->kecamatan->kelurahan, biar pilihan yang
                        // sebelumnya diisi nggak balik kosong ke user.
                        if (oldProvince) {
                            await this.restoreFromOld(oldProvince, oldRegency, oldDistrict, oldVillage);
                        }
                    } catch (e) {
                        this.regionError = 'Gagal memuat data provinsi. Periksa koneksi internet Anda, lalu muat ulang halaman.';
                    }

                    this.$watch('searchProvince', v => {
                        this.filteredProvinces = this.provinces.filter(p => p.name.toLowerCase().includes(v.toLowerCase()));
                    });
                    this.$watch('searchRegency', v => {
                        this.filteredRegencies = this.regencies.filter(p => p.name.toLowerCase().includes(v.toLowerCase()));
                    });
                    this.$watch('searchDistrict', v => {
                        this.filteredDistricts = this.districts.filter(p => p.name.toLowerCase().includes(v.toLowerCase()));
                    });
                    this.$watch('searchVillage', v => {
                        this.filteredVillages = this.villages.filter(p => p.name.toLowerCase().includes(v.toLowerCase()));
                    });
                },

                async restoreFromOld(provinceName, regencyName, districtName, villageName) {
                    const province = this.provinces.find(p => p.name === provinceName);
                    if (!province) return;
                    this.provinceId = province.id; this.provinceName = province.name;
                    if (!regencyName) return;

                    try {
                        const rRes = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${province.id}.json`);
                        const regencies = await rRes.json();
                        this.regencies = regencies; this.filteredRegencies = regencies;
                        const regency = regencies.find(r => r.name === regencyName);
                        if (!regency) return;
                        this.regencyId = regency.id; this.regencyName = regency.name;
                        if (!districtName) return;

                        const dRes = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${regency.id}.json`);
                        const districts = await dRes.json();
                        this.districts = districts; this.filteredDistricts = districts;
                        const district = districts.find(d => d.name === districtName);
                        if (!district) return;
                        this.districtId = district.id; this.districtName = district.name;
                        if (!villageName) return;

                        const vRes = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${district.id}.json`);
                        const villages = await vRes.json();
                        this.villages = villages; this.filteredVillages = villages;
                        const village = villages.find(v => v.name === villageName);
                        if (village) {
                            this.villageId = village.id; this.villageName = village.name;
                        }
                    } catch (e) {
                        this.regionError = 'Gagal memulihkan pilihan wilayah sebelumnya. Silakan pilih ulang.';
                    }
                },
                
                selectProvince(p) {
                    this.provinceId = p.id; this.provinceName = p.name;
                    this.openProvince = false; this.searchProvince = '';
                    
                    this.regencyId = ''; this.regencyName = ''; this.regencies = []; this.filteredRegencies = [];
                    this.districtId = ''; this.districtName = ''; this.districts = []; this.filteredDistricts = [];
                    this.villageId = ''; this.villageName = ''; this.villages = []; this.filteredVillages = [];
                    
                    this.loadingRegency = true;
                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${p.id}.json`)
                        .then(r => r.json())
                        .then(data => {
                            this.regencies = data;
                            this.filteredRegencies = data;
                            this.loadingRegency = false;
                            this.regionError = '';
                        })
                        .catch(() => {
                            this.loadingRegency = false;
                            this.regionError = 'Gagal memuat data kota/kabupaten. Periksa koneksi internet Anda, lalu coba pilih provinsi lagi.';
                        });
                },
                
                selectRegency(r) {
                    this.regencyId = r.id; this.regencyName = r.name;
                    this.openRegency = false; this.searchRegency = '';
                    
                    this.districtId = ''; this.districtName = ''; this.districts = []; this.filteredDistricts = [];
                    this.villageId = ''; this.villageName = ''; this.villages = []; this.filteredVillages = [];
                    
                    this.loadingDistrict = true;
                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${r.id}.json`)
                        .then(r => r.json())
                        .then(data => {
                            this.districts = data;
                            this.filteredDistricts = data;
                            this.loadingDistrict = false;
                            this.regionError = '';
                        })
                        .catch(() => {
                            this.loadingDistrict = false;
                            this.regionError = 'Gagal memuat data kecamatan. Periksa koneksi internet Anda, lalu coba pilih kota/kabupaten lagi.';
                        });
                },
                
                selectDistrict(d) {
                    this.districtId = d.id; this.districtName = d.name;
                    this.openDistrict = false; this.searchDistrict = '';
                    
                    this.villageId = ''; this.villageName = ''; this.villages = []; this.filteredVillages = [];
                    
                    this.loadingVillage = true;
                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${d.id}.json`)
                        .then(r => r.json())
                        .then(data => {
                            this.villages = data;
                            this.filteredVillages = data;
                            this.loadingVillage = false;
                            this.regionError = '';
                        })
                        .catch(() => {
                            this.loadingVillage = false;
                            this.regionError = 'Gagal memuat data kelurahan/desa. Periksa koneksi internet Anda, lalu coba pilih kecamatan lagi.';
                        });
                },
                
                selectVillage(v) {
                    this.villageId = v.id; this.villageName = v.name;
                    this.openVillage = false; this.searchVillage = '';
                }
            }
        }
    </script>
</x-layout.app>
