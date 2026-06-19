<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        return response()->json([
            'comments' => Comment::with(['issue:id,title', 'user:id,username,email'])->latest()->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'issue_id' => ['required', 'exists:issues,id'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $request->user()->comments()->create($data);

        return response()->json([
            'message' => 'Comment created',
            'comment' => $comment->load('user:id,username,email'),
        ], 201);
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorizeCommentUser($request, $comment);

        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update($data);

        return response()->json([
            'message' => 'Comment updated',
            'comment' => $comment->fresh(),
        ]);
    }
    
    public function destroy(Request $request, Comment $comment)
    {
        $this->authorizeCommentUser($request, $comment);
        $comment->delete();

        return response()->json(['message' => 'Comment deleted']);
    }

    private function authorizeCommentUser(Request $request, Comment $comment): void
    {
        abort_if($comment->user_id !== $request->user()->id, 403, 'This comment belongs to another user.');
    }
}
