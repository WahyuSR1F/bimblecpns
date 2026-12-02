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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('slug', 50)->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('category', 32)->default('skd_cpns');
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('list_price')->nullable();
            $table->string('discount_label', 20)->nullable();
            $table->unsignedSmallInteger('validity_days')->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->unsignedInteger('enrolled_count')->default(0);
            $table->string('badge', 50)->nullable();
            $table->json('features')->nullable();
            $table->string('cta_label', 100)->nullable();
            $table->string('footnote', 255)->nullable();
            $table->string('status', 16)->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('category');
            $table->index('status');
            $table->index(['status', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
