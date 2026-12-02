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
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_packet_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('package_code', 90)->nullable();
            $table->unsignedInteger('total_questions')->default(0);
            $table->unsignedInteger('answered_questions')->default(0);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedInteger('twk_score')->default(0);
            $table->unsignedInteger('tiu_score')->default(0);
            $table->unsignedInteger('tkp_score')->default(0);
            $table->unsignedInteger('twk_max')->default(0);
            $table->unsignedInteger('tiu_max')->default(0);
            $table->unsignedInteger('tkp_max')->default(0);
            $table->unsignedInteger('twk_correct')->default(0);
            $table->unsignedInteger('tiu_correct')->default(0);
            $table->unsignedInteger('tkp_correct')->default(0);
            $table->unsignedInteger('twk_total')->default(0);
            $table->unsignedInteger('tiu_total')->default(0);
            $table->unsignedInteger('tkp_total')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->json('answers')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'completed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
