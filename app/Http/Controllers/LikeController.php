<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Notifications\PostLiked;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle($postId)
    {
        $user = auth()->user();

        $like = Like::where('post_id', $postId)
            ->where('user_id', $user->id)
            ->first();
        if ($like) {
            $like->delete();
            return back()->with('success', 'Post unliked successfully!');
        }
        Like::create([
            'post_id' => $postId,
            'user_id' => $user->id,
        ]);
        // notify post owner
        $post = Post::findOrFail($postId);
        $postOwner = $post->user;

        if ($postOwner->id !== $user->id) {
            $postOwner->notify(
                new PostLiked($post, $user)
            );
        }

        return back()->with('success', 'Post liked successfully!');
    }
}
