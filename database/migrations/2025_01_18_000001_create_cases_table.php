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
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Case Details
            $table->string('title');
            $table->text('claim_statement');
            $table->enum('case_type', ['original', 'challenge', 'extension', 'clarification'])->default('original');
            $table->enum('status', ['open', 'reviewing', 'closed'])->default('open');
            
            // Relationships (for case graph)
            $table->foreignId('parent_case_id')->nullable()->constrained('cases')->onDelete('cascade');
            
            // Stakes & Economics
            $table->decimal('stake_pool', 10, 2)->default(0);
            $table->decimal('minimum_stake', 10, 2)->default(0);
            
            // Metadata
            $table->integer('view_count')->default(0);
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index('status');
            $table->index('case_type');
            $table->index('user_id');
            $table->index('parent_case_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
