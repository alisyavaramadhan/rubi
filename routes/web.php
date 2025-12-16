<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModeratorController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ====================================================
// 1. PUBLIC ROUTES (Bisa diakses tanpa login)
// ====================================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'pages.about')->name('about');

// Search & Explorations
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::post('/categories/request', [CategoryController::class, 'storeRequest'])->name('categories.request')->middleware(['auth', 'verified']);
Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
Route::get('/tags/{tag:slug}', [TagController::class, 'show'])->name('tags.show');
Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');
Route::get('/badges/{badge}', [BadgeController::class, 'show'])->name('badges.show');

// Threads Public Read
Route::get('/threads', [ThreadController::class, 'index'])->name('threads.index');
Route::get('/threads/{thread:slug}', [ThreadController::class, 'show'])->name('threads.show');


// ====================================================
// 2. AUTHENTICATED ROUTES (Harus Login)
// ====================================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    
    // User Public Profile
    Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('follow.destroy');

    // Thread Operations (Create, Edit, Delete)
    Route::get('/threads/create/new', [ThreadController::class, 'create'])->name('threads.create'); 
    Route::post('/threads', [ThreadController::class, 'store'])->name('threads.store');
    Route::get('/threads/{thread:slug}/edit', [ThreadController::class, 'edit'])->name('threads.edit');
    Route::patch('/threads/{thread:slug}', [ThreadController::class, 'update'])->name('threads.update');
    Route::delete('/threads/{thread:slug}', [ThreadController::class, 'destroy'])->name('threads.destroy');

    // Posts (Comments)
    Route::post('/threads/{thread:slug}/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Interactive Features (Vote, Report)
    Route::post('/votes', [VoteController::class, 'store'])->name('votes.store');
    Route::delete('/votes', [VoteController::class, 'destroy'])->name('votes.destroy');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // Polls & Events
    Route::post('/threads/{thread:slug}/poll', [PollController::class, 'store'])->name('polls.store');
    Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->name('polls.vote');
    Route::post('/threads/{thread:slug}/event', [EventController::class, 'store'])->name('events.store');
    Route::post('/events/{event}/rsvp', [EventController::class, 'rsvp'])->name('events.rsvp');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Messages (DM)
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
    
});


// ====================================================
// 3. MODERATOR ROUTES (INI YANG MEMPERBAIKI ERROR KAMU)
// ====================================================
// Menggunakan middleware class langsung agar lebih aman dari error alias
Route::middleware(['auth', 'verified', \App\Http\Middleware\EnsureUserIsModerator::class])->group(function () {
    
    // Dashboard & Laporan
    Route::get('/moderator', [ModeratorController::class, 'index'])->name('moderator.dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');

    // Aksi Eksekusi (Ban & Hapus) - Pastikan nama ini SAMA PERSIS dengan di view
    Route::patch('/moderator/users/{user}/ban', [ModeratorController::class, 'banUser'])->name('moderator.users.ban');
    
    Route::delete('/moderator/threads/{thread}', [ModeratorController::class, 'deleteThread'])
        ->name('moderator.threads.destroy'); // <--- Ini route yang dibilang "not defined" tadi
        
    Route::delete('/moderator/posts/{post}', [ModeratorController::class, 'deletePost'])
        ->name('moderator.posts.destroy');
    Route::patch('/moderator/users/{user}/unban', [ModeratorController::class, 'unbanUser'])
    ->name('moderator.users.unban');
});


// ====================================================
// 4. ADMIN ROUTES
// ====================================================
Route::middleware(['auth', 'verified', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
    Route::patch('/users/{user}/ban', [AdminUserController::class, 'toggleBan'])->name('users.ban');

    // Tag Management
    Route::get('/tags', [AdminTagController::class, 'index'])->name('tags.index');
    Route::post('/tags', [AdminTagController::class, 'store'])->name('tags.store');
    Route::delete('/tags/{tag}', [AdminTagController::class, 'destroy'])->name('tags.destroy');
    
    // Category Requests
    Route::get('/requests', [\App\Http\Controllers\Admin\AdminCategoryRequestController::class, 'index'])->name('requests.index');
});
Route::get('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth');
// Auth Routes (Login, Register, dll)
require __DIR__.'/auth.php';