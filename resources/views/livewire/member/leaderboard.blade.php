<?php

use App\Models\ExamAttempt;
use App\Models\Participant;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Leaderboard Nasional — ASNVERSE'])] class extends Component
{
    public string $search = '';

    public string $agency = 'all';

    public string $tier = 'all';

    /**
     * Peringkat nasional peserta aktif beserta posisi globalnya.
     *
     * @return Collection<int, array{rank: int, participant: Participant}>
     */
    public function ranking(): Collection
    {
        return Participant::query()
            ->active()
            ->orderByRaw('(twk_score + tiu_score + tkp_score) DESC')
            ->orderBy('name')
            ->get()
            ->values()
            ->map(fn (Participant $participant, int $index): array => [
                'rank' => $index + 1,
                'participant' => $participant,
            ])
            ->filter(fn (array $row): bool => $this->matchesFilters($row['participant']))
            ->values();
    }

    /**
     * Pilihan instansi tujuan dari peserta aktif.
     *
     * @return Collection<int, string>
     */
    public function agencies(): Collection
    {
        return Participant::query()
            ->active()
            ->whereNotNull('target_agency')
            ->where('target_agency', '!=', '')
            ->distinct()
            ->orderBy('target_agency')
            ->pluck('target_agency');
    }

    /**
     * Ringkasan skor dari seluruh peserta aktif nasional.
     *
     * @return array{total: int, average: int, best: int}
     */
    public function summary(): array
    {
        $summary = Participant::query()
            ->active()
            ->selectRaw('COUNT(*) as total, AVG(twk_score + tiu_score + tkp_score) as average, MAX(twk_score + tiu_score + tkp_score) as best')
            ->first();

        return [
            'total' => (int) ($summary->total ?? 0),
            'average' => (int) round((float) ($summary->average ?? 0)),
            'best' => (int) ($summary->best ?? 0),
        ];
    }

    /**
     * Posisi pengguna berdasarkan skor tryout terbaiknya dibanding peserta nasional.
     *
     * @return array{rank: int, total: int, score: int, title: string}|null
     */
    public function myStanding(): ?array
    {
        $attempt = ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->orderByRaw('(twk_score + tiu_score + tkp_score) DESC')
            ->first();

        if ($attempt === null) {
            return null;
        }

        $score = $attempt->totalScore();

        return [
            'rank' => Participant::query()
                ->active()
                ->whereRaw('(twk_score + tiu_score + tkp_score) > ?', [$score])
                ->count() + 1,
            'total' => Participant::query()->active()->count() + 1,
            'score' => $score,
            'title' => $attempt->title,
        ];
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'agency', 'tier');
    }

    private function matchesFilters(Participant $participant): bool
    {
        if ($this->agency !== 'all' && $participant->target_agency !== $this->agency) {
            return false;
        }

        if ($this->tier !== 'all' && $participant->tier !== $this->tier) {
            return false;
        }

        $search = trim($this->search);

        if ($search === '') {
            return true;
        }

        foreach ([$participant->name, $participant->target_agency, $participant->target_position] as $value) {
            if (Str::contains((string) $value, $search, true)) {
                return true;
            }
        }

        return false;
    }
}; ?>

<div class="space-y-6">
    @include('livewire.member.partials.leaderboard-content', [
        'ranking' => $this->ranking(),
        'agencies' => $this->agencies(),
        'summary' => $this->summary(),
        'myStanding' => $this->myStanding(),
    ])
</div>
