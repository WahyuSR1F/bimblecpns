<?php

use App\Models\ExamCategory;
use App\Models\Question;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the passing grade page', function () {
    $this->get('/admin/passing-grade')->assertRedirect('/login');
});

test('administrators can visit the passing grade page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/passing-grade')
        ->assertOk()
        ->assertSee('Passing Grade &amp; Kategori', false);
});

test('the passing grade page displays categories from the database', function () {
    ExamCategory::factory()->create([
        'code' => 'TKP',
        'name' => 'Tes Karakteristik Pribadi',
        'passing_grade' => 166,
        'max_score' => 225,
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/passing-grade')
        ->assertOk()
        ->assertSee('Tes Karakteristik Pribadi')
        ->assertSee('166');
});

test('an administrator can create a category from the passing grade page', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.passing-grade')
        ->call('openCreateModal')
        ->set('categoryForm.code', 'tkp')
        ->set('categoryForm.name', 'Tes Karakteristik Pribadi')
        ->set('categoryForm.description', 'Pelayanan publik dan profesionalisme.')
        ->set('categoryForm.passing_grade', 166)
        ->set('categoryForm.max_score', 225)
        ->set('categoryForm.question_count', 45)
        ->set('categoryForm.sort_order', 3)
        ->set('categoryForm.is_active', true)
        ->call('saveCategory')
        ->assertHasNoErrors();

    $category = ExamCategory::query()->where('code', 'TKP')->firstOrFail();

    expect($category->name)->toBe('Tes Karakteristik Pribadi')
        ->and($category->passing_grade)->toBe(166)
        ->and($category->max_score)->toBe(225)
        ->and($category->is_active)->toBeTrue();
});

test('the category form validates passing grade against the maximum score', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.passing-grade')
        ->call('openCreateModal')
        ->set('categoryForm.code', 'TWK')
        ->set('categoryForm.name', 'Tes Wawasan Kebangsaan')
        ->set('categoryForm.passing_grade', 200)
        ->set('categoryForm.max_score', 150)
        ->set('categoryForm.question_count', 30)
        ->set('categoryForm.sort_order', 1)
        ->call('saveCategory')
        ->assertHasErrors('categoryForm.passing_grade');

    expect(ExamCategory::query()->count())->toBe(0);
});

test('an administrator can update a category from the passing grade page', function () {
    $this->actingAs(adminUser());

    $category = ExamCategory::factory()->create([
        'code' => 'TIU',
        'name' => 'Tes Intelegensia Umum',
        'passing_grade' => 80,
        'max_score' => 175,
    ]);

    Volt::test('admin.passing-grade')
        ->call('openEditModal', $category->id)
        ->set('categoryForm.passing_grade', 90)
        ->call('saveCategory')
        ->assertHasNoErrors();

    $category->refresh();

    expect($category->passing_grade)->toBe(90)
        ->and($category->code)->toBe('TIU');
});

test('a category that still has questions cannot be deleted', function () {
    $this->actingAs(adminUser());

    Question::factory()->create(['category' => 'TWK']);

    $category = ExamCategory::factory()->create(['code' => 'TWK']);

    Volt::test('admin.passing-grade')
        ->call('confirmDelete', $category->id)
        ->call('deleteCategory');

    expect(ExamCategory::query()->whereKey($category->id)->exists())->toBeTrue();
});

test('an administrator can delete an unused category', function () {
    $this->actingAs(adminUser());

    $category = ExamCategory::factory()->create(['code' => 'XYZ']);

    Volt::test('admin.passing-grade')
        ->call('confirmDelete', $category->id)
        ->call('deleteCategory');

    expect(ExamCategory::query()->whereKey($category->id)->exists())->toBeFalse();
});
