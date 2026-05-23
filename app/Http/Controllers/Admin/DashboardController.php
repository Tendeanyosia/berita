<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'total_posts'     => Post::count(),
            'published'       => Post::where('status', 'published')->count(),
            'draft'           => Post::where('status', 'draft')->count(),
            'total_kategori'  => Category::count(),
            'total_user'      => User::count(),
        ];
        $latest = Post::with(['category', 'user'])
                      ->latest()
                      ->take(5)
                      ->get();
        return view('admin.dashboard', compact('stats', 'latest'));
    }
}