@props(['name', 'label', 'options', 'placeholder' => null, 'dispatches' => null, 'requiredToggleGroup' => null])

<div id="{{ $name }}_picker" class="relative" x-data="{
        open: false,
        value: '{{ old($name, '') }}',
        options: @js($options),
        get label() {
            const found = this.options.find((o) => o.value === this.value);
            return found ? found.label : '';
        },
        select(opt) {
            this.value = opt.value;
            this.open = false;
            @if ($dispatches) $dispatch('{{ $dispatches }}', { value: opt.value }); @endif
        },
    }"
    @if ($dispatches) x-init="value && $dispatch('{{ $dispatches }}', { value: value })" @endif>
    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $label }} <span class="text-red-500 {{ $requiredToggleGroup ? 'job-required-marker' : '' }}">*</span></label>
    <input type="hidden" name="{{ $name }}" :value="value" required
           @if ($requiredToggleGroup) data-required-toggle="{{ $requiredToggleGroup }}" @endif
           data-highlight="{{ $name }}_picker">
    <button type="button" @click="open = !open" @click.outside="open = false"
            class="w-full flex items-center justify-between rounded-xl border border-gray-300 bg-gray-50 py-3 px-4 text-sm text-left focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary">
        <span x-text="label || '{{ $placeholder ?? '-- Pilih '.$label.' --' }}'" :class="value ? 'text-gray-900' : 'text-gray-400'"></span>
        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
    </button>
    <div x-show="open" x-cloak x-transition class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
        <ul class="max-h-56 overflow-y-auto">
            <template x-for="opt in options" :key="opt.value">
                <li @click="select(opt)" class="px-4 py-2.5 text-sm cursor-pointer hover:bg-primary/5 hover:text-primary" x-text="opt.label"></li>
            </template>
        </ul>
    </div>
</div>
