<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Verdict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VerdictController extends Controller
{
    /**
     * Generate AI verdict for a case
     */
    public function generate($caseUuid)
    {
        $case = CaseModel::where('uuid', $caseUuid)
            ->with(['evidence', 'user'])
            ->firstOrFail();

        // Check if verdict already exists
        if ($case->hasVerdict()) {
            return redirect()->route('cases.show', $case->uuid)
                ->with('error', 'Verdict already exists for this case.');
        }

        // Check if case has evidence
        if ($case->evidence()->count() === 0) {
            return redirect()->route('cases.show', $case->uuid)
                ->with('error', 'Cannot generate verdict without evidence.');
        }

        try {
            // Generate AI verdict using Gemini
            $verdictData = $this->generateAIVerdict($case);

            // Create verdict
            $verdict = Verdict::create([
                'case_id' => $case->id,
                'correctness_percentage' => $verdictData['correctness_percentage'],
                'ai_explanation' => $verdictData['explanation'],
                'evidence_summary' => $verdictData['evidence_summary'],
                'verdict_type' => 'ai_only',
                'ai_model_used' => 'gemini-2.5-flash',
                'is_locked' => true,
            ]);

            // Finalize the verdict
            $verdict->finalize();

            // Close the case
            $case->close();

            // Update user stats based on verdict (non-critical, so don't fail if this errors)
            try {
                $this->updateUserStats($case, $verdictData['correctness_percentage']);
            } catch (\Exception $statsError) {
                Log::warning('Failed to update user stats: ' . $statsError->getMessage());
            }

            return redirect()->route('cases.show', $case->uuid)
                ->with('success', 'Verdict generated successfully!');

        } catch (\Exception $e) {
            Log::error('Verdict generation failed: ' . $e->getMessage());
            
            return redirect()->route('cases.show', $case->uuid)
                ->with('error', 'Failed to generate verdict. Please try again.');
        }
    }

    /**
     * Generate AI verdict using Gemini API
     */
    private function generateAIVerdict($case)
    {
        // Prepare evidence for AI analysis
        $evidenceText = $this->prepareEvidenceForAI($case);

        // Build the prompt
        $prompt = $this->buildVerdictPrompt($case, $evidenceText);

        // Call Gemini API
        $response = Http::timeout(60)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . env('GEMINI_API_KEY'), [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 2048,
                ],
            ]);

        if (!$response->successful()) {
            throw new \Exception('Gemini API request failed: ' . $response->body());
        }

        $result = $response->json();
        
        // Extract the AI response
        $aiResponse = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

        // Parse the AI response to extract structured data
        return $this->parseAIResponse($aiResponse);
    }

    /**
     * Prepare evidence text for AI analysis
     */
    private function prepareEvidenceForAI($case)
    {
        $evidenceText = '';

        foreach ($case->evidence as $evidence) {
            $evidenceText .= "\n\n--- Evidence #{$evidence->id} ---\n";
            $evidenceText .= "Type: {$evidence->type}\n";
            $evidenceText .= "Submitted by: {$evidence->submitted_by}\n";
            
            if ($evidence->description) {
                $evidenceText .= "Description: {$evidence->description}\n";
            }

            if ($evidence->content) {
                $evidenceText .= "Content: {$evidence->content}\n";
            } elseif ($evidence->file_name) {
                $evidenceText .= "File: {$evidence->file_name}\n";
                $evidenceText .= "Note: File content needs manual review\n";
            }
        }

        return $evidenceText;
    }

    /**
     * Build the verdict prompt for AI
     */
    private function buildVerdictPrompt($case, $evidenceText)
    {
        return <<<PROMPT
You are an impartial AI judge tasked with evaluating the following claim based on the evidence provided.

**CLAIM:**
{$case->claim_statement}

**EVIDENCE PROVIDED:**
{$evidenceText}

**YOUR TASK:**
Analyze all the evidence and provide a verdict in the following EXACT JSON format:

{
    "correctness_percentage": <number between 0-100>,
    "explanation": "<detailed explanation of your reasoning>",
    "evidence_summary": "<summary of the evidence you considered>"
}

**GUIDELINES:**
1. Be objective and impartial
2. Base your verdict ONLY on the evidence provided
3. The correctness_percentage represents how correct the claim is (0 = completely false, 100 = completely true)
4. Provide clear reasoning in the explanation
5. Summarize which evidence was most influential in your decision
6. If evidence is contradictory, explain how you weighed it
7. Return ONLY the JSON object, no additional text

Provide your verdict now:
PROMPT;
    }

    /**
     * Parse AI response to extract structured verdict data
     */
    private function parseAIResponse($aiResponse)
    {
        // Try to extract JSON from the response
        $aiResponse = trim($aiResponse);
        
        // Remove markdown code blocks if present
        $aiResponse = preg_replace('/```json\s*/', '', $aiResponse);
        $aiResponse = preg_replace('/```\s*$/', '', $aiResponse);
        $aiResponse = trim($aiResponse);

        // Parse JSON
        $data = json_decode($aiResponse, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Failed to parse AI response as JSON: ' . json_last_error_msg());
        }

        // Validate required fields
        if (!isset($data['correctness_percentage']) || !isset($data['explanation']) || !isset($data['evidence_summary'])) {
            throw new \Exception('AI response missing required fields');
        }

        // Ensure percentage is within bounds
        $data['correctness_percentage'] = max(0, min(100, (float) $data['correctness_percentage']));

        return $data;
    }

    /**
     * Update user statistics based on verdict
     */
    private function updateUserStats($case, $correctnessPercentage)
    {
        $user = $case->user;

        // If claim is >70% correct, count as a win
        if ($correctnessPercentage >= 70) {
            $user->increment('cases_won');
        } elseif ($correctnessPercentage < 30) {
            $user->increment('cases_lost');
        }
        // Cases between 30-70% are considered neutral (no win/loss)

        // Update accuracy rating
        $user->updateAccuracy();

        // Award reputation points based on verdict quality
        $reputationPoints = (int) ($correctnessPercentage / 10);
        $user->incrementReputation($reputationPoints);
    }

    /**
     * Show verdict details (if needed separately)
     */
    public function show($caseUuid)
    {
        $case = CaseModel::where('uuid', $caseUuid)
            ->with('verdict')
            ->firstOrFail();

        if (!$case->hasVerdict()) {
            abort(404, 'No verdict found for this case.');
        }

        return view('verdicts.show', compact('case'));
    }
}