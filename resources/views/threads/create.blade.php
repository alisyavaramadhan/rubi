<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-slate-900 rounded-t-2xl px-8 py-6 shadow-lg relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 opacity-20"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-white tracking-tight">Buat Diskusi Baru</h2>
                        <p class="text-blue-200 text-sm mt-1">Mulai percakapan dengan komunitas RUBI.</p>
                    </div>
                    <div class="hidden sm:block p-3 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-b-2xl shadow-xl border-x border-b border-slate-200 overflow-hidden">
                <form method="POST" action="{{ route('threads.store') }}" class="p-8 space-y-8" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-bold text-slate-700 mb-2">Judul Diskusi <span class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Contoh: Bagaimana cara install Laravel di Ubuntu?"
                                class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all placeholder:text-slate-400 font-medium">
                            @error('title') <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="body" class="block text-sm font-bold text-slate-700 mb-2">Isi Konten <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <textarea name="body" id="body" rows="12" required placeholder="Tulis detail pertanyaan atau diskusimu di sini..."
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all placeholder:text-slate-400 resize-y font-normal leading-relaxed"></textarea>
                                <div class="absolute bottom-3 right-3 text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                                </div>
                            </div>
                            @error('body') <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="mt-4">
                        <label for="image" class="block text-sm font-bold text-slate-700 mb-2">Upload Gambar (Opsional)</label>
                        <input type="file" name="image" id="image" class="block w-full text-sm text-slate-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100 transition
                        "/>
                        @error('image') <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                    </div>
                    </div>

                    <hr class="border-slate-100">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label for="category_id" class="block text-sm font-bold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="category_id" id="category_id" required 
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all appearance-none cursor-pointer">
                                    <option value="" disabled selected>Pilih Kategori...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                            @error('category_id') <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-bold text-slate-700 mb-2">Tipe Thread</label>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="discussion" class="peer sr-only" {{ old('type', 'discussion') == 'discussion' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center text-xs font-bold text-slate-600 hover:bg-slate-100 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600 transition-all">
                                        Diskusi
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="poll" class="peer sr-only" {{ old('type') == 'poll' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center text-xs font-bold text-slate-600 hover:bg-slate-100 peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-600 transition-all">
                                        Polling
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="event" class="peer sr-only" {{ old('type') == 'event' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center text-xs font-bold text-slate-600 hover:bg-slate-100 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-600 transition-all">
                                        Event
                                    </div>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div>
                        <label for="tags" class="block text-sm font-bold text-slate-700 mb-2">Tags <span class="text-slate-400 font-normal text-xs">(Opsional)</span></label>
                        <select name="tags[]" id="tags" multiple class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all h-32">
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-slate-500 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Tahan tombol <span class="font-bold bg-slate-200 px-1 rounded text-slate-700">Ctrl</span> (Windows) atau <span class="font-bold bg-slate-200 px-1 rounded text-slate-700">Cmd</span> (Mac) untuk memilih lebih dari satu tag.
                        </p>
                    </div>

                    <div class="pt-6 flex items-center justify-end gap-4 border-t border-slate-100">
                        <a href="{{ route('threads.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all">
                            Terbitkan Thread
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>