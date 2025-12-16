<x-app-layout>
    <div class="bg-[#1e293b] text-white py-4 shadow-md relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight tracking-wide">
                Profil Pengguna
            </h2>
            <span class="text-xs text-slate-300">Selamat datang, {{ Auth::user()->name }}</span>
        </div>
    </div>

    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-3">
                    <div class="space-y-6 sticky top-24">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl mb-6">
                            <div class="p-4 bg-slate-800 border-b border-slate-700">
                                <h3 class="text-white font-bold text-sm uppercase tracking-wider">Menu</h3>
                            </div>
                            <div class="flex flex-col">
                                <a href="#" class="px-4 py-3 text-sm font-bold text-blue-600 bg-blue-50 border-l-4 border-blue-600 transition">
                                    Dashboard 
                                </a>
                                <a href="{{ route('profile.edit') }}" class="px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent transition">
                                    Edit Profile
                                </a>
                                <a href="{{ route('profile.settings') }}" class="px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent transition">
                                    Account Settings
                                </a>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                            <div class="p-4 bg-slate-800 border-b border-slate-700">
                                <h3 class="text-white font-bold text-sm uppercase tracking-wider">Status Saya</h3>
                            </div>
                            <div class="p-4 text-xs space-y-3">
                                <div class="flex justify-between text-slate-600">
                                    <span>Bergabung:</span>
                                    <span class="font-bold">{{ Auth::user()->created_at->format('M Y') }}</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Pesan:</span>
                                    <span class="font-bold">{{ Auth::user()->posts_count ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Likes didapat:</span>
                                    <span class="font-bold text-green-600">{{ Auth::user()->reputation_score ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Followers:</span>
                                    <span class="font-bold text-blue-600">{{ Auth::user()->followers()->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-9 space-y-6">
                    
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Ringkasan Profil</h3>
                            <span class="bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">ONLINE</span>
                        </div>

                        <div class="p-6 flex flex-col md:flex-row gap-6 items-start">
                            <div class="flex-shrink-0 text-center">
                                <div class="w-24 h-24 rounded border-4 border-slate-200 shadow-sm overflow-hidden mb-2 mx-auto">
                                    <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                                </div>
                                <a href="{{ route('profile.edit') }}" class="text-xs text-blue-600 hover:underline">Ubah avatar</a>
                            </div>
                            <div class="flex-1 space-y-4">
                                <div>
                                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                                        {{ Auth::user()->name }}
                                        <span class="inline-flex items-center justify-center px-2 py-1 rounded bg-slate-200 text-slate-600 text-[10px] font-bold border border-slate-300 uppercase leading-none tracking-wider translate-y-[2px]">
                                            {{ Auth::user()->role ?? 'Member' }}
                                        </span>
                                    </h3>
                                    <p class="text-sm text-slate-500">{{ Auth::user()->email }}</p>
                                </div>

                                <div class="bg-slate-50 p-4 rounded border border-slate-200">
                                    <span class="text-xs text-slate-400 uppercase font-bold block mb-2">Bio / Tentang Saya</span>
                                    @if(Auth::user()->bio)
                                        <p class="text-sm text-slate-700 leading-relaxed italic">
                                            "{{ Auth::user()->bio }}"
                                        </p>
                                    @else
                                        <p class="text-sm text-slate-400 italic">
                                            Belum ada bio. 
                                            <a href="{{ route('profile.edit') }}" class="text-blue-600 underline hover:text-blue-800">Tulis sekarang</a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Aktivitas Kontribusi</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs text-slate-500 font-medium">Jejak keaktifan 3 bulan terakhir</span>
                                <div class="flex items-center gap-1 text-[10px] text-slate-400">
                                    <span class="mr-1">Less</span>
                                    <div class="w-3 h-3 bg-slate-100 border border-slate-200"></div>
                                    <div class="w-3 h-3 bg-blue-300"></div>
                                    <div class="w-3 h-3 bg-blue-500"></div>
                                    <div class="w-3 h-3 bg-blue-700"></div>
                                    <div class="w-3 h-3 bg-indigo-900"></div>
                                    <span class="ml-1">More</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-between gap-1 overflow-x-auto pb-2" style="scrollbar-width: none;">
                                @php
                                    $counter = 0;
                                @endphp
                                @for ($week = 0; $week < 13; $week++)
                                    <div class="flex flex-col gap-1.5">
                                        @for ($day = 0; $day < 7; $day++)
                                            @php
                                                $level = $calendar[$counter] ?? 0; 
                                                // Styling dari Dashboard 2
                                                $colorClass = match($level) {
                                                    0 => 'bg-slate-100 border border-slate-200',
                                                    1 => 'bg-blue-300 border-transparent',
                                                    2 => 'bg-blue-500 border-transparent',
                                                    3 => 'bg-blue-700 border-transparent',
                                                    4 => 'bg-indigo-900 border-transparent',
                                                    default => 'bg-slate-100 border border-slate-200',
                                                };
                                                $tooltip = ($level > 0) ? "$level kontribusi" : "Tidak ada aktivitas";
                                                $counter++;
                                            @endphp
                                            <div class="w-3.5 h-3.5 rounded-[2px] {{ $colorClass }}" title="{{ $tooltip }}"></div>
                                        @endfor
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Notifikasi Terbaru</h3>
                        </div>
                        <div class="divide-y divide-slate-200">
                            <div class="p-10 text-center">
                                <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                </div>
                                <p class="text-slate-900 font-bold mb-1">Tidak ada notifikasi baru.</p>
                                <p class="text-sm text-slate-500">Cobalah memposting di forum untuk memulai diskusi.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>