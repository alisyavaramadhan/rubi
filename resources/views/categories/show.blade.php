<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-gray-600 mb-4">{{ $category->description }}</p>
                    @endif
                    @auth
                        <a href="{{ route('threads.create', ['category' => $category->id]) }}" 
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                            New Thread in {{ $category->name }}
                        </a>
                    @endauth
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Threads</h3>

                    @if($threads->count() > 0)
                        <div class="space-y-4">
                            @foreach($threads as $thread)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                @if($thread->is_pinned)
                                                    <span class="text-yellow-500">Pinned</span>
                                                @endif
                                                @if($thread->is_locked)
                                                    <span class="text-red-500">Locked</span>
                                                @endif
                                                <a href="{{ route('threads.show', $thread->slug) }}" 
                                                   class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                                                    {{ $thread->title }}
                                                </a>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-2">
                                                {{ Str::limit(strip_tags($thread->body), 150) }}
                                            </div>
                                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                                <span>by <a href="{{ route('profile.show', $thread->user) }}" 
                                                           class="text-blue-600 hover:underline">{{ $thread->user->name }}</a></span>
                                                <span>{{ $thread->posts_count ?? 0 }} replies</span>
                                                <span>{{ $thread->views_count }} views</span>
                                                <span>{{ $thread->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $threads->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <p class="text-lg mb-2">No threads in this category yet</p>
                            @auth
                                <a href="{{ route('threads.create', ['category' => $category->id]) }}" 
                                   class="text-blue-600 hover:underline">Create the first thread</a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

