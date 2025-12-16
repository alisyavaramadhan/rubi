<footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 mt-auto relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    
                    <span class="text-2xl font-bold text-white tracking-tight">RUBI</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Ruang Bicara. Tempat berkumpulnya komunitas untuk berdiskusi.
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6">Sumber Daya</h4>
                <ul class="space-y-4 text-sm text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Panduan Komunitas</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Bantuan & FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6">Legal</h4>
                <ul class="space-y-4 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-blue-400 transition">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Terms of Service</a></li>
                </ul>
            </div>

            <div>
                 <h4 class="text-white font-bold mb-6">Stay Updated</h4>
                 <div class="flex gap-2">
                     <input type="email" placeholder="Email kamu" class="bg-slate-800 border-none text-white text-sm rounded-lg w-full focus:ring-1 focus:ring-blue-500">
                     <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg font-bold transition">Go</button>
                 </div>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-xs text-center md:text-left">
                &copy; {{ date('Y') }} RUBI Forum. All rights reserved.
            </p>
        </div>
    </div>
</footer>