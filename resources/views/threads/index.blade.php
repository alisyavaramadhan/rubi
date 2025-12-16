<x-app-layout>
    
    <div class="bg-white border-b border-slate-200 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-50 rounded-full blur-3xl opacity-50 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Forum Diskusi</h1>
                    <p class="text-slate-500 mt-2 text-sm md:text-base max-w-2xl">
                        Tempat bertanya, berbagi ide, dan berdiskusi dengan komunitas.
                    </p>
                </div>
                
                
                <div class="w-full md:w-auto relative group">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-xl blur opacity-20 group-hover:opacity-40 transition duration-200"></div>
                    <form action="{{ route('threads.index') }}" method="GET" class="relative flex items-center bg-white rounded-xl">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari topik diskusi..." 
                               class="w-full md:w-80 pl-10 pr-4 py-3 rounded-xl border-slate-200 bg-white focus:border-blue-500 focus:ring-blue-500 transition-all shadow-sm text-sm font-medium placeholder:text-slate-400">
                        <div class="absolute left-3.5 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                
                <div class="lg:col-span-3 space-y-6">
                    
                    
                    <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200 flex flex-wrap gap-1 items-center justify-between">
                        <div class="flex gap-1">
                            <a href="{{ route('threads.index') }}" 
                               class="px-4 py-2 text-xs font-bold rounded-xl transition {{ !request('filter') ? 'text-blue-700 bg-blue-50 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                Terbaru
                            </a>
                            <a href="{{ route('threads.index', ['filter' => 'popular']) }}" 
                               class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('filter') == 'popular' ? 'text-blue-700 bg-blue-50 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                Populer
                            </a>
                            <a href="{{ route('threads.index', ['filter' => 'unanswered']) }}" 
                               class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('filter') == 'unanswered' ? 'text-blue-700 bg-blue-50 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                Belum Dijawab
                            </a>
                        </div>
                        
                        <div class="hidden sm:block px-4 text-xs text-slate-400 font-bold uppercase tracking-wider">
                            {{ $threads->total() }} Diskusi
                        </div>
                    </div>

                    
                    <div class="space-y-4">
                        @forelse($threads as $thread)
                            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 group relative overflow-hidden">
                                
                                
                                @if($thread->is_solved)
                                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-500"></div>
                                @endif

                                <div class="flex items-start gap-4">
                                    
                                    <a href="{{ route('profile.show', $thread->user) }}" class="flex-shrink-0 relative hover:opacity-80 transition pt-1">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($thread->user->name) }}&background=random" class="w-10 h-10 rounded-full border border-slate-100 shadow-sm">
                                    </a>
                                    
                                    <div class="flex-1 min-w-0">
                                        
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <a href="{{ route('categories.show', $thread->category->slug) }}" class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 uppercase tracking-wide hover:bg-blue-600 hover:text-white hover:border-blue-600 transition">
                                                {{ $thread->category->name }}
                                            </a>

                                            @if($thread->is_solved)
                                                <span class="flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-green-50 text-green-700 border border-green-200 uppercase tracking-wide">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Solved
                                                </span>
                                            @endif
                                            
                                            <span class="text-xs text-slate-400 font-medium ml-auto sm:ml-0">&bull; {{ $thread->created_at->diffForHumans() }}</span>
                                        </div>

                                        
                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-1 mb-1 leading-snug">
                                            <a href="{{ route('threads.show', $thread->slug) }}">
                                                <span class="absolute inset-0"></span> 
                                                {{ $thread->title }}
                                            </a>
                                        </h3>
                                        
                                        
                                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed mb-3">
                                            {{ Str::limit(strip_tags($thread->body), 150) }}
                                        </p>

                                        
                                        <div class="flex items-center justify-between pt-3 border-t border-slate-50 relative z-10">
                                            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                                <span>Oleh 
                                                    <a href="{{ route('profile.show', $thread->user) }}" class="text-slate-700 font-bold hover:text-blue-600 hover:underline transition">
                                                        {{ $thread->user->name }}
                                                    </a>
                                                </span>
                                            </div>
                                            
                                            <div class="flex items-center gap-4 text-xs font-bold text-slate-400">
                                                <span class="flex items-center gap-1 group-hover:text-blue-600 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                    {{ $thread->replies_count }}
                                                </span>
                                                <span class="flex items-center gap-1 group-hover:text-blue-600 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    {{ $thread->views_count }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 border-dashed">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 mb-2">Tidak ada diskusi ditemukan</h3>
                                <p class="text-slate-500 text-sm mb-6 max-w-xs mx-auto">Coba cari dengan kata kunci lain atau mulai topik baru.</p>
                                <a href="{{ route('threads.create') }}" class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-500/30">
                                    Buat Thread Baru
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $threads->links() }}
                    </div>
                </div>

                
                <div class="lg:col-span-1 space-y-6">
                    <a href="{{ route('threads.create') }}" class="block w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-center rounded-xl shadow-lg shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all text-sm uppercase tracking-wide">
                        + Buat Diskusi Baru
                    </a>

                    
                    <div class="bg-blue-50/50 rounded-2xl border border-blue-100 p-5 backdrop-blur-sm">
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-blue-100 rounded-lg text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-blue-900 mb-1">Tips Komunitas</h3>
                                <p class="text-xs text-blue-700 leading-relaxed">
                                    Gunakan judul yang spesifik agar mudah ditemukan. Pilih kategori yang relevan untuk mendapatkan jawaban lebih cepat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>