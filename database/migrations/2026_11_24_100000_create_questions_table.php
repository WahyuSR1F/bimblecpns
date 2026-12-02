<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 90)->unique();
            $table->text('text');
            $table->string('category', 5);
            $table->string('subtopic', 255)->nullable();
            $table->string('difficulty', 10)->default('sedang');
            $table->unsignedInteger('weight')->default(5);
            $table->string('answer_key', 5)->nullable();
            $table->text('explanation')->nullable();
            $table->string('status', 16)->default('active');
            $table->json('allowed_plans')->nullable();
            $table->json('options')->nullable();
            $table->timestamps();

            $table->index('category');
            $table->index('status');
            $table->index('difficulty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
