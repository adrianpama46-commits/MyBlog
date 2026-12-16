<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function store(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('user', 'id')->whereNull('deleted_at')],
            'body' => 'required|string|max:1000',
        ]);

        $blog->comments()->create($data);

        return back()->with('success', 'Comment posted');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted');
    }
}
