<x-layout.app>

    <!-- Hero -->
    <section class="premium-gradient pt-32 md:pt-40 pb-20 md:pb-28 px-6 md:px-12 relative overflow-hidden">
        <!-- Background Image with Overlay (Menara) -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('media/menara.webp') }}" alt="Menara BPR Kerta Raharja" class="w-full h-full object-cover opacity-35" loading="lazy">
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-white/5 blur-[120px] rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 blur-[100px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <a href="{{ route('home') }}" class="inline-block text-base font-semibold text-primary-100 hover:text-white transition-colors mb-10 border-b border-primary-100/60 hover:border-white pb-0.5">
                Kembali ke Beranda
            </a>

            <div class="max-w-2xl">
                <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">Simulasi Pinjaman</h1>
                <p class="text-white/75 leading-relaxed max-w-xl">
                    Lakukan simulasi pinjaman Anda dengan kalkulator pintar kami. Dapatkan estimasi rincian angsuran per bulan secara instan.
                </p>
            </div>
        </div>
    </section>

    <!-- Kalkulator -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-gray-50 via-white to-white relative overflow-hidden">
        <div class="absolute top-40 right-0 w-[550px] h-[550px] bg-primary/[0.05] blur-[110px] rounded-full translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.06] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="max-w-4xl mx-auto">

                <!-- Form Kalkulator Premium Card -->
                <div class="bg-white rounded-lg shadow-[0_20px_60px_rgba(0,61,61,0.08)] p-8 md:p-12 border border-primary-100/80 mb-12 relative z-10 overflow-hidden">
                    <!-- Top Accent Gradient Bar -->
                    <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-primary via-secondary to-primary"></div>

                    <!-- Header Inside Card -->
                    <div class="mb-8 border-b border-gray-100 pb-6">
                        <h3 class="text-2xl md:text-3xl font-extrabold font-sans text-gray-900 mb-1">Simulasi Angsuran Pinjaman</h3>
                        <p class="text-sm text-gray-500">Hitung estimasi cicilan per bulan secara akurat dengan berbagai pilihan tenor dan suku bunga.</p>
                    </div>

                    <form id="simulasiForm" class="space-y-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                            <!-- Jumlah Pinjaman -->
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <label for="jumlah_pinjaman" class="block text-sm font-bold text-gray-900">Jumlah Pinjaman</label>
                                </div>
                                <div class="flex items-center bg-gray-50/80 border border-gray-200 rounded-lg px-5 focus-within:bg-white focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition-all duration-300">
                                    <span class="text-primary font-black text-lg pr-3">Rp</span>
                                    <input type="text" id="jumlah_pinjaman" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-gray-900 font-extrabold text-xl focus:ring-0 p-0 m-0" value="10.000.000" oninput="formatCurrencyInput(this)">
                                </div>
                                <!-- Quick Select Pills Amount -->
                                <div class="flex flex-wrap gap-2 mt-3">
                                    <button type="button" onclick="setQuickAmount('5.000.000')" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">5 Juta</button>
                                    <button type="button" onclick="setQuickAmount('10.000.000')" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">10 Juta</button>
                                    <button type="button" onclick="setQuickAmount('25.000.000')" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">25 Juta</button>
                                    <button type="button" onclick="setQuickAmount('50.000.000')" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">50 Juta</button>
                                    <button type="button" onclick="setQuickAmount('100.000.000')" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">100 Juta</button>
                                </div>
                            </div>

                            <!-- Tipe Angsuran -->
                            <div>
                                <label for="tipe_angsuran" class="block text-sm font-bold text-gray-900 mb-2">Tipe Angsuran</label>
                                <div class="flex items-center bg-gray-50/80 border border-gray-200 rounded-lg px-3 focus-within:bg-white focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition-all duration-300">
                                    <select id="tipe_angsuran" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full px-3 py-4 bg-transparent text-gray-900 font-extrabold cursor-pointer focus:ring-0">
                                        <option value="flat" selected>Flat (Tetap tiap bulan)</option>
                                        <option value="anuitas">Anuitas (Bunga menurun)</option>
                                        <option value="sliding">Sliding (Pokok tetap, bunga menurun)</option>
                                    </select>
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Pilih skema perhitungan yang diinginkan.</p>
                            </div>

                            <!-- Jangka Waktu -->
                            <div>
                                <label for="jangka_waktu" class="block text-sm font-bold text-gray-900 mb-2">Tenor (Jangka Waktu)</label>
                                <div class="flex items-center bg-gray-50/80 border border-gray-200 rounded-lg px-5 focus-within:bg-white focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition-all duration-300">
                                    <input type="number" id="jangka_waktu" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-gray-900 font-extrabold text-lg focus:ring-0 p-0 m-0" value="24" min="1">
                                    <span class="text-gray-500 font-bold pl-3">Bulan</span>
                                </div>
                                <!-- Quick Select Pills Tenor -->
                                <div class="flex flex-wrap gap-2 mt-3">
                                    <button type="button" onclick="setQuickTenor(6)" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">6 Bln</button>
                                    <button type="button" onclick="setQuickTenor(12)" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">12 Bln</button>
                                    <button type="button" onclick="setQuickTenor(24)" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">24 Bln</button>
                                    <button type="button" onclick="setQuickTenor(36)" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">36 Bln</button>
                                    <button type="button" onclick="setQuickTenor(48)" class="px-3 py-1 bg-gray-100 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-bold text-gray-600 transition-colors">48 Bln</button>
                                </div>
                            </div>

                            <!-- Suku Bunga -->
                            <div>
                                <label for="suku_bunga" class="block text-sm font-bold text-gray-900 mb-2">Suku Bunga Per Tahun</label>
                                <div class="flex items-center bg-gray-50/80 border border-gray-200 rounded-lg px-5 focus-within:bg-white focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition-all duration-300">
                                    <input type="number" id="suku_bunga" step="0.1" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-gray-900 font-extrabold text-lg focus:ring-0 p-0 m-0" value="18" min="0">
                                    <span class="text-gray-500 font-bold whitespace-nowrap pl-3">% / tahun</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Persentase bunga per tahun (efektif/flat).</p>
                            </div>

                            <!-- Button -->
                            <div class="md:col-span-2 pt-4">
                                <button type="submit" class="w-full py-5 bg-gradient-to-r from-primary to-primary-700 hover:from-primary-700 hover:to-primary text-white font-extrabold text-lg rounded-lg shadow-xl shadow-primary/25 transition-all duration-300 hover:-translate-y-1 active:translate-y-0 flex items-center justify-center gap-3 group">
                                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    <span>Hitung Angsuran Sekarang</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Hasil Simulasi (Tabel) -->
                <div id="resultState" class="hidden space-y-8 animate-fade-in relative z-10">
                    <div class="space-y-2">
                        <h2 class="text-2xl font-bold text-on-background">Hasil Perhitungan</h2>
                        <p class="text-on-surface-variant">Rincian estimasi jadwal angsuran Anda berdasarkan data yang diinput.</p>
                    </div>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div id="hasilSimulasi" class="hidden bg-gradient-to-br from-primary-900 to-primary text-white rounded-lg p-6 md:p-8 shadow-lg relative overflow-hidden">
                            <p class="text-xs font-bold text-white/80 mb-2 tracking-wide">Total Pokok</p>
                            <p class="text-xl font-extrabold text-white" id="summaryPokok">Rp 0</p>
                        </div>
                        <div class="bg-gradient-to-br from-white to-orange-50 rounded-lg p-5 border border-orange-100 shadow-sm text-center">
                            <p class="text-xs font-bold text-on-surface-variant mb-2 tracking-wide">Total Bunga</p>
                            <p class="text-xl font-extrabold text-orange-600" id="summaryBunga">Rp 0</p>
                        </div>
                        <div class="bg-primary rounded-lg p-5 shadow-lg shadow-primary/20 text-white text-center">
                            <p class="text-xs font-bold text-white/80 mb-2 tracking-wide">Total Pengembalian</p>
                            <p class="text-xl font-extrabold" id="summaryTotal">Rp 0</p>
                        </div>
                    </div>

                    <!-- Table Card -->
                    <div class="bg-white rounded-lg shadow-2xl border border-gray-100 overflow-hidden relative z-10">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                            <h3 class="font-bold text-on-background text-lg">Jadwal Angsuran</h3>
                            <span class="text-xs font-extrabold text-primary tracking-wide" id="badgeSistem">Flat</span>
                        </div>
                        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                            <table class="w-full text-left border-collapse min-w-[700px]">
                                <thead class="sticky top-0 bg-surface-container-low/95 backdrop-blur-md text-on-surface-variant text-xs tracking-wide font-bold shadow-sm z-10">
                                    <tr>
                                        <th class="px-6 py-4">Bulan</th>
                                        <th class="px-6 py-4 text-right">Pokok</th>
                                        <th class="px-6 py-4 text-right">Bunga</th>
                                        <th class="px-6 py-4 text-right">Total Cicilan</th>
                                        <th class="px-6 py-4 text-right">Sisa Pinjaman</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody" class="divide-y divide-gray-100 text-sm font-medium text-on-background">
                                    <!-- Data via JS -->
                                </tbody>
                                <tfoot class="bg-gray-50 font-bold text-on-background sticky bottom-0 border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                                    <tr>
                                        <td class="px-6 py-5 text-center text-base">Total</td>
                                        <td class="px-6 py-5 text-right text-base" id="footPokok">Rp 0</td>
                                        <td class="px-6 py-5 text-right text-base text-orange-600" id="footBunga">Rp 0</td>
                                        <td class="px-6 py-5 text-right text-base text-primary-700" id="footTotal">Rp 0</td>
                                        <td class="px-6 py-5 text-right">-</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Script Kalkulator Simulasi Pinjaman -->
    <script>
        function formatCurrencyInput(input) {
            let value = input.value.replace(/\D/g, '');
            if (value === '') value = '0';
            input.value = new Intl.NumberFormat('id-ID').format(parseInt(value, 10));
        }

        function setQuickAmount(amountStr) {
            const input = document.getElementById('jumlah_pinjaman');
            input.value = amountStr;
            formatCurrencyInput(input);
        }

        function setQuickTenor(tenorVal) {
            document.getElementById('jangka_waktu').value = tenorVal;
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(number);
        }

        document.getElementById('simulasiForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let jumlahPinjaman = parseFloat(document.getElementById('jumlah_pinjaman').value.replace(/\./g, ''));
            let bulan = parseInt(document.getElementById('jangka_waktu').value);
            let bungaPerTahun = parseFloat(document.getElementById('suku_bunga').value);
            let tipeAngsuran = document.getElementById('tipe_angsuran').value;

            if (isNaN(jumlahPinjaman) || isNaN(bulan) || isNaN(bungaPerTahun) || jumlahPinjaman <= 0 || bulan <= 0) {
                alert("Mohon periksa kembali input Anda.");
                return;
            }

            let bungaPerBulan = (bungaPerTahun / 100) / 12;
            let sisaPinjaman = jumlahPinjaman;
            let totalBunga = 0;
            let totalPokok = 0;
            let tableHTML = '';

            let pokokTetap = jumlahPinjaman / bulan;
            let bungaTetap = jumlahPinjaman * bungaPerBulan;
            let anuitasPMT = (jumlahPinjaman * bungaPerBulan) / (1 - Math.pow(1 + bungaPerBulan, -bulan));

            for (let i = 1; i <= bulan; i++) {
                let angsuranPokok = 0;
                let angsuranBunga = 0;
                let totalCicilan = 0;

                if (tipeAngsuran === 'flat') {
                    angsuranPokok = pokokTetap;
                    angsuranBunga = bungaTetap;
                    totalCicilan = angsuranPokok + angsuranBunga;
                    sisaPinjaman -= angsuranPokok;
                } else if (tipeAngsuran === 'sliding') {
                    angsuranPokok = pokokTetap;
                    angsuranBunga = sisaPinjaman * bungaPerBulan;
                    totalCicilan = angsuranPokok + angsuranBunga;
                    sisaPinjaman -= angsuranPokok;
                } else if (tipeAngsuran === 'anuitas') {
                    angsuranBunga = sisaPinjaman * bungaPerBulan;
                    angsuranPokok = anuitasPMT - angsuranBunga;
                    totalCicilan = anuitasPMT;
                    sisaPinjaman -= angsuranPokok;
                }

                if (sisaPinjaman < 0.5) sisaPinjaman = 0;

                totalBunga += angsuranBunga;
                totalPokok += angsuranPokok;

                tableHTML += `
                    <tr class="hover:bg-surface-container-lowest/50 transition-colors">
                        <td class="px-6 py-4">${i}</td>
                        <td class="px-6 py-4 text-right">${formatRupiah(angsuranPokok)}</td>
                        <td class="px-6 py-4 text-right">${formatRupiah(angsuranBunga)}</td>
                        <td class="px-6 py-4 text-right font-bold text-primary-dark">${formatRupiah(totalCicilan)}</td>
                        <td class="px-6 py-4 text-right text-on-surface-variant">${formatRupiah(sisaPinjaman)}</td>
                    </tr>
                `;
            }

            document.getElementById('resultState').classList.remove('hidden');

            document.getElementById('badgeSistem').innerText = tipeAngsuran.charAt(0).toUpperCase() + tipeAngsuran.slice(1);

            document.getElementById('summaryPokok').innerText = formatRupiah(totalPokok);
            document.getElementById('summaryBunga').innerText = formatRupiah(totalBunga);
            document.getElementById('summaryTotal').innerText = formatRupiah(totalPokok + totalBunga);

            document.getElementById('tableBody').innerHTML = tableHTML;
            document.getElementById('footPokok').innerText = formatRupiah(totalPokok);
            document.getElementById('footBunga').innerText = formatRupiah(totalBunga);
            document.getElementById('footTotal').innerText = formatRupiah(totalPokok + totalBunga);
        });

        window.addEventListener('DOMContentLoaded', () => {
            formatCurrencyInput(document.getElementById('jumlah_pinjaman'));
        });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-layout.app>
