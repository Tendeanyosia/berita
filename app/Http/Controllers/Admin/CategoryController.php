<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller {
    public function index() {
        $categories = Category::withCount('posts')->latest()->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name',
            'color' => 'required|string',
        ]);
        Category::create([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'color' => $request->color,
        ]);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $kategori) {
        $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name,' . $kategori->id,
            'color' => 'required|string',
        ]);
        $kategori->update([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'color' => $request->color,
        ]);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $kategori) {
        if ($kategori->posts()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                             ->with('error', 'Kategori tidak bisa dihapus karena masih ada berita.');
        }
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}