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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_comment_id')->nullable()->constrained('comments')->onDelete('cascade');
            
            // Comment Content
            $table->text('content');
            
            // Comment Type (color-coded in UI)
            $table->enum('type', [
                'interpretation',      // Blue
                'supporting_evidence', // Green
                'counterpoint',        // Red
                'critique'            // Amber
            ])->default('interpretation');
            
            // Engagement
            $table->integer('likes_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_featured')->default(false);
            
            // Moderation
            $table->boolean('is_flagged')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->text('moderation_note')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('case_id');
            $table->index('user_id');
            $table->index('type');
            $table->index('parent_comment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
