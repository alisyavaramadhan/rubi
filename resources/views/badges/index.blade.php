<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">
            Koleksi Badge
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-indigo-900 rounded-2xl p-8 mb-8 relative overflow-hidden text-white shadow-xl">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-indigo-700 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-64 h-64 bg-blue-700 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 class="text-2xl font-extrabold mb-2">Hall of Fame</h3>
                        <p class="text-indigo-200 max-w-xl">Kumpulkan badge unik dengan berpartisipasi aktif di forum. Semakin banyak kontribusi, semakin prestisius badge yang Anda dapatkan.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-white/10 p-4 rounded-xl backdrop-blur-sm border border-white/10">
                        <div class="text-center">
                            <span class="block text-2xl font-bold">{{ $badges->count() }}</span>
                            <span class="text-xs text-indigo-200 uppercase tracking-wider">Total Badge</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-8">
                    @if($badges->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($badges as $badge)
                                <a href="{{ route('badges.show', $badge) }}" 
                                   class="group block p-6 border border-slate-200 rounded-2xl hover:border-blue-300 hover:shadow-lg hover:-translate-y-1 transition duration-300 bg-white relative overflow-hidden">
                                    
                                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                                        <svg class="w-24 h-24 transform translate-x-4 -translate-y-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                    </div>

                                    <div class="relative z-10 flex flex-col items-center text-center">
                                        <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-4xl shadow-md mb-4 transition-transform group-hover:scale-110 duration-300" 
                                             style="background-color: {{ $badge->color === 'blue' ? '#3b82f6' : ($badge->color === 'yellow' ? '#eab308' : ($badge->color === 'purple' ? '#a855f7' : ($badge->color === 'gold' ? '#f59e0b' : ($badge->color === 'green' ? '#10b981' : '#6366f1')))) }}; color: white;">
                                            {{ $badge->icon ?? '' }}
                                        </div>
                                        
                                        <h4 class="font-extrabold text-lg text-slate-900 group-hover:text-blue-600 transition">{{ $badge->name }}</h4>
                                        <p class="text-sm text-slate-500 mt-2 mb-4 leading-relaxed line-clamp-2">{{ $badge->description }}</p>
                                        
                                        <div class="mt-auto pt-4 w-full border-t border-slate-100">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 uppercase tracking-wide">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                {{ $badge->users_count }} Pengguna
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-20">
                            <p class="text-slate-500 text-lg">Belum ada badge yang tersedia saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>