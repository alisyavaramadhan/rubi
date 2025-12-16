<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('tags.index') }}" class="hover:text-blue-600 transition">Tags</a>
            <span>/</span>
            <span class="font-bold text-slate-800">#{{ $tag->name }}</span>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="bg-indigo-900 rounded-2xl p-8 mb-8 relative overflow-hidden text-white shadow-lg">
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
                <div class="relative z-10 text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-extrabold mb-2">#{{ $tag->name }}</h1>
                        <p class="text-indigo-200">Menampilkan semua diskusi yang ditandai dengan label ini.</p>
                    </div>
                    <div class="bg-white/10 px-6 py-3 rounded-xl backdrop-blur-sm border border-white/10">
                        <span class="block text-2xl font-bold text-center">{{ $threads->count() }}</span>
                        <span class="text-xs text-indigo-200 uppercase tracking-wider">Total Diskusi</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3 space-y-4">
                    @if($threads->count() > 0)
                        @foreach($threads as $thread)
                            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 group cursor-pointer">
                                <div class="flex items-start gap-4">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <a href="{{ route('categories.show', $thread->category->slug) }}" class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-wide hover:bg-blue-600 hover:text-white transition">
                                                {{ $thread->category->name }}
                                            </a>
                                            <span class="text-xs text-slate-400">&bull; {{ $thread->created_at->diffForHumans() }}</span>
                                        </div>

                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-1 mb-1">
                                            <a href="{{ route('threads.show', $thread->slug) }}">{{ $thread->title }}</a>
                                        </h3>
                                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed mb-3">
                                            {{ Str::limit(strip_tags($thread->body), 150) }}
                                        </p>

                                        <div class="flex items-center gap-4 text-xs font-bold text-slate-400 border-t border-slate-50 pt-3">
                                            <div class="flex items-center gap-2">
                                                <img src="{{ $thread->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($thread->user->name).'&background=random' }}" class="w-5 h-5 rounded-full">
                                                <span class="text-slate-600">{{ $thread->user->name }}</span>
                                            </div>
                                            <span class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                {{ $thread->posts_count ?? 0 }}
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                {{ $thread->views_count }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 border-dashed">
                            <p class="text-slate-500">Belum ada diskusi dengan tag ini.</p>
                        </div>
                    @endif

                    <div class="mt-8">
                        {{ $threads->links() }}
                    </div>
                </div>

                
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 sticky top-6">
                        <h4 class="font-bold text-slate-800 mb-3 text-sm uppercase tracking-wide">Tag Lainnya</h4>
                        <div class="flex flex-wrap gap-2">
                             
                             <a href="{{ route('tags.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua Tags &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>