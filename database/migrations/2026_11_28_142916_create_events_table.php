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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 30)->default('skd_cpns');
            $table->string('access', 20)->default('free');
            $table->string('status', 20)->default('upcoming');
            $table->string('batch')->nullable();
            $table->text('description')->nullable();
            $table->string('prize')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->unsignedInteger('quota')->default(0);
            $table->unsignedInteger('participants_count')->default(0);
            $table->unsignedSmallInteger('highest_score')->default(0);
            $table->unsignedSmallInteger('question_count')->default(110);
            $table->unsignedSmallInteger('duration_minutes')->default(100);
            $table->boolean('auto_proctoring')->default(true);
            $table->timestamps();

            $table->index('status');
            $table->index('category');
            $table->index('access');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
