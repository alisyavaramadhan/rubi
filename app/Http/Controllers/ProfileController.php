<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\Contribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

 public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Validasi data standar (Nama & Email)
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // --- LOGIKA UPLOAD AVATAR ---
        if ($request->hasFile('avatar')) {
            // 1. Validasi File (Harus Gambar, Maks 2MB)
            $request->validate([
                'avatar' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // 2. Hapus avatar lama jika ada (dan bukan file default/kosong)
            if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            // 3. Simpan file baru ke folder 'avatars' di storage public
            $path = $request->file('avatar')->store('avatars', 'public');

            // 4. Update path di database user
            $user->avatar_path = $path;
        }
        // -----------------------------

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Tampilkan Profil Publik User Lain
     */
    public function show(User $user): View
    {
        // Load data tambahan biar gak berat (N+1 Problem)
        $user->loadCount(['threads', 'posts', 'followers', 'following']);
        
        // Ambil thread terbaru user
        $threads = $user->threads()->latest()->take(10)->get();
        
        // Cek status follow
        $isFollowing = false;
        if (Auth::check()) {
            $isFollowing = $user->followers()->where('follower_id', Auth::id())->exists();
        }

        // Logika Kalender Kontribusi (Untuk ditampilkan di profil)
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(90);
        
        $contributions = Contribution::where('user_id', $user->id)
            ->whereDate('created_at', '>=', $startDate)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->created_at->format('Y-m-d') => $item->value];
            });

        $calendar = [];
        for ($i = 0; $i <= 90; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $calendar[] = $contributions[$date] ?? 0;
        }
        
        return view('profile.show', [
            'user' => $user,
            'threads' => $threads,
            'isFollowing' => $isFollowing,
            'calendar' => $calendar,
        ]);
    }

    public function settings(Request $request): View
    {
        return view('profile.settings', [
            'user' => $request->user(),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}