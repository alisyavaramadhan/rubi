<x-app-layout>
    @php
        function getCategoryDesign($slug) {
            $designs = [
                'tech' => ['color' => 'blue', 'icon' => 'cpu'],
                'gaming' => ['color' => 'purple', 'icon' => 'joystick'],
                'business' => ['color' => 'emerald', 'icon' => 'money'],
                'automotive' => ['color' => 'red', 'icon' => 'car'],
                'food' => ['color' => 'orange', 'icon' => 'cake'],
                'travel' => ['color' => 'cyan', 'icon' => 'plane'],
                'fashion' => ['color' => 'pink', 'icon' => 'sparkles'],
                'sports' => ['color' => 'green', 'icon' => 'ball'],
                'art' => ['color' => 'fuchsia', 'icon' => 'palette'],
                'education' => ['color' => 'indigo', 'icon' => 'book'],
                'home' => ['color' => 'teal', 'icon' => 'home'],
                'news' => ['color' => 'slate', 'icon' => 'news'],
                'marketplace' => ['color' => 'sky', 'icon' => 'cart'],
                'lounge' => ['color' => 'amber', 'icon' => 'chat'],
            ];
            return $designs[$slug] ?? ['color' => 'slate', 'icon' => 'chat'];
        }
    @endphp

    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-0 left-1/3 w-96 h-96 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
    </div>

    <div class="relative z-10 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <span class="inline-block py-1 px-3 rounded-full bg-blue-50 text-blue-600 text-xs font-bold tracking-wide mb-3 border border-blue-100">
                    {{ $categories->count() }} Topics Available
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
                    Jelajahi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Kategori</span>
                </h1>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto mb-8">
                    Dari teknologi hingga hobi, temukan komunitasmu di sini.
                </p>
                
                <div class="max-w-xl mx-auto relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full blur opacity-25 group-hover:opacity-50 transition duration-200"></div>
                    <form action="#" method="GET" class="relative bg-white rounded-full shadow-lg flex items-center p-2 border border-slate-100">
                        <svg class="w-6 h-6 text-slate-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" name="q" placeholder="Cari diskusi (misal: 'Cara merakit PC')..." class="w-full bg-transparent border-none focus:ring-0 text-slate-700 placeholder-slate-400 h-10 ml-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-700 transition shadow-md">Cari</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($categories as $category)
                
                @php
                    $design = getCategoryDesign($category->slug);
                    $color = $design['color'];
                    $icon = $design['icon'];

                    $colors = [
                        'blue'    => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'hover' => 'group-hover:bg-blue-600', 'border' => 'hover:border-blue-300', 'blob' => 'text-blue-500'],
                        'purple'  => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'hover' => 'group-hover:bg-purple-600', 'border' => 'hover:border-purple-300', 'blob' => 'text-purple-500'],
                        'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'hover' => 'group-hover:bg-emerald-600', 'border' => 'hover:border-emerald-300', 'blob' => 'text-emerald-500'],
                        'red'     => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'hover' => 'group-hover:bg-red-600', 'border' => 'hover:border-red-300', 'blob' => 'text-red-500'],
                        'orange'  => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'hover' => 'group-hover:bg-orange-600', 'border' => 'hover:border-orange-300', 'blob' => 'text-orange-500'],
                        'cyan'    => ['bg' => 'bg-cyan-50', 'text' => 'text-cyan-600', 'hover' => 'group-hover:bg-cyan-600', 'border' => 'hover:border-cyan-300', 'blob' => 'text-cyan-500'],
                        'pink'    => ['bg' => 'bg-pink-50', 'text' => 'text-pink-600', 'hover' => 'group-hover:bg-pink-600', 'border' => 'hover:border-pink-300', 'blob' => 'text-pink-500'],
                        'green'   => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'hover' => 'group-hover:bg-green-600', 'border' => 'hover:border-green-300', 'blob' => 'text-green-500'],
                        'fuchsia' => ['bg' => 'bg-fuchsia-50', 'text' => 'text-fuchsia-600', 'hover' => 'group-hover:bg-fuchsia-600', 'border' => 'hover:border-fuchsia-300', 'blob' => 'text-fuchsia-500'],
                        'indigo'  => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'hover' => 'group-hover:bg-indigo-600', 'border' => 'hover:border-indigo-300', 'blob' => 'text-indigo-500'],
                        'teal'    => ['bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'hover' => 'group-hover:bg-teal-600', 'border' => 'hover:border-teal-300', 'blob' => 'text-teal-500'],
                        'slate'   => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'hover' => 'group-hover:bg-slate-600', 'border' => 'hover:border-slate-300', 'blob' => 'text-slate-500'],
                        'sky'     => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'hover' => 'group-hover:bg-sky-600', 'border' => 'hover:border-sky-300', 'blob' => 'text-sky-500'],
                        'amber'   => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'hover' => 'group-hover:bg-amber-600', 'border' => 'hover:border-amber-300', 'blob' => 'text-amber-500'],
                    ][$color];
                @endphp

                <a href="{{ route('categories.show', $category->slug) }}" 
                   class="group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden {{ $colors['border'] }}">
                    
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300 bg-current {{ $colors['blob'] }} blur-xl"></div>

                    <div class="flex items-center justify-between mb-5 relative z-10">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 shadow-sm {{ $colors['bg'] }} {{ $colors['text'] }} {{ $colors['hover'] }} group-hover:text-white">
                            
                            @if($icon == 'cpu') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            @elseif($icon == 'joystick') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            @elseif($icon == 'money') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @elseif($icon == 'car') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @elseif($icon == 'cake') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>
                            @elseif($icon == 'plane') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            @elseif($icon == 'sparkles') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            @elseif($icon == 'ball') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            @elseif($icon == 'palette') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                            @elseif($icon == 'book') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            @elseif($icon == 'home') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            @elseif($icon == 'news') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            @elseif($icon == 'cart') <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            @else <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            @endif
                        </div>

                        <div class="text-right">
                             <span class="block text-2xl font-extrabold text-slate-800">{{ number_format($category->threads_count) }}</span>
                             <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Posts</span>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition truncate">{{ $category->name }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-2 h-10">
                        {{ $category->description ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100/50">
                        <div class="flex -space-x-2">
                            @foreach($category->active_users as $activeUser)
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($activeUser->name) }}&background=random" 
                                     class="w-6 h-6 rounded-full border-2 border-white" 
                                     title="{{ $activeUser->name }}">
                            @endforeach
                            
                            @if($category->active_users->isEmpty())
                                <div class="w-6 h-6 rounded-full bg-slate-200 border-2 border-white flex items-center justify-center text-[8px] text-slate-500">?</div>
                            @endif
                        </div>
                        <span class="text-xs font-bold {{ $colors['text'] }} opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-2 group-hover:translate-y-0">
                            Buka Forum &rarr;
                        </span>
                    </div>
                </a>
                @endforeach
            </div>

             <div class="mt-24 mb-8">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-8 md:p-12 text-center relative overflow-hidden shadow-xl border border-slate-700">
                    
                    
                    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10"></div>
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
                    <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
                    
                    <div class="relative z-10 max-w-2xl mx-auto">
                        <span class="inline-block py-1 px-3 rounded-full bg-slate-700/50 text-blue-300 text-xs font-bold border border-slate-600 mb-4">
                            Feedback Komunitas
                        </span>
                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-4 tracking-tight">Tidak menemukan topik yang dicari?</h3>
                        <p class="text-slate-400 mb-8 text-lg leading-relaxed">
                            Komunitas ini dibangun oleh kita, untuk kita. Jangan ragu untuk mengajukan kategori baru yang menurutmu menarik untuk dibahas bersama.
                        </p>
                        
                        <form action="{{ route('categories.request') }}" method="POST" class="w-full text-left">
                            @csrf
                            <div class="mb-4">
                                <label for="content" class="block text-sm font-medium text-slate-300 mb-2">Ceritakan kategori apa yang kamu inginkan</label>
                                <textarea name="content" id="content" rows="3" class="w-full bg-slate-800 border-slate-700 text-white rounded-xl focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500 @error('content') border-red-500 focus:border-red-500 @enderror" placeholder="Misal: Fotografi, Kuliner Pedas, atau Komunitas PC Builder..." required>{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="mt-2 text-sm text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 px-8 rounded-xl transition shadow-lg shadow-blue-600/25 transform hover:-translate-y-1 w-full justify-center md:w-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Kirim Saran
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
