@extends('layouts.app')

@section('title', 'Feed - Discover Cases')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Discover Truth</h1>
        <p style="color: var(--color-text-secondary);">Explore cases, watch verdicts unfold, spectate the pursuit of truth.</p>
    </div>

    <!-- Feed -->
    <div class="space-y-6">
        @forelse($cases as $case)
            <div class="card hover:border-blue-500 transition-all cursor-pointer" onclick="window.location='{{ route('cases.show', $case->uuid) }}'">
                <div class="p-6">
                    <!-- Case Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold mb-2">{{ $case->title }}</h3>
                            <p class="text-sm mb-3" style="color: var(--color-text-secondary);">
                                {{ Str::limit($case->claim_statement, 200) }}
                            </p>
                        </div>
                        <span class="status-badge status-{{ $case->status }} ml-4">
                            {{ ucfirst($case->status) }}
                        </span>
                    </div>

                    <!-- Case Meta -->
                    <div class="flex items-center justify-between text-sm" style="color: var(--color-text-secondary);">
                        <div class="flex items-center space-x-4">
                            <span>By {{ $case->user->name }}</span>
                            <span>•</span>
                            <span>{{ $case->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span>{{ $case->view_count }} views</span>
                        </div>
                        
                        @if($case->hasVerdict())
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-semibold px-2 py-1 rounded" style="background-color: var(--color-accent-steel); color: #fff;">
                                    VERDICT ISSUED
                                </span>
                                <span class="font-bold" style="color: var(--color-status-closed);">
                                    {{ $case->verdict->getCorrectnessFormatted() }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center">
                <p style="color: var(--color-text-secondary);">No cases yet. Be the first to submit a claim!</p>
                @auth
                <a href="{{ route('cases.create') }}" class="btn-primary inline-block mt-4">
                    Create First Case
                </a>
                @endauth
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $cases->links() }}
    </div>
</div>
@endsection
