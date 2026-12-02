<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomElement([99000, 129000, 149000, 189000, 299000, 379000]);
        $discount = fake()->randomElement([0, 0, 20000, 50000]);
        $status = fake()->randomElement(['pending', 'paid', 'paid', 'paid', 'expired', 'failed']);

        return [
            'reference' => 'TRX-'.now()->format('Ymd').'-'.fake()->unique()->bothify('??####'),
            'participant_id' => null,
            'package_id' => null,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->unique()->safeEmail(),
            'customer_phone' => fake()->numerify('08##########'),
            'amount' => $amount,
            'discount_amount' => $discount,
            'admin_fee' => 0,
            'total_amount' => $amount - $discount,
            'currency' => 'IDR',
            'status' => $status,
            'payment_provider' => 'midtrans',
            'payment_method' => fake()->randomElement(array_keys(Transaction::paymentMethods())),
            'payment_channel' => null,
            'va_number' => null,
            'provider_reference' => fake()->bothify('order-####-????'),
            'snap_token' => null,
            'payment_url' => null,
            'paid_at' => $status === 'paid' ? fake()->dateTimeBetween('-30 days', 'now') : null,
            'expired_at' => $status === 'expired' ? fake()->dateTimeBetween('-30 days', 'now') : fake()->dateTimeBetween('now', '+1 day'),
            'settled_at' => null,
            'refunded_at' => null,
            'failure_reason' => $status === 'failed' ? 'Pembayaran ditolak oleh bank penerbit.' : null,
            'notes' => null,
            'metadata' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'paid',
            'paid_at' => now()->subHours(fake()->numberBetween(1, 240)),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'pending',
            'paid_at' => null,
            'expired_at' => now()->addHours(2),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'expired',
            'paid_at' => null,
            'expired_at' => now()->subHours(4),
        ]);
    }
}
