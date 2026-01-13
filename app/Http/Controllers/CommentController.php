<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Notifications\PostComment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::all();
        // return view("comments.index", ['comments' => $comments]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view("comments.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation
        $data = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'body' => 'required|string',
        ]);
        $comment = Comment::create([
            'body' => $data['body'],
            'post_id' => $data['post_id'],
            'user_id' => auth()->id(),
        ]);
        // Notify post owner
        $post = Post::findOrFail($data['post_id']);
        $postOwner = $post->user;
        if ($postOwner->id !== auth()->id()) {
            // Notify the post owner about the new comment
            $postOwner->notify(new PostComment($post, $comment));
        }
        return redirect()->route('posts.index')->with('success', 'Comment created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $comment = Comment::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comment = Comment::findOrFail($id);
        // dd($comment);
        $comment->delete();
        return redirect()->route('posts.index')->with('success', 'Comment deleted successfully!');
    }
}
