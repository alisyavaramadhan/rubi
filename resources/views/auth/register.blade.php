<x-guest-layout>
    <div class="mb-8 text-center">
        <p class="text-sm text-slate-500 mt-1">Buat akun baru dalam hitungan detik.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-xs font-bold text-slate-600 uppercase tracking-wide ml-1" />
            <x-text-input id="name" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:bg-white focus:ring-2 focus:ring-purple-500/20 transition-all shadow-sm" 
                type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Panggilan" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="email" :value="__('Email')" class="text-xs font-bold text-slate-600 uppercase tracking-wide ml-1" />
            <x-text-input id="email" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:bg-white focus:ring-2 focus:ring-purple-500/20 transition-all shadow-sm" 
                type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="kamu@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-600 uppercase tracking-wide ml-1" />
            <x-text-input id="password" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:bg-white focus:ring-2 focus:ring-purple-500/20 transition-all shadow-sm"
                type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-xs font-bold text-slate-600 uppercase tracking-wide ml-1" />
            <x-text-input id="password_confirmation" class="block w-full rounded-2xl border-transparent bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:bg-white focus:ring-2 focus:ring-purple-500/20 transition-all shadow-sm"
                type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-2xl shadow-lg shadow-purple-500/30 transform active:scale-95 transition-all duration-200 text-sm tracking-wide">
                Daftar & Gabung
            </button>
        </div>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-purple-600 hover:text-purple-700 hover:underline transition">
                    Masuk disini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>