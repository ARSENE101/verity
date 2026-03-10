<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Reaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{
    /**
     * Toggle a reaction on a post
     */
    public function toggle(Request $request, $postId)
    {
        $validated = $request->validate([
            'type' => 'required|in:agree,disagree,hype',
        ]);

        $post = Post::findOrFail($postId);

        // Check if user already has a reaction on this post
        $existingReaction = Reaction::where('post_id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReaction) {
            // If same type, remove the reaction (toggle off)
            if ($existingReaction->type === $validated['type']) {
                $existingReaction->delete();
                
                return response()->json([
                    'success' => true,
                    'action' => 'removed',
                    'type' => $validated['type'],
                    'counts' => [
                        'agree' => $post->fresh()->agree_count,
                        'disagree' => $post->fresh()->disagree_count,
                        'hype' => $post->fresh()->hype_count,
                    ]
                ]);
            }

            // If different type, update the reaction
            $existingReaction->update(['type' => $validated['type']]);
            
            return response()->json([
                'success' => true,
                'action' => 'updated',
                'type' => $validated['type'],
                'counts' => [
                    'agree' => $post->fresh()->agree_count,
                    'disagree' => $post->fresh()->disagree_count,
                    'hype' => $post->fresh()->hype_count,
                ]
            ]);
        }

        // Create new reaction
        Reaction::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
        ]);

        return response()->json([
            'success' => true,
            'action' => 'added',
            'type' => $validated['type'],
            'counts' => [
                'agree' => $post->fresh()->agree_count,
                'disagree' => $post->fresh()->disagree_count,
                'hype' => $post->fresh()->hype_count,
            ]
        ]);
    }

    /**
     * Get all reactions for a post (for detailed view)
     */
    public function index($postId)
    {
        $post = Post::findOrFail($postId);
        
        $reactions = Reaction::where('post_id', $postId)
            ->with('user')
            ->latest()
            ->paginate(50);

        return view('posts.reactions', compact('post', 'reactions'));
    }
}
