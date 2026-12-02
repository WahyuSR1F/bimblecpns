<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserProfile>
 */
class UserProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'photo_path' => null,
            'birth_date' => fake()->dateTimeBetween('-35 years', '-18 years'),
            'gender' => fake()->randomElement(array_keys(UserProfile::genders())),
            'province' => fake()->randomElement(['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur']),
            'city' => fake()->city(),
            'education_level' => fake()->randomElement(array_keys(UserProfile::educationLevels())),
            'major' => fake()->randomElement(['Ilmu Administrasi Negara', 'Akuntansi', 'Teknik Informatika', 'Hukum', 'Manajemen']),
            'gpa' => fake()->randomFloat(2, 2.5, 4),
            'target_position' => fake()->randomElement(['Analis Kebijakan Ahli Pertama', 'Pranata Komputer Ahli Pertama', 'Analis Pengelola Keuangan APBN', 'Auditor Ahli Pertama']),
            'target_score' => fake()->numberBetween(300, 550),
            'registration_path' => fake()->randomElement(array_keys(UserProfile::registrationPaths())),
            'notif_whatsapp' => true,
            'notif_email' => true,
            'notif_bkn' => true,
            'two_factor_enabled' => false,
        ];
    }
}
