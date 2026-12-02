<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Http;

test('google login is unavailable until credentials are configured', function () {
    config([
        'services.google.client_id' => null,
        'services.google.client_secret' => null,
    ]);

    $this->get('/auth/google')
        ->assertRedirect(route('login'))
        ->assertSessionHas('error');
});

test('google login redirects to the google consent screen when configured', function () {
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
        'services.google.redirect' => '/auth/google/callback',
    ]);

    $this->get('/auth/google')
        ->assertRedirectContains('accounts.google.com')
        ->assertRedirectContains('client_id=test-client-id');
});

test('the google callback rejects a mismatched state', function () {
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
    ]);

    $this->get('/auth/google/callback?code=abc&state=invalid')
        ->assertRedirect(route('login'))
        ->assertSessionHas('error');
});

function fakeGoogleUserInfo(string $email = 'nadia@example.com'): void
{
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
    ]);

    Http::fake([
        'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-token']),
        'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
            'sub' => 'google-'.$email,
            'email' => $email,
            'email_verified' => true,
            'name' => 'Nadia Ramadhani',
        ]),
    ]);
}

test('a new google account is sent to the package catalogue after signing up', function () {
    $this->seed(RoleSeeder::class);
    fakeGoogleUserInfo();

    $this->withSession(['google_oauth_state' => 'valid-state'])
        ->get('/auth/google/callback?code=abc&state=valid-state')
        ->assertRedirect(route('member.packages', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('email', 'nadia@example.com')->firstOrFail();

    expect($user->hasRole(UserRole::Member->value))->toBeTrue();
});

test('a returning google account goes straight to the dashboard', function () {
    $this->seed(RoleSeeder::class);
    $user = User::factory()->create(['email' => 'nadia@example.com']);
    fakeGoogleUserInfo();

    $this->withSession(['google_oauth_state' => 'valid-state'])
        ->get('/auth/google/callback?code=abc&state=valid-state')
        ->assertRedirect(route('member.dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});
