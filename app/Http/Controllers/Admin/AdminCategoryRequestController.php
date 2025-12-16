<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoryRequest;
use Illuminate\Http\Request;

class AdminCategoryRequestController extends Controller
{
    public function index()
    {
        $requests = CategoryRequest::with('user')->latest()->paginate(10);
        return view('admin.category_requests.index', compact('requests'));
    }
}
