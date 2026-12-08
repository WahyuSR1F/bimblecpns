<?php

use App\Enums\AdminPermission;
use App\Http\Controllers\ImpersonateController;
use App\Http\Controllers\MayarWebhookController;
use App\Http\Controllers\QuestionImageController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::post('webhooks/mayar', MayarWebhookController::class)->name('webhooks.mayar');
Route::post('webhooks/mayar/{token}', MayarWebhookController::class)->name('webhooks.mayar.token');

Volt::route('/', 'landing-page')->name('home');

// Standalone catalog page, usable by guests and members alike.
Volt::route('paket-belajar', 'member.packages')->name('member.packages');

Route::prefix('admin')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::post('impersonate/{user}', [ImpersonateController::class, 'start'])
        ->middleware('permission:'.AdminPermission::RolesManage->value)
        ->whereNumber('user')
        ->name('impersonate.start');
    Volt::route('dashboard', 'admin.dashboard')
        ->middleware('permission:'.AdminPermission::DashboardView->value)
        ->name('dashboard');

    Volt::route('reports', 'admin.reports')
        ->middleware('permission:'.AdminPermission::ReportsView->value)
        ->name('reports');

    Volt::route('events', 'admin.events')
        ->middleware('permission:'.AdminPermission::EventsView->value)
        ->name('events');

    Volt::route('transactions', 'admin.transactions')
        ->middleware('permission:'.AdminPermission::TransactionsView->value)
        ->name('transactions');

    Volt::route('payment-settings', 'admin.payment-settings')
        ->middleware('permission:'.AdminPermission::TransactionsView->value)
        ->name('payment-settings');

    Volt::route('access-control', 'admin.access-control')
        ->middleware('permission:'.AdminPermission::RolesView->value)
        ->name('access-control');

    Volt::route('passing-grade', 'admin.passing-grade')
        ->middleware('permission:'.AdminPermission::PassingGradesView->value)
        ->name('passing-grade');

    Volt::route('audit-logs', 'admin.audit-logs')
        ->middleware('permission:'.AdminPermission::AuditLogsView->value)
        ->name('audit-logs');

    Volt::route('anti-cheat', 'admin.audit-logs')
        ->middleware('permission:'.AdminPermission::AuditLogsView->value)
        ->name('anti-cheat');

    Volt::route('error-logs', 'admin.error-logs')
        ->middleware('permission:'.AdminPermission::AuditLogsView->value)
        ->name('error-logs');

    Volt::route('question-bank', 'admin.question-bank')
        ->middleware('permission:'.AdminPermission::QuestionsView->value)
        ->name('question-bank');

    Volt::route('participants', 'admin.participants')
        ->middleware('permission:'.AdminPermission::ParticipantsView->value)
        ->name('participants');

    Volt::route('packages', 'admin.packages')
        ->middleware('permission:'.AdminPermission::PackagesView->value)
        ->name('packages');

    Volt::route('flyers', 'admin.flyers')
        ->middleware('permission:'.AdminPermission::FlyersView->value)
        ->name('flyers');
});

Route::prefix('user')->middleware(['auth'])->group(function () {
    Route::post('impersonate/stop', [ImpersonateController::class, 'stop'])
        ->name('impersonate.stop');

    Route::get('questions/{question}/image', [QuestionImageController::class, 'show'])
        ->name('member.questions.image');
    Volt::route('dashboard-peserta', 'member.dashboard')->name('member.dashboard');
    Volt::route('simulasi-ujian', 'member.simulation')->name('member.simulation');
    Volt::route('ruang-ujian', 'member.exam-room')->name('member.exam-room');
    Volt::route('event-challenge', 'member.events')->name('member.events');
    Volt::route('event-challenge/{event:slug}', 'member.event-detail')->name('member.event-detail');
    Volt::route('leaderboard-nasional', 'member.leaderboard')->name('member.leaderboard');
    Volt::route('paket-belajar/{plan}/checkout', 'member.checkout')->name('member.checkout');
    Volt::route('paket-belajar/{plan}/pembayaran-berhasil', 'member.payment-success')->name('member.payment-success');

    Volt::route('hasil-analisis', 'member.results')->name('member.results');
    Volt::route('hasil-tryout', 'member.tryout-results')->name('member.tryout-results');
    Volt::route('hasil-analisis-tryout', 'member.results')->name('member.results-analysis');

    Volt::route('komunitas-whatsapp', 'member.community')->name('member.community');

    Volt::route('pengaturan-akun', 'member.settings')->name('member.settings');

    Volt::route('pembahasan-soal', 'member.discussions')->name('member.discussions');
    Volt::route('pembahasan-butir-soal', 'member.discussions')->name('member.question-discussions');

    Route::redirect('settings', '/user/settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
