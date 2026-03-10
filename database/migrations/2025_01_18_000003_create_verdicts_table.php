<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('verdicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->unique()->constrained()->onDelete('cascade');
            
            // Verdict Details (IMMUTABLE once set)
            $table->decimal('correctness_percentage', 5, 2); // e.g., 75.50
            $table->text('ai_explanation'); // AI's reasoning
            $table->text('evidence_summary'); // Summary of evidence considered
            
            // Judge Panel (if human verification applied)
            $table->json('judge_panel')->nullable(); // Array of judge IDs who reviewed
            $table->boolean('human_verified')->default(false);
            $table->timestamp('human_verified_at')->nullable();
            
            // Verdict Metadata
            $table->enum('verdict_type', ['ai_only', 'ai_human_verified'])->default('ai_only');
            $table->string('ai_model_used')->default('gemini-pro'); // Track which AI model
            $table->timestamp('finalized_at')->nullable();
            
            // Immutability Lock
            $table->boolean('is_locked')->default(true); // Always locked after creation
            $table->text('lock_hash')->nullable(); // Optional: cryptographic proof of immutability
            
            $table->timestamps();
            
            // Indexes
            $table->index('case_id');
            $table->index('human_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verdicts');
    }
};