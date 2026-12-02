<?php

use App\Models\Package;
use Database\Seeders\PackageSeeder;

test('a package can be created with its catalog attributes', function () {
    $package = Package::factory()->active()->create([
        'code' => 'PKT-SKD-VIP',
        'slug' => 'vip',
        'name' => 'SKD Platinum VIP',
        'price' => 299000,
        'list_price' => 499000,
        'quota' => 3000,
        'enrolled_count' => 2850,
        'features' => [
            ['text' => '30x Tryout CAT', 'included' => true],
            'Klinik tanya tutor',
        ],
    ]);

    expect($package->fresh())
        ->price->toBe(299000)
        ->list_price->toBe(499000)
        ->categoryLabel()->toBe(Package::categories()[$package->category])
        ->statusLabel()->toBe('Aktif')
        ->isFree()->toBeFalse()
        ->discountPercent()->toBe(40)
        ->remainingQuota()->toBe(150)
        ->quotaPercentage()->toBe(95.0)
        ->isQuotaFull()->toBeFalse();
});

test('a free package has no discount and can be marked as quota full', function () {
    $package = Package::factory()->free()->create([
        'quota' => 100,
        'enrolled_count' => 100,
    ]);

    expect($package->isFree())->toBeTrue()
        ->and($package->discountPercent())->toBeNull()
        ->and($package->isQuotaFull())->toBeTrue()
        ->and($package->remainingQuota())->toBe(0);
});

test('package features are normalized into text and included flags', function () {
    $package = Package::factory()->create([
        'features' => [
            ['text' => 'Video pembahasan', 'included' => false],
            'Ranking nasional',
        ],
    ]);

    expect($package->featureList())->toBe([
        ['text' => 'Video pembahasan', 'included' => false],
        ['text' => 'Ranking nasional', 'included' => true],
    ]);
});

test('active and ordered scopes only return published packages in catalog order', function () {
    Package::factory()->create(['name' => 'Draft Paket', 'status' => 'draft', 'sort_order' => 1]);
    $second = Package::factory()->active()->create(['name' => 'Kedua', 'sort_order' => 2]);
    $first = Package::factory()->active()->create(['name' => 'Pertama', 'sort_order' => 1]);

    $names = Package::query()->active()->ordered()->pluck('name')->all();

    expect($names)->toBe([$first->name, $second->name]);
});

test('the package seeder mirrors the plan configuration into the catalog', function () {
    $this->seed(PackageSeeder::class);

    expect(Package::count())->toBe(count(config('plans')));

    $gold = Package::where('slug', 'gold')->firstOrFail();
    $silver = Package::where('slug', 'silver')->firstOrFail();

    expect($gold->name)->toBe(config('plans.gold.name'))
        ->and($gold->price)->toBe(config('plans.gold.price'))
        ->and($gold->validity_days)->toBe(config('plans.gold.validity_days'))
        ->and($gold->is_featured)->toBeFalse()
        ->and($gold->featureList())->toHaveCount(count(config('plans.gold.features')))
        ->and($silver->is_featured)->toBeTrue();
});
