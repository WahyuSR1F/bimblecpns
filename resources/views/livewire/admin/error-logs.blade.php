<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $level = 'all';

    public string $search = '';

    public int $lines = 500;

    /**
     * @return array<int, array{datetime: string, env: string, level: string, message: string, stack: string}>
     */
    public function getEntriesProperty(): array
    {
        $path = storage_path('logs/laravel.log');

        if (! is_file($path) || ! is_readable($path)) {
            return [];
        }

        $content = $this->tailFile($path, $this->lines);
        $entries = $this->parseEntries($content);

        if ($this->level !== 'all') {
            $level = strtoupper($this->level);
            $entries = array_values(array_filter($entries, fn (array $entry): bool => strtoupper($entry['level']) === $level));
        }

        if (trim($this->search) !== '') {
            $needle = mb_strtolower(trim($this->search));
            $entries = array_values(array_filter($entries, function (array $entry) use ($needle): bool {
                $haystack = mb_strtolower($entry['message'].' '.$entry['stack'].' '.$entry['level'].' '.$entry['datetime']);

                return str_contains($haystack, $needle);
            }));
        }

        return array_slice(array_reverse($entries), 0, 100);
    }

    /**
     * @return array<int, array{datetime: string, env: string, level: string, message: string, stack: string}>
     */
    private function parseEntries(string $content): array
    {
        $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $entries = [];
        $current = null;

        foreach ($lines as $line) {
            if (preg_match('/^\[(?<datetime>\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(?:[^\]]*)?)\]\s(?<env>[^.]+)\.(?<level>[A-Z]+):\s(?<message>.*)$/', $line, $matches) === 1) {
                if ($current !== null) {
                    $entries[] = $current;
                }

                $current = [
                    'datetime' => $matches['datetime'],
                    'env' => $matches['env'],
                    'level' => strtoupper($matches['level']),
                    'message' => $matches['message'],
                    'stack' => '',
                ];

                continue;
            }

            if ($current !== null && $line !== '') {
                $current['stack'] .= ($current['stack'] === '' ? '' : "\n").$line;
            }
        }

        if ($current !== null) {
            $entries[] = $current;
        }

        return $entries;
    }

    private function tailFile(string $path, int $lines): string
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return '';
        }

        $buffer = '';
        $chunkSize = 4096;
        $position = filesize($path) ?: 0;
        $lineCount = 0;

        while ($position > 0 && $lineCount <= $lines) {
            $readSize = min($chunkSize, $position);
            $position -= $readSize;
            fseek($handle, $position);
            $chunk = fread($handle, $readSize);

            if ($chunk === false) {
                break;
            }

            $buffer = $chunk.$buffer;
            $lineCount = substr_count($buffer, "\n");
        }

        fclose($handle);

        $allLines = preg_split("/\r\n|\n|\r/", $buffer) ?: [];

        return implode("\n", array_slice($allLines, -$lines));
    }

    public function clearFilters(): void
    {
        $this->level = 'all';
        $this->search = '';
    }

    public function refreshLogs(): void
    {
        // computed property will re-read on render
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Log Error Sistem</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Rekam aktivitas error dari <code>storage/logs/laravel.log</code>.</p>
        </div>
        <button wire:click="refreshLogs" type="button" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px] leading-none">refresh</span>
            <span>Refresh</span>
        </button>
    </div>

    <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-3">
            <div class="relative md:col-span-2">
                <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari pesan / waktu / level..." type="text">
            </div>
            <select wire:model.live="level" class="h-9 rounded-lg border border-border-subtle bg-surface px-3 text-[13px] text-on-surface focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none">
                <option value="all">Semua Level</option>
                <option value="error">ERROR</option>
                <option value="warning">WARNING</option>
                <option value="info">INFO</option>
                <option value="debug">DEBUG</option>
                <option value="notice">NOTICE</option>
                <option value="critical">CRITICAL</option>
                <option value="alert">ALERT</option>
                <option value="emergency">EMERGENCY</option>
            </select>
        </div>
    </div>

    <div class="space-y-3">
        @forelse ($this->entries as $entry)
            @php
                $badge = match (strtoupper($entry['level'])) {
                    'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'bg-red-100 text-red-700 ring-red-200',
                    'WARNING' => 'bg-amber-100 text-amber-700 ring-amber-200',
                    'INFO', 'NOTICE' => 'bg-blue-100 text-blue-700 ring-blue-200',
                    default => 'bg-slate-100 text-slate-700 ring-slate-200',
                };
            @endphp
            <div x-data="{ open: false }" class="overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
                <button type="button" @click="open = !open" class="flex w-full items-start gap-3 p-4 text-left hover:bg-surface-subtle/40">
                    <span class="mt-0.5 inline-flex shrink-0 rounded-md px-2 py-1 text-[10px] font-bold ring-1 ring-inset {{ $badge }}">{{ $entry['level'] }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="text-[12px] font-semibold text-on-surface">{{ $entry['datetime'] }}</span>
                            <span class="text-[11px] text-on-surface-variant">{{ $entry['env'] }}</span>
                        </div>
                        <p class="mt-1 break-words text-[13px] text-on-surface-variant">{{ \Illuminate\Support\Str::limit($entry['message'], 220) }}</p>
                    </div>
                    <span class="material-symbols-outlined shrink-0 text-[18px] text-on-surface-variant" x-text="open ? 'expand_less' : 'expand_more'"></span>
                </button>
                <div x-show="open" x-cloak class="border-t border-border-subtle bg-slate-50 p-4">
                    <p class="mb-2 whitespace-pre-wrap break-words text-[12px] font-medium text-on-surface">{{ $entry['message'] }}</p>
                    @if ($entry['stack'] !== '')
                        <pre class="max-h-80 overflow-auto whitespace-pre-wrap break-words rounded-lg bg-slate-900 p-3 text-[11px] leading-relaxed text-slate-100">{{ $entry['stack'] }}</pre>
                    @else
                        <p class="text-[12px] text-on-surface-variant">Tidak ada stack trace.</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-border-subtle bg-surface-subtle/40 p-10 text-center text-[13px] text-on-surface-variant">
                Tidak ada log yang cocok.
            </div>
        @endforelse
    </div>

    <p class="text-[11px] text-on-surface-variant">Menampilkan maksimal 100 entri terbaru dari {{ $lines }} baris terakhir log.</p>
</div>
