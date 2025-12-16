<x-app-layout>
    <div class="relative bg-white border-b border-blue-100 overflow-hidden">
        <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-0 translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-8">
                <div class="inline-flex items-center gap-2 py-1 px-3 rounded-full bg-blue-50 text-blue-600 text-[10px] font-bold tracking-wide mb-3 border border-blue-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                    Community Forum
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-3 leading-tight">
                    Temukan Jawaban di <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">RUBI</span>
                </h1>
                <p class="text-slate-500 text-base md:text-lg mb-6 leading-relaxed">
                    Bergabunglah dengan ribuan anggota komunitas untuk berdiskusi dan berbagi wawasan.
                </p>
                <div class="flex justify-center gap-3">
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-blue-600 text-white text-sm rounded-lg font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 hover:-translate-y-0.5 transition duration-300">
                        Mulai Diskusi
                    </a>
                    <a href="{{ route('categories.index') }}" class="px-6 py-2 bg-white text-slate-700 text-sm border border-slate-200 rounded-lg font-bold hover:bg-slate-50 transition duration-300">
                        Semua Kategori
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                
                <div class="bg-white/80 backdrop-blur-sm px-6 py-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-green-200 transition-all duration-300">
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block mb-1">Members</span>
                        <span class="text-3xl font-extrabold text-slate-800">{{ number_format($totalMembers) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-green-600 bg-green-50 px-2.5 py-1 rounded-full font-bold border border-green-100">Total</span>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-sm px-6 py-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-amber-200 transition-all duration-300">
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block mb-1">Threads</span>
                        <span class="text-3xl font-extrabold text-slate-800">{{ number_format($totalThreads) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full font-bold border border-amber-100">Topics</span>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-indigo-600 to-blue-600 px-6 py-5 rounded-2xl shadow-lg shadow-blue-500/20 text-white flex items-center justify-between relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                    <div class="relative z-10 flex flex-col justify-center h-full">
                        <span class="text-indigo-100 text-[10px] font-bold uppercase tracking-wider block mb-1 opacity-80">Newest Member</span>
                        <span class="text-lg font-bold truncate block max-w-[140px]" title="{{ $newestUser->name ?? '-' }}">
                            {{ $newestUser->name ?? '-' }}
                        </span>
                    </div>
                    
                    <div class="relative z-10 flex flex-col items-end justify-center h-full">
                        <span class="text-[10px] bg-white/20 px-2.5 py-1 rounded-full text-white font-medium backdrop-blur-sm border border-white/10">
                            {{ $newestUser ? $newestUser->created_at->diffForHumans() : '-' }}
                        </span>
                    </div>

                    <div class="absolute -right-2 -bottom-4 opacity-10 transform rotate-12 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="py-8 bg-slate-50 relative" id="forums">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="col-span-1 lg:col-span-9 space-y-8" x-data="{ activeTab: 'Semua' }">
    
    @php
        // Helper untuk styling kategori agar konsisten dengan halaman index
        function getCategoryStyle($slug) {
            $styles = [
                'tech' => ['color' => 'blue', 'icon' => 'cpu', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'group-hover:border-blue-300', 'ring' => 'group-hover:ring-blue-100'],
                'gaming' => ['color' => 'purple', 'icon' => 'joystick', 'bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'group-hover:border-purple-300', 'ring' => 'group-hover:ring-purple-100'],
                'business' => ['color' => 'emerald', 'icon' => 'money', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'group-hover:border-emerald-300', 'ring' => 'group-hover:ring-emerald-100'],
                'automotive' => ['color' => 'red', 'icon' => 'car', 'bg' => 'bg-red-50', 'text' => 'text-red-600', 'border' => 'group-hover:border-red-300', 'ring' => 'group-hover:ring-red-100'],
                'food' => ['color' => 'orange', 'icon' => 'cake', 'bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'border' => 'group-hover:border-orange-300', 'ring' => 'group-hover:ring-orange-100'],
                'travel' => ['color' => 'cyan', 'icon' => 'plane', 'bg' => 'bg-cyan-50', 'text' => 'text-cyan-600', 'border' => 'group-hover:border-cyan-300', 'ring' => 'group-hover:ring-cyan-100'],
                'fashion' => ['color' => 'pink', 'icon' => 'sparkles', 'bg' => 'bg-pink-50', 'text' => 'text-pink-600', 'border' => 'group-hover:border-pink-300', 'ring' => 'group-hover:ring-pink-100'],
                'sports' => ['color' => 'green', 'icon' => 'ball', 'bg' => 'bg-green-50', 'text' => 'text-green-600', 'border' => 'group-hover:border-green-300', 'ring' => 'group-hover:ring-green-100'],
                'art' => ['color' => 'fuchsia', 'icon' => 'palette', 'bg' => 'bg-fuchsia-50', 'text' => 'text-fuchsia-600', 'border' => 'group-hover:border-fuchsia-300', 'ring' => 'group-hover:ring-fuchsia-100'],
                'education' => ['color' => 'indigo', 'icon' => 'book', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'group-hover:border-indigo-300', 'ring' => 'group-hover:ring-indigo-100'],
                'home' => ['color' => 'teal', 'icon' => 'home', 'bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'border' => 'group-hover:border-teal-300', 'ring' => 'group-hover:ring-teal-100'],
                'news' => ['color' => 'slate', 'icon' => 'news', 'bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'group-hover:border-slate-300', 'ring' => 'group-hover:ring-slate-100'],
                'marketplace' => ['color' => 'sky', 'icon' => 'cart', 'bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'border' => 'group-hover:border-sky-300', 'ring' => 'group-hover:ring-sky-100'],
                'lounge' => ['color' => 'amber', 'icon' => 'chat', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'group-hover:border-amber-300', 'ring' => 'group-hover:ring-amber-100'],
            ];
            return $styles[$slug] ?? ['color' => 'slate', 'icon' => 'chat', 'bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'border' => 'group-hover:border-slate-300', 'ring' => 'group-hover:ring-slate-100'];
        }
    @endphp

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Jelajahi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Topik</span>
            </h3>
            <p class="text-slate-500 text-sm mt-1 font-medium">Temukan komunitas yang sesuai dengan minatmu.</p>
        </div>
        
        <div class="flex p-1 bg-slate-100 rounded-xl">
            @foreach(['Semua', 'Teknologi', 'Gaya Hidup', 'Umum'] as $tab)
                <button @click="activeTab = '{{ $tab }}'" 
                        :class="activeTab === '{{ $tab }}' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'" 
                        class="px-4 py-1.5 text-xs font-bold rounded-lg transition-all whitespace-nowrap">
                    {{ $tab }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($categories as $category)
        
        @php
            $style = getCategoryStyle($category->slug);
        @endphp

        <a href="{{ route('categories.show', $category->slug) }}" 
           x-show="activeTab === 'Semua' || activeTab === '{{ $category->group }}'"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="opacity-0 translate-y-2"
           x-transition:enter-end="opacity-100 translate-y-0"
           class="group relative flex items-center gap-5 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 {{ $style['border'] }}">
            
            <div class="w-14 h-14 flex-shrink-0 rounded-2xl flex items-center justify-center transition-all duration-300 {{ $style['bg'] }} {{ $style['text'] }} group-hover:scale-110 group-hover:shadow-md">
                @if($style['icon'] == 'cpu') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                @elseif($style['icon'] == 'joystick') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                @elseif($style['icon'] == 'money') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @elseif($style['icon'] == 'car') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                @elseif($style['icon'] == 'cake') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>
                @elseif($style['icon'] == 'plane') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                @elseif($style['icon'] == 'sparkles') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                @elseif($style['icon'] == 'ball') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                @elseif($style['icon'] == 'palette') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                @elseif($style['icon'] == 'book') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                @elseif($style['icon'] == 'home') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                @elseif($style['icon'] == 'news') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                @elseif($style['icon'] == 'cart') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                @else <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-0.5">
                    <h4 class="text-lg font-bold text-slate-800 group-hover:text-blue-600 transition truncate">
                        {{ $category->name }}
                    </h4>
                    @if($category->threads_count > 1000)
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200 group-hover:bg-white group-hover:text-blue-600 group-hover:border-blue-100 transition">
                        {{ number_format($category->threads_count) }} Topik
                    </span>
                    <span class="text-[10px] text-slate-400 font-medium opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                        Buka &rarr;
                    </span>
                </div>
            </div>
            
        </a>
        @endforeach
        
         <div x-show="$el.parentElement.querySelectorAll('a[x-show]:not([style*=\'display: none\'])').length === 0" style="display: none;" class="col-span-1 md:col-span-2 py-12 text-center bg-white rounded-2xl border border-dashed border-slate-300">
            <p class="text-slate-400 font-medium">Tidak ada kategori di filter ini.</p>
        </div>
    </div>
    
    <div class="text-center pt-2">
         <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-blue-600 transition uppercase tracking-wider group bg-white px-5 py-2.5 rounded-full border border-slate-200 hover:border-blue-200 hover:shadow-md">
            Lihat Semua Kategori
            <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
         </a>
    </div>

</div>

                <div class="col-span-1 lg:col-span-3 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="bg-slate-900 px-5 py-4 relative">
                             <h3 class="text-white font-bold text-xs uppercase relative z-10 flex justify-between items-center tracking-wider">
                                Staff Online
                                <span class="flex h-2 w-2 relative"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span></span>
                            </h3>
                        </div>
                        <div class="p-5 flex flex-col gap-3">
                            @forelse($staffOnline as $staff)
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($staff->name) }}&background=ef4444&color=fff" class="w-8 h-8 rounded-full border border-slate-100">
                                    <div>
                                        <span class="block text-sm font-bold text-slate-800">{{ $staff->name }}</span>
                                        <span class="text-[10px] bg-red-100 text-red-800 px-2 rounded font-medium uppercase">{{ $staff->role }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400">Tidak ada staff online.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                         <h3 class="text-slate-800 font-bold text-xs mb-3 uppercase tracking-wider">Who's Online</h3>
                         <div class="flex flex-wrap gap-2 mb-3">
                            @forelse($membersOnline as $member)
                                <a href="{{ route('profile.show', $member) }}" class="px-2 py-1 bg-slate-100 rounded text-xs text-slate-600 font-bold hover:bg-blue-100 hover:text-blue-600 transition">
                                    {{ $member->name }}
                                </a>
                            @empty
                                <span class="text-xs text-slate-400">Tidak ada member online.</span>
                            @endforelse
                         </div>
                         <p class="text-xs text-slate-400">Total {{ $membersOnline->count() + $staffOnline->count() }} users online.</p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>