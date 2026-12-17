<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" autocapitalize="off"
                    class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all duration-200 shadow-sm outline-none" placeholder="Masukkan email Anda" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password" 
                    class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all duration-200 shadow-sm outline-none" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div x-data>
            <label for="captcha" class="block text-sm font-medium text-slate-700 mb-1.5">Kode verifikasi</label>
            <div class="flex items-center gap-4 mb-2">
                <img x-ref="challenge" src="{{ route('login.captcha') }}" width="180" height="56"
                    alt="CAPTCHA lima angka" class="rounded-xl border border-slate-200">
                <button type="button" class="text-sm font-semibold text-emerald-700 hover:underline"
                    @click="$refs.challenge.src = $refs.challenge.src.split('?')[0] + '?v=' + Date.now(); $refs.code.value = ''; $refs.code.focus()">
                    Ganti kode
                </button>
            </div>
            <input id="captcha" x-ref="code" name="captcha" type="text" inputmode="numeric" autocomplete="off"
                required maxlength="5" pattern="[0-9]{5}" placeholder="Masukkan 5 angka pada gambar"
                aria-describedby="captcha-error"
                class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 shadow-sm outline-none">
            <div id="captcha-error" role="alert">
                <x-input-error :messages="$errors->get('captcha')" class="mt-2 text-red-500 text-sm" />
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-6">
            <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                <div class="relative flex items-center justify-center">
                    <input id="remember_me" type="checkbox" class="peer appearance-none w-5 h-5 border-2 border-slate-300 rounded focus:ring-0 checked:bg-emerald-600 checked:border-emerald-600 transition-colors cursor-pointer" name="remember">
                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="ms-3 text-sm font-medium text-slate-600 group-hover:text-slate-800 transition-colors">Ingat saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="mt-8">
            <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-emerald-600/20 text-base font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200 active:scale-[0.98]">
                Masuk ke Dasbor
            </button>
        </div>
    </form>
</x-guest-layout>
