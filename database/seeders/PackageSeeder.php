<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    /**
     * Seed the catalog from the existing plan configuration.
     */
    public function run(): void
    {
        $sortOrder = 0;

        foreach (config('plans') as $slug => $plan) {
            $sortOrder++;

            Package::updateOrCreate(
                ['slug' => $slug],
                [
                    'code' => 'PKT-'.Str::upper($slug),
                    'name' => $plan['name'],
                    'tagline' => $plan['access_short'],
                    'description' => $plan['desc'],
                    'category' => 'skd_cpns',
                    'price' => $plan['price'],
                    'list_price' => $plan['list_price'],
                    'discount_label' => $plan['discount_label'],
                    'validity_days' => $plan['validity_days'],
                    'badge' => $plan['badge'],
                    'features' => $plan['features'],
                    'cta_label' => $plan['cta'],
                    'footnote' => $plan['footnote'],
                    'status' => 'active',
                    'is_featured' => (bool) $plan['highlighted'],
                    'sort_order' => $sortOrder,
                ],
            );
        }
    }
}
