<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Locomotive;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Locomotive $locomotive)
    {
        $request->validate([
            'body' => 'required|max:1000',
        ]);

        $comment = new Comment($request->only('body'));
        $comment->user_id = $request->user()->id;

        $locomotive->comments()->save($comment);

        return redirect()->route('locomotives.show', $locomotive)->with('status', 'Комментарий добавлен');
    }
}
