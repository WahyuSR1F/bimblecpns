<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Paket '.fake()->unique()->words(2, true);

        return [
            'code' => strtoupper(fake()->unique()->bothify('PKT-####')),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'name' => $name,
            'tagline' => fake()->sentence(4),
            'description' => fake()->sentence(12),
            'category' => fake()->randomElement(array_keys(Package::categories())),
            'price' => fake()->randomElement([0, 99000, 179000, 299000]),
            'list_price' => null,
            'discount_label' => null,
            'validity_days' => fake()->randomElement([7, 90, 180, 365]),
            'quota' => fake()->randomElement([null, 500, 1000, 3000]),
            'enrolled_count' => 0,
            'badge' => null,
            'features' => [
                ['text' => '10 Paket Simulasi CAT SKD', 'included' => true],
                ['text' => 'Kunci jawaban & pembahasan teks', 'included' => true],
                ['text' => 'AI Diagnosa Kelemahan Subtes', 'included' => false],
            ],
            'cta_label' => 'Pilih Paket',
            'footnote' => null,
            'status' => 'draft',
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'active']);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'archived']);
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes): array => [
            'price' => 0,
            'list_price' => null,
            'validity_days' => 7,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => ['is_featured' => true]);
    }
}
