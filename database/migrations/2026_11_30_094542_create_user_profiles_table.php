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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->string('photo_path')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('city', 100)->nullable();

            $table->string('education_level', 30)->nullable();
            $table->string('major', 150)->nullable();
            $table->decimal('gpa', 3, 2)->nullable();

            $table->string('target_position', 150)->nullable();
            $table->unsignedSmallInteger('target_score')->nullable();
            $table->string('registration_path', 50)->nullable();

            $table->boolean('notif_whatsapp')->default(true);
            $table->boolean('notif_email')->default(true);
            $table->boolean('notif_bkn')->default(true);
            $table->boolean('two_factor_enabled')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
