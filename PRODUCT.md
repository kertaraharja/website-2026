# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
Calon nasabah umum (masyarakat Kabupaten Bandung) yang mencari informasi produk pinjaman/tabungan, promo, dan melakukan pembukaan rekening secara online melalui e-form. Nasabah existing yang mencari info cabang, laporan publikasi, dan kontak layanan juga dilayani, namun akuisisi calon nasabah baru adalah prioritas utama.

## Product Purpose
Website corporate banking publik untuk PT. BPR Kerta Raharja (Perseroda) yang mengedukasi calon nasabah tentang produk simpanan/pinjaman, promosi, dan berita, serta memungkinkan pembukaan rekening online (e-form) tanpa harus datang ke cabang terlebih dahulu. Sukses berarti calon nasabah cukup terinformasi dan terkonversi menjadi pengajuan e-form yang lengkap.

## Positioning
BPR milik Pemerintah Daerah Kabupaten Bandung (BUMD) — legitimasi dan keamanan dana (dijamin LPS, diawasi OJK/BI) dikombinasikan dengan kedekatan pada komunitas lokal dan UMKM, serta kemudahan digital (buka rekening online) yang belum tentu dimiliki BPR daerah lain. Misinya eksplisit mendukung pertumbuhan ekonomi lokal Kab. Bandung, bukan sekadar mengejar profit seperti bank komersial.

## Operating Context
Diakses publik via browser desktop & mobile. Alur utama: jelajahi produk (simpanan/pinjaman) → lihat promo/berita → isi e-form pembukaan rekening (data pribadi, data pekerjaan, upload KTP/selfie/dokumen pendukung) → tim BPR memproses pengajuan lewat panel admin Filament. Kontak & lokasi cabang juga dicari untuk kunjungan langsung ke kantor.

## Capabilities and Constraints
- Produk: loan & saving (tipe, fitur, syarat, ketentuan)
- E-Form pembukaan rekening dengan validasi data pribadi/pekerjaan lengkap dan upload dokumen (KTP, selfie, dokumen pendukung)
- Promosi & berita dengan tanggal aktif/publikasi
- Laporan publikasi (PDF) dikelompokkan per tahun
- Kantor cabang dengan peta/lokasi
- Kontak & pesan masuk (rate-limited, 6 request/menit/IP)
- Bahasa: Bahasa Indonesia
- Backend: Laravel 12 + Filament v3 admin panel (CMS untuk semua konten publik)

## Brand Commitments
- Nama legal: PT. BPR Kerta Raharja (Perseroda)
- Palet warna mengikat: primary teal (`#003d3d` / oklch(0.326 0.055 195)) dan secondary blue (`#006689` / oklch(0.479 0.097 231)) — dari `config/theme.php` & `tailwind.config.js`
- Font: Inter
- Badge regulator wajib tampil di footer: OJK, BI, LPS — tidak boleh dihilangkan/diubah tanpa persetujuan

## Evidence on Hand
Konten produk/berita/promosi/cabang/laporan diambil dari database via Filament CMS (bukan data statis/hardcoded). Tidak ada testimoni, studi kasus, atau data benchmark yang tersedia — hindari membuat klaim/testimoni yang tidak nyata untuk pekerjaan desain mendatang.

## Product Principles
1. Kepercayaan & keamanan dana adalah pesan inti — badge regulator dan status BUMD harus terlihat jelas, bukan disembunyikan demi estetika.
2. Proses pembukaan rekening online (e-form) adalah jalur konversi utama — harus mudah ditemukan dan diselesaikan tanpa hambatan.
3. Layani calon nasabah dari berbagai kalangan Kab. Bandung, termasuk yang kurang melek digital — hierarki informasi harus jelas, tidak mengasumsikan literasi finansial tinggi.
4. Konsistensi brand (teal/blue, Inter, nama legal lengkap) dipertahankan di semua halaman baru.
