<!-- Claim Reel Modal (Fullscreen Overlay) -->
<div id="claimReelModal" class="fixed inset-0 z-50 hidden">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-black bg-opacity-95" id="reelBackdrop"></div>

    <!-- Content Container -->
    <div class="relative h-full flex items-center justify-center">
        
        <!-- Left Arrow (Previous) -->
        <button id="prevReel" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full flex items-center justify-center backdrop-blur-sm transition-all hover:scale-110 z-20" style="background-color: rgba(21, 25, 33, 0.8);">
            <span class="text-2xl" style="color: #E8EAED;">←</span>
        </button>

        <!-- Right Arrow (Next) -->
        <button id="nextReel" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full flex items-center justify-center backdrop-blur-sm transition-all hover:scale-110 z-20" style="background-color: rgba(21, 25, 33, 0.8);">
            <span class="text-2xl" style="color: #E8EAED;">→</span>
        </button>

        <!-- Close Button -->
        <button id="closeReel" class="absolute top-6 right-6 w-10 h-10 rounded-full flex items-center justify-center backdrop-blur-sm transition-all hover:scale-110 z-20" style="background-color: rgba(21, 25, 33, 0.8);">
            <span class="text-2xl" style="color: #E8EAED;">×</span>
        </button>

        <!-- Reel Content Card -->
        <div class="max-w-lg w-full mx-auto px-4">
            <div class="card relative overflow-hidden" style="background-color: rgba(21, 25, 33, 0.95); backdrop-filter: blur(20px); border: 1px solid #1E2329;">
                
                <!-- Progress Bars (top) -->
                <div class="absolute top-0 left-0 right-0 flex space-x-1 p-3 z-10">
                    <div id="reelProgress" class="flex-1 h-0.5 rounded-full overflow-hidden" style="background-color: rgba(255, 255, 255, 0.3);">
                        <div class="h-full transition-all duration-300" style="background-color: #E8EAED; width: 0%;"></div>
                    </div>
                </div>

                <!-- Reel Content -->
                <div id="reelContent" class="p-8 pt-16 min-h-[600px] flex flex-col">
                    
                    <!-- User Header -->
                    <div class="flex items-center space-x-3 mb-6">
                        <div id="reelAvatar" class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg" style="background-color: #1E2329; color: #3B82F6;">
                        </div>
                        <div class="flex-1">
                            <p id="reelUsername" class="font-semibold text-sm" style="color: #E8EAED;"></p>
                            <p id="reelTimestamp" class="text-xs" style="color: #9BA1A6;"></p>
                        </div>
                        <span id="reelType" class="text-xs px-3 py-1 rounded-full" style="background-color: #1E2329;"></span>
                    </div>

                    <!-- Main Claim Text (HERO) -->
                    <div class="flex-1 flex items-center mb-8">
                        <p id="reelClaimText" class="text-2xl leading-[1.6] font-medium" style="color: #E8EAED;"></p>
                    </div>

                    <!-- Stats Bar -->
                    <div class="flex items-center justify-around py-4 mb-6 rounded-lg" style="background-color: rgba(10, 14, 20, 0.6); border: 1px solid #1E2329;">
                        <div class="text-center">
                            <div id="reelAgreeCount" class="text-2xl font-bold" style="color: #10B981;">0</div>
                            <div class="text-xs" style="color: #9BA1A6;">Agree</div>
                        </div>
                        <div class="text-center">
                            <div id="reelDisagreeCount" class="text-2xl font-bold" style="color: #EF4444;">0</div>
                            <div class="text-xs" style="color: #9BA1A6;">Disagree</div>
                        </div>
                        <div class="text-center">
                            <div id="reelCommentCount" class="text-2xl font-bold" style="color: #9BA1A6;">0</div>
                            <div class="text-xs" style="color: #9BA1A6;">Comments</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-3 gap-3">
                        <button class="reel-reaction-btn py-3 rounded-lg flex flex-col items-center space-y-1 transition-all hover:scale-105" data-type="agree" style="background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);">
                            <span class="text-2xl">👍</span>
                            <span class="text-xs font-medium" style="color: #10B981;">Agree</span>
                        </button>
                        <button class="reel-reaction-btn py-3 rounded-lg flex flex-col items-center space-y-1 transition-all hover:scale-105" data-type="disagree" style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);">
                            <span class="text-2xl">👎</span>
                            <span class="text-xs font-medium" style="color: #EF4444;">Disagree</span>
                        </button>
                        <button id="viewFullPost" class="py-3 rounded-lg flex flex-col items-center space-y-1 transition-all hover:scale-105" style="background-color: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3);">
                            <span class="text-2xl">💬</span>
                            <span class="text-xs font-medium" style="color: #3B82F6;">Discuss</span>
                        </button>
                    </div>

                    <!-- Upgrade CTA (if applicable) -->
                    <div id="reelUpgradeCTA" class="hidden mt-4 p-4 rounded-lg text-center" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0.05) 100%); border: 1px solid rgba(59, 130, 246, 0.3);">
                        <p class="text-sm mb-2" style="color: #E8EAED;">This claim has high engagement</p>
                        <button class="text-sm font-medium" style="color: #3B82F6;">
                            ⚔️ Upgrade to Verified Claim
                        </button>
                    </div>

                </div>
            </div>

            <!-- Swipe Indicator (bottom) -->
            <div class="text-center mt-4 text-sm" style="color: #9BA1A6;">
                <p>Swipe or use arrows to navigate</p>
            </div>
        </div>

    </div>
