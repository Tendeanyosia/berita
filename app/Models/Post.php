<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model {
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug',
        'content', 'thumbnail', 'excerpt',
        'status', 'published_at', 'views'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function boot() {
        parent::boot();
        static::creating(function ($post) {
            $post->slug = Str::slug($post->title);
            if (empty($post->excerpt)) {
                $post->excerpt = Str::limit(strip_tags($post->content), 150);
            }
        });
        static::updating(function ($post) {
            $post->slug = Str::slug($post->title);
            if (empty($post->excerpt)) {
                $post->excerpt = Str::limit(strip_tags($post->content), 150);
            }
        });
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($query) {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeByCategory($query, $slug) {
        return $query->whereHas('category', fn($q) => $q->where('slug', $slug));
    }

    public function getThumbnailUrlAttribute() {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('images/default-thumbnail.jpg');
    }
}