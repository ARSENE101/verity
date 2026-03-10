<?php

namespace App\Http\Controllers;

use App\Models\Case as CaseModel;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment
     */
    public function store(Request $request, $caseUuid)
    {
        $case = CaseModel::where('uuid', $caseUuid)->firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'type' => 'required|in:interpretation,supporting_evidence,counterpoint,critique',
            'parent_comment_id' => 'nullable|exists:comments,id',
        ]);

        $comment = Comment::create([
            'case_id' => $case->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'type' => $validated['type'],
            'parent_comment_id' => $validated['parent_comment_id'] ?? null,
        ]);

        return redirect()->route('cases.show', $case->uuid)
            ->with('success', 'Comment posted successfully!');
    }

    /**
     * Update a comment
     */
    public function update(Request $request, $commentId)
    {
        $comment = Comment::findOrFail($commentId);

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
        $comment = Comment::findOrFail($commentId);

        // Allow deletion if user owns it OR is admin
        if ($comment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'You cannot delete this comment.');
        }

        $comment->delete();

        return redirect()->back()
            ->with('success', 'Comment deleted successfully.');
    }

    /**
     * Like a comment
     */
    public function like($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $comment->incrementLikes();

        return redirect()->back()
            ->with('success', 'Comment liked!');
    }

    /**
     * Pin a comment (moderators/admins only)
     */
    public function pin($commentId)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can pin comments.');
        }

        $comment = Comment::findOrFail($commentId);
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

        $comment = Comment::findOrFail($commentId);
        $comment->unpin();

        return redirect()->back()
            ->with('success', 'Comment unpinned successfully.');
    }

    /**
     * Flag a comment for moderation
     */
    public function flag($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $comment->flag();

        return redirect()->back()
            ->with('success', 'Comment flagged for review.');
    }

    /**
     * Hide a comment (moderators/admins only)
     */
    public function hide(Request $request, $commentId)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can hide comments.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $comment = Comment::findOrFail($commentId);
        $comment->hide($validated['reason'] ?? null);

        return redirect()->back()
            ->with('success', 'Comment hidden successfully.');
    }
}
