@extends('layouts.app')

@section('title', 'Create New Case')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Create New Case</h1>
        <p style="color: var(--color-text-secondary);">Submit a claim for truth evaluation by AI and the community.</p>
    </div>

    <div class="card">
        <div class="p-6">
            <form action="{{ route('cases.store') }}" method="POST">
                @csrf
                
                <!-- Step 1: Case Title -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Case Title</label>
                    <input type="text" name="title" class="w-full px-4 py-3 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="e.g., Is Climate Change Caused by Human Activity?" required value="{{ old('title') }}">
                    @error('title')
                        <p class="text-sm mt-1" style="color: var(--color-counterpoint);">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Step 2: Claim Statement -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Claim Statement</label>
                    <textarea name="claim_statement" rows="5" class="w-full px-4 py-3 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="Clearly state the claim you want evaluated. Be specific and factual." required>{{ old('claim_statement') }}</textarea>
                    <p class="text-xs mt-2" style="color: var(--color-text-secondary);">Make your claim clear, specific, and verifiable. Avoid opinions or subjective statements.</p>
                    @error('claim_statement')
                        <p class="text-sm mt-1" style="color: var(--color-counterpoint);">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Step 3: Case Type -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Case Type</label>
                    <select name="case_type" class="w-full px-4 py-3 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" required>
                        <option value="original">Original Claim</option>
                        <option value="challenge">Challenge to Existing Case</option>
                        <option value="extension">Extension of Existing Case</option>
                        <option value="clarification">Clarification Request</option>
                    </select>
                    @error('case_type')
                        <p class="text-sm mt-1" style="color: var(--color-counterpoint);">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Optional: Minimum Stake -->
                <div class="mb-6 p-4 rounded-lg" style="background-color: var(--color-bg-header); border: 1px solid var(--color-border);">
                    <label class="block text-sm font-medium mb-2">Minimum Stake (Optional)</label>
                    <div class="flex items-center space-x-2">
                        <span class="text-xl">$</span>
                        <input type="number" name="minimum_stake" min="0" step="0.01" class="flex-1 px-4 py-2 rounded-lg" style="background-color: var(--color-bg-card); border: 1px solid var(--color-border); color: var(--color-text-primary);" placeholder="0.00" value="{{ old('minimum_stake', 0) }}">
                    </div>
                    <p class="text-xs mt-2" style="color: var(--color-text-secondary);">Stakes determine scrutiny level. Leave at $0 for basic AI review.</p>
                </div>

                <!-- Important Notice -->
                <div class="mb-6 p-4 rounded-lg" style="background-color: var(--color-status-open); color: #000;">
                    <h3 class="font-bold mb-2">⚠️ Important</h3>
                    <ul class="text-sm space-y-1">
                        <li>• Once submitted, you can only edit while the case is open</li>
                        <li>• You'll need to add evidence before closing the case</li>
                        <li>• Verdicts are immutable once generated</li>
                        <li>• False or malicious claims may affect your reputation</li>
                    </ul>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('cases.index') }}" class="text-sm" style="color: var(--color-text-secondary);">Cancel</a>
                    <button type="submit" class="btn-primary px-8 py-3">
                        Create Case
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
