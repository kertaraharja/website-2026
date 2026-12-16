<x-mail::message>
# Pengajuan Buka Rekening Baru

Ada pengajuan baru yang masuk dan perlu diproses.

<x-mail::panel>
**Nama:** {{ $eForm->full_name }}<br>
**Produk:** {{ $eForm->product?->name ?? $eForm->type?->label() }}<br>
**Kantor Cabang:** {{ $eForm->branch?->name ?? '-' }}<br>
**Telepon:** {{ $eForm->phone }}<br>
**Email:** {{ $eForm->email }}
</x-mail::panel>

Detail lengkap data pengajuan (termasuk foto KTP & selfie) ada di lampiran PDF email ini.

<x-mail::button :url="url('/admin')">
Buka Panel Admin
</x-mail::button>

Terima kasih,<br>
Sistem {{ config('bank.short_name') }}
</x-mail::message>
