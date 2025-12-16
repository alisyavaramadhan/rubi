<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryRequest;
use App\Models\Thread;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function storeRequest(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ], [
            'content.required' => 'Saran kategori wajib diisi.',
            'content.max' => 'Saran kategori tidak boleh lebih dari 500 karakter.',
        ]);

        CategoryRequest::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Saran kategori berhasil dikirim! Terima kasih atas masukan Anda.');
    }
    public function index()
    {
        $categories = Category::withCount('threads')->get()->map(function ($category) {
            $category->active_users = Thread::where('category_id', $category->id)
                ->with('user')
                ->latest()
                ->take(10)
                ->get()
                ->pluck('user')
                ->unique('id')
                ->take(3);
            return $category;
        });
        
        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $threads = Thread::where('category_id', $category->id)
            ->with(['user'])
            ->withCount('posts')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('categories.show', compact('category', 'threads'));
    }
}