@extends('layouts.app')

@section('title', 'Feed')

@section('content')
<div class="max-w-3xl mx-auto">
    
    <!-- ACTIVE CLAIMS ROW (Instagram Stories) -->
    @include('components.active-claims-row')

    <!-- Feed Container -->
    <div class="px-4 sm:px-6 lg:px-8">
    
    <!-- Create Post CTA -->
    @auth
    <div class="mb-6">
        <a href="{{ route('posts.create') }}" class="block card p-4 hover:border-blue-500 transition-all cursor-pointer" style="border: 1px solid #1E2329;">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: #1E2329;">
                    <span class="text-xl">💭</span>
                </div>
                <span style="color: #9BA1A6;">What's your take?</span>
            </div>
        </a>
    </div>
    @endauth

    <!-- Filter Tabs -->
    <div class="mb-6 flex items-center space-x-4 border-b" style="border-color: #1E2329;">
        <a href="{{ route('posts.index') }}" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors" style="color: #E8EAED; border-color: #3B82F6;">
            Latest
        </a>
        <a href="{{ route('posts.trending') }}" class="pb-3 px-1 border-b-2 border-transparent font-medium text-sm transition-colors hover:border-gray-600" style="color: #9BA1A6;">
            Trending
        </a>
        <a href="{{ route('posts.all') }}" class="pb-3 px-1 border-b-2 border-transparent font-medium text-sm transition-colors hover:border-gray-600" style="color: #9BA1A6;">
            All Posts
        </a>
    </div>

    <!-- Feed -->
    <div class="space-y-6">
        @forelse($posts as $post)
            <article class="card transition-all hover:translate-y-[-2px]" style="border: 1px solid #1E2329;">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold" style="background-color: #1E2329; color: #3B82F6;">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="font-semibold text-sm" style="color: #E8EAED;">{{ $post->user->name }}</span>
                                    @if($post->user->reputation_score > 100)
                                        <span class="text-xs px-1.5 py-0.5 rounded" style="background-color: #1E2329; color: #3B82F6;">
                                            {{ $post->user->reputation_score }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center space-x-2 text-xs mt-0.5" style="color: #9BA1A6;">
                                    <span>{{ $post->created_at->diffForHumans() }}</span>
                                    <span>•</span>
                                    <span class="px-2 py-0.5 rounded text-xs" style="background-color: #1E2329; color: {{ $post->getTypeColor() }};">
                                        {{ $post->getTypeName() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content - THE HERO -->
                    <a href="{{ route('posts.show', $post->id) }}" class="block mb-5">
                        <p class="text-[17px] leading-[1.6]" style="color: #E8EAED; font-weight: 500;">{{ $post->content }}</p>
                    </a>

                    <!-- Media (if exists) -->
                    @if($post->hasMedia())
                        <div class="mb-5 rounded-lg overflow-hidden">
                            @if(str_starts_with($post->media_type, 'image'))
                                <img src="{{ asset('storage/' . $post->media_path) }}" alt="Post media" class="w-full">
                            @elseif(str_starts_with($post->media_type, 'video'))
                                <video controls class="w-full">
                                    <source src="{{ asset('storage/' . $post->media_path) }}" type="{{ $post->media_type }}">
                                </video>
                            @endif
                        </div>
                    @endif

                    <!-- Engagement Stats (subtle) -->
                    <div class="flex items-center space-x-4 mb-4 text-xs" style="color: #9BA1A6;">
                        <span>{{ $post->agree_count + $post->disagree_count + $post->hype_count }} reactions</span>
                        <span>•</span>
                        <span>{{ $post->comment_count }} comments</span>
                        @if($post->view_count > 0)
                            <span>•</span>
                            <span>{{ $post->view_count }} views</span>
                        @endif
                    </div>

                    <!-- Action Bar -->
                    <div class="pt-4 flex items-center justify-between" style="border-top: 1px solid #1E2329;">
                        <div class="flex items-center space-x-6">
                            <!-- Agree -->
                            <button class="reaction-btn flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="agree">
                                <span class="text-lg">👍</span>
                                <span class="text-sm font-medium" style="color: #10B981;">{{ $post->agree_count }}</span>
                            </button>

                            <!-- Disagree -->
                            <button class="reaction-btn flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="disagree">
                                <span class="text-lg">👎</span>
                                <span class="text-sm font-medium" style="color: #EF4444;">{{ $post->disagree_count }}</span>
                            </button>

                            <!-- Comment -->
                            <a href="{{ route('posts.show', $post->id) }}" class="flex items-center space-x-2 transition-all hover:scale-105">
                                <span class="text-lg">💬</span>
                                <span class="text-sm font-medium" style="color: #9BA1A6;">{{ $post->comment_count }}</span>
                            </a>

                            <!-- Hype -->
                            <button class="reaction-btn flex items-center space-x-2 transition-all hover:scale-105" data-post="{{ $post->id }}" data-type="hype">
                                <span class="text-lg">🔥</span>
                                <span class="text-sm font-medium" style="color: #F59E0B;">{{ $post->hype_count }}</span>
                            </button>
                        </div>
                    </div>

                </div>
            </article>
        @empty
            <div class="card p-12 text-center">
                <div class="mb-6">
                    <span class="text-6xl">💭</span>
                </div>
                <p class="text-xl mb-2" style="color: #E8EAED;">No posts yet</p>
                <p class="text-sm mb-6" style="color: #9BA1A6;">Be the first to start a debate!</p>
                @auth
                <a href="{{ route('posts.create') }}" class="btn-primary inline-block">
                    Create First Post
                </a>
                @endauth
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $posts->links() }}
    </div>

    </div><!-- End Feed Container -->

</div>

<!-- Reaction Script -->
@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reactionButtons = document.querySelectorAll('.reaction-btn');
    
    reactionButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const postId = this.dataset.post;
            const type = this.dataset.type;
            
            // Animation feedback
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
                    // Update counts
                    const postCard = this.closest('article');
                    postCard.querySelectorAll('.reaction-btn').forEach(btn => {
                        const btnType = btn.dataset.type;
                        const countSpan = btn.querySelector('.text-sm');
                        countSpan.textContent = data.counts[btnType];
                        
                        // Update selected state
                        if (btnType === type && data.action !== 'removed') {
                            btn.style.opacity = '1';
                            btn.style.transform = 'scale(1.05)';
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
});
</script>
@endauth

<style>
.reaction-btn {
    opacity: 0.6;
    transition: all 0.2s ease;
}

.reaction-btn:hover {
    opacity: 1;
}

.reaction-btn:active {
    transform: scale(0.95);
}
</style>
@endsection
