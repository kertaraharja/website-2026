@props([
    'type' => 'success',
    'title',
    'message' => null,
    'errors' => null,
])

<div
    x-data="{ open: true }"
    x-show="open"
    x-cloak
    x-on:keydown.escape.window="open = false"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-6"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-on:click.outside="open = false"
        class="w-full max-w-md rounded-2xl bg-white p-7 shadow-2xl text-center"
    >
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full {{ $type === 'success' ? 'bg-green-100' : 'bg-red-100' }}">
            @if ($type === 'success')
                <x-heroicon-s-check-circle class="w-8 h-8 text-green-500" />
            @else
                <x-heroicon-s-exclamation-triangle class="w-8 h-8 text-red-500" />
            @endif
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $title }}</h3>

        @if ($errors)
            <ul class="text-sm text-gray-600 mb-6 text-left list-disc pl-5 space-y-1 max-h-48 overflow-y-auto">
                @foreach ($errors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @elseif ($message)
            <p class="text-sm text-gray-600 mb-6">{{ $message }}</p>
        @endif

        <button type="button" x-on:click="open = false" class="px-6 py-2.5 bg-primary hover:bg-primary-700 text-white font-bold rounded-xl transition-colors">
            Oke
        </button>
    </div>
</div>
