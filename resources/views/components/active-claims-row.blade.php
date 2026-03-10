<!-- Active Claims Row (Stories-style) -->
<div class="px-6 py-6 overflow-x-auto" style="border-bottom: 1px solid #1E2329;">
    <div class="flex items-center space-x-4 min-w-max">
        
        <!-- Your Story / Create New Claim -->
        @auth
        <a href="{{ route('posts.create') }}" class="flex flex-col items-center space-y-2 cursor-pointer group">
            <div class="relative">
                <!-- Avatar with + icon -->
                <div class="w-16 h-16 rounded-full flex items-center justify-center font-bold text-lg relative" style="background: linear-gradient(135deg, #1E2329 0%, #151921 100%); color: #3B82F6; border: 2px solid #3B82F6;">
                    <span class="text-2xl">+</span>
                </div>
            </div>
            <span class="text-xs font-medium" style="color: #9BA1A6;">Your claim</span>
        </a>
        @endauth

        <!-- Active Claims from followed users / trending -->
        @php
            // Get recent posts with engagement (simulating "active claims")
            $activeClaims = \App\Models\Post::with('user')
                ->where('created_at', '>=', now()->subDays(7))
                ->where(function($q) {
                    $q->where('agree_count', '>', 0)
                      ->orWhere('disagree_count', '>', 0)
                      ->orWhere('comment_count', '>', 0);
                })
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        @endphp

        @foreach($activeClaims as $claim)
        <div class="claim-story-item flex flex-col items-center space-y-2 cursor-pointer group" 
             data-post-id="{{ $claim->id }}"
             data-post="{{ htmlspecialchars(json_encode([
                 'id' => $claim->id,
                 'content' => $claim->content,
                 'type_name' => $claim->getTypeName(),
                 'type_color' => $claim->getTypeColor(),
                 'user' => ['name' => $claim->user->name],
                 'created_at_human' => $claim->created_at->diffForHumans(),
                 'agree_count' => $claim->agree_count,
                 'disagree_count' => $claim->disagree_count,
                 'comment_count' => $claim->comment_count,
                 'engagement_score' => $claim->getEngagementScore(),
                 'can_upgrade' => $claim->canBeUpgraded()
             ]), ENT_QUOTES, 'UTF-8') }}">
            <div class="relative">
                <!-- Ring color based on status/engagement -->
                @php
                    $ringColor = '#3B82F6'; // Blue = new/active
                    
                    // Determine ring color
                    if ($claim->status === 'verified') {
                        $ringColor = '#10B981'; // Green = verified
                    } elseif ($claim->disagree_count > $claim->agree_count && $claim->disagree_count > 5) {
                        $ringColor = '#EF4444'; // Red = disputed
                    } elseif ($claim->status === 'upgraded') {
                        $ringColor = '#F59E0B'; // Yellow = pending verification
                    }
                @endphp
                
                <!-- Avatar with colored ring -->
                <div class="w-16 h-16 rounded-full p-0.5 transition-transform group-hover:scale-105" style="background: linear-gradient(135deg, {{ $ringColor }} 0%, {{ $ringColor }}80 100%);">
                    <div class="w-full h-full rounded-full flex items-center justify-center font-bold text-lg" style="background-color: #151921; color: #3B82F6;">
                        {{ strtoupper(substr($claim->user->name, 0, 1)) }}
                    </div>
                </div>

                <!-- Status indicator dot -->
                @if($claim->created_at->diffInHours(now()) < 6)
                <div class="absolute bottom-0 right-0 w-4 h-4 rounded-full border-2" style="background-color: {{ $ringColor }}; border-color: #0A0E14;"></div>
                @endif
            </div>
            
            <!-- Username (truncated) -->
            <span class="text-xs font-medium max-w-[64px] truncate" style="color: #9BA1A6;">{{ $claim->user->name }}</span>
        </div>
        @endforeach

        <!-- Show more indicator if many claims -->
        @if($activeClaims->count() >= 20)
        <a href="{{ route('posts.all') }}" class="flex flex-col items-center space-y-2 cursor-pointer">
            <div class="w-16 h-16 rounded-full flex items-center justify-center" style="background-color: #151921; border: 2px dashed #1E2329;">
                <span class="text-2xl">→</span>
            </div>
            <span class="text-xs font-medium" style="color: #9BA1A6;">View all</span>
        </a>
        @endif

    </div>
</div>

<!-- Reel Modal Trigger Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const storyItems = document.querySelectorAll('.claim-story-item');
    
    // Collect all posts data
    const allPosts = Array.from(storyItems).map(item => JSON.parse(item.dataset.post));
    
    storyItems.forEach(item => {
        item.addEventListener('click', function() {
            const postId = this.dataset.postId;
            if (typeof openClaimReel === 'function') {
                openClaimReel(postId, allPosts);
            }
        });
    });
});
</script>

<!-- Ring Color Legend (subtle, bottom right) -->
<div class="fixed bottom-4 right-4 z-50 p-3 rounded-lg text-xs hidden hover:block" style="background-color: #151921; border: 1px solid #1E2329;">
    <div class="space-y-1">
        <div class="flex items-center space-x-2">
            <div class="w-3 h-3 rounded-full" style="background-color: #3B82F6;"></div>
            <span style="color: #9BA1A6;">Active</span>
        </div>
        <div class="flex items-center space-x-2">
            <div class="w-3 h-3 rounded-full" style="background-color: #EF4444;"></div>
            <span style="color: #9BA1A6;">Disputed</span>
        </div>
        <div class="flex items-center space-x-2">
            <div class="w-3 h-3 rounded-full" style="background-color: #10B981;"></div>
            <span style="color: #9BA1A6;">Verified</span>
        </div>
        <div class="flex items-center space-x-2">
            <div class="w-3 h-3 rounded-full" style="background-color: #F59E0B;"></div>
            <span style="color: #9BA1A6;">Pending</span>
        </div>
    </div>
</div>
