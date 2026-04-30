<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    private function react(Blog $blog, string $type)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'unauthenticated'], 401);
        }

        $userId = Auth::id();
        $existing = Like::where('user_id', $userId)->where('blog_id', $blog->id)->first();

        if ($existing) {
            if ($existing->type === $type) {
                $existing->delete();
            } else {
                $existing->update(['type' => $type]);
            }
        } else {
            Like::create(['user_id' => $userId, 'blog_id' => $blog->id, 'type' => $type]);
        }

        $userReaction = Like::where('user_id', $userId)->where('blog_id', $blog->id)->value('type');

        return response()->json([
            'liked'          => $userReaction === 'like',
            'disliked'       => $userReaction === 'dislike',
            'likes_count'    => $blog->likes()->where('type', 'like')->count(),
            'dislikes_count' => $blog->likes()->where('type', 'dislike')->count(),
        ]);
    }

    public function like(Blog $blog)
    {
        return $this->react($blog, 'like');
    }

    public function dislike(Blog $blog)
    {
        return $this->react($blog, 'dislike');
    }
}
