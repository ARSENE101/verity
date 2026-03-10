@extends('layouts.app')

@section('title', 'Post')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Back Button -->
    <a href="{{ route('posts.index') }}" class="inline-flex items-center space-x-2 mb-6 text-sm hover:underline" style="color: #9BA1A6;">
        <span>←</span>
        <span>Back to Feed</span>
    </a>

    <!-- Main Post Card -->
    <article class="card mb-8" style="border: 1px solid #1E2329;">
        <div class="p-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg" style="background-color: #1E2329; color: #3B82F6;">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold" style="color: #E8EAED;">{{ $post->user->name }}</span>
                            @if($post->user->reputation_score > 100)
                                <span class="text-xs px-2 py-0.5 rounded" style="background-color: #1E2329; color: #3B82F6;">
                                    {{ $post->user->reputation_score }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center space-x-2 text-sm mt-1" style="color: #9BA1A6;">
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span class="px-2 py-0.5 rounded text-xs" style="background-color: #1E2329; color: {{ $post->getTypeColor() }};">
                                {{ $post->getTypeName() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions (for owner) -->
                @auth
                    @if($post->user_id === Auth::id() && $post->canBeUpgraded())
                        <div class="flex items-center space-x-2">
                            <button class="text-sm px-3 py-1.5 rounded-lg hover:bg-gray-800" style="color: #9BA1A6;">
                                Edit
                            </button>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm px-3 py-1.5 rounded-lg hover:bg-gray-800" style="color: #EF4444;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <!-- Content - THE HERO -->
            <div class="mb-6">
                <p class="text-xl leading-[1.7]" style="color: #E8EAED; font-weight: 500;">{{ $post->content }}</p>
            </div>

            <!-- Media -->
            @if($post->hasMedia())
                <div class="mb-6 rounded-lg overflow-hidden">
                    @if(str_starts_with($post->media_type, 'image'))
                        <img src="{{ asset('storage/' . $post->media_path) }}" alt="Post media" class="w-full">
                    @elseif(str_starts_with($post->media_type, 'video'))
                        <video controls class="w-full">
                            <source src="{{ asset('storage/' . $post->media_path) }}" type="{{ $post->media_type }}">
                        </video>
                    @endif
                </div>
            @endif

            <!-- Engagement Stats -->
            <div class="flex items-center space-x-4 mb-6 text-sm" style="color: #9BA1A6;">
                <span>{{ $post->agree_count + $post->disagree_count + $post->hype_count }} reactions</span>
                <span>•</span>
                <span>{{ $post->comment_count }} comments</span>
                <span>•</span>
                <span>{{ $post->view_count }} views</span>
            </div>

            <!-- Action Bar -->
            <div class="pt-6 flex items-center justify-between" style="border-top: 1px solid #1E2329;">
                <div class="flex items-center space-x-8">
                    <!-- Agree -->
                    <button class="reaction-btn-detail flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="agree">
                        <span class="text-2xl">👍</span>
                        <span class="text-base font-medium" style="color: #10B981;">{{ $post->agree_count }}</span>
                    </button>

                    <!-- Disagree -->
                    <button class="reaction-btn-detail flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="disagree">
                        <span class="text-2xl">👎</span>
                        <span class="text-base font-medium" style="color: #EF4444;">{{ $post->disagree_count }}</span>
                    </button>

                    <!-- Hype -->
                    <button class="reaction-btn-detail flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="hype">
                        <span class="text-2xl">🔥</span>
                        <span class="text-base font-medium" style="color: #F59E0B;">{{ $post->hype_count }}</span>
                    </button>
                </div>

                <!-- Upgrade CTA (if applicable) -->
                @auth
                    @if($post->canBeUpgraded() && $post->user_id === Auth::id() && $post->getEngagementScore() > 15)
                        <button class="px-4 py-2 rounded-lg font-medium text-sm transition-all hover:opacity-90" style="background-color: #3B82F6; color: #fff;">
                            ⚔️ Upgrade to Verified Claim
                        </button>
                    @endif
                @endauth
            </div>
        </div>
    </article>

    <!-- Comments Section -->
    <div class="card" style="border: 1px solid #1E2329;">
        <div class="p-6">
            <h2 class="text-lg font-bold mb-6" style="color: #E8EAED;">
                Discussion ({{ $post->comment_count }})
            </h2>

            <!-- Stance Filter Tabs -->
            <div class="flex items-center space-x-2 mb-6 pb-4" style="border-bottom: 1px solid #1E2329;">
                <button class="stance-filter active px-4 py-2 rounded-lg text-sm font-medium transition-all" data-stance="all" style="background-color: #1E2329; color: #E8EAED;">
                    All
                </button>
                <button class="stance-filter px-4 py-2 rounded-lg text-sm font-medium transition-all hover:bg-gray-800" data-stance="supports" style="color: #10B981;">
                    Supports
                </button>
                <button class="stance-filter px-4 py-2 rounded-lg text-sm font-medium transition-all hover:bg-gray-800" data-stance="refutes" style="color: #EF4444;">
                    Refutes
                </button>
                <button class="stance-filter px-4 py-2 rounded-lg text-sm font-medium transition-all hover:bg-gray-800" data-stance="neutral" style="color: #64748B;">
                    Neutral
                </button>
            </div>

            <!-- Comment Form -->
            @auth
            <form action="{{ route('post-comments.store', $post->id) }}" method="POST" class="mb-8">
                @csrf
                <textarea name="content" rows="3" class="w-full px-4 py-3 rounded-lg border focus:border-blue-500 focus:outline-none mb-3" style="background-color: #0A0E14; border-color: #1E2329; color: #E8EAED;" placeholder="Add your perspective..." required></textarea>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <label class="text-sm" style="color: #9BA1A6;">Stance:</label>
                        <select name="stance" class="px-3 py-1.5 rounded-lg text-sm" style="background-color: #1E2329; border: 1px solid #1E2329; color: #E8EAED;">
                            <option value="neutral">Neutral</option>
                            <option value="supports">Supports</option>
                            <option value="refutes">Refutes</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">
                        Comment
                    </button>
                </div>
            </form>
            @else
            <div class="p-6 rounded-lg text-center mb-8" style="background-color: #1E2329;">
                <p class="mb-3" style="color: #9BA1A6;">Join the debate</p>
                <a href="{{ route('login') }}" class="btn-primary inline-block">
                    Log in to Comment
                </a>
            </div>
            @endauth

            <!-- Comments List -->
            <div class="space-y-4" id="comments-list">
                @forelse($post->comments as $comment)
                    <div class="comment-item p-4 rounded-lg transition-all" data-stance="{{ $comment->stance }}" style="background-color: #0A0E14; border-left: 3px solid {{ $comment->getStanceColor() }};">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm" style="background-color: #1E2329; color: #3B82F6;">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-semibold" style="color: #E8EAED;">{{ $comment->user->name }}</span>
                                        <span class="text-xs px-2 py-0.5 rounded" style="background-color: #1E2329; color: {{ $comment->getStanceColor() }};">
                                            {{ $comment->getStanceName() }}
                                        </span>
                                    </div>
                                    <span class="text-xs" style="color: #9BA1A6;">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm leading-relaxed" style="color: #E8EAED;">{{ $comment->content }}</p>
                    </div>
                @empty
                    <div class="text-center py-8" style="color: #9BA1A6;">
                        <p class="text-sm">No comments yet. Be the first to share your perspective!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

<!-- Reaction Script -->
@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reactionButtons = document.querySelectorAll('.reaction-btn-detail');
    
    reactionButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const postId = this.dataset.post;
            const type = this.dataset.type;
            
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 100);
            
            try {
                const response = await fetch(`/posts/${postId}/react`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ type })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    document.querySelectorAll('.reaction-btn-detail').forEach(btn => {
                        const btnType = btn.dataset.type;
                        const countSpan = btn.querySelector('.text-base');
                        countSpan.textContent = data.counts[btnType];
                        
                        if (btnType === type && data.action !== 'removed') {
                            btn.style.opacity = '1';
                            btn.style.transform = 'scale(1.1)';
                        } else {
                            btn.style.opacity = '0.6';
                            btn.style.transform = 'scale(1)';
                        }
                    });
                }
            } catch (error) {
                console.error('Reaction failed:', error);
            }
        });
    });

    // Stance filter
    const stanceFilters = document.querySelectorAll('.stance-filter');
    const comments = document.querySelectorAll('.comment-item');
    
    stanceFilters.forEach(filter => {
        filter.addEventListener('click', function() {
            const stance = this.dataset.stance;
            
            // Update active state
            stanceFilters.forEach(f => {
                f.classList.remove('active');
                f.style.backgroundColor = 'transparent';
            });
            this.classList.add('active');
            this.style.backgroundColor = '#1E2329';
            
            // Filter comments
            comments.forEach(comment => {
                if (stance === 'all' || comment.dataset.stance === stance) {
                    comment.style.display = 'block';
                } else {
                    comment.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endauth

<style>
.reaction-btn-detail {
    opacity: 0.6;
    transition: all 0.2s ease;
}

.reaction-btn-detail:hover {
    opacity: 1;
}
</style>
@endsection
