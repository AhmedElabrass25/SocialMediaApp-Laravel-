<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggleLike(Request $request, $postId)
    {
        $user = auth()->user();
        $post = Post::findOrFail($postId);
        if ($user->likes()->where('post_id', $postId)->exists()) {

            // If already liked, unlike it
            $user->likes()->where('post_id', $postId)->delete();
            $totalLikes = $post->likes()->count();
            return response()->json(['message' => 'Post unliked successfully', "post_id" => $postId, "liked" => false, "totalLikes" => $totalLikes], 200);
        } else {
            // If not liked, like it
            $user->likes()->create(['post_id' => $postId]);
            $totalLikes = $post->likes()->count();
            return response()->json(['message' => 'Post liked successfully', "post_id" => $postId, "liked" => true, "totalLikes" => $totalLikes], 201);
        }
    }
}
