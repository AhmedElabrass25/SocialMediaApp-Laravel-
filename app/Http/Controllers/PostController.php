<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return view(
            "posts.index",
            ['posts' => $posts]
        );
    }
    // Search functionality
    public function search(Request $request)
    {
        $query = $request->input('query');

        $userIds = User::where('name', 'like', "%$query%")->pluck('id');

        $posts = Post::whereIn('user_id', $userIds)
            ->orWhere('body', 'like', "%$query%")
            ->latest()
            ->paginate(5);

        return view('posts.index', [
            'posts' => $posts,
            'searchQuery' => $query
        ]);
    }
    // Save Post
    public function savePost($id)
    {
        // STORE POST AND IF IT EXISTS THEN UNSAVE IT
        $post = Post::findOrFail($id);
        $user = auth()->user();
        $status = $user->savedPosts()->toggle($post);
        if (count($status['attached']) > 0) {
            return back()->with('success', 'Post saved successfully!');
        } else {
            return back()->with('success', 'Post unsaved successfully!');
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view("posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation
        $data = $request->validate([
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
            $data['image'] = $imagePath;
        }
        $request->user()->posts()->create($data);
        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findorFail($id);
        return view('posts.show_post', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findorFail($id);
        return view('posts.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $post = Post::findorFail($id);
        if (auth()->id() !== $post->user_id) {
            abort(403);
        }
        // validation
        $data = $request->validate([
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        // update image
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
            $data['image'] = $imagePath;
        }
        $post->update($data);
        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findorFail($id);
        if (auth()->id() !== $post->user_id) {
            abort(403);
        }
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted!');
    }
}
