<x-mail::message>
@if ($approved)
# Pengajuan Buka Rekening Anda Disetujui 🎉

Halo **{{ $eForm->full_name }}**,

Kabar baik! Pengajuan pembukaan rekening Anda telah **disetujui**.

<x-mail::panel>
**Nama:** {{ $eForm->full_name }}<br>
**Produk:** {{ $eForm->product?->name ?? $eForm->type?->label() }}<br>
**Kantor Cabang:** {{ $eForm->branch?->name ?? '-' }}
</x-mail::panel>

Petugas kami akan segera menghubungi Anda melalui nomor **{{ $eForm->phone }}** untuk langkah selanjutnya.

<x-mail::button :url="url('/')">
Kunjungi Situs Kami
</x-mail::button>
@else
# Pengajuan Buka Rekening Anda Ditolak

Halo **{{ $eForm->full_name }}**,

Mohon maaf, pengajuan pembukaan rekening Anda **belum dapat disetujui** pada saat ini.

<x-mail::panel>
**Alasan penolakan:**<br>
{{ $eForm->rejection_reason ?: 'Tidak disebutkan.' }}
</x-mail::panel>

Jika Anda memiliki pertanyaan, silakan hubungi kantor cabang terdekat kami.

<x-mail::button :url="url('/kantor-cabang')">
Lihat Kantor Cabang
</x-mail::button>
@endif

Terima kasih telah mempercayakan kami.<br>
**{{ config('bank.legal_name') }}**
</x-mail::message>
