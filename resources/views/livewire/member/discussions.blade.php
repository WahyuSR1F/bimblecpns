<?php

use App\Models\ExamCategory;
use App\Models\QuestionPacket;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Pembahasan Soal — ASNVERSE'])] class extends Component
{
    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'latest')]
    public string $sort = 'latest';

    #[Url(as: 'paket', except: null)]
    public ?int $paket = null;

    public ?int $reviewPacketId = null;

    public function mount(): void
    {
        if ($this->paket !== null) {
            $this->openReview($this->paket);
        }
    }

    /**
     * Paket soal yang sudah terbit dan dapat dibahas butir soalnya.
     *
     * @return array<int, array<string, mixed>>
     */
    public function packets(): array
    {
        $query = QuestionPacket::query()
            ->where('status', 'published')
            ->withCount([
                'questions as total_questions',
                'questions as twk_count' => fn ($questions) => $questions->where('category', 'TWK'),
                'questions as tiu_count' => fn ($questions) => $questions->where('category', 'TIU'),
                'questions as tkp_count' => fn ($questions) => $questions->where('category', 'TKP'),
            ]);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        match ($this->sort) {
            'name' => $query->orderBy('name'),
            'questions' => $query->orderByDesc('total_questions'),
            default => $query->latest('updated_at'),
        };

        return $query->get()
            ->map(fn (QuestionPacket $packet): array => $this->presentPacket($packet))
            ->all();
    }

    /**
     * @return array{packets: int, questions: int, duration: int, passing_grade: int}
     */
    public function summary(): array
    {
        $packets = QuestionPacket::query()
            ->where('status', 'published')
            ->withCount('questions')
            ->get();

        return [
            'packets' => $packets->count(),
            'questions' => (int) $packets->sum('questions_count'),
            'duration' => (int) round($packets->avg('duration_minutes') ?: 100),
            'passing_grade' => $this->passingGradeTotal(),
        ];
    }

    /**
     * @return array<int, ExamCategory>
     */
    public function categories(): array
    {
        return ExamCategory::query()->active()->ordered()->get()->all();
    }

    public function passingGradeTotal(): int
    {
        return (int) collect($this->categories())->sum('passing_grade');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function reviewPacket(): ?array
    {
        if ($this->reviewPacketId === null) {
            return null;
        }

        $packet = QuestionPacket::query()
            ->where('status', 'published')
            ->with(['questions' => fn ($questions) => $questions->orderBy('sort_order')])
            ->find($this->reviewPacketId);

        if (! $packet) {
            return null;
        }

        $categories = collect($this->categories())->keyBy('code');

        $questions = $packet->questions
            ->values()
            ->map(fn ($question, int $index): array => [
                'number' => $index + 1,
                'code' => $question->code,
                'category' => $question->category,
                'category_name' => $categories->get($question->category)?->name ?? $question->category,
                'subtopic' => $question->subtopic,
                'text' => $question->text,
                'image' => $question->image ? route('member.questions.image', $question) : null,
                'options' => $question->options ?? [],
                'answer_key' => $question->answer_key,
                'explanation' => $question->explanation,
                'difficulty' => $question->difficulty,
            ])
            ->all();

        return [
            'id' => $packet->id,
            'code' => $packet->code,
            'title' => $packet->name,
            'duration_minutes' => $packet->duration_minutes ?: 100,
            'questions' => $questions,
            'question_count' => count($questions),
        ];
    }

    public function openReview(int $packetId): void
    {
        $packet = QuestionPacket::query()
            ->where('status', 'published')
            ->find($packetId);

        if (! $packet || $packet->questions()->count() === 0) {
            return;
        }

        $this->reviewPacketId = $packet->id;
    }

    public function closeReview(): void
    {
        $this->reviewPacketId = null;
    }

    /**
     * @return array<string, mixed>
     */
    private function presentPacket(QuestionPacket $packet): array
    {
        $twkCount = (int) ($packet->twk_count ?? 0);
        $tiuCount = (int) ($packet->tiu_count ?? 0);
        $tkpCount = (int) ($packet->tkp_count ?? 0);
        $totalQuestions = (int) ($packet->total_questions ?? ($twkCount + $tiuCount + $tkpCount));

        return [
            'id' => $packet->id,
            'code' => $packet->code,
            'title' => $packet->name,
            'description' => $packet->description ?: 'Paket soal SKD dari Bank Soal. Butir soal dan pembahasan mengikuti data paket yang dikelola admin.',
            'total_questions' => $totalQuestions,
            'duration_minutes' => $packet->duration_minutes ?: 100,
            'can_review' => $totalQuestions > 0,
            'updated_at' => $packet->updated_at?->translatedFormat('d M Y'),
            'categories' => [
                ['code' => 'TWK', 'count' => $twkCount, 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200/70'],
                ['code' => 'TIU', 'count' => $tiuCount, 'class' => 'bg-blue-50 text-blue-800 border-blue-200/70'],
                ['code' => 'TKP', 'count' => $tkpCount, 'class' => 'bg-amber-50 text-amber-800 border-amber-200/70'],
            ],
            'exam_room_url' => route('member.exam-room', [
                'paket' => $packet->id,
                'judul' => $packet->name,
            ]),
        ];
    }
};
?>

<div class="space-y-6">
    @include('livewire.member.partials.discussions-content', [
        'packets' => $this->packets(),
        'summary' => $this->summary(),
        'categories' => $this->categories(),
        'reviewPacket' => $this->reviewPacket(),
    ])
</div>
