@extends('layouts.app')

@section('title', $case->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- SECTION A: CASE HEADER -->
    <div class="card mb-8">
        <div class="card-header">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                        <span class="status-badge status-{{ $case->status }}">
                            {{ ucfirst($case->status) }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded" style="background-color: var(--color-accent-blue); color: #fff;">
                            {{ ucfirst($case->case_type) }}
                        </span>
                    </div>
                    <h1 class="text-3xl font-bold mb-3">{{ $case->title }}</h1>
                    <p class="text-lg mb-4" style="color: var(--color-text-secondary);">
                        {{ $case->claim_statement }}
                    </p>
                </div>
            </div>
            
            <div class="flex items-center justify-between mt-4 pt-4" style="border-top: 1px solid var(--color-border);">
                <div class="flex items-center space-x-6 text-sm" style="color: var(--color-text-secondary);">
                    <span>Created by <strong>{{ $case->user->name }}</strong></span>
                    <span>•</span>
                    <span>{{ $case->created_at->diffForHumans() }}</span>
                    <span>•</span>
                    <span>{{ $case->view_count }} views</span>
                </div>
                
                @if($case->stake_pool > 0)
                <div class="text-sm">
                    <span style="color: var(--color-text-secondary);">Stake Pool:</span>
                    <strong style="color: var(--color-status-open);">${{ number_format($case->stake_pool, 2) }}</strong>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- SECTION B: VERDICT INVOICE (SACRED & LOCKED) -->
    @if($case->hasVerdict())
        <div class="verdict-invoice mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold">Verdict Invoice 🔒</h2>
                <div class="flex items-center space-x-2">
                    <span class="text-xs px-2 py-1 rounded" style="background-color: var(--color-status-closed); color: #000;">
                        FINALIZED
                    </span>
                    <span class="text-xs" style="color: var(--color-text-secondary);">
                        {{ $case->verdict->finalized_at ? $case->verdict->finalized_at->format('M d, Y H:i') : 'Pending' }}
                    </span>
                </div>
            </div>

            <!-- Correctness Percentage Split -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold">CORRECTNESS ANALYSIS</span>
                    <span class="text-xs" style="color: var(--color-text-secondary);">AI Model: {{ $case->verdict->ai_model_used }}</span>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-lg" style="background-color: var(--color-status-closed); color: #000;">
                        <div class="text-5xl font-bold mb-1">{{ $case->verdict->getCorrectnessFormatted() }}</div>
                        <div class="text-sm font-semibold">CORRECT</div>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-counterpoint); color: #000;">
                        <div class="text-5xl font-bold mb-1">{{ number_format($case->verdict->getInversePercentage(), 2) }}%</div>
                        <div class="text-sm font-semibold">INCORRECT</div>
                    </div>
                </div>
            </div>

            <!-- AI Explanation -->
            <div class="mb-6">
                <h3 class="font-bold mb-3 text-lg">AI Explanation</h3>
                <div class="p-4 rounded-lg" style="background-color: var(--color-bg-header); border: 1px solid var(--color-border);">
                    <p class="leading-relaxed">{{ $case->verdict->ai_explanation }}</p>
                </div>
            </div>

            <!-- Evidence Summary -->
            <div class="mb-6">
                <h3 class="font-bold mb-3 text-lg">Evidence Summary</h3>
                <div class="p-4 rounded-lg" style="background-color: var(--color-bg-header); border: 1px solid var(--color-border);">
                    <p class="leading-relaxed">{{ $case->verdict->evidence_summary }}</p>
                </div>
            </div>

            <!-- Lock Indicator -->
            <div class="pt-4" style="border-top: 1px solid var(--color-border);">
                <p class="text-xs text-center" style="color: var(--color-text-secondary);">
                    🔒 This verdict is immutable and cannot be changed. Hash: {{ Str::limit($case->verdict->lock_hash, 20) }}
                </p>
            </div>
        </div>
    @endif

    <!-- Evidence Section -->
    <div class="card mb-8">
        <div class="card-header flex items-center justify-between">
            <h2 class="text-xl font-bold">Evidence ({{ $case->evidence->count() }})</h2>
            @auth
                @if($case->isOpen())
                <button onclick="document.getElementById('evidence-form').classList.toggle('hidden')" class="btn-primary text-sm">
                    + Add Evidence
                </button>
                @endif
            @endauth
        </div>
        
        <div class="p-6">
            <!-- Evidence Upload Form -->
            @auth
                @if($case->isOpen())
                <div id="evidence-form" class="hidden mb-6 p-4 rounded-lg" style="background-color: var(--color-bg-header);">
                    <form action="{{ route('evidence.store', $case->uuid) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Evidence Type</label>
                                <select name="type" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" required onchange="toggleEvidenceFields(this.value)">
                                    <option value="text">Text</option>
                                    <option value="link">Link/URL</option>
                                    <option value="image">Image</option>
                                    <option value="document">Document</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                            
                            <div id="content-field">
                                <label class="block text-sm font-medium mb-2">Content</label>
                                <textarea name="content" rows="4" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="Enter your evidence..."></textarea>
                            </div>
                            
                            <div id="file-field" class="hidden">
                                <label class="block text-sm font-medium mb-2">Upload File</label>
                                <input type="file" name="file" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Description (Optional)</label>
                                <input type="text" name="description" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="Brief description...">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Submitted As</label>
                                <select name="submitted_by" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" required>
                                    <option value="claimant">Claimant (Supporting)</option>
                                    <option value="challenger">Challenger (Against)</option>
                                    <option value="third_party">Third Party (Neutral)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn-primary w-full">Submit Evidence</button>
                        </div>
                    </form>
                </div>
                @endif
            @endauth

            <!-- Evidence List -->
            <div class="space-y-4">
                @forelse($case->evidence as $evidence)
                    <div class="p-4 rounded-lg" style="background-color: var(--color-bg-header); border: 1px solid var(--color-border);">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs px-2 py-1 rounded" style="background-color: var(--color-accent-blue); color: #fff;">
                                    {{ ucfirst($evidence->type) }}
                                </span>
                                <span class="text-xs px-2 py-1 rounded" style="background-color: var(--color-interpretation); color: #000;">
                                    {{ ucfirst(str_replace('_', ' ', $evidence->submitted_by)) }}
                                </span>
                            </div>
                            <span class="text-xs" style="color: var(--color-text-secondary);">
                                {{ $evidence->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if($evidence->description)
                            <p class="text-sm font-semibold mb-2">{{ $evidence->description }}</p>
                        @endif
                        
                        @if($evidence->content)
                            <p class="text-sm" style="color: var(--color-text-secondary);">{{ $evidence->content }}</p>
                        @elseif($evidence->file_name)
                            <div class="flex items-center space-x-2">
                                <span class="text-sm">📎 {{ $evidence->file_name }}</span>
                                <a href="{{ route('evidence.download', $evidence->id) }}" class="text-xs" style="color: var(--color-accent-blue);">Download</a>
                            </div>
                        @endif
                        
                        <div class="text-xs mt-2" style="color: var(--color-text-secondary);">
                            Submitted by {{ $evidence->user->name }}
                        </div>
                    </div>
                @empty
                    <p class="text-center py-8" style="color: var(--color-text-secondary);">No evidence submitted yet.</p>
                @endforelse
            </div>

            <!-- Close Case Button -->
            @auth
                @if($case->isOpen() && $case->user_id === Auth::id() && $case->evidence->count() > 0)
                <div class="mt-6 pt-6" style="border-top: 1px solid var(--color-border);">
                    <form action="{{ route('cases.close', $case->uuid) }}" method="POST" onsubmit="return confirm('Are you sure? This will generate an AI verdict and close the case permanently.');">
                        @csrf
                        <button type="submit" class="btn-primary w-full">
                            Close Case & Generate Verdict
                        </button>
                    </form>
                </div>
                @endif
            @endauth
        </div>
    </div>

    <!-- SECTION C: DISCOURSE LAYER (SEPARATED) -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-xl font-bold mb-1">Public Discourse (Opinions & Analysis)</h2>
            <p class="text-xs" style="color: var(--color-text-secondary);">This section is for interpretation and discussion. It does not affect the verdict.</p>
        </div>
        
        <div class="p-6">
            @auth
            <!-- Comment Form -->
            <div class="mb-6 p-4 rounded-lg" style="background-color: var(--color-bg-header);">
                <form action="{{ route('comments.store', $case->uuid) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Comment Type</label>
                            <select name="type" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" required>
                                <option value="interpretation">🟦 Interpretation</option>
                                <option value="supporting_evidence">🟩 Supporting Evidence</option>
                                <option value="counterpoint">🟥 Counterpoint</option>
                                <option value="critique">🟨 Critique</option>
                            </select>
                        </div>
                        <div>
                            <textarea name="content" rows="3" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="Share your thoughts..." required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Post Comment</button>
                    </div>
                </form>
            </div>
            @endauth

            <!-- Comments List -->
            <div class="space-y-4">
                @forelse($case->comments()->topLevel()->visible()->latest()->get() as $comment)
                    <div class="p-4 rounded-lg" style="background-color: var(--color-bg-header); border-left: 3px solid {{ $comment->getTypeColor() }};">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <strong>{{ $comment->user->name }}</strong>
                                <span class="text-xs px-2 py-1 rounded" style="background-color: {{ $comment->getTypeColor() }}; color: #000;">
                                    {{ $comment->getTypeName() }}
                                </span>
                            </div>
                            <span class="text-xs" style="color: var(--color-text-secondary);">
                                {{ $comment->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p>{{ $comment->content }}</p>
                        <div class="flex items-center space-x-4 mt-3 text-sm" style="color: var(--color-text-secondary);">
                            <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="hover:text-blue-400">👍 {{ $comment->likes_count }}</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center py-8" style="color: var(--color-text-secondary);">No comments yet. Be the first to share your thoughts!</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

<script>
function toggleEvidenceFields(type) {
    const contentField = document.getElementById('content-field');
    const fileField = document.getElementById('file-field');
    
    if (type === 'text' || type === 'link') {
        contentField.classList.remove('hidden');
        fileField.classList.add('hidden');
    } else {
        contentField.classList.add('hidden');
        fileField.classList.remove('hidden');
    }
}
</script>
@endsection
