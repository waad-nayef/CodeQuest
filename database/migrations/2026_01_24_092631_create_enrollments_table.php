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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->integer('xp_earned')->default(0);

            $table->integer('completed_topics')->default(0);
            $table->integer('completed_modules')->default(0);
            $table->integer('completed_projects')->default(0);

            $table->foreignId('last_topic_id')->nullable()->constrained('topics')->nullOnDelete()->default(1);
            $table->foreignId('last_project_id')->nullable()->constrained('projects')->nullOnDelete()->default(1);

            $table->boolean('is_completed')->default(false);
            $table->integer('progress_percentage')->default(0);

            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'course_id']);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
