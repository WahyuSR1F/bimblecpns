<?php

use App\Models\ExamAttempt;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Hasil & Analisis Tryout — ASNVERSE'])] class extends Component
{
    /**
     * Riwayat percobaan ujian milik pengguna yang sedang login, terbaru lebih dulu.
     *
     * @return Collection<int, ExamAttempt>
     */
    public function attempts(): Collection
    {
        return ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->get();
    }
};
?>

<div class="space-y-6">
    @include('livewire.member.partials.results-content', [
        'attempts' => $this->attempts(),
    ])
</div>
