<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\VerdictController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\PostCommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect home to feed
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// ========================================
// POST ROUTES (SOCIAL LAYER)
// ========================================

// Public post routes
Route::get('/feed', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/all', [PostController::class, 'all'])->name('posts.all');
Route::get('/posts/trending', [PostController::class, 'trending'])->name('posts.trending');
Route::get('/posts/type/{type}', [PostController::class, 'byType'])->name('posts.by-type');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

// Protected post routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/posts/create/new', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    // Reaction routes
    Route::post('/posts/{postId}/react', [ReactionController::class, 'toggle'])->name('reactions.toggle');
    Route::get('/posts/{postId}/reactions', [ReactionController::class, 'index'])->name('reactions.index');
    
    // Post comment routes
    Route::post('/posts/{postId}/comments', [PostCommentController::class, 'store'])->name('post-comments.store');
    Route::patch('/post-comments/{commentId}', [PostCommentController::class, 'update'])->name('post-comments.update');
    Route::delete('/post-comments/{commentId}', [PostCommentController::class, 'destroy'])->name('post-comments.destroy');
    Route::post('/post-comments/{commentId}/pin', [PostCommentController::class, 'pin'])->name('post-comments.pin');
    Route::delete('/post-comments/{commentId}/pin', [PostCommentController::class, 'unpin'])->name('post-comments.unpin');
    Route::post('/post-comments/{commentId}/hide', [PostCommentController::class, 'hide'])->name('post-comments.hide');
});

// ========================================
// CASE ROUTES (VERIFICATION LAYER - EXISTING)
// ========================================

// Public case routes
Route::get('/cases', [CaseController::class, 'index'])->name('cases.index');
Route::get('/cases/browse', [CaseController::class, 'browse'])->name('cases.browse');
Route::get('/cases/{uuid}', [CaseController::class, 'show'])->name('cases.show');
Route::get('/cases/{uuid}/graph', [CaseController::class, 'graph'])->name('cases.graph');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    
    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Case management
    Route::get('/cases/create/new', [CaseController::class, 'create'])->name('cases.create');
    Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');
    Route::get('/cases/{uuid}/edit', [CaseController::class, 'edit'])->name('cases.edit');
    Route::patch('/cases/{uuid}', [CaseController::class, 'update'])->name('cases.update');
    Route::delete('/cases/{uuid}', [CaseController::class, 'destroy'])->name('cases.destroy');
    Route::post('/cases/{uuid}/close', [CaseController::class, 'close'])->name('cases.close');
    
    // Evidence routes
    Route::post('/cases/{caseUuid}/evidence', [EvidenceController::class, 'store'])->name('evidence.store');
    Route::delete('/evidence/{evidenceId}', [EvidenceController::class, 'destroy'])->name('evidence.destroy');
    Route::post('/evidence/{evidenceId}/verify', [EvidenceController::class, 'verify'])->name('evidence.verify');
    Route::get('/evidence/{evidenceId}/download', [EvidenceController::class, 'download'])->name('evidence.download');
    
    // Verdict routes
    Route::get('/cases/{caseUuid}/verdict/generate', [VerdictController::class, 'generate'])->name('verdicts.generate');
    Route::get('/cases/{caseUuid}/verdict', [VerdictController::class, 'show'])->name('verdicts.show');
    
    // Comment routes (case comments)
    Route::post('/cases/{caseUuid}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{commentId}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{commentId}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/comments/{commentId}/like', [CommentController::class, 'like'])->name('comments.like');
    Route::post('/comments/{commentId}/pin', [CommentController::class, 'pin'])->name('comments.pin');
    Route::delete('/comments/{commentId}/pin', [CommentController::class, 'unpin'])->name('comments.unpin');
    Route::post('/comments/{commentId}/flag', [CommentController::class, 'flag'])->name('comments.flag');
    Route::post('/comments/{commentId}/hide', [CommentController::class, 'hide'])->name('comments.hide');
});

require __DIR__.'/auth.php';
