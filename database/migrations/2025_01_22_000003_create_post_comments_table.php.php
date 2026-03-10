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
        Schema::create('post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_comment_id')->nullable()->constrained('post_comments')->onDelete('cascade');
            
            // Comment Content
            $table->text('content');
            
            // Stance (debate positioning)
            $table->enum('stance', ['supports', 'refutes', 'neutral'])->default('neutral');
            
            // Engagement
            $table->integer('likes_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            
            // Moderation
            $table->boolean('is_hidden')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('post_id');
            $table->index('user_id');
            $table->index('stance');
            $table->index('parent_comment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_comments');
    }
};