</div>

<script>
// Claim Reel Modal Logic
(function() {
    let currentReelIndex = 0;
    let reelPosts = [];
    
    const modal = document.getElementById('claimReelModal');
    const backdrop = document.getElementById('reelBackdrop');
    const closeBtn = document.getElementById('closeReel');
    const prevBtn = document.getElementById('prevReel');
    const nextBtn = document.getElementById('nextReel');
    const viewFullBtn = document.getElementById('viewFullPost');

    // Open reel modal
    window.openClaimReel = function(postId, posts) {
        reelPosts = posts;
        currentReelIndex = reelPosts.findIndex(p => p.id == postId);
        if (currentReelIndex === -1) currentReelIndex = 0;
        
        showReel(currentReelIndex);
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    // Close modal
    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    // Navigation
    prevBtn.addEventListener('click', () => {
        if (currentReelIndex > 0) {
            currentReelIndex--;
            showReel(currentReelIndex);
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentReelIndex < reelPosts.length - 1) {
            currentReelIndex++;
            showReel(currentReelIndex);
        } else {
            closeModal();
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('hidden')) {
            if (e.key === 'ArrowLeft') prevBtn.click();
            if (e.key === 'ArrowRight') nextBtn.click();
            if (e.key === 'Escape') closeModal();
        }
    });

    // Touch swipe support
    let touchStartX = 0;
    let touchEndX = 0;

    modal.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    });

    modal.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });

    function handleSwipe() {
        if (touchEndX < touchStartX - 50) nextBtn.click();
        if (touchEndX > touchStartX + 50) prevBtn.click();
    }

    // Display reel content
    function showReel(index) {
        const post = reelPosts[index];
        
        document.getElementById('reelAvatar').textContent = post.user.name.charAt(0).toUpperCase();
        document.getElementById('reelUsername').textContent = post.user.name;
        document.getElementById('reelTimestamp').textContent = post.created_at_human;
        document.getElementById('reelType').textContent = post.type_name;
        document.getElementById('reelType').style.color = post.type_color;
        document.getElementById('reelClaimText').textContent = post.content;
        document.getElementById('reelAgreeCount').textContent = post.agree_count;
        document.getElementById('reelDisagreeCount').textContent = post.disagree_count;
        document.getElementById('reelCommentCount').textContent = post.comment_count;
        
        // Update progress bar
        const progress = ((index + 1) / reelPosts.length) * 100;
        document.querySelector('#reelProgress > div').style.width = progress + '%';
        
        // Show/hide upgrade CTA
        if (post.can_upgrade && post.engagement_score > 15) {
            document.getElementById('reelUpgradeCTA').classList.remove('hidden');
        } else {
            document.getElementById('reelUpgradeCTA').classList.add('hidden');
        }
        
        // View full post
        viewFullBtn.onclick = () => {
            window.location.href = `/posts/${post.id}`;
        };

        // Reaction buttons
        document.querySelectorAll('.reel-reaction-btn').forEach(btn => {
            btn.onclick = async () => {
                const type = btn.dataset.type;
                
                try {
                    const response = await fetch(`/posts/${post.id}/react`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ type })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        document.getElementById('reelAgreeCount').textContent = data.counts.agree;
                        document.getElementById('reelDisagreeCount').textContent = data.counts.disagree;
                        
                        // Visual feedback
                        btn.style.transform = 'scale(1.2)';
                        setTimeout(() => {
                            btn.style.transform = 'scale(1)';
                        }, 200);
                    }
                } catch (error) {
                    console.error('Reaction failed:', error);
                }
            };
        });
    }
})();
</script>

<style>
#claimReelModal {
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.reel-reaction-btn:active {
    transform: scale(0.95) !important;
}
</style>
