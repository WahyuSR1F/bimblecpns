<?php

use App\Enums\AdminPermission;
use App\Http\Controllers\AccessControlController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'landing-page')->name('home');

// Standalone catalog page, usable by guests and members alike.
Volt::route('paket-belajar', 'member.packages')->name('member.packages');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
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

    Route::get('access-control', AccessControlController::class)
        ->middleware('permission:'.AdminPermission::RolesView->value)
        ->name('access-control');

    Volt::route('passing-grade', 'admin.passing-grade')
        ->middleware('permission:'.AdminPermission::PassingGradesView->value)
        ->name('passing-grade');

    Volt::route('question-bank', 'admin.question-bank')
        ->middleware('permission:'.AdminPermission::QuestionsView->value)
        ->name('question-bank');

    Volt::route('participants', 'admin.participants')
        ->middleware('permission:'.AdminPermission::ParticipantsView->value)
        ->name('participants');

    Volt::route('packages', 'admin.packages')
        ->middleware('permission:'.AdminPermission::PackagesView->value)
        ->name('packages');
});

Route::middleware(['auth'])->group(function () {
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

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
