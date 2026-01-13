<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{


    // List all posts
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        return response()->json(['posts' => $posts], 200);
    }

    // Search posts
    public function searchPosts(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $query = $request->input('query');

        $posts = Post::where('body', 'like', '%' . $query . '%')->orWhereHas('user', function ($q) use ($query) {
            $q->where('name', 'like', '%' . $query . '%');
        })->with('user')
            ->latest()
            ->paginate(10);

        return response()->json(['posts' => $posts], 200);
    }

    // toggleSavePost
    public function toggleSavePost($postId)
    {
        $user = auth()->user();
        $post = Post::findOrFail($postId);

        // toggle بيرجع array فيه attached / detached
        $result = $user->savedPosts()->toggle($postId);

        $saved = count($result['attached']) > 0;

        return response()->json([
            'message' => $saved ? 'Post saved successfully' : 'Post unsaved successfully',
            'post_id' => $postId,
            'saved' => $saved
        ], 200);
    }



    // Get saved posts
    public function getSavedPosts()
    {
        $user = auth()->user();
        $savedPosts = $user->savedPosts()->with('user')->latest()->get();
        return response()->json(['saved_posts' => $savedPosts], 200);
    }


    // Create a new post
    public function store(Request $request)
    {
        // validaion
        $data = $request->validate([
            'body' => 'required|string|max:5000',
            'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $post = Post::create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
            'image' => $request->hasFile('image') ? $request->file('image')->store('posts', 'public') : null,
        ]);
        return response()->json(['message' => 'Post created successfully', 'post' => $post], 201);
    }



    // Show a single post
    public function show($postId)
    {
        $post = Post::with('user')->findOrFail($postId);
        return response()->json(['post' => $post], 200);
    }



    // Update a post
    public function update(Request $request, $postId)
    {
        $post = Post::findorFail($postId);
        if ($post->user_id != auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $data = $request->validate([
            'body' => 'sometimes|string|max:5000',
            'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($request->hasFile('image')) {
            if ($post->image) {
                // delete old image
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }
        $post->update($data);
        return response()->json(['message' => 'Post updated successfully', 'post' => $post], 200);
    }


    // Delete a post
    public function destroy(Request $request, $postId)
    {
        $post = Post::findorFail($postId);
        if ($post->user_id != auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        if ($post->image) {
            // delete image
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return response()->json(['message' => 'Post deleted successfully'], 200);
    }
}
