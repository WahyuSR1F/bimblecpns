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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->foreignId('participant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();

            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 30)->nullable();

            $table->unsignedInteger('amount');
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('admin_fee')->default(0);
            $table->unsignedInteger('total_amount');
            $table->string('currency', 3)->default('IDR');

            $table->string('status', 20)->default('pending');
            $table->string('payment_provider', 30)->default('midtrans');
            $table->string('payment_method', 30)->nullable();
            $table->string('payment_channel', 50)->nullable();
            $table->string('va_number', 50)->nullable();
            $table->string('provider_reference', 100)->nullable();
            $table->string('snap_token', 255)->nullable();
            $table->text('payment_url')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('payment_method');
            $table->index('created_at');
            $table->index('provider_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
