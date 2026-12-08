<?php

use App\Jobs\ImportPacketQuestionsJob;
use App\Models\Question;
use App\Models\QuestionPacket;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Symfony\Component\HttpFoundation\StreamedResponse;

new #[Layout('components.layouts.app')] class extends Component
{
    use WithFileUploads;

    public string $search = '';

    public string $filterStatus = 'all';

    public string $packets_table_page = '1';

    public ?int $selectedPacketId = null;

    public bool $viewingDetail = false;

    public string $detailCategory = 'all';

    public ?int $editingPacketId = null;

    public bool $showPacketModal = false;

    public bool $showDeleteConfirm = false;

    public ?QuestionPacket $deleteTarget = null;

    /**
     * @var array{code: string, name: string, description: string, status: string, duration_minutes: int|null, allowed_plans: array<int, string>}
     */
    public array $packetForm = [
        'code' => '',
        'name' => '',
        'description' => '',
        'status' => 'draft',
        'duration_minutes' => 100,
        'allowed_plans' => ['free', 'bronze', 'silver', 'gold'],
    ];

    public ?int $editingQuestionId = null;

    public bool $showQuestionModal = false;

    public bool $showImportModal = false;

    public $importFile = null;

    public $questionImageFile = null;

    public string $questionImageUrl = '';

    public bool $removeQuestionImage = false;

    public string $deleteType = 'packet';

    public ?Question $deleteQuestionTarget = null;

    /**
     * @var array{text: string, category: string, answer_key: string, explanation: string, option_a: string, option_b: string, option_c: string, option_d: string, option_e: string}
     */
    public array $questionForm = [
        'text' => '',
        'category' => 'TWK',
        'answer_key' => 'A',
        'explanation' => '',
        'option_a' => '',
        'option_b' => '',
        'option_c' => '',
        'option_d' => '',
        'option_e' => '',
    ];

    public function mount(): void
    {
        $this->search = (string) request('search', '');
        $this->filterStatus = (string) request('filterStatus', 'all');
        $this->resetPacketForm();
    }

    #[Computed]
    public function packets(): LengthAwarePaginator
    {
        return QuestionPacket::query()
            ->withCount('questions')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($inner): void {
                    $inner->where('code', 'like', '%'.$this->search.'%')
                        ->orWhere('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterStatus !== 'all', fn ($query) => $query->where('status', $this->filterStatus))
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'packets_table_page');
    }

    public function with(): array
    {
        $packets = $this->packets;

        if ($this->selectedPacketId === null && $packets->count() > 0) {
            $this->selectedPacketId = $packets->first()?->id;
        }

        $selectedPacket = $this->selectedPacketId
            ? QuestionPacket::with(['questions' => fn ($query) => $query->orderBy('sort_order')])->find($this->selectedPacketId)
            : null;

        if ($selectedPacket === null && $packets->count() > 0) {
            $selectedPacket = QuestionPacket::with(['questions' => fn ($query) => $query->orderBy('sort_order')])->find($packets->first()?->id);
            $this->selectedPacketId = $selectedPacket?->id;
        }

        $selectedComposition = $selectedPacket?->categoryComposition() ?? ['TWK' => 0, 'TIU' => 0, 'TKP' => 0];

        $totalPackets = QuestionPacket::count();
        $publishedCount = QuestionPacket::where('status', 'published')->count();
        $draftCount = QuestionPacket::where('status', 'draft')->count();
        $archivedCount = QuestionPacket::where('status', 'archived')->count();
        $totalQuestions = Question::count();

        return [
            'packets' => $packets,
            'selectedPacket' => $selectedPacket,
            'selectedComposition' => $selectedComposition,
            'totalPackets' => $totalPackets,
            'draftCount' => $draftCount,
            'publishedCount' => $publishedCount,
            'archivedCount' => $archivedCount,
            'totalQuestions' => $totalQuestions,
        ];
    }

    public function resetPacketForm(): void
    {
        $this->packetForm = [
            'code' => '',
            'name' => '',
            'description' => '',
            'status' => 'draft',
            'duration_minutes' => 100,
            'allowed_plans' => QuestionPacket::planSlugs(),
        ];
    }

    public function resetQuestionForm(): void
    {
        $category = in_array($this->detailCategory, Question::categories(), true) ? $this->detailCategory : 'TWK';

        $this->questionForm = [
            'text' => '',
            'category' => $category,
            'answer_key' => 'A',
            'explanation' => '',
            'option_a' => '',
            'option_b' => '',
            'option_c' => '',
                    'option_d' => '',
        'option_e' => '',
    ];
        $this->questionImageFile = null;
        $this->questionImageUrl = '';
        $this->removeQuestionImage = false;
    }

    public function openCreatePacketModal(): void
    {
        $this->editingPacketId = null;
        $this->resetPacketForm();
        $this->resetValidation();
        $this->showPacketModal = true;
    }

    public function editPacket(int $id): void
    {
        $packet = QuestionPacket::findOrFail($id);

        $this->editingPacketId = $packet->id;
        $this->packetForm = [
            'code' => $packet->code,
            'name' => $packet->name,
            'description' => $packet->description ?? '',
            'status' => $packet->status,
            'duration_minutes' => $packet->duration_minutes,
            'allowed_plans' => $packet->allowed_plans ?: QuestionPacket::planSlugs(),
        ];
        $this->resetValidation();
        $this->showPacketModal = true;
    }

    public function closePacketModal(): void
    {
        $this->showPacketModal = false;
        $this->editingPacketId = null;
        $this->resetValidation();
    }

    public function savePacket(): void
    {
        $validated = $this->validate([
            'packetForm.code' => ['required', 'string', 'max:50', 'unique:question_packets,code,'.($this->editingPacketId ?? 0)],
            'packetForm.name' => ['required', 'string', 'max:255'],
            'packetForm.description' => ['nullable', 'string'],
            'packetForm.status' => ['required', 'in:'.implode(',', QuestionPacket::statuses())],
            'packetForm.duration_minutes' => ['nullable', 'integer', 'min:1', 'max:300'],
            'packetForm.allowed_plans' => ['required', 'array', 'min:1'],
            'packetForm.allowed_plans.*' => ['required', 'string', 'in:'.implode(',', QuestionPacket::planSlugs())],
        ], [
            'packetForm.allowed_plans.required' => 'Pilih minimal satu paket langganan.',
            'packetForm.allowed_plans.min' => 'Pilih minimal satu paket langganan.',
        ]);

        $packet = $this->editingPacketId !== null
            ? QuestionPacket::findOrFail($this->editingPacketId)
            : new QuestionPacket;

        $packet->code = $validated['packetForm']['code'];
        $packet->name = $validated['packetForm']['name'];
        $packet->description = $validated['packetForm']['description'] ?: null;
        $packet->status = $validated['packetForm']['status'];
        $packet->duration_minutes = $validated['packetForm']['duration_minutes'] ?? null;
        $packet->allowed_plans = array_values(array_unique($validated['packetForm']['allowed_plans']));

        try {
            $packet->save();
            \Flux\Flux::toast($this->editingPacketId !== null
                ? 'Paket soal berhasil diperbarui.'
                : 'Paket soal berhasil ditambahkan.', variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan paket soal: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->selectedPacketId = $packet->id;
        $this->closePacketModal();
        $this->resetPage();
        unset($this->packets);
    }

    public function openCreateQuestionModal(): void
    {
        $this->editingQuestionId = null;
        $this->resetQuestionForm();
        $this->questionImageFile = null;
        $this->questionImageUrl = '';
        $this->removeQuestionImage = false;
        $this->resetValidation();
        $this->showQuestionModal = true;
    }

    public function editQuestion(int $id): void
    {
        $question = Question::findOrFail($id);

        $this->editingQuestionId = $question->id;
        $options = is_array($question->options) ? $question->options : [];
        $this->questionForm = [
            'text' => $question->text,
            'category' => $question->category,
            'answer_key' => strtoupper((string) $question->answer_key),
            'explanation' => (string) ($question->explanation ?? ''),
            'option_a' => (string) ($options['A'] ?? $options[0] ?? ''),
            'option_b' => (string) ($options['B'] ?? $options[1] ?? ''),
            'option_c' => (string) ($options['C'] ?? $options[2] ?? ''),
            'option_d' => (string) ($options['D'] ?? $options[3] ?? ''),
            'option_e' => (string) ($options['E'] ?? $options[4] ?? ''),
        ];
        $this->questionImageFile = null;
        $this->removeQuestionImage = false;
        $image = (string) ($question->image ?? '');
        $this->questionImageUrl = str_starts_with($image, 'http://') || str_starts_with($image, 'https://') ? $image : '';
        $this->resetValidation();
        $this->showQuestionModal = true;
    }

    public function closeQuestionModal(): void
    {
        $this->showQuestionModal = false;
        $this->editingQuestionId = null;
        $this->questionImageFile = null;
        $this->questionImageUrl = '';
        $this->removeQuestionImage = false;
        $this->resetValidation();
    }

    public function saveQuestion(): void
    {
        $validated = $this->validate([
            'questionForm.text' => ['required', 'string'],
            'questionForm.category' => ['required', 'in:'.implode(',', Question::categories())],
            'questionForm.answer_key' => ['required', 'in:A,B,C,D,E'],
            'questionForm.explanation' => ['nullable', 'string'],
            'questionForm.option_a' => ['required', 'string'],
            'questionForm.option_b' => ['required', 'string'],
            'questionForm.option_c' => ['required', 'string'],
            'questionForm.option_d' => ['required', 'string'],
            'questionForm.option_e' => ['required', 'string'],
            'questionImageFile' => ['nullable', 'image', 'max:4096'],
            'questionImageUrl' => ['nullable', 'string', 'max:2048'],
        ]);

        $options = [
            'A' => $validated['questionForm']['option_a'],
            'B' => $validated['questionForm']['option_b'],
            'C' => $validated['questionForm']['option_c'],
            'D' => $validated['questionForm']['option_d'],
            'E' => $validated['questionForm']['option_e'],
        ];

        if ($this->editingQuestionId !== null) {
            $question = Question::findOrFail($this->editingQuestionId);
        } else {
            $question = new Question;
            $question->code = $this->generateQuestionCode($validated['questionForm']['category']);
            $question->status = 'active';
            $question->weight = 5;
            $question->allowed_plans = Question::planSlugs();
            if ($this->selectedPacketId !== null) {
                $question->question_packet_id = $this->selectedPacketId;
                $maxSort = (int) (QuestionPacket::find($this->selectedPacketId)?->questions()->max('sort_order') ?? 0);
                $question->sort_order = $maxSort + 1;
            }
        }

        $imageUrl = trim($this->questionImageUrl);
        $image = $question->image;

        if ($this->removeQuestionImage) {
            if ($image !== null && ! str_starts_with((string) $image, 'http://') && ! str_starts_with((string) $image, 'https://')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', (string) $image));
            }
            $image = null;
        }

        if ($this->questionImageFile !== null) {
            if ($image !== null && ! str_starts_with((string) $image, 'http://') && ! str_starts_with((string) $image, 'https://')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', (string) $image));
            }
            $storedPath = $this->questionImageFile->store('questions', 'public');
            $image = 'storage/'.$storedPath;
        } elseif ($imageUrl !== '') {
            $image = $imageUrl;
        }

        $question->text = $validated['questionForm']['text'];
        $question->image = $image;
        $question->category = $validated['questionForm']['category'];
        $question->answer_key = $validated['questionForm']['answer_key'];
        $question->explanation = $validated['questionForm']['explanation'] ?: null;
        $question->options = $options;

        try {
            $question->save();
            \Flux\Flux::toast($this->editingQuestionId !== null
                ? 'Soal berhasil diperbarui.'
                : 'Soal berhasil ditambahkan ke paket.', variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan soal: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->closeQuestionModal();
        unset($this->packets);
    }

    public function openDeletePacketConfirm(int $id): void
    {
        $this->deleteType = 'packet';
        $this->deleteTarget = QuestionPacket::find($id);
        $this->deleteQuestionTarget = null;
        $this->showDeleteConfirm = true;
    }

    public function openDeleteQuestionConfirm(int $id): void
    {
        $this->deleteType = 'question';
        $this->deleteQuestionTarget = Question::find($id);
        $this->deleteTarget = null;
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTarget = null;
        $this->deleteQuestionTarget = null;
        $this->deleteType = 'packet';
    }

    public function confirmDelete(): void
    {
        if ($this->deleteType === 'question') {
            if ($this->deleteQuestionTarget === null) {
                return;
            }

            try {
                $this->deleteQuestionTarget->delete();
                \Flux\Flux::toast('Soal berhasil dihapus.', variant: 'success');
            } catch (\Throwable $e) {
                report($e);
                \Flux\Flux::toast('Gagal menghapus soal: '.$e->getMessage(), variant: 'danger');

                return;
            }

            $this->closeDeleteConfirm();
            unset($this->packets);

            return;
        }

        if ($this->deleteTarget === null) {
            return;
        }

        $deletedSelected = $this->selectedPacketId === $this->deleteTarget->id;

        try {
            $this->deleteTarget->delete();
            \Flux\Flux::toast('Paket soal berhasil dihapus.', variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus paket soal: '.$e->getMessage(), variant: 'danger');

            return;
        }

        if ($deletedSelected) {
            $this->selectedPacketId = null;
            $this->viewingDetail = false;
            $this->detailCategory = 'all';
        }

        $this->closeDeleteConfirm();
        unset($this->packets);
    }

    public function deletePacket(): void
    {
        $this->confirmDelete();
    }

    public function selectPacket(int $id): void
    {
        $this->selectedPacketId = $id;
        $this->viewingDetail = true;
        $this->detailCategory = 'all';
    }

    public function backToCatalog(): void
    {
        $this->viewingDetail = false;
        $this->detailCategory = 'all';
    }

    public function setDetailCategory(string $category): void
    {
        if (in_array($category, ['all', 'TWK', 'TIU', 'TKP'], true)) {
            $this->detailCategory = $category;
        }
    }

    public function openImportModal(): void
    {
        $this->importFile = null;
        $this->resetValidation();
        $this->showImportModal = true;
    }

    public function closeImportModal(): void
    {
        $this->showImportModal = false;
        $this->importFile = null;
        $this->resetValidation();
    }

    public function importQuestions(): void
    {
        if ($this->selectedPacketId === null) {
            return;
        }

        $this->validate([
            'importFile' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $path = $this->importFile->store('imports/questions', 'local');

        ImportPacketQuestionsJob::dispatchSync($this->selectedPacketId, $path, 'local');

        \Flux\Flux::toast('Import soal sedang diproses. Progress dapat dilihat pada notifikasi admin.', variant: 'success');
        $this->closeImportModal();
        unset($this->packets);
    }

    public function downloadImportTemplate(): StreamedResponse
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        $delimiter = ';';

        // Panduan singkat (baris komentar diabaikan saat import).
        fwrite($handle, "# PANDUAN TEMPLATE IMPORT SOAL\r\n");
        fwrite($handle, "# - Kolom wajib: category, text, a, b, c, d, e, answer_key.\r\n");
        fwrite($handle, "# - score_a..score_e: skor per opsi (0-5), khusus TKP. TWK/TIU boleh kosong.\r\n");
        fwrite($handle, "# - image: URL gambar atau path storage (opsional).\r\n");
        fwrite($handle, "# - Baris di bawah ini adalah CONTOH; hapus atau ganti sesuai kebutuhan.\r\n");
        fwrite($handle, "#\r\n");

        fputcsv($handle, ['category', 'text', 'a', 'b', 'c', 'd', 'e', 'score_a', 'score_b', 'score_c', 'score_d', 'score_e', 'answer_key', 'explanation', 'image'], $delimiter);
        fputcsv($handle, [
            'TWK',
            'Pancasila sebagai dasar negara tercantum dalam Pembukaan UUD 1945 pada alinea ke...',
            'Pertama',
            'Kedua',
            'Ketiga',
            'Keempat',
            'Kelima',
            '',
            '',
            '',
            '',
            '',
            'D',
            'Pancasila tercantum pada alinea keempat Pembukaan UUD 1945 bersama tujuan negara.',
            '',
        ], $delimiter);
        fputcsv($handle, [
            'TIU',
            'Jika 3x + 6 = 21, maka nilai x adalah...',
            '3',
            '5',
            '7',
            '9',
            '11',
            '',
            '',
            '',
            '',
            '',
            'B',
            '3x = 21 - 6 = 15, sehingga x = 5.',
            '',
        ], $delimiter);
        fputcsv($handle, [
            'TKP',
            'Rekan kerja Anda mengalami kesulitan menyelesaikan laporan yang harus dikumpulkan hari ini. Sikap Anda...',
            'Membiarkan karena bukan tugas saya',
            'Menunggu diperintah atasan',
            'Menawarkan bantuan menyelesaikan bagian yang bisa dikerjakan bersama',
            'Melaporkan keterlambatan rekan kepada atasan',
            'Mengerjakan laporan tersebut seorang diri tanpa memberi tahu rekan',
            '1',
            '2',
            '5',
            '3',
            '4',
            'C',
            'TKP menilai karakteristik pribadi; pilihan C menunjukkan kerja sama dan inisiatif yang paling sesuai.',
            '',
        ], $delimiter);

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return response()->streamDownload(
            fn () => print $csv,
            'template-import-soal.csv',
            ['Content-Type' => 'text/csv; charset=UTF-8'],
        );
    }

    private function generateQuestionCode(string $category): string
    {
        $prefix = strtoupper($category).'-';

        do {
            $code = $prefix.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (Question::where('code', $code)->exists());

        return $code;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->packets_table_page = '1';
        $this->selectedPacketId = null;
    }

    public function resetPage(): void
    {
        $this->packets_table_page = '1';
    }

    public function prevPage(): void
    {
        $this->packets_table_page = (string) max(1, $this->packets->currentPage() - 1);
    }

    public function nextPage(): void
    {
        $this->packets_table_page = (string) min($this->packets->lastPage(), $this->packets->currentPage() + 1);
    }

    public function gotoPage(int $page): void
    {
        $this->packets_table_page = (string) max(1, $page);
    }
} ?>

<div class="min-h-full bg-[#F5F8FF] px-4 py-6 text-slate-800 antialiased sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        @if(session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($viewingDetail && $selectedPacket)
            @include('livewire.admin.partials.questions-packet-detail')
        @else
            @include('livewire.admin.partials.questions-header')
            @include('livewire.admin.partials.questions-filter')
            @include('livewire.admin.partials.questions-catalog')
        @endif
    </div>

    @include('livewire.admin.partials.questions-create-modal')
    @include('livewire.admin.partials.questions-question-modal')
    @include('livewire.admin.partials.questions-import-modal')
    @include('livewire.admin.partials.questions-delete-modal')
</div>
