<x-app-layout>
    <div class="min-h-screen bg-slate-50">
        
        
        <div class="bg-slate-900 text-white pb-32 pt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <h1 class="text-3xl font-extrabold tracking-tight">Admin Dashboard</h1>
                    <a href="{{ route('home') }}" class="text-sm font-bold text-slate-300 hover:text-white transition flex items-center gap-2">
                        &larr; Kembali ke Forum
                    </a>
                </div>
                
                
                
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Total Users</span>
                        <span class="text-3xl font-extrabold">{{ \App\Models\User::count() }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Total Threads</span>
                        <span class="text-3xl font-extrabold">{{ \App\Models\Thread::count() }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Total Tags</span>
                        <span class="text-3xl font-extrabold">{{ \App\Models\Tag::count() }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Pending Reports</span>
                        <span class="text-3xl font-extrabold text-yellow-400">{{ \App\Models\Report::where('status', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20">
            
            
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                
                <div class="col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                        <div class="p-5 border-b border-slate-100 bg-slate-50">
                            <h3 class="font-bold text-slate-800">Menu Manajemen</h3>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition group">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex-shrink-0 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">Users & Roles</span>
                                    <span class="text-xs text-slate-500">Kelola member & moderator</span>
                                </div>
                            </a>
                            <a href="{{ route('admin.tags.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition group">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex-shrink-0 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">Tags / Topik</span>
                                    <span class="text-xs text-slate-500">Buat tag baru untuk diskusi</span>
                                </div>
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition group">
                                <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex-shrink-0 flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">Laporan</span>
                                    <span class="text-xs text-slate-500">Moderasi konten bermasalah</span>
                                </div>
                            </a>
                            <a href="{{ route('admin.requests.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition group">
                                <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex-shrink-0 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">Saran Kategori</span>
                                    <span class="text-xs text-slate-500">Lihat masukan user</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8 text-center min-h-[200px] flex flex-col justify-center items-center">
                        <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">System Status: Healthy</h3>
                        <p class="text-slate-500 mt-2 max-w-md mx-auto">Semua layanan berjalan lancar. Tidak ada antrian moderasi yang kritis.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>