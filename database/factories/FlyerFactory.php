<?php

namespace Database\Factories;

use App\Models\Flyer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Flyer>
 */
class FlyerFactory extends Factory
{
    protected $model = Flyer::class;

    public function definition(): array
    {
        return [
            'title' => 'Flyer '.fake()->words(2, true),
            'type' => fake()->randomElement(array_keys(Flyer::types())),
            'image' => 'images/flyers/sample.jpg',
            'detail_url' => null,
            'detail_label' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function landing(): static
    {
        return $this->state(fn (array $attributes): array => ['type' => 'landing']);
    }

    public function member(): static
    {
        return $this->state(fn (array $attributes): array => ['type' => 'member']);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => ['is_active' => false]);
    }
}
