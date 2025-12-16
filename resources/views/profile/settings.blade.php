<x-app-layout>
    <div class="bg-[#1e293b] text-white py-4 shadow-md relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight tracking-wide">
                Account Settings
            </h2>
        </div>
    </div>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl sticky top-20">
                        <div class="p-4 bg-slate-800 border-b border-slate-700">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Menu</h3>
                        </div>
                        <div class="flex flex-col">
                            <a href="{{ route('dashboard') }}" class="px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent transition">
                                Dashboard
                            </a>
                            <a href="{{ route('profile.edit') }}" class="px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent transition">
                                Edit Profile
                            </a>
                            <a href="#" class="px-4 py-3 text-sm font-bold text-blue-600 bg-blue-50 border-l-4 border-blue-600 transition">
                                Account Settings
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-9 space-y-6">
                    
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Appearance</h3>
                        </div>
                        <div class="p-6 space-y-8">
                            
                            <div class="flex items-center justify-between">
                                <div class="pr-8">
                                    <h4 class="font-bold text-slate-900 text-base">Dark Mode</h4>
                                    <p class="text-sm text-slate-500 mt-1">Ubah tampilan menjadi gelap agar nyaman di mata saat malam hari.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                                    <input type="checkbox" value="" class="sr-only peer">
                                    <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-7 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>

                            <hr class="border-slate-100">
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Notifications</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <p class="text-sm text-slate-500 bg-blue-50 p-4 rounded-2xl border border-blue-100 text-blue-700">
                                Pilih notifikasi apa saja yang ingin kamu terima via email terdaftar.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-start p-3 hover:bg-slate-50 rounded-2xl transition">
                                    <div class="flex items-center h-5">
                                        <input id="notif_replies" type="checkbox" checked class="w-5 h-5 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 text-blue-600">
                                    </div>
                                    <label for="notif_replies" class="ml-3 text-sm cursor-pointer w-full">
                                        <span class="block font-bold text-slate-900">Thread Replies</span>
                                        <span class="block text-slate-500 mt-0.5">Beritahu saya jika ada yang membalas thread saya.</span>
                                    </label>
                                </div>

                                <div class="flex items-start p-3 hover:bg-slate-50 rounded-2xl transition">
                                    <div class="flex items-center h-5">
                                        <input id="notif_mentions" type="checkbox" checked class="w-5 h-5 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 text-blue-600">
                                    </div>
                                    <label for="notif_mentions" class="ml-3 text-sm cursor-pointer w-full">
                                        <span class="block font-bold text-slate-900">Mentions (@username)</span>
                                        <span class="block text-slate-500 mt-0.5">Beritahu saya jika seseorang menyebut nama saya dalam postingan.</span>
                                    </label>
                                </div>

                                <div class="flex items-start p-3 hover:bg-slate-50 rounded-2xl transition">
                                    <div class="flex items-center h-5">
                                        <input id="notif_updates" type="checkbox" class="w-5 h-5 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 text-blue-600">
                                    </div>
                                    <label for="notif_updates" class="ml-3 text-sm cursor-pointer w-full">
                                        <span class="block font-bold text-slate-900">Forum Updates</span>
                                        <span class="block text-slate-500 mt-0.5">Kirim email tentang fitur baru dan berita komunitas RUBI.</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                        <div class="p-4 bg-slate-800 border-b border-slate-700">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider">Privacy & Content</h3>
                        </div>
                        <div class="p-6 space-y-8">
                            
                            <div class="flex items-center justify-between">
                                <div class="pr-8">
                                    <h4 class="font-bold text-slate-900 text-base">Online Status</h4>
                                    <p class="text-sm text-slate-500 mt-1">Izinkan orang lain melihat indikator hijau saat kamu sedang online.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                                    <input type="checkbox" checked value="" class="sr-only peer">
                                    <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-7 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-500"></div>
                                </label>
                            </div>

                            <div>
                                <label class="block font-bold text-sm text-slate-900 mb-2">Content Filter</label>
                                <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-2xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                                    <option selected>Show all content (Default)</option>
                                    <option value="blur">Blur sensitive content (NSFW)</option>
                                    <option value="hide">Hide sensitive content completely</option>
                                </select>
                                <p class="mt-2 text-xs text-slate-500">Pengaturan ini akan mempengaruhi tampilan gambar dan preview thread.</p>
                            </div>
                            
                            <div class="pt-6 border-t border-slate-100 flex justify-end">
                                <button type="button" class="px-6 py-3 bg-blue-600 text-white font-bold text-sm rounded-2xl hover:bg-blue-700 transition shadow-lg flex items-center gap-2 transform active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Save Preferences
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>