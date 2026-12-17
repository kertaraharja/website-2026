@php
    $record = $getRecord();
    $originalPath = $record && method_exists($record, 'cropSource') ? $record->cropSource() : $record?->original_image_path;
    $originalUrl = $originalPath ? \App\Support\WebsiteImages::previewUrl($originalPath) : null;
    $aspectRatio = $aspectRatio ?? null;
    $aspectRatioLabel = $aspectRatioLabel ?? null;
    $targetId = $targetId ?? null;
@endphp

@if ($originalUrl)
    {{--
        The pencil trigger below is teleported (via Alpine x-teleport) onto the
        FileUpload field's own upload widget — identified by $targetId, which
        that field sets explicitly via ->id() and ->extraAttributes(['class'
        => 'relative']) — so it renders as an overlay pinned to the corner of
        the photo/dropzone itself, instead of a separate button underneath.
        Everything still shares the x-data scope below even after moving.
    --}}
    <div
        x-data="{
            open: false,
            cropper: null,
            saving: false,
            fixedRatio: {{ $aspectRatio ?? 'null' }},
            ratioMode: {{ $aspectRatio ? 'true' : 'false' }},
            initCropper() {
                this.$nextTick(() => {
                    this.cropper?.destroy();
                    this.cropper = new window.Cropper(this.$refs.recropImg, {
                        viewMode: 1,
                        autoCropArea: 1,
                        background: false,
                        responsive: true,
                        aspectRatio: this.ratioMode && this.fixedRatio ? this.fixedRatio : NaN,
                    });
                });
            },
            destroyCropper() {
                this.cropper?.destroy();
                this.cropper = null;
            },
            setRatioMode(fixed) {
                this.ratioMode = fixed;
                this.cropper?.setAspectRatio(fixed && this.fixedRatio ? this.fixedRatio : NaN);
            },
            save() {
                if (! this.cropper) return;
                const data = this.cropper.getData(true);
                this.saving = true;
                $wire.recropImage(
                    Math.round(data.x),
                    Math.round(data.y),
                    Math.round(data.width),
                    Math.round(data.height),
                ).then(() => {
                    this.saving = false;
                    this.open = false;
                    this.destroyCropper();
                });
            },
        }"
    >
        {{--
            Plain scoped <style> instead of Tailwind utility classes for the
            positioning/hover polish below: the admin panel renders Filament's
            own precompiled CSS bundle (no custom Filament theme is registered
            in AdminPanelProvider), which only contains utility classes
            Filament's own components happen to use internally — arbitrary
            classes like `bottom-3`/`shadow-md`/`hover:scale-110` silently
            don't exist in that bundle and would render with no effect.
        --}}
        <style>
            .fi-recrop-pencil-btn {
                position: absolute;
                bottom: 0.75rem;
                right: 0.75rem;
                z-index: 10;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 2.25rem;
                width: 2.25rem;
                border-radius: 9999px;
                background-color: #fff;
                color: #374151;
                box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
                border: 1px solid rgb(0 0 0 / 0.1);
                cursor: pointer;
                transition: transform 0.15s ease, background-color 0.15s ease, color 0.15s ease;
            }
            .fi-recrop-pencil-btn:hover {
                background-color: rgba(var(--primary-600), 1);
                color: #fff;
                transform: scale(1.1);
            }
            /* Same reasoning as .fi-recrop-pencil-btn above — several
               spacing/opacity/arbitrary-value utilities below
               (bg-black/70, z-[60], mb-1, mb-3, mt-4, text-gray-900,
               max-h-[60vh]) aren't present in Filament's bundle either, so
               the whole modal box gets plain scoped CSS instead of guessing
               utility-by-utility which ones happen to exist. */
            .fi-recrop-modal-backdrop {
                position: fixed;
                inset: 0;
                z-index: 60;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: rgba(0, 0, 0, 0.7);
                padding: 1.5rem;
            }
            .fi-recrop-modal-title {
                margin-bottom: 0.25rem;
                font-size: 1rem;
                font-weight: 700;
                color: #111827;
            }
            .fi-recrop-modal-desc {
                margin-bottom: 1rem;
                font-size: 0.875rem;
                color: #6b7280;
            }
            .fi-recrop-ratio-row {
                margin-bottom: 0.75rem;
            }
            .fi-recrop-image-box {
                max-height: 60vh;
                overflow: hidden;
            }
            .fi-recrop-actions {
                margin-top: 1rem;
            }
        </style>
        @php $trigger = $targetId ? 'template' : 'div'; @endphp
        <{{ $trigger }} @if ($targetId) x-teleport="#{{ $targetId }}" @endif>
        <div @if ($targetId) class="pointer-events-none" @endif>
            <button
                type="button"
                x-on:click="open = true; initCropper()"
                title="Crop Ulang"
                @class([
                    'pointer-events-auto',
                    'fi-recrop-pencil-btn' => $targetId,
                    'inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-gray-300' => ! $targetId,
                ])
            >
                <x-heroicon-o-pencil class="h-4 w-4" />
                @unless ($targetId)
                    <span>Crop Ulang</span>
                @endunless
            </button>

            <div
                x-show="open"
                x-cloak
                x-on:keydown.escape.window="open = false; destroyCropper()"
                class="pointer-events-auto fi-recrop-modal-backdrop"
            >
                <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-xl" x-on:click.outside="open = false; destroyCropper()">
                    <h3 class="fi-recrop-modal-title">Crop Ulang Foto Asli</h3>
                    <p class="fi-recrop-modal-desc">
                        Crop ini selalu memotong dari foto asli (belum pernah di-crop), jadi bebas
                        diulangi kapan saja tanpa kehilangan kualitas.
                    </p>

                    @if ($aspectRatio && $aspectRatioLabel)
                        <div class="fi-recrop-ratio-row flex items-center gap-2 text-sm">
                            <span class="font-medium text-gray-700">Rasio:</span>
                            <button
                                type="button"
                                x-on:click="setRatioMode(true)"
                                x-bind:class="ratioMode ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-600'"
                                class="rounded-md px-3 py-1 font-medium transition-colors"
                            >
                                {{ $aspectRatioLabel }} (Rekomendasi)
                            </button>
                            <button
                                type="button"
                                x-on:click="setRatioMode(false)"
                                x-bind:class="! ratioMode ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-600'"
                                class="rounded-md px-3 py-1 font-medium transition-colors"
                            >
                                Bebas
                            </button>
                        </div>
                    @endif

                    <div class="fi-recrop-image-box bg-gray-100">
                        <img x-ref="recropImg" src="{{ $originalUrl }}" class="block max-w-full">
                    </div>

                    <div class="fi-recrop-actions flex justify-end gap-2">
                        <x-filament::button type="button" color="gray" x-on:click="open = false; destroyCropper()">
                            Batal
                        </x-filament::button>
                        <x-filament::button type="button" x-on:click="save()" x-bind:disabled="saving">
                            <span x-show="!saving">Simpan Crop</span>
                            <span x-show="saving">Menyimpan...</span>
                        </x-filament::button>
                    </div>
                </div>
            </div>
        </div>
        </{{ $trigger }}>
    </div>
@endif
