<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
    /**
     * Store new evidence for a case
     */
    public function store(Request $request, $caseUuid)
    {
        $case = CaseModel::where('uuid', $caseUuid)->firstOrFail();

        // Check if case is still open
        if (!$case->isOpen()) {
            return redirect()->back()
                ->with('error', 'Cannot add evidence to a closed case.');
        }

        $validated = $request->validate([
            'type' => 'required|in:text,image,document,video,link',
            'content' => 'required_if:type,text,link|nullable|string',
            'file' => 'required_if:type,image,document,video|nullable|file|max:10240', // 10MB max
            'description' => 'nullable|string|max:500',
            'submitted_by' => 'required|in:claimant,challenger,third_party',
        ]);

        $evidenceData = [
            'case_id' => $case->id,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'submitted_by' => $validated['submitted_by'],
        ];

        // Handle different evidence types
        if ($validated['type'] === 'text' || $validated['type'] === 'link') {
            $evidenceData['content'] = $validated['content'];
        } else {
            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('evidence/' . $case->uuid, 'public');
                
                $evidenceData['file_path'] = $path;
                $evidenceData['file_name'] = $file->getClientOriginalName();
                $evidenceData['file_type'] = $file->getClientMimeType();
                $evidenceData['file_size'] = $file->getSize();
            }
        }

        Evidence::create($evidenceData);

        return redirect()->route('cases.show', $case->uuid)
            ->with('success', 'Evidence added successfully!');
    }

    /**
     * Delete evidence
     */
    public function destroy($evidenceId)
    {
        $evidence = Evidence::findOrFail($evidenceId);

        // Only allow deletion if user owns it and case is still open
        if ($evidence->user_id !== Auth::id() || !$evidence->case->isOpen()) {
            abort(403, 'You cannot delete this evidence.');
        }

        // Delete file if exists
        if ($evidence->file_path) {
            Storage::disk('public')->delete($evidence->file_path);
        }

        $caseUuid = $evidence->case->uuid;
        $evidence->delete();

        return redirect()->route('cases.show', $caseUuid)
            ->with('success', 'Evidence deleted successfully.');
    }

    /**
     * Verify evidence (for judges/admins)
     */
    public function verify($evidenceId)
    {
        $evidence = Evidence::findOrFail($evidenceId);

        // Only judges and admins can verify
        if (!Auth::user()->isJudge() && !Auth::user()->isAdmin()) {
            abort(403, 'Only judges can verify evidence.');
        }

        $evidence->verify();

        return redirect()->back()
            ->with('success', 'Evidence verified successfully.');
    }

    /**
     * Download evidence file
     */
    public function download($evidenceId)
    {
        $evidence = Evidence::findOrFail($evidenceId);

        if (!$evidence->file_path) {
            abort(404, 'No file available for download.');
        }

        return Storage::disk('public')->download($evidence->file_path, $evidence->file_name);
    }
}
