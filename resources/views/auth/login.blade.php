<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
        <p class="text-sm text-slate-500 mt-1">Masuk untuk melanjutkan diskusi.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="email" :value="__('Email')" class="text-xs font-bold text-slate-600 uppercase tracking-wide ml-1" />
            <x-text-input id="email" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all shadow-sm" 
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-1.5">
            <div class="flex justify-between items-center ml-1">
                <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-600 uppercase tracking-wide" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline transition" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>
            
            <x-text-input id="password" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all shadow-sm"
                type="password" name="password" required autocomplete="current-password" placeholder="********" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block ml-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500 cursor-pointer" name="remember">
                <span class="ms-2 text-sm text-slate-600 font-medium">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/30 transform active:scale-95 transition-all duration-200 text-sm tracking-wide mt-2">
            Masuk Sekarang
        </button>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700 hover:underline transition">
                    Daftar Gratis
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>