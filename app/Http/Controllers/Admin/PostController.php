<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Post::with(['category', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts      = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        return view('admin.berita.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.berita.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'required|in:draft,published,archived',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'excerpt'     => 'nullable|string|max:300',
        ]);

        $data             = $request->only(['title', 'content', 'category_id', 'status', 'excerpt']);
        $data['user_id']  = auth()->id();
        $data['slug']     = Str::slug($request->title);

        if ($request->status === 'published') {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if (empty($data['excerpt'])) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 150);
        }

        Post::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dibuat!');
    }

    public function show(Post $berita)
    {
        return redirect()->route('admin.berita.edit', $berita);
    }

    public function edit(Post $berita)
    {
        // Super admin bisa edit semua, editor hanya miliknya sendiri
        if (!auth()->user()->isSuperAdmin() && $berita->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit berita ini.');
        }

        $categories = Category::all();
        return view('admin.berita.edit', compact('berita', 'categories'));
    }

    public function update(Request $request, Post $berita)
    {
        // Super admin bisa update semua, editor hanya miliknya sendiri
        if (!auth()->user()->isSuperAdmin() && $berita->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah berita ini.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'required|in:draft,published,archived',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'excerpt'     => 'nullable|string|max:300',
        ]);

        $data         = $request->only(['title', 'content', 'category_id', 'status', 'excerpt']);
        $data['slug'] = Str::slug($request->title);

        if ($request->status === 'published' && !$berita->published_at) {
            $data['published_at'] = now();
        }

        if ($request->status !== 'published') {
            $data['published_at'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($berita->thumbnail) {
                Storage::disk('public')->delete($berita->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if (empty($data['excerpt'])) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 150);
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Post $berita)
    {
        // Hanya super admin yang bisa menghapus
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya super admin yang bisa menghapus berita.');
        }

        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}