<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

class BeritaController extends Controller {
    public function index() {
        $posts = Post::with(['category', 'user'])
                     ->published()
                     ->latest('published_at')
                     ->paginate(9);
        $categories  = Category::withCount(['posts' => fn($q) => $q->published()])->get();
        $featured    = Post::with(['category'])->published()->latest('published_at')->first();
        return view('public.home', compact('posts', 'categories', 'featured'));
    }

    public function byCategory($slug) {
        $category = Category::where('slug', $slug)->firstOrFail();
        $posts    = Post::with(['category', 'user'])
                        ->published()
                        ->byCategory($slug)
                        ->latest('published_at')
                        ->paginate(9);
        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->get();
        return view('public.home', compact('posts', 'categories', 'category'));
    }

    public function show($slug) {
        $post = Post::with(['category', 'user'])
                    ->published()
                    ->where('slug', $slug)
                    ->firstOrFail();

        $post->increment('views');

        $related = Post::with('category')
                       ->published()
                       ->where('category_id', $post->category_id)
                       ->where('id', '!=', $post->id)
                       ->latest('published_at')
                       ->take(3)
                       ->get();

        return view('public.berita.show', compact('post', 'related'));
    }
}