<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display the main feed (Home)
     */
    public function index()
    {
        $posts = Post::with(['user', 'reactions'])
            ->normal() // Only show non-upgraded posts in main feed
            ->recent()
            ->paginate(20);

        return view('posts.index', compact('posts'));
    }

    /**
     * Display all posts (including upgraded/verified)
     */
    public function all()
    {
        $posts = Post::with(['user', 'reactions'])
            ->recent()
            ->paginate(20);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created post
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'type' => 'required|in:opinion,prediction,fact',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4|max:20480', // 20MB max
        ]);

        $postData = [
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'type' => $validated['type'],
            'status' => 'normal',
        ];

        // Handle media upload
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $path = $file->store('posts/media', 'public');
            $postData['media_path'] = $path;
            $postData['media_type'] = $file->getClientMimeType();
        }

        $post = Post::create($postData);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post created successfully!');
    }

    /**
     * Display a specific post with comments and reactions
     */
    public function show($id)
    {
        $post = Post::with([
            'user',
            'reactions.user',
            'comments.user',
            'comments.replies.user'
        ])->findOrFail($id);

        // Increment view count
        $post->incrementViews();

        // Get user's reaction if logged in
        $userReaction = null;
        if (Auth::check()) {
            $userReaction = $post->userReaction(Auth::id());
        }

        return view('posts.show', compact('post', 'userReaction'));
    }

    /**
     * Delete a post
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // Only allow deletion if user owns it and it's not upgraded
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You cannot delete this post.');
        }

        if (!$post->canBeUpgraded()) {
            abort(403, 'Cannot delete upgraded or verified posts.');
        }

        // Delete media if exists
        if ($post->hasMedia()) {
            Storage::disk('public')->delete($post->media_path);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    /**
     * Get trending/popular posts
     */
    public function trending()
    {
        $posts = Post::with(['user', 'reactions'])
            ->where('created_at', '>=', now()->subDays(7)) // Last 7 days
            ->popular()
            ->paginate(20);

        return view('posts.index', compact('posts'));
    }

    /**
     * Get posts by type
     */
    public function byType($type)
    {
        if (!in_array($type, ['opinion', 'prediction', 'fact'])) {
            abort(404);
        }

        $posts = Post::with(['user', 'reactions'])
            ->where('type', $type)
            ->recent()
            ->paginate(20);

        return view('posts.by-type', compact('posts', 'type'));
    }
}
