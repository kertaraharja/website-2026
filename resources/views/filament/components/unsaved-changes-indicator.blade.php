@if(filament()->hasUnsavedChangesAlerts())
<div
    x-data="{ 
        isDirty: false,
        checkDirty() {
            if (typeof $wire === 'undefined' || typeof $wire.savedDataHash === 'undefined' || typeof window.jsMd5 === 'undefined') return;
            let currentHash = window.jsMd5(JSON.stringify($wire.data).replace(/\\/g, ''));
            this.isDirty = currentHash !== $wire.savedDataHash;
        }
    }"
    x-init="setInterval(() => checkDirty(), 500);"
    x-show="isDirty"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    style="display: none;"
    class="fixed bottom-6 right-6 z-50 bg-amber-500 text-white px-5 py-3 rounded-xl shadow-2xl font-bold flex items-center gap-3"
>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 animate-pulse">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
    </svg>
    <span>Terdapat perubahan yang belum disimpan</span>
</div>
@endif
