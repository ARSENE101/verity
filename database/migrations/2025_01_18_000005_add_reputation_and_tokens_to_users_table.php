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
        Schema::table('users', function (Blueprint $table) {
            // Reputation System
            $table->integer('reputation_score')->default(0)->after('email');
            $table->decimal('accuracy_rating', 5, 2)->default(0)->after('reputation_score'); // 0-100
            
            // Token/Economy
            $table->decimal('token_balance', 10, 2)->default(0)->after('accuracy_rating');
            $table->decimal('lifetime_earnings', 10, 2)->default(0)->after('token_balance');
            
            // User Role/Type
            $table->enum('user_type', ['regular', 'creator', 'judge', 'expert', 'admin'])->default('regular')->after('lifetime_earnings');
            
            // Profile & Identity
            $table->text('bio')->nullable()->after('user_type');
            $table->string('avatar')->nullable()->after('bio');
            $table->json('expertise_areas')->nullable()->after('avatar'); // Array of expertise
            
            // Verification
            $table->boolean('is_verified')->default(false)->after('expertise_areas');
            $table->timestamp('verified_at')->nullable()->after('is_verified');
            
            // Activity Metrics
            $table->integer('cases_created')->default(0)->after('verified_at');
            $table->integer('cases_won')->default(0)->after('cases_created');
            $table->integer('cases_lost')->default(0)->after('cases_won');
            $table->integer('verdicts_issued')->default(0)->after('cases_lost'); // For judges
            
            // Indexes
            $table->index('reputation_score');
            $table->index('user_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'reputation_score',
                'accuracy_rating',
                'token_balance',
                'lifetime_earnings',
                'user_type',
                'bio',
                'avatar',
                'expertise_areas',
                'is_verified',
                'verified_at',
                'cases_created',
                'cases_won',
                'cases_lost',
                'verdicts_issued'
            ]);
        });
    }
};
