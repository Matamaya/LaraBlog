<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{

    public function store(Request $request, Post $post)
    {
        $comment = new Comment();
        $comment->content = $request->input('content');
        $comment->author_id = Auth::id();
        $post->comments()->save($comment);
        return back();
    }
}
