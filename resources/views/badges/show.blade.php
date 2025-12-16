<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('badges.index') }}" class="hover:text-blue-600 transition">Badges</a>
            <span>/</span>
            <span class="font-bold text-slate-800">{{ $badge->name }}</span>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200 mb-8 relative">
                <div class="absolute top-0 right-0 w-64 h-full bg-gradient-to-l from-slate-50 to-transparent opacity-50"></div>
                <div class="p-8 flex flex-col md:flex-row items-center gap-8 relative z-10">
                    <div class="w-32 h-32 rounded-3xl flex items-center justify-center text-6xl text-white shadow-xl transform rotate-3 hover:rotate-0 transition duration-500"
                         style="background-color: {{ $badge->color === 'blue' ? '#3b82f6' : ($badge->color === 'yellow' ? '#eab308' : ($badge->color === 'purple' ? '#a855f7' : ($badge->color === 'gold' ? '#f59e0b' : ($badge->color === 'green' ? '#10b981' : '#6366f1')))) }};">
                        {{ $badge->icon ?? '' }}
                    </div>
                    <div class="text-center md:text-left flex-1">
                        <h1 class="text-3xl font-extrabold text-slate-900 mb-3">{{ $badge->name }}</h1>
                        <p class="text-lg text-slate-600 leading-relaxed max-w-2xl">{{ $badge->description }}</p>
                        <div class="mt-6 flex items-center justify-center md:justify-start gap-2">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-bold rounded-full border border-slate-200">
                                Rare Item
                            </span>
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full border border-blue-100">
                                {{ $badge->users()->count() }} Pemilik
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-lg text-slate-800">Pengguna dengan Badge ini</h3>
                </div>
                
                <div class="p-6">
                    @if($users->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($users as $user)
                                <a href="{{ route('profile.show', $user) }}" class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-300 hover:shadow-md transition bg-white group">
                                    <div class="w-12 h-12 bg-gradient-to-br from-slate-700 to-slate-900 rounded-full flex items-center justify-center text-white font-bold shadow-sm group-hover:scale-105 transition-transform">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="font-bold text-slate-900 group-hover:text-blue-600 transition truncate">
                                            {{ $user->name }}
                                        </div>
                                        <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                                            <span>{{ $user->reputation_score }} Rep</span>
                                            <span>&bull;</span>
                                            <span>{{ $user->posts_count }} Posts</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $users->links() }}
                        </div>
                    @else
                        <div class="text-center py-16">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-200">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada pengguna yang memiliki badge ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>