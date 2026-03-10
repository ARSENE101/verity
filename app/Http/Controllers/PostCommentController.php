<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostCommentController extends Controller
{
    /**
     * Store a new comment on a post
     */
    public function store(Request $request, $postId)
    {
        $post = Post::findOrFail($postId);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'stance' => 'required|in:supports,refutes,neutral',
            'parent_comment_id' => 'nullable|exists:post_comments,id',
        ]);

        $comment = PostComment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'stance' => $validated['stance'],
            'parent_comment_id' => $validated['parent_comment_id'] ?? null,
        ]);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Comment added successfully!');
    }

    /**
     * Update a comment
     */
    public function update(Request $request, $commentId)
    {
        $comment = PostComment::findOrFail($commentId);

        // Only allow editing own comments
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'You cannot edit this comment.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update(['content' => $validated['content']]);

        return redirect()->back()
            ->with('success', 'Comment updated successfully.');
    }

    /**
     * Delete a comment
     */
    public function destroy($commentId)
    {
        $comment = PostComment::findOrFail($commentId);

        // Allow deletion if user owns it OR is admin
        if ($comment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'You cannot delete this comment.');
        }

        $comment->delete();

        return redirect()->back()
            ->with('success', 'Comment deleted successfully.');
    }

    /**
     * Pin a comment (moderators/admins only)
     */
    public function pin($commentId)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can pin comments.');
        }

        $comment = PostComment::findOrFail($commentId);
        $comment->pin();

        return redirect()->back()
            ->with('success', 'Comment pinned successfully.');
    }

    /**
     * Unpin a comment
     */
    public function unpin($commentId)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can unpin comments.');
        }

        $comment = PostComment::findOrFail($commentId);
        $comment->unpin();

        return redirect()->back()
            ->with('success', 'Comment unpinned successfully.');
    }

    /**
     * Hide a comment (moderation)
     */
    public function hide($commentId)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can hide comments.');
        }

        $comment = PostComment::findOrFail($commentId);
        $comment->hide();

        return redirect()->back()
            ->with('success', 'Comment hidden successfully.');
    }
}
