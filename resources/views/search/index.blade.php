<x-app-layout>
    {{-- 
        FIX: Ambil parameter 'type' langsung dari request 
        agar tidak error 'Undefined variable' 
    --}}
    @php
        $type = request('type', 'all');
        $query = request('q', ''); 
    @endphp

    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Pencarian</h2>
            
            <form method="GET" action="{{ route('search.index') }}" class="relative max-w-2xl">
                
                <input type="hidden" name="type" value="{{ $type }}">
                
                <input type="text" 
                       name="q" 
                       value="{{ $query }}"
                       placeholder="Cari diskusi, solusi, atau user..."
                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-6 py-4 pl-12 text-slate-900 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all shadow-sm text-lg">
                <div class="absolute left-4 top-5 text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <div class="absolute right-2 top-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold transition shadow-lg shadow-blue-500/30">
                        Cari
                    </button>
                </div>
            </form>

            <div class="flex gap-4 mt-8 border-b border-slate-200">
                <a href="{{ route('search.index', ['q' => $query, 'type' => 'all']) }}" 
                   class="pb-3 text-sm font-bold border-b-2 transition {{ $type === 'all' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                   Semua
                </a>
                <a href="{{ route('search.index', ['q' => $query, 'type' => 'threads']) }}" 
                   class="pb-3 text-sm font-bold border-b-2 transition {{ $type === 'threads' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                   Threads
                </a>
                <a href="{{ route('search.index', ['q' => $query, 'type' => 'users']) }}" 
                   class="pb-3 text-sm font-bold border-b-2 transition {{ $type === 'users' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                   Users
                </a>
            </div>
        </div>
    </div>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if($query)
                <div class="mb-6">
                    <p class="text-slate-500">Menampilkan hasil untuk "<span class="font-bold text-slate-900">{{ $query }}</span>"</p>
                </div>

                
                @if(isset($threads) && $threads->count() > 0)
                    <div class="mb-10">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <span class="bg-blue-100 text-blue-600 px-2 py-0.5 rounded text-xs">Threads</span>
                        </h3>
                        <div class="grid gap-4">
                            @foreach($threads as $thread)
                                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300 transition group cursor-pointer">
                                    <a href="{{ route('threads.show', $thread->slug) }}" class="block">
                                        <h4 class="text-lg font-bold text-blue-600 group-hover:underline mb-2">{{ $thread->title }}</h4>
                                        <p class="text-sm text-slate-500 mb-3 line-clamp-2">{{ Str::limit(strip_tags($thread->body), 200) }}</p>
                                        <div class="flex items-center gap-4 text-xs text-slate-400 font-medium">
                                            <span>Oleh {{ $thread->user->name }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $thread->category->name }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $threads->links() }}
                        </div>
                    </div>
                @endif

                
                @if(isset($users) && $users->count() > 0)
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                             <span class="bg-purple-100 text-purple-600 px-2 py-0.5 rounded text-xs">Users</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($users as $user)
                                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                                    <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-slate-600 font-bold text-lg">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('profile.show', $user) }}" class="font-bold text-slate-900 hover:text-blue-600 transition block">
                                            {{ $user->name }}
                                        </a>
                                        <div class="text-xs text-slate-500 mt-1">
                                            {{ $user->threads_count }} threads &bull; {{ $user->posts_count }} posts
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $users->links() }}
                        </div>
                    </div>
                @endif

                @if((!isset($threads) || $threads->count() === 0) && (!isset($users) || $users->count() === 0))
                    <div class="text-center py-20 bg-white rounded-2xl border border-slate-200 border-dashed">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Tidak ditemukan hasil</h3>
                        <p class="text-slate-500">Coba gunakan kata kunci lain yang lebih umum.</p>
                    </div>
                @endif
            @else
                <div class="text-center py-32 opacity-50">
                    <p class="text-slate-400 font-medium">Ketik sesuatu untuk mulai mencari...</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>