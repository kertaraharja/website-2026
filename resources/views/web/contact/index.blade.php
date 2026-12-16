<x-layout.app>
    @php
        $contactSettings = app(\App\Services\SettingService::class);
    @endphp
    <x-page-header title="Hubungi Kami" subtitle="Ada pertanyaan? Kirim pesan Anda, kami akan segera merespons." />

    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="md:col-span-2">
                @if (session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               pattern="[^0-9]*" title="Nama tidak boleh mengandung angka"
                               oninput="this.value = this.value.replace(/[0-9]/g, '')"
                               class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                               class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                        @error('subject') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-8 py-3 rounded-full transition">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <div class="text-sm text-gray-600 space-y-4">
                <div>
                    <p class="font-semibold text-gray-900 mb-1">Alamat</p>
                    <p>{{ $contactSettings->get('company_address', config('bank.contact.address')) }}</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 mb-1">Telepon</p>
                    <p>{{ $contactSettings->get('company_phone', config('bank.contact.phone')) }}</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 mb-1">Email</p>
                    <p>{{ $contactSettings->get('company_email', config('bank.contact.email')) }}</p>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
