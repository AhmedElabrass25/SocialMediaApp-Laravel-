<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function getAllComments(Request $request, $postId)
    {
        $post = Post::findorFail($postId);
        // Get all comments for the post with user details 
        $comments = $post->comments()->with('user')->latest()->get();
        return response()->json(['message' => 'Get All Comments Successfully', 'comments' => $comments], 201);
    }

    public function addComment(Request $request, $postId)
    {
        // Validate request
        $data = $request->validate([
            'body' => 'required|string|max:2000',
        ]);
        $post = Post::findOrFail($postId);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);
        $comment->load('user'); //get comment with user details


        return response()->json(['message' => 'Comment added successfully', 'comment' => $comment], 201);
    }
    public function deleteComment(Request $request, $commentId)
    {
        $comment = Comment::findorFail($commentId);
        // Check if the authenticated user is the owner of the comment
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $comment->delete();
        return response()->json(['message' => 'Comment deleted successfully'], 200);
    }
}
