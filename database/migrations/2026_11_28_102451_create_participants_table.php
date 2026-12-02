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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 30)->nullable()->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tier', 20)->default('trial');
            $table->date('active_until')->nullable();
            $table->string('target_agency')->nullable();
            $table->string('target_position')->nullable();
            $table->unsignedSmallInteger('twk_score')->default(0);
            $table->unsignedSmallInteger('tiu_score')->default(0);
            $table->unsignedSmallInteger('tkp_score')->default(0);
            $table->unsignedSmallInteger('tryout_count')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index('tier');
            $table->index('status');
            $table->index(['status', 'tier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
