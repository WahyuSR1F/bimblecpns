<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    private const AUTHORIZE_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirect(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET di .env.');
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect(self::AUTHORIZE_URL.'?'.$query);
    }

    /**
     * Handle the callback from Google and sign the user in.
     */
    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google belum dikonfigurasi.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $receivedState = (string) $request->query('state', '');

        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->route('login')
                ->with('error', 'Sesi login Google tidak valid. Silakan coba lagi.');
        }

        if ($request->query('error') !== null || ! $request->filled('code')) {
            return redirect()->route('login')
                ->with('error', 'Login Google dibatalkan.');
        }

        $tokenResponse = Http::asForm()->post(self::TOKEN_URL, [
            'code' => $request->string('code')->toString(),
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        if (! $tokenResponse->successful() || ! is_string($tokenResponse->json('access_token'))) {
            return redirect()->route('login')
                ->with('error', 'Gagal memverifikasi akun Google. Silakan coba lagi.');
        }

        $userInfo = Http::withToken($tokenResponse->json('access_token'))
            ->get(self::USERINFO_URL);

        if (! $userInfo->successful() || $this->isMalformedUserInfo($userInfo)) {
            return redirect()->route('login')
                ->with('error', 'Data akun Google tidak lengkap. Gunakan email yang sudah terverifikasi.');
        }

        [$user, $isNewUser] = $this->resolveUser($userInfo);

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        $dashboardRoute = $user->hasRole(UserRole::Admin->value)
            ? 'dashboard'
            : ($isNewUser ? 'member.packages' : 'member.dashboard');

        return redirect()->intended(route($dashboardRoute, absolute: false));
    }

    /**
     * Find an existing account or provision a new member account.
     *
     * @return array{0: User, 1: bool}
     */
    private function resolveUser(Response $userInfo): array
    {
        $googleId = (string) $userInfo->json('sub');
        $email = (string) $userInfo->json('email');
        $name = trim((string) $userInfo->json('name')) ?: Str::before($email, '@');

        $user = User::query()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user === null) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'password' => Str::random(40),
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();
            $user->assignRole(UserRole::Member->value);

            return [$user, true];
        }

        $user->forceFill([
            'google_id' => $user->google_id ?? $googleId,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return [$user, false];
    }

    private function isMalformedUserInfo(Response $userInfo): bool
    {
        return ! is_string($userInfo->json('sub'))
            || ! is_string($userInfo->json('email'))
            || $userInfo->json('email_verified') !== true;
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function redirectUri(): string
    {
        $redirect = (string) config('services.google.redirect');

        return str_starts_with($redirect, 'http') ? $redirect : url($redirect);
    }
}
