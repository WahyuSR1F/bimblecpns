<?php

use App\Models\ExamCategory;
use App\Models\Participant;
use App\Models\QuestionPacket;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Simulasi Ujian CAT — ASNVERSE'])] class extends Component
{
    public bool $showInstructionsModal = false;

    public bool $agreedToIntegrityPact = false;

    public ?int $selectedPacketId = null;

    public ?string $activeSimulationTitle = null;

    /**
     * Peserta yang tertaut ke akun ini (via email), bila ada.
     */
    public function participant(): ?Participant
    {
        $email = auth()->user()?->email;

        if ($email === null) {
            return null;
        }

        return Participant::query()->where('email', $email)->first();
    }

    /**
     * Kunci paket aktif peserta, dipetakan ke slug allowed_plans.
     */
    public function planKey(): string
    {
        $participant = $this->participant();

        if ($participant === null
            || $participant->status !== 'active'
            || ($participant->active_until !== null && $participant->active_until->isPast())) {
            return 'free';
        }

        $tier = $participant->tier;

        return in_array($tier, ['bronze', 'silver', 'gold'], true) ? $tier : 'free';
    }

    #[Url(except: 'all')]
    public string $statusFilter = 'all';

    #[Url(except: '')]
    public string $search = '';

    /**
     * Paket soal dari database Bank Soal yang ditampilkan di halaman simulasi.
     *
     * @return array<int, array<string, mixed>>
     */
    public function packages(): array
    {
        $query = QuestionPacket::query()->withCount([
            'questions as twk_count' => fn ($questions) => $questions->where('category', 'TWK'),
            'questions as tiu_count' => fn ($questions) => $questions->where('category', 'TIU'),
            'questions as tkp_count' => fn ($questions) => $questions->where('category', 'TKP'),
        ]);

        $planKey = $this->planKey();
        $query->where(function ($builder) use ($planKey): void {
            $builder->whereNull('allowed_plans')
                ->orWhereJsonContains('allowed_plans', $planKey);
        });

        if (in_array($this->statusFilter, QuestionPacket::statuses(), true)) {
            $query->where('status', $this->statusFilter);
        }

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        return $query
            ->orderByRaw("CASE status WHEN 'published' THEN 1 WHEN 'draft' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get()
            ->values()
            ->map(fn (QuestionPacket $packet, int $index): array => $this->presentPackage($packet, $index === 0))
            ->all();
    }

    /**
     * @return array{total: int, published: int, draft: int, archived: int, duration: int, question_count: int}
     */
    public function summary(): array
    {
        $packets = QuestionPacket::query()
            ->withCount('questions')
            ->where(function ($builder): void {
                $planKey = $this->planKey();
                $builder->whereNull('allowed_plans')
                    ->orWhereJsonContains('allowed_plans', $planKey);
            })
            ->get();

        $publishedPackets = $packets->where('status', 'published');

        return [
            'total' => $packets->count(),
            'published' => $publishedPackets->count(),
            'draft' => $packets->where('status', 'draft')->count(),
            'archived' => $packets->where('status', 'archived')->count(),
            'duration' => (int) round($publishedPackets->avg('duration_minutes') ?: 100),
            'question_count' => (int) $publishedPackets->sum('questions_count'),
        ];
    }

    /**
     * @return array<int, ExamCategory>
     */
    public function categories(): array
    {
        return ExamCategory::query()->active()->ordered()->get()->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function selectedPackage(): ?array
    {
        if ($this->selectedPacketId === null) {
            return null;
        }

        $packet = QuestionPacket::query()
            ->withCount([
                'questions as twk_count' => fn ($questions) => $questions->where('category', 'TWK'),
                'questions as tiu_count' => fn ($questions) => $questions->where('category', 'TIU'),
                'questions as tkp_count' => fn ($questions) => $questions->where('category', 'TKP'),
            ])
            ->find($this->selectedPacketId);

        if (! $packet) {
            return null;
        }

        $allowedPlans = $packet->allowed_plans ?: QuestionPacket::planSlugs();

        if (! in_array($this->planKey(), $allowedPlans, true)) {
            return null;
        }

        return $this->presentPackage($packet, false);
    }

    public function openInstructionsModal(int $packetId): void
    {
        $packet = QuestionPacket::query()->find($packetId);

        if (! $packet || $packet->status !== 'published') {
            return;
        }

        $allowedPlans = $packet->allowed_plans ?: QuestionPacket::planSlugs();

        if (! in_array($this->planKey(), $allowedPlans, true)) {
            return;
        }

        $this->selectedPacketId = $packet->id;
        $this->agreedToIntegrityPact = false;
        $this->showInstructionsModal = true;
    }

    public function closeInstructionsModal(): void
    {
        $this->showInstructionsModal = false;
        $this->agreedToIntegrityPact = false;
    }

    public function startExamSession(): void
    {
        $package = $this->selectedPackage();

        if (! $this->agreedToIntegrityPact || $package === null) {
            return;
        }

        $this->activeSimulationTitle = $package['title'];
        $this->showInstructionsModal = false;
        $this->agreedToIntegrityPact = false;
    }

    public function examRoomUrl(): string
    {
        $package = $this->selectedPackage();

        if ($package === null) {
            return route('member.exam-room');
        }

        return route('member.exam-room', [
            'paket' => $package['id'],
            'judul' => $package['title'],
        ]);
    }

    public function registrationNumber(): string
    {
        $userId = (int) (auth()->id() ?? 1);

        return sprintf('25-%04d-%04d-%04d', 104, 9821, 4000 + ($userId % 1000));
    }

    public function sessionPin(): string
    {
        $userId = (int) (auth()->id() ?? 1);

        return sprintf('%03d-%03d', 800 + ($userId % 100), 210 + ($userId % 100));
    }

    /**
     * Ubah satu paket soal database menjadi data tampilan kartu simulasi.
     *
     * @return array<string, mixed>
     */
    private function presentPackage(QuestionPacket $packet, bool $featured): array
    {
        $twkCount = (int) ($packet->twk_count ?? 0);
        $tiuCount = (int) ($packet->tiu_count ?? 0);
        $tkpCount = (int) ($packet->tkp_count ?? 0);
        $totalQuestions = $twkCount + $tiuCount + $tkpCount;
        $duration = $packet->duration_minutes ?: 100;
        $isPublished = $packet->status === 'published';

        $statusLabel = match ($packet->status) {
            'published' => 'Siap Dikerjakan',
            'draft' => 'Draf',
            'archived' => 'Arsip',
            default => ucfirst($packet->status),
        };

        return [
            'id' => $packet->id,
            'code' => $packet->code,
            'featured' => $featured && $isPublished,
            'available' => $isPublished,
            'total_questions' => $totalQuestions,
            'twk_count' => $twkCount,
            'tiu_count' => $tiuCount,
            'tkp_count' => $tkpCount,
            'duration_minutes' => $duration,
            'badges' => [
                [
                    'label' => $statusLabel,
                    'class' => $isPublished
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60'
                        : 'bg-slate-100 text-slate-600',
                    'live' => $isPublished,
                ],
                [
                    'label' => 'SKD CAT BKN',
                    'class' => 'bg-amber-50 text-amber-800 border border-amber-200/60',
                ],
            ],
            'title' => $packet->name,
            'description' => $packet->description ?: 'Paket soal simulasi SKD dari Bank Soal. Susunan butir soal dan durasi mengikuti data paket yang dikelola admin.',
            'specs' => [
                [
                    'label' => 'Jumlah Soal',
                    'value' => $totalQuestions.' Soal',
                    'note' => $totalQuestions > 0
                        ? 'TWK '.$twkCount.' • TIU '.$tiuCount.' • TKP '.$tkpCount
                        : 'Belum ada butir soal',
                ],
                [
                    'label' => 'Waktu CAT',
                    'value' => $duration.' Menit',
                    'note' => 'Timer Riil BKN',
                ],
                [
                    'label' => 'Status Paket',
                    'value' => $statusLabel,
                    'note' => $isPublished ? 'Akses terbuka' : 'Belum tersedia',
                    'value_class' => $isPublished ? 'text-[#0B5CF5]' : 'text-slate-500',
                ],
            ],
            'features' => [
                'Komposisi: TWK '.$twkCount.' butir, TIU '.$tiuCount.' butir, TKP '.$tkpCount.' butir.',
                'Durasi '.$duration.' menit dengan passing grade otomatis per subtes.',
                'Pembahasan dan analisis skor setelah ujian selesai.',
            ],
            'access' => $isPublished ? 'Akses Terbuka Bebas' : 'Belum Dibuka untuk Peserta',
            'access_class' => $isPublished ? 'text-emerald-700' : 'text-slate-500',
            'meta' => 'Diperbarui '.$packet->updated_at?->translatedFormat('d M Y'),
            'cta' => $isPublished ? 'Mulai Simulasi' : 'Belum Tersedia',
            'cta_class' => $isPublished
                ? 'bg-[#0B5CF5] hover:bg-[#0747C6] text-white'
                : 'bg-slate-200 text-slate-500 cursor-not-allowed',
        ];
    }
};
?>

<div class="space-y-6">
    @include('livewire.member.partials.simulation-content', [
        'packages' => $this->packages(),
        'summary' => $this->summary(),
        'categories' => $this->categories(),
        'selectedPackage' => $this->selectedPackage(),
    ])
</div>
