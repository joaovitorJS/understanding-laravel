<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReplyController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reply' => 'required|min:3|max:100',
            'commentId' => 'required',
        ], [], [
            'reply' => 'de resposta',
        ]);

        Reply::create([
            'user_id' => Auth::id(),
            'comment_id' => $validated['commentId'],
            'content' => $validated['reply'],
        ]);

        return response()->json('Replied successfully');
    }
}
