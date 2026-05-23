<?php
namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy {
    public function viewAny(User $user): bool {
        return true;
    }

    public function create(User $user): bool {
        return in_array($user->role, ['super_admin', 'editor']);
    }

    public function update(User $user, Post $post): bool {
        if ($user->isSuperAdmin()) return true;
        return $post->user_id === $user->id;
    }

    public function delete(User $user, Post $post): bool {
        return $user->isSuperAdmin();
    }
}