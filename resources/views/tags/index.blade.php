<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">
            Jelajahi Tags
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-slate-900 mb-3">Topik Populer</h1>
                <p class="text-slate-500">Temukan diskusi spesifik berdasarkan label yang Anda minati.</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-8">
                    @if($tags->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                            @foreach($tags as $tag)
                                <a href="{{ route('tags.show', $tag->slug) }}" 
                                   class="group flex flex-col items-center justify-center p-6 rounded-xl border border-slate-200 hover:border-blue-400 hover:shadow-md hover:-translate-y-1 transition duration-300 bg-slate-50/50 hover:bg-white text-center">
                                    
                                    <span class="text-3xl mb-3 text-slate-300 group-hover:text-blue-500 transition-colors">#</span>
                                    
                                    <h3 class="font-bold text-slate-800 group-hover:text-blue-600 transition truncate w-full">
                                        {{ $tag->name }}
                                    </h3>
                                    
                                    <span class="text-xs font-semibold text-slate-400 mt-1 bg-white px-2 py-0.5 rounded-full border border-slate-200 group-hover:border-blue-100 group-hover:text-blue-500 transition">
                                        {{ $tag->threads_count }} Diskusi
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-20">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            </div>
                            <p class="text-slate-500">Belum ada tags yang dibuat.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>