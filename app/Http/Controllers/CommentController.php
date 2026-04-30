<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Blog $blog)
    {
        if (!Auth::check()) {
            return redirect()->route('sign-in');
        }

        $request->validate([
            'content' => 'required|min:1|max:1000',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'blog_id' => $blog->id,
            'content' => $request->content,
        ]);

        return redirect()->route('blogs.show', $blog->id);
    }

    public function reply(Request $request, Comment $comment)
    {
        if (!Auth::check()) {
            return redirect()->route('sign-in');
        }

        $request->validate([
            'content' => 'required|min:1|max:1000',
        ]);

        Comment::create([
            'user_id'   => Auth::id(),
            'blog_id'   => $comment->blog_id,
            'parent_id' => $comment->id,
            'content'   => $request->content,
        ]);

        return redirect()->route('blogs.show', $comment->blog_id);
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return redirect()->back();
        }

        $blog_id = $comment->blog_id;
        $comment->delete();

        return redirect()->route('blogs.show', $blog_id);
    }
}
