{{-- Hallmark · UI/UX Promax Corporate Edition · Anti-Generic AI Design · Clean, Solid, & Trustworthy Banking Aesthetic --}}
<x-layout.app>
    @if (session('eform_success'))
        <x-result-modal type="success" title="Pengajuan Berhasil Dikirim!" :message="session('eform_success')" />
    @endif

    @include('web.home.partials.hero')
    @include('web.home.partials.trust-banner')
    @include('web.home.partials.promo')
    @include('web.home.partials.about')
    @include('web.home.partials.services')
    @include('web.home.partials.management')
</x-layout.app>
