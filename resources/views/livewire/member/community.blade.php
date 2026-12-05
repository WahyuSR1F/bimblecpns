<?php

use App\Models\Participant;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Komunitas WhatsApp — ASNVERSE'])] class extends Component
{
    public bool $hasCommunityAccess = false;

    public ?string $planLabel = null;

    public function mount(): void
    {
        $user = Auth::user();

        $participant = $user?->email
            ? Participant::query()->where('email', $user->email)->first()
            : null;

        $packageActive = $participant !== null
            && $participant->status === 'active'
            && ($participant->active_until === null || ! $participant->active_until->isPast());

        $this->hasCommunityAccess = $packageActive
            && ! in_array($participant->tier, ['trial', 'free'], true);

        $this->planLabel = $packageActive ? ($participant->package?->name ?? $participant->tierLabel()) : 'Paket Free';
    }
};
?>

<div class="space-y-6">
    @if ($hasCommunityAccess)
        @include('livewire.member.partials.community-content')
    @else
        <div class="max-w-4xl mx-auto px-8 py-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-8 md:p-10 text-center space-y-5">
                    <div class="mx-auto w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                            <path d="M8 11V8a4 4 0 118 0v3" stroke-linecap="round"></path>
                        </svg>
                    </div>

                    <div class="space-y-2 max-w-xl mx-auto">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold">
                            {{ $planLabel }}
                        </span>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Komunitas WhatsApp Terkunci</h1>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Akses Komunitas WhatsApp VIP tersedia untuk peserta dengan paket berbayar aktif. Upgrade paket Anda untuk bergabung dengan grup diskusi, bedah soal harian, dan pendampingan mentor.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                        <a href="{{ route('member.packages') }}" wire:navigate class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B5CF5] hover:bg-blue-700 text-white text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Lihat Paket Belajar</span>
                        </a>
                        <a href="{{ route('member.dashboard') }}" wire:navigate class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold border border-slate-200 transition-colors">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                    <p class="text-xs text-slate-500 text-center">Sudah membeli paket? Pastikan paket Anda aktif di halaman Pengaturan Akun.</p>
                </div>
            </div>
        </div>
    @endif
</div>
