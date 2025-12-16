<x-app-layout>
    <div class="bg-[#1e293b] text-white py-4 shadow-md relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight tracking-wide">
                {{ __('Edit Profile') }}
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
                            
                            <a href="#" class="px-4 py-3 text-sm font-bold text-blue-600 bg-blue-50 border-l-4 border-blue-600 transition">
                                Edit Profile
                            </a>

                            <a href="{{ route('profile.settings') }}" class="px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent transition">
                                Account Settings
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-9 space-y-6">
                            @include('profile.partials.update-profile-information-form')
                            @include('profile.partials.update-password-form')
                            @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>
    </div>
</x-app-layout>