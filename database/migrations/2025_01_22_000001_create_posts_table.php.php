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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Post Content
            $table->text('content');
            $table->enum('type', ['opinion', 'prediction', 'fact'])->default('opinion');
            $table->enum('status', ['normal', 'upgraded', 'locked', 'verified'])->default('normal');
            
            // Engagement Metrics
            $table->integer('agree_count')->default(0);
            $table->integer('disagree_count')->default(0);
            $table->integer('comment_count')->default(0);
            $table->integer('hype_count')->default(0);
            $table->integer('view_count')->default(0);
            
            // Optional Media
            $table->string('media_path')->nullable();
            $table->string('media_type')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('user_id');
            $table->index('status');
            $table->index('type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
