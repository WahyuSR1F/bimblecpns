<?php

use App\Models\Participant;
use App\Models\Transaction;
use App\Models\UserProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Pengaturan Akun — ASNVERSE'])] class extends Component
{
    public string $name = '';

    public ?string $phone = null;

    public ?string $birthDate = null;

    public ?string $gender = null;

    public ?string $province = null;

    public ?string $city = null;

    public ?string $educationLevel = null;

    public ?string $major = null;

    public ?string $gpa = null;

    public ?string $targetAgency = null;

    public ?string $targetPosition = null;

    public ?string $targetScore = null;

    public ?string $registrationPath = null;

    public bool $notifWhatsapp = true;

    public bool $notifEmail = true;

    public bool $notifBkn = true;

    public bool $twoFactorEnabled = false;

    public bool $profileSaved = false;

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public bool $passwordSaved = false;

    public bool $preferencesSaved = false;

    public bool $sessionsCleared = false;

    public string $activeTab = 'profil';

    public function mount(): void
    {
        $this->loadProfile();
    }

    /**
     * Persist the editable account and participant profile fields.
     */
    public function save(): void
    {
        $user = Auth::user();
        $profile = $user->profile()->firstOrCreate([]);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'birthDate' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(array_keys(UserProfile::genders()))],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'educationLevel' => ['nullable', Rule::in(array_keys(UserProfile::educationLevels()))],
            'major' => ['nullable', 'string', 'max:150'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'targetAgency' => ['nullable', 'string', 'max:255'],
            'targetPosition' => ['nullable', 'string', 'max:150'],
            'targetScore' => ['nullable', 'integer', 'between:300,550'],
            'registrationPath' => ['nullable', Rule::in(array_keys(UserProfile::registrationPaths()))],
            'notifWhatsapp' => ['boolean'],
            'notifEmail' => ['boolean'],
            'notifBkn' => ['boolean'],
            'twoFactorEnabled' => ['boolean'],
        ]);

        $user->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'target_agency' => $this->targetAgency,
        ]);

        $profile->update([
            'birth_date' => $this->birthDate ?: null,
            'gender' => $this->gender ?: null,
            'province' => $this->province ?: null,
            'city' => $this->city ?: null,
            'education_level' => $this->educationLevel ?: null,
            'major' => $this->major ?: null,
            'gpa' => $this->gpa === null || $this->gpa === '' ? null : $this->gpa,
            'target_position' => $this->targetPosition ?: null,
            'target_score' => $this->targetScore === null || $this->targetScore === '' ? null : (int) $this->targetScore,
            'registration_path' => $this->registrationPath ?: null,
            'notif_whatsapp' => $this->notifWhatsapp,
            'notif_email' => $this->notifEmail,
            'notif_bkn' => $this->notifBkn,
            'two_factor_enabled' => $this->twoFactorEnabled,
        ]);

        $this->loadProfile();
        $this->profileSaved = true;
        \Flux\Flux::toast('Profil berhasil diperbarui.', variant: 'success');
    }

    /**
     * Update the password of the signed-in member.
     */
    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => ['required', 'string', 'current_password'],
            'newPassword' => ['required', 'string', Password::defaults(), 'same:newPasswordConfirmation'],
            'newPasswordConfirmation' => ['required', 'string'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset('currentPassword', 'newPassword', 'newPasswordConfirmation');
        $this->passwordSaved = true;
        \Flux\Flux::toast('Kata sandi berhasil diperbarui.', variant: 'success');
    }

    /**
     * Persist the two-factor preference immediately.
     */
    public function toggleTwoFactor(): void
    {
        $profile = $this->profileForPreferences();
        $profile->update(['two_factor_enabled' => ! $profile->two_factor_enabled]);

        $this->twoFactorEnabled = (bool) $profile->two_factor_enabled;
        $this->preferencesSaved = true;
        \Flux\Flux::toast('Preferensi berhasil diperbarui.', variant: 'success');
    }

    /**
     * Persist a notification channel preference immediately.
     */
    public function toggleNotif(string $field): void
    {
        $columns = [
            'notifWhatsapp' => 'notif_whatsapp',
            'notifEmail' => 'notif_email',
            'notifBkn' => 'notif_bkn',
        ];

        if (! array_key_exists($field, $columns)) {
            return;
        }

        $profile = $this->profileForPreferences();
        $column = $columns[$field];
        $profile->update([$column => ! $profile->{$column}]);

        $this->{$field} = (bool) $profile->{$column};
        $this->preferencesSaved = true;
        \Flux\Flux::toast('Preferensi notifikasi diperbarui.', variant: 'success');
    }

    /**
     * End every other database session that belongs to this member.
     */
    public function logoutOtherSessions(): void
    {
        DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', Auth::id())
            ->where('id', '!=', request()->session()->getId())
            ->delete();

        $this->sessionsCleared = true;
        \Flux\Flux::toast('Sesi lain berhasil diakhiri.', variant: 'success');
    }

    /**
     * Discard unsaved edits and restore the stored values.
     */
    public function discardChanges(): void
    {
        $this->resetValidation();
        $this->loadProfile();
        $this->profileSaved = false;
    }

    /**
     * Discard unsaved notification and security edits.
     */
    private function profileForPreferences(): UserProfile
    {
        $profile = Auth::user()->profile()->firstOrCreate([]);

        if ($profile->wasRecentlyCreated) {
            $profile->refresh();
        }

        return $profile;
    }

    /**
     * @return list<string>
     */
    public function provinces(): array
    {
        return [
            'DKI Jakarta',
            'Jawa Barat',
            'Jawa Tengah',
            'DI Yogyakarta',
            'Jawa Timur',
        ];
    }

    /**
     * @return list<string>
     */
    public function targetAgencies(): array
    {
        return [
            'Kementerian Keuangan RI (Kemenkeu)',
            'Kementerian Luar Negeri RI (Kemlu)',
            'Kementerian Hukum & HAM RI (Kemenkumham)',
            'Badan Kepegawaian Negara (BKN)',
            'Pemerintah Provinsi DKI Jakarta',
        ];
    }

    /**
     * Participant row linked to this account by email, if any.
     */
    public function participant(): ?Participant
    {
        $email = Auth::user()?->email;

        if ($email === null) {
            return null;
        }

        return Participant::query()->where('email', $email)->first();
    }

    /**
     * Plan key owned by the member, mapped to config plans.
     */
    public function planKey(): string
    {
        $tier = $this->participant()?->tier;
        $key = $tier === null || $tier === 'trial' ? 'free' : $tier;

        return array_key_exists($key, config('plans')) ? $key : 'free';
    }

    /**
     * @return array<string, mixed>
     */
    public function currentPlan(): array
    {
        return ['key' => $this->planKey()] + config('plans.'.$this->planKey());
    }

    /**
     * @return array<string, mixed>|null
     */
    public function upgradePlan(): ?array
    {
        $order = array_keys(config('plans'));
        $index = array_search($this->planKey(), $order, true);
        $nextKey = $index === false ? null : ($order[$index + 1] ?? null);

        return $nextKey === null ? null : ['key' => $nextKey] + config('plans.'.$nextKey);
    }

    /**
     * Included features of the current plan shown on the subscription tab.
     *
     * @return list<string>
     */
    public function planFeatures(): array
    {
        return collect($this->currentPlan()['features'] ?? [])
            ->filter(fn (mixed $feature): bool => is_array($feature) && ($feature['included'] ?? true))
            ->take(4)
            ->pluck('text')
            ->values()
            ->all();
    }

    /**
     * Remaining active days of the participant package.
     */
    public function daysRemaining(): ?int
    {
        $activeUntil = $this->participant()?->active_until;

        if ($activeUntil === null) {
            return null;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($activeUntil->startOfDay(), false));
    }

    /**
     * Tailwind badge tone for a transaction status.
     */
    public function transactionStatusTone(string $status): string
    {
        return match ($status) {
            'paid' => 'bg-emerald-100 text-emerald-800',
            'pending' => 'bg-amber-100 text-amber-800',
            'refunded' => 'bg-sky-100 text-sky-800',
            default => 'bg-rose-100 text-rose-800',
        };
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function recentTransactions(): Collection
    {
        $participant = $this->participant();

        if ($participant === null) {
            return collect();
        }

        return Transaction::query()
            ->where('participant_id', $participant->id)
            ->latest()
            ->limit(5)
            ->get();
    }

    /**
     * @return array{browser: string, platform: string, ip: string}
     */
    public function currentSession(): array
    {
        $agent = (string) request()->userAgent();

        $browser = match (true) {
            str_contains($agent, 'Edg') => 'Microsoft Edge',
            str_contains($agent, 'Chrome') => 'Chrome',
            str_contains($agent, 'Firefox') => 'Firefox',
            str_contains($agent, 'Safari') => 'Safari',
            default => 'Perangkat tidak dikenal',
        };

        $platform = match (true) {
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone'), str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Mac') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'OS tidak dikenal',
        };

        return [
            'browser' => $browser,
            'platform' => $platform,
            'ip' => (string) request()->ip(),
        ];
    }

    /**
     * @return list<string>
     */
    public function targetPositions(): array
    {
        return [
            'Analis Kebijakan Ahli Pertama',
            'Pranata Komputer Ahli Pertama',
            'Analis Pengelola Keuangan APBN',
            'Auditor Ahli Pertama',
        ];
    }

    private function loadProfile(): void
    {
        $user = Auth::user();
        $profile = $user->profile()->firstOrCreate([]);

        if ($profile->wasRecentlyCreated) {
            $profile->refresh();
        }

        $this->name = $user->name;
        $this->phone = $user->phone;
        $this->birthDate = $profile->birth_date?->toDateString();
        $this->gender = $profile->gender;
        $this->province = $profile->province;
        $this->city = $profile->city;
        $this->educationLevel = $profile->education_level;
        $this->major = $profile->major;
        $this->gpa = $profile->gpa !== null ? (string) $profile->gpa : null;
        $this->targetAgency = $user->target_agency;
        $this->targetPosition = $profile->target_position;
        $this->targetScore = $profile->target_score !== null ? (string) $profile->target_score : null;
        $this->registrationPath = $profile->registration_path;
        $this->notifWhatsapp = (bool) $profile->notif_whatsapp;
        $this->notifEmail = (bool) $profile->notif_email;
        $this->notifBkn = (bool) $profile->notif_bkn;
        $this->twoFactorEnabled = (bool) $profile->two_factor_enabled;
    }
};
?>

<div class="space-y-6">
    @include('livewire.member.partials.settings-content')
</div>
