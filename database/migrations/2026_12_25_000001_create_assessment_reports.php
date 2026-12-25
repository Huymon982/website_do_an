<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('survey_revision')->default(0);
            $table->string('survey_version')->nullable();
        });
        Schema::create('assessment_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('revision');
            $table->json('snapshot');
            $table->json('result')->nullable();
            $table->string('model')->nullable();
            $table->timestamps();
            $table->unique(['user_id','revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_reports');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['survey_revision','survey_version']));
    }
};