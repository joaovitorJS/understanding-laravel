<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(string $id, Request $request)
    {
        // $this->authorize('comment', Lesson::find($id));
        $validated = $request->validate([
            'comment' => 'required|min:3|max:100',
        ], [], ['comment' => 'comentário']);

        Comment::create([
            'user_id' => Auth::id(),
            'lesson_id' => $id,
            'content' => $validated['comment'],
        ]);

        return back()->withFragment('comment')->with('success', 'Comentário cadastrado com sucesso!');
    }
}
