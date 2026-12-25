<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('school')->nullable();
            $table->string('major')->nullable();
            $table->string('study_year')->nullable();
            $table->text('interests')->nullable();
            $table->json('assessment_answers')->nullable();
            $table->timestamp('assessment_completed_at')->nullable();
            $table->text('learning_goal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['school', 'major', 'study_year', 'interests', 'assessment_answers', 'assessment_completed_at', 'learning_goal']);
        });
    }
};
