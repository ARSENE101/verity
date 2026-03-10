@extends('layouts.app')

@section('title', 'Browse Cases')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Browse All Cases</h1>
        <p style="color: var(--color-text-secondary);">Explore cases by type and status.</p>
    </div>

    <!-- Filters -->
    <div class="card mb-6">
        <div class="p-4">
            <form method="GET" action="{{ route('cases.browse') }}" class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium mb-2">Case Type</label>
                    <select name="type" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);">
                        <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Types</option>
                        <option value="original" {{ $type === 'original' ? 'selected' : '' }}>Original</option>
                        <option value="challenge" {{ $type === 'challenge' ? 'selected' : '' }}>Challenge</option>
                        <option value="extension" {{ $type === 'extension' ? 'selected' : '' }}>Extension</option>
                        <option value="clarification" {{ $type === 'clarification' ? 'selected' : '' }}>Clarification</option>
                    </select>
                </div>
                
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="open" {{ $status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="reviewing" {{ $status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                        <option value="closed" {{ $status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                
                <div class="pt-6">
                    <button type="submit" class="btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cases Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($cases as $case)
            <div class="card hover:border-blue-500 transition-all cursor-pointer" onclick="window.location='{{ route('cases.show', $case->uuid) }}'">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <span class="status-badge status-{{ $case->status }}">
                            {{ ucfirst($case->status) }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded" style="background-color: var(--color-accent-blue); color: #fff;">
                            {{ ucfirst($case->case_type) }}
                        </span>
                    </div>
                    
                    <h3 class="text-lg font-semibold mb-2">{{ $case->title }}</h3>
                    <p class="text-sm mb-4" style="color: var(--color-text-secondary);">
                        {{ Str::limit($case->claim_statement, 150) }}
                    </p>
                    
                    <div class="flex items-center justify-between text-xs" style="color: var(--color-text-secondary);">
                        <span>By {{ $case->user->name }}</span>
                        <span>{{ $case->created_at->diffForHumans() }}</span>
                    </div>
                    
                    @if($case->hasVerdict())
                        <div class="mt-4 pt-4" style="border-top: 1px solid var(--color-border);">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold">Verdict:</span>
                                <span class="font-bold" style="color: var(--color-status-closed);">
                                    {{ $case->verdict->getCorrectnessFormatted() }} Correct
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-2 card p-12 text-center">
                <p style="color: var(--color-text-secondary);">No cases found matching your filters.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $cases->appends(['type' => $type, 'status' => $status])->links() }}
    </div>

</div>
@endsection
