<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    /**
     * Display a listing of cases (Feed/Discovery)
     */
    public function index()
    {
        $cases = CaseModel::with(['user', 'verdict'])
            ->latest()
            ->paginate(20);

        return view('cases.index', compact('cases'));
    }

    /**
     * Show the form for creating a new case
     */
    public function create()
    {
        return view('cases.create');
    }

    /**
     * Store a newly created case
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'claim_statement' => 'required|string',
            'case_type' => 'required|in:original,challenge,extension,clarification',
            'parent_case_id' => 'nullable|exists:cases,id',
            'minimum_stake' => 'nullable|numeric|min:0',
        ]);

        $case = Auth::user()->cases()->create([
            'title' => $validated['title'],
            'claim_statement' => $validated['claim_statement'],
            'case_type' => $validated['case_type'],
            'parent_case_id' => $validated['parent_case_id'] ?? null,
            'minimum_stake' => $validated['minimum_stake'] ?? 0,
            'status' => 'open',
        ]);

        // Update user stats
        Auth::user()->increment('cases_created');

        return redirect()->route('cases.show', $case->uuid)
            ->with('success', 'Case created successfully!');
    }

    /**
     * Display the specified case (CORE PAGE - Module 2)
     */
    public function show($uuid)
    {
        $case = CaseModel::where('uuid', $uuid)
            ->with(['user', 'evidence.user', 'verdict', 'comments.user'])
            ->firstOrFail();

        // Increment view count
        $case->incrementViews();

        return view('cases.show', compact('case'));
    }

    /**
     * Show the form for editing the specified case
     */
    public function edit($uuid)
    {
        $case = CaseModel::where('uuid', $uuid)->firstOrFail();

        // Only allow editing if case is open and user owns it
        if ($case->user_id !== Auth::id() || !$case->isOpen()) {
            abort(403, 'You cannot edit this case.');
        }

        return view('cases.edit', compact('case'));
    }

    /**
     * Update the specified case
     */
    public function update(Request $request, $uuid)
    {
        $case = CaseModel::where('uuid', $uuid)->firstOrFail();

        // Only allow editing if case is open and user owns it
        if ($case->user_id !== Auth::id() || !$case->isOpen()) {
            abort(403, 'You cannot edit this case.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'claim_statement' => 'required|string',
        ]);

        $case->update($validated);

        return redirect()->route('cases.show', $case->uuid)
            ->with('success', 'Case updated successfully!');
    }

    /**
     * Close a case and trigger AI verdict generation
     */
    public function close($uuid)
    {
        $case = CaseModel::where('uuid', $uuid)->firstOrFail();

        // Only case owner can close it
        if ($case->user_id !== Auth::id()) {
            abort(403, 'You cannot close this case.');
        }

        // Check if case has evidence
        if ($case->evidence()->count() === 0) {
            return redirect()->back()
                ->with('error', 'Cannot close case without evidence.');
        }

        // Update case status to reviewing
        $case->update(['status' => 'reviewing']);

        // Redirect to verdict generation (will be handled by VerdictController)
        return redirect()->route('verdicts.generate', $case->uuid)
            ->with('info', 'Generating AI verdict...');
    }

    /**
     * Delete the specified case
     */
    public function destroy($uuid)
    {
        $case = CaseModel::where('uuid', $uuid)->firstOrFail();

        // Only allow deletion if case is open, has no verdict, and user owns it
        if ($case->user_id !== Auth::id() || $case->hasVerdict() || !$case->isOpen()) {
            abort(403, 'You cannot delete this case.');
        }

        $case->delete();

        return redirect()->route('cases.index')
            ->with('success', 'Case deleted successfully.');
    }

    /**
     * Browse cases by type
     */
    public function browse(Request $request)
    {
        $type = $request->input('type', 'all');
        $status = $request->input('status', 'all');

        $query = CaseModel::with(['user', 'verdict']);

        if ($type !== 'all') {
            $query->where('case_type', $type);
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $cases = $query->latest()->paginate(20);

        return view('cases.browse', compact('cases', 'type', 'status'));
    }

    /**
     * Show case graph (relationships)
     */
    public function graph($uuid)
    {
        $case = CaseModel::where('uuid', $uuid)
            ->with(['parentCase', 'childCases'])
            ->firstOrFail();

        // Build graph data (will be used by frontend)
        $graphData = $this->buildGraphData($case);

        return view('cases.graph', compact('case', 'graphData'));
    }

    /**
     * Build graph data for case relationships
     */
    private function buildGraphData($case)
    {
        // This will be used by frontend JavaScript to render the case graph
        $nodes = [];
        $edges = [];

        // Add current case
        $nodes[] = [
            'id' => $case->id,
            'uuid' => $case->uuid,
            'title' => $case->title,
            'type' => $case->case_type,
            'status' => $case->status,
        ];

        // Add parent if exists
        if ($case->parentCase) {
            $nodes[] = [
                'id' => $case->parentCase->id,
                'uuid' => $case->parentCase->uuid,
                'title' => $case->parentCase->title,
                'type' => $case->parentCase->case_type,
                'status' => $case->parentCase->status,
            ];
            $edges[] = [
                'from' => $case->parentCase->id,
                'to' => $case->id,
            ];
        }

        // Add children
        foreach ($case->childCases as $child) {
            $nodes[] = [
                'id' => $child->id,
                'uuid' => $child->uuid,
                'title' => $child->title,
                'type' => $child->case_type,
                'status' => $child->status,
            ];
            $edges[] = [
                'from' => $case->id,
                'to' => $child->id,
            ];
        }

        return [
            'nodes' => $nodes,
            'edges' => $edges,
        ];
    }
}
