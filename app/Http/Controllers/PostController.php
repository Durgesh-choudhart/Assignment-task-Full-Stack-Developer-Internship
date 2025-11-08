<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Apply middleware
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index');
    }

    /**
     * Display a list of all posts (public feed)
     */
    public function index()
    {
        // Load all posts with user info, newest first
        $posts = Post::with('user')->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Store a newly created post
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        Post::create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully!');
    }

    /**
     * Show the form for editing a post
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update a post
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $post->update([
            'content' => $request->content,
        ]);

        return redirect()->route('posts.index')
                         ->with('success', 'Post updated successfully!');
    }

    /**
     * Delete a post
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully.');
    }
}
