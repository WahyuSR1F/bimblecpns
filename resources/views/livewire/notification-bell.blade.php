<?php

use Livewire\Component;

new class extends Component
{
    public string $variant = 'admin';

    public function getUnreadCountProperty(): int
    {
        return auth()->user()?->unreadNotifications()->count() ?? 0;
    }

    public function getHasMemberAlertsProperty(): bool
    {
        return $this->variant === 'member'
            && ($this->liveEvent !== null || $this->untriedPacket !== null);
    }

    public function getHasAdminAlertsProperty(): bool
    {
        return $this->variant === 'admin' && $this->liveEvent !== null;
    }

    public function getNotificationsProperty()
    {
        return auth()->user()?->notifications()->latest()->take(8)->get() ?? collect();
    }

    public function getLiveEventProperty()
    {
        return \App\Models\Event::query()->where('status', 'live')->latest()->first();
    }

    public function getLatestAttemptProperty()
    {
        if ($this->variant !== 'member' || ! auth()->check()) {
            return null;
        }

        return \App\Models\ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->latest('completed_at')
            ->first();
    }

    public function getUntriedPacketProperty()
    {
        if ($this->variant !== 'member' || ! auth()->check()) {
            return null;
        }

        $attemptedIds = \App\Models\ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->pluck('question_packet_id');

        return \App\Models\QuestionPacket::query()
            ->where('status', 'published')
            ->whereNotIn('id', $attemptedIds)
            ->latest()
            ->first();
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\Participant>
     */
    public function getTopParticipantsProperty()
    {
        if ($this->variant !== 'admin') {
            return collect();
        }

        return \App\Models\Participant::query()
            ->active()
            ->get()
            ->sortByDesc(fn (\App\Models\Participant $participant): int => $participant->totalScore())
            ->take(5)
            ->values();
    }

    public function getLiveEventCountProperty(): int
    {
        return \App\Models\Event::query()->where('status', 'live')->count();
    }

    public function markRead(string $id): void
    {
        auth()->user()?->notifications()->whereKey($id)->first()?->markAsRead();
    }

    public function markAllRead(): void
    {
        auth()->user()?->unreadNotifications->markAsRead();
    }
}; ?>

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" wire:poll.5s>
    <button
        type="button"
        @click="open = !open"
        aria-label="Notifikasi"
        @class([
            'relative flex items-center justify-center transition-colors',
            'h-9 w-9 rounded-lg border border-border-subtle text-on-surface-variant hover:bg-surface hover:text-on-surface' => $variant !== 'member',
            'h-8 w-8 rounded-lg bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100' => $variant === 'member',
        ])
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
        @if ($this->unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-fail-red px-1 text-[9px] font-bold text-white ring-2 ring-white">
                {{ $this->unreadCount > 9 ? '9+' : $this->unreadCount }}
            </span>
        @elseif ($this->hasMemberAlerts || $this->hasAdminAlerts)
            <span class="absolute top-1 right-1 h-2.5 w-2.5 rounded-full bg-fail-red ring-2 ring-white"></span>
        @endif
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.origin.top.right
        class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-xl border border-border-subtle bg-white shadow-lg"
    >
        <div class="flex items-center justify-between border-b border-border-subtle px-4 py-3">
            <span class="text-[13px] font-bold text-on-surface">Notifikasi</span>
            @if ($this->unreadCount > 0)
                <button wire:click="markAllRead" class="text-[11px] font-semibold text-primary hover:underline">
                    Tandai semua dibaca
                </button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @if ($variant === 'member')
                @if ($this->liveEvent)
                    <a href="{{ route('member.events') }}" @click="open = false" class="flex gap-3 border-b border-border-subtle px-4 py-3 transition-colors hover:bg-surface bg-amber-50/40">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-600">live_tv</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-[12px] font-bold text-on-surface">Event Live Sedang Berlangsung</span>
                                <span class="shrink-0 rounded bg-amber-100 px-1.5 py-0.5 text-[9px] font-bold text-amber-700">Live</span>
                            </div>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">{{ $this->liveEvent->title ?? 'Challenge & Event Akbar' }} sedang berlangsung. Ikuti sekarang.</p>
                            <span class="mt-1 inline-block rounded bg-amber-500 px-2 py-0.5 text-[10px] font-bold text-white">Detail</span>
                        </div>
                    </a>
                @endif
                @if ($this->latestAttempt)
                    <a href="{{ route('member.results') }}" @click="open = false" class="flex gap-3 border-b border-border-subtle px-4 py-3 transition-colors hover:bg-surface">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-primary">analytics</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-[12px] font-bold text-on-surface">Analisa Terbaru</span>
                            </div>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">Skor terakhir {{ $this->latestAttempt->totalScore() }}/{{ $this->latestAttempt->maxScore() }}. Lihat analisa lengkap.</p>
                            <span class="mt-1 inline-block rounded bg-primary px-2 py-0.5 text-[10px] font-bold text-white">Detail</span>
                        </div>
                    </a>
                @endif
                @if ($this->untriedPacket)
                    <a href="{{ route('member.simulation') }}" @click="open = false" class="flex gap-3 border-b border-border-subtle px-4 py-3 transition-colors hover:bg-surface">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-primary">new_releases</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-[12px] font-bold text-on-surface">Paket Baru Belum Dicoba</span>
                            </div>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">Ada paket tryout baru yang belum pernah Anda kerjakan.</p>
                            <span class="mt-1 inline-block rounded bg-primary px-2 py-0.5 text-[10px] font-bold text-white">Detail</span>
                        </div>
                    </a>
                @endif
            @endif

            @if ($variant === 'admin')
                @if ($this->liveEvent)
                    <a href="{{ route('events') }}" @click="open = false" class="flex gap-3 border-b border-border-subtle bg-amber-50/40 px-4 py-3 transition-colors hover:bg-surface">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-600">live_tv</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-[12px] font-bold text-on-surface">Event Sedang Berlangsung</span>
                                <span class="shrink-0 rounded bg-amber-100 px-1.5 py-0.5 text-[9px] font-bold text-amber-700">Live</span>
                            </div>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">{{ $this->liveEvent->title }} sedang live. Pantau peserta dan jalannya event.</p>
                        </div>
                    </a>
                @endif

                <div class="border-b border-border-subtle px-4 py-3">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <span class="text-[12px] font-bold text-on-surface">Peringkat Tertinggi Nasional</span>
                        <a href="{{ route('reports') }}" @click="open = false" class="text-[10px] font-semibold text-primary hover:underline">Lihat semua</a>
                    </div>
                    <div class="space-y-2">
                        @forelse ($this->topParticipants as $index => $participant)
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-amber-100 text-amber-700' : 'bg-surface-subtle text-on-surface-variant' }} text-[10px] font-bold">{{ $index + 1 }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[11px] font-semibold text-on-surface">{{ $participant->name }}</p>
                                    <p class="truncate text-[10px] text-on-surface-variant">{{ $participant->package?->name ?? 'Free' }} · {{ $participant->target_agency ?: 'Nasional' }}</p>
                                </div>
                                <span class="shrink-0 text-[11px] font-bold tabular-nums text-primary">{{ $participant->totalScore() }}</span>
                            </div>
                        @empty
                            <p class="text-[11px] text-on-surface-variant">Belum ada data peringkat.</p>
                        @endforelse
                    </div>
                </div>
            @endif
            @forelse ($this->notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <a
                    href="{{ $data['url'] ?? '#' }}"
                    wire:click="markRead('{{ $notification->id }}')"
                    @click="open = false"
                    class="flex gap-3 border-b border-border-subtle px-4 py-3 transition-colors hover:bg-surface {{ $isUnread ? 'bg-primary/5' : '' }}"
                >
                    <span class="material-symbols-outlined mt-0.5 text-[18px] {{ $isUnread ? 'text-primary' : 'text-on-surface-variant' }}">
                        {{ ($data['type'] ?? '') === 'payment_confirmed' ? 'payments' : 'notifications' }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-[12px] font-bold text-on-surface">{{ $data['title'] ?? 'Notifikasi' }}</span>
                            @if ($isUnread)
                                <span class="h-2 w-2 shrink-0 rounded-full bg-primary"></span>
                            @endif
                        </div>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">{{ $data['message'] ?? '' }}</p>
                        @if (($data['type'] ?? '') === 'import_questions_progress')
                            <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                                <div class="h-full rounded-full bg-primary transition-all" style="width: {{ (int) ($data['progress'] ?? 0) }}%"></div>
                            </div>
                            <span class="mt-0.5 block text-[10px] font-semibold text-on-surface-variant">{{ (int) ($data['progress'] ?? 0) }}% • {{ ucfirst($data['status'] ?? 'running') }}</span>
                        @endif
                        <span class="mt-1 block text-[10px] text-on-surface-variant/70">{{ $notification->created_at?->diffForHumans() }}</span>
                    </div>
                </a>
            @empty
                @if ($variant !== 'admin' || $this->topParticipants->isEmpty())
                    <div class="px-4 py-8 text-center text-[12px] text-on-surface-variant">
                        Belum ada notifikasi.
                    </div>
                @endif
            @endforelse
        </div>
    </div>
</div>