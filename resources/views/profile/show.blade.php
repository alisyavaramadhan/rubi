<x-app-layout>
    <div class="bg-white border-b border-slate-200 relative">
        <div class="h-48 bg-gradient-to-r from-slate-800 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[length:20px_20px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="-mt-16 sm:-mt-20 mb-6 flex flex-col sm:flex-row items-end sm:items-end gap-6">
                
                <div class="relative group">
                    <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-2xl border-4 border-white shadow-lg overflow-hidden bg-white">
                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random&size=128' }}" class="w-full h-full object-cover">
                    </div>
                    @if($user->is_online ?? false)
                        <span class="absolute bottom-2 right-2 w-5 h-5 bg-green-500 border-4 border-white rounded-full"></span>
                    @endif
                </div>

                <div class="flex-1 pb-2 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-extrabold text-slate-900">{{ $user->name }}</h1>
                            <p class="text-slate-500 font-medium">{{ '@' . Str::slug($user->name) }} &bull; Bergabung {{ $user->created_at->format('M Y') }}</p>
                        </div>
                        
                        @auth
                            @if(auth()->id() !== $user->id)
                                <div class="flex items-center gap-3 justify-center sm:justify-start">
                                    <form method="POST" action="{{ $isFollowing ? route('follow.destroy', $user) : route('follow.store', $user) }}">
                                        @csrf
                                        @if($isFollowing) @method('DELETE') @endif
                                        <button type="submit" class="px-6 py-2 rounded-xl font-bold text-sm transition shadow-sm {{ $isFollowing ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-blue-600 text-white hover:bg-blue-700 hover:shadow-blue-500/30' }}">
                                            {{ $isFollowing ? 'Mengikuti' : 'Ikuti' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('messages.show', $user) }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 transition shadow-sm">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-4 space-y-6">
                    <div class="grid grid-cols-2 gap-3 md:gap-4">
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm text-center">
                            <span class="block text-2xl font-extrabold text-slate-900">{{ $user->reputation_score ?? 0 }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Reputasi</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm text-center">
                            <span class="block text-2xl font-extrabold text-slate-900">{{ $user->threads_count }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Threads</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm text-center">
                            <span class="block text-2xl font-extrabold text-slate-900">{{ $user->posts_count }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Replies</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm text-center">
                            <span class="block text-2xl font-extrabold text-slate-900">{{ $user->followers_count }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Followers</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 overflow-hidden">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-800 text-sm">Aktivitas Kontribusi</h3>
                            <span class="text-[10px] text-slate-400">90 Hari Terakhir</span>
                        </div>
                        
                        <div class="flex justify-between gap-1 overflow-x-auto pb-2 no-scrollbar">
                            @php $counter = 0; @endphp
                            @for ($week = 0; $week < 13; $week++) 
                                <div class="flex flex-col gap-1">
                                    @for ($day = 0; $day < 7; $day++)
                                        @php
                                            $val = $calendar[$counter] ?? 0;
                                            
                                            if($val == 0) $colorClass = 'bg-slate-100';
                                            elseif($val <= 2) $colorClass = 'bg-blue-200';
                                            elseif($val <= 5) $colorClass = 'bg-blue-400';
                                            elseif($val <= 10) $colorClass = 'bg-blue-600';
                                            else $colorClass = 'bg-indigo-800';
                                            
                                            $counter++;
                                        @endphp
                                        <div class="w-3 h-3 rounded-[2px] {{ $colorClass }}" title="{{ $val }} kontribusi"></div>
                                    @endfor
                                </div>
                            @endfor
                        </div>

                        <div class="flex items-center justify-end gap-1 mt-2 text-[10px] text-slate-400">
                            <span>Less</span>
                            <div class="w-2 h-2 rounded-[2px] bg-slate-100"></div>
                            <div class="w-2 h-2 rounded-[2px] bg-blue-200"></div>
                            <div class="w-2 h-2 rounded-[2px] bg-blue-400"></div>
                            <div class="w-2 h-2 rounded-[2px] bg-blue-600"></div>
                            <div class="w-2 h-2 rounded-[2px] bg-indigo-800"></div>
                            <span>More</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="p-4 border-b border-slate-100 bg-slate-50">
                            <h3 class="font-bold text-slate-800">Tentang</h3>
                        </div>
                        <div class="p-5">
                            @if($user->bio)
                                <p class="text-slate-600 text-sm leading-relaxed mb-6">{{ $user->bio }}</p>
                            @else
                                <p class="text-slate-400 text-sm italic mb-6">User ini belum menulis bio.</p>
                            @endif
                            
                        </div>
                    </div>

                    @if($user->badges->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="p-4 border-b border-slate-100 bg-slate-50">
                            <h3 class="font-bold text-slate-800">Badges</h3>
                        </div>
                        <div class="p-5">
                            <div class="flex flex-wrap gap-2">
                                @foreach($user->badges as $badge)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white shadow-sm"
                                          style="background-color: {{ $badge->color === 'blue' ? '#3b82f6' : ($badge->color === 'gold' ? '#f59e0b' : '#6366f1') }};">
                                        <span>{{ $badge->icon ?? '' }}</span>
                                        {{ $badge->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                <div class="lg:col-span-8 space-y-6">
                    <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Aktivitas Terakhir
                    </h3>

                    @if($threads->count() > 0)
                        <div class="space-y-4">
                            @foreach($threads as $thread)
                                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300 transition group">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs font-bold text-slate-400">Membuat thread di</span>
                                                <a href="{{ route('categories.show', $thread->category->slug) }}" class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded hover:bg-blue-100 transition">
                                                    {{ $thread->category->name }}
                                                </a>
                                            </div>
                                            <a href="{{ route('threads.show', $thread->slug) }}" class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition">
                                                {{ $thread->title }}
                                            </a>
                                            <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ Str::limit(strip_tags($thread->body), 120) }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-4 text-xs font-medium text-slate-500">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                            {{ $thread->posts_count ?? 0 }} Balasan
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $thread->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white rounded-xl p-12 text-center border border-slate-200 border-dashed">
                            <p class="text-slate-500">User ini belum membuat thread apapun.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>