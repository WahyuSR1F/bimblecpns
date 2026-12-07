<?php

use App\Models\AntiCheatSetting;
use App\Models\CheatLog;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionPacket;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.exam', ['title' => 'Ruang Ujian CAT — ASNVERSE'])] class extends Component
{
    public int $packageIndex = 0;

    public ?QuestionPacket $packet = null;

    public string $examTitle = 'Simulasi Ujian SKD CPNS 2025';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $questions = [];

    public int $durationSeconds = 6000;

    public function mount(?int $paket = null): void
    {
        $this->packageIndex = (int) request()->query('paket', $paket ?? 0);
        $this->packet = QuestionPacket::query()->find($this->packageIndex);
        $this->examTitle = (string) request()->query('judul', $this->packet?->name ?? $this->examTitle);
        $this->durationSeconds = max(1, (int) ($this->packet?->duration_minutes ?: 100)) * 60;
        $this->questions = $this->buildQuestions();
    }

    /**
     * Build the exam items from the selected question packet. A packet that exists but has no
     * active questions stays empty so the page can show an empty state instead of demo items.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildQuestions(): array
    {
        if ($this->packet === null) {
            return $this->demoQuestions();
        }

        return $this->bankQuestions();
    }

    /**
     * Active bank soal items of the selected packet, ordered by subtest then packet order.
     * Exam numbers follow this order, one-based.
     *
     * @return \Illuminate\Support\Collection<int, Question>
     */
    private function orderedBankQuestions(): \Illuminate\Support\Collection
    {
        if ($this->packet === null) {
            return collect();
        }

        $categoryOrder = array_flip(Question::categories());

        return $this->packet->questions()
            ->where('status', 'active')
            ->get()
            ->sortBy(fn (Question $question): array => [
                $categoryOrder[$question->category] ?? count($categoryOrder),
                (int) ($question->sort_order ?? 0),
            ])
            ->values();
    }

    /**
     * Pull the active items of the selected Bank Soal packet for display.
     *
     * @return array<int, array<string, mixed>>
     */
    private function bankQuestions(): array
    {
        $number = 1;

        return $this->orderedBankQuestions()->map(function (Question $question) use (&$number): array {
            $options = $question->optionsForGate();

            return [
                'number' => $number++,
                'subtest' => $question->category,
                'topic' => $question->subtopic ?: $question->category,
                'stimulus' => $question->text,
                'question' => '',
                'image' => $question->image ? route('member.questions.image', $question) : null,
                'options' => is_array($options) ? $options : [],
            ];
        })->all();
    }

    /**
     * Score the submitted answers against the packet answer keys and store the attempt
     * so the results page can show real analysis.
     *
     * @param  array<int, string|null>  $answers
     */
    /**
     * @return array{enabled: bool, max_tab_switches: int, auto_submit_on_violation: bool, block_copy_paste: bool, log_ip_address: bool}
     */
    public function antiCheatSettings(): array
    {
        return AntiCheatSetting::allWithDefaults([
            'enabled' => true,
            'max_tab_switches' => 3,
            'auto_submit_on_violation' => true,
            'block_copy_paste' => true,
            'log_ip_address' => true,
        ]);
    }

    public function recordViolation(string $type, ?string $details = null): void
    {
        $settings = $this->antiCheatSettings();

        if (! ($settings['enabled'] ?? true) || ! ($settings['log_ip_address'] ?? true)) {
            return;
        }

        CheatLog::query()->create([
            'user_id' => auth()->id(),
            'exam_attempt_id' => null,
            'violation_type' => $type,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }

    public function submitExam(array $answers = [], ?int $remainingSeconds = null): void
    {
        $this->recordAttempt($answers, $remainingSeconds);

        $this->redirect(route('member.results'), navigate: true);
    }

    /**
     * @param  array<int, string|null>  $answers
     */
    private function recordAttempt(array $answers, ?int $remainingSeconds): ?ExamAttempt
    {
        $questions = $this->orderedBankQuestions();
        $userId = auth()->id();

        if ($this->packet === null || $questions->isEmpty() || $userId === null) {
            return null;
        }

        $subtests = [
            'TWK' => ['score' => 0, 'max' => 0, 'correct' => 0, 'total' => 0],
            'TIU' => ['score' => 0, 'max' => 0, 'correct' => 0, 'total' => 0],
            'TKP' => ['score' => 0, 'max' => 0, 'correct' => 0, 'total' => 0],
        ];

        $answered = 0;
        $correct = 0;

        foreach ($questions as $index => $question) {
            $category = (string) $question->category;

            if (! isset($subtests[$category])) {
                continue;
            }

            $answer = strtoupper(trim((string) ($answers[$index + 1] ?? '')));
            $optionScores = is_array($question->option_scores) ? $question->option_scores : null;
            $hasOptionScores = is_array($optionScores)
                && collect(['A', 'B', 'C', 'D', 'E'])->contains(fn (string $letter): bool => isset($optionScores[$letter]) && $optionScores[$letter] !== '');

            if ($category === 'TKP' && $hasOptionScores) {
                $normalizedScores = [];
                foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                    $normalizedScores[$letter] = max(0, (int) ($optionScores[$letter] ?? 0));
                }
                $maxScore = max(1, (int) max($normalizedScores));
                $subtests[$category]['total']++;
                $subtests[$category]['max'] += $maxScore;

                if ($answer === '' || ! array_key_exists($answer, $normalizedScores)) {
                    continue;
                }

                $answered++;
                $earned = $normalizedScores[$answer];
                $subtests[$category]['score'] += $earned;

                if ($earned === $maxScore) {
                    $subtests[$category]['correct']++;
                    $correct++;
                }

                continue;
            }

            $weight = max(1, min(5, (int) ($question->weight ?: 5)));

            $subtests[$category]['total']++;
            $subtests[$category]['max'] += $weight;

            if ($answer === '') {
                continue;
            }

            $answered++;

            if ($answer === strtoupper((string) $question->answer_key)) {
                $subtests[$category]['correct']++;
                $subtests[$category]['score'] += $weight;
                $correct++;
            }
        }

        $duration = max(0, $this->durationSeconds - max(0, (int) $remainingSeconds));

        return ExamAttempt::query()->create([
            'user_id' => $userId,
            'question_packet_id' => $this->packet->id,
            'title' => $this->examTitle,
            'package_code' => $this->packet->code,
            'total_questions' => $subtests['TWK']['total'] + $subtests['TIU']['total'] + $subtests['TKP']['total'],
            'answered_questions' => $answered,
            'correct_answers' => $correct,
            'twk_score' => $subtests['TWK']['score'],
            'tiu_score' => $subtests['TIU']['score'],
            'tkp_score' => $subtests['TKP']['score'],
            'twk_max' => $subtests['TWK']['max'],
            'tiu_max' => $subtests['TIU']['max'],
            'tkp_max' => $subtests['TKP']['max'],
            'twk_correct' => $subtests['TWK']['correct'],
            'tiu_correct' => $subtests['TIU']['correct'],
            'tkp_correct' => $subtests['TKP']['correct'],
            'twk_total' => $subtests['TWK']['total'],
            'tiu_total' => $subtests['TIU']['total'],
            'tkp_total' => $subtests['TKP']['total'],
            'duration_seconds' => $duration,
            'answers' => $answers,
            'completed_at' => now(),
        ]);
    }

    /**
     * Sample SKD items (30 TWK, 35 TIU, 45 TKP) used when no packet is selected.
     *
     * @return array<int, array<string, mixed>>
     */
    private function demoQuestions(): array
    {
        $pools = [
            'TWK' => [
                'topics' => ['Bela Negara & Integritas ASN', 'Pancasila & UUD 1945', 'Wawasan Nusantara & Nasionalisme'],
                'items' => [
                    [
                        'stimulus' => 'Dalam rangka mewujudkan tata kelola pemerintahan yang berintegritas dan bebas dari praktik korupsi, kolusi, serta nepotisme (KKN), seorang Aparatur Sipil Negara (ASN) dihadapkan pada situasi di mana rekan satu timnya menerima gratifikasi terselubung berupa sejumlah voucher belanja bernilai signifikan dari pihak vendor rekanan pengadaan barang dan jasa. Rekan tersebut berdalih bahwa penerimaan tersebut merupakan wujud apresiasi kemitraan sukarela setelah pekerjaan selesai dan sama sekali tidak memengaruhi objektivitas evaluasi tender yang telah tuntas.',
                        'question' => 'Berdasarkan core values ASN BerAKHLAK dan komitmen bela negara dalam mempertahankan integritas birokrasi, sikap yang paling tepat diambil oleh ASN tersebut adalah...',
                        'options' => [
                            'A' => 'Mengabaikan tindakan rekan kerja tersebut karena proyek pengadaan barang telah tuntas dan tidak menimbulkan kerugian keuangan negara secara langsung.',
                            'B' => 'Menerima sebagian voucher jika rekan menawarkan pembagian demi menjaga keharmonisan internal tim kerja, loyalitas, dan kekompakan sesama pegawai.',
                            'C' => 'Mengingatkan rekan kerja dengan santun mengenai larangan penerimaan gratifikasi dalam UU Tipikor serta melaporkan temuan tersebut kepada Unit Pengendalian Gratifikasi (UPG) / Inspektorat secara tertulis dan objektif.',
                            'D' => 'Menegur secara terbuka di hadapan rekan-rekan lain saat rapat evaluasi bulanan instansi agar menjadi peringatan sosial bagi seluruh unit pengadaan.',
                            'E' => 'Mengambil inisiatif mengembalikan voucher tersebut secara sepihak langsung ke pihak vendor rekanan tanpa melakukan koordinasi dengan pimpinan instansi.',
                        ],
                    ],
                    [
                        'stimulus' => 'Seorang ASN pada dinas penanaman modal menerima instruksi lisan dari atasannya untuk mempercepat penerbitan izin usaha salah satu perusahaan tanpa melalui verifikasi dokumen lingkungan yang dipersyaratkan. Atasan berdalih bahwa percepatan tersebut merupakan bagian dari target realisasi investasi daerah tahun berjalan.',
                        'question' => 'Nilai dasar ASN BerAKHLAK yang harus dipegang teguh dalam menghadapi situasi tersebut adalah...',
                        'options' => [
                            'A' => 'Mematuhi instruksi atasan karena merupakan bagian dari tugas kedinasan dan target kinerja instansi.',
                            'B' => 'Menolak dengan santun, menjelaskan bahwa izin hanya dapat diterbitkan setelah verifikasi dokumen lingkungan selesai sesuai regulasi, dan menawarkan solusi percepatan yang tetap prosedural.',
                            'C' => 'Melimpahkan proses penerbitan izin kepada rekan kerja lain agar tidak berhadapan langsung dengan atasan.',
                            'D' => 'Menerbitkan izin terlebih dahulu dengan catatan verifikasi dokumen lingkungan dilakukan setelah izin keluar.',
                            'E' => 'Menyampaikan keberatan kepada rekan sejawat tanpa menindaklanjuti kepada pimpinan atau pengawas internal.',
                        ],
                    ],
                    [
                        'stimulus' => 'Pada sebuah rapat koordinasi lintas kementerian, peserta dari salah satu instansi menyampaikan usulan kebijakan menggunakan bahasa daerah secara dominan. Sebagian besar peserta dari instansi lain tampak tidak memahami substansi usulan tersebut sehingga diskusi menjadi tidak efektif.',
                        'question' => 'Sesuai kedudukan Bahasa Indonesia sebagai bahasa negara dan semangat wawasan nusantara, sikap paling tepat dalam forum tersebut adalah...',
                        'options' => [
                            'A' => 'Membiarkan kondisi tersebut karena penggunaan bahasa daerah merupakan hak setiap peserta rapat.',
                            'B' => 'Meminta pimpinan rapat menghentikan peserta tersebut dan menggantinya dengan peserta lain.',
                            'C' => 'Mengusulkan secara santun agar pembahasan forum menggunakan Bahasa Indonesia dan menawarkan bantuan penerjemahan jika diperlukan.',
                            'D' => 'Menyampaikan jawaban rapat juga dengan bahasa daerah masing-masing sebagai bentuk timbal balik.',
                            'E' => 'Mencatat usulan tersebut tanpa mengonfirmasi substansinya dan melaporkannya sebagai keputusan forum.',
                        ],
                    ],
                ],
            ],
            'TIU' => [
                'topics' => ['Deret Bilangan & Pola Angka', 'Silogisme & Penalaran Logis', 'Perbandingan & Aritmatika Sosial'],
                'items' => [
                    [
                        'stimulus' => 'Perhatikan deret bilangan berikut: 3, 6, 11, 18, 27, ...',
                        'question' => 'Bilangan yang tepat untuk melanjutkan deret tersebut adalah...',
                        'options' => [
                            'A' => '34',
                            'B' => '36',
                            'C' => '38',
                            'D' => '40',
                            'E' => '42',
                        ],
                    ],
                    [
                        'stimulus' => 'Premis 1: Semua ASN berintegritas menolak segala bentuk gratifikasi. Premis 2: Sebagian panitia pengadaan barang adalah ASN berintegritas.',
                        'question' => 'Kesimpulan yang paling tepat ditarik dari kedua premis tersebut adalah...',
                        'options' => [
                            'A' => 'Semua panitia pengadaan barang menolak segala bentuk gratifikasi.',
                            'B' => 'Sebagian panitia pengadaan barang menolak segala bentuk gratifikasi.',
                            'C' => 'Tidak ada panitia pengadaan barang yang menolak gratifikasi.',
                            'D' => 'Semua ASN yang menolak gratifikasi adalah panitia pengadaan barang.',
                            'E' => 'Sebagian ASN berintegritas bukan panitia pengadaan barang.',
                        ],
                    ],
                    [
                        'stimulus' => 'Sebuah proyek perbaikan gedung sekolah dapat diselesaikan dalam waktu 15 hari oleh 8 pekerja dengan beban kerja yang dibagi rata. Setelah 5 hari bekerja, pelaksana menambahkan 4 pekerja baru dengan kecepatan kerja yang sama.',
                        'question' => 'Total waktu yang dibutuhkan hingga proyek selesai adalah...',
                        'options' => [
                            'A' => '9 hari',
                            'B' => '10 hari',
                            'C' => '11 hari',
                            'D' => '12 hari',
                            'E' => '13 hari',
                        ],
                    ],
                ],
            ],
            'TKP' => [
                'topics' => ['Jejaring Kerja & Kolaborasi', 'Pelayanan Publik', 'Sosial Budaya & Anti-Radikalisme'],
                'items' => [
                    [
                        'stimulus' => 'Anda ditunjuk sebagai koordinator tim kecil untuk menyiapkan dokumen laporan tahunan. Dua hari sebelum tenggat, satu anggota tim menyampaikan bahwa ia belum dapat menyelesaikan bagiannya karena harus mendampingi orang tua yang sakit. Sementara itu, laporan harus diserahkan tepat waktu kepada pimpinan.',
                        'question' => 'Apa yang paling tepat Anda lakukan sebagai koordinator tim?',
                        'options' => [
                            'A' => 'Meminta anggota lain mengambil alih seluruh bagian yang belum selesai tanpa membicarakannya terlebih dahulu.',
                            'B' => 'Membicarakan kondisi tersebut dengan anggota tim, membagi ulang beban kerja secara proporsional, dan menetapkan tenggat internal yang realistis.',
                            'C' => 'Menyelesaikan sendiri seluruh bagian agar kualitas laporan seragam tanpa merepotkan anggota tim lain.',
                            'D' => 'Menginformasikan kepada pimpinan bahwa laporan akan terlambat karena kendala anggota tim.',
                            'E' => 'Membiarkan anggota tim tersebut menyelesaikan pekerjaannya sendiri, sementara Anda mengerjakan bagian lain.',
                        ],
                    ],
                    [
                        'stimulus' => 'Seorang warga lansia mendatangi loket pelayanan Anda pada pukul 14.55 WIB untuk mengurus dokumen administrasi. Berkas yang dibawa belum lengkap, sedangkan loket pelayanan ditutup pukul 15.00 WIB dan petugas arsip sudah bersiap pulang.',
                        'question' => 'Tindakan yang paling mencerminkan orientasi pelayanan publik adalah...',
                        'options' => [
                            'A' => 'Meminta warga kembali keesokan harinya karena loket akan segera ditutup.',
                            'B' => 'Memeriksa berkas, menjelaskan dokumen yang kurang secara rinci, membantu mengarahkan ke petugas yang berwenang, dan memastikan warga memperoleh kejelasan meskipun loket segera ditutup.',
                            'C' => 'Menerima berkas apa adanya dan menjanjikan dokumen akan dilengkapi oleh petugas.',
                            'D' => 'Meminta warga menunggu di luar sampai jam pelayanan hari berikutnya.',
                            'E' => 'Menyerahkan berkas kepada rekan lain tanpa penjelasan kepada warga.',
                        ],
                    ],
                    [
                        'stimulus' => 'Di grup percakapan kantor, seseorang membagikan narasi yang mengajak warga memboikot salah satu kelompok masyarakat dengan alasan perbedaan pandangan politik, disertai ajakan untuk menyebarkan pesan tersebut seluas-luasnya.',
                        'question' => 'Sikap yang paling tepat Anda ambil adalah...',
                        'options' => [
                            'A' => 'Meneruskan pesan tersebut kepada kerabat karena isinya dianggap penting.',
                            'B' => 'Mendiamkan grup tersebut karena bukan bagian dari tugas kedinasan Anda.',
                            'C' => 'Menyampaikan kepada pengirim secara personal bahwa narasi tersebut berpotensi memecah belah, mengingatkan etika bermedia digital, dan melaporkan pesan kepada admin grup atau kanal pengaduan resmi.',
                            'D' => 'Membalas dengan narasi serupa dari sudut pandang kelompok Anda sendiri.',
                            'E' => 'Keluar dari grup tanpa memberikan penjelasan kepada siapa pun.',
                        ],
                    ],
                ],
            ],
        ];

        $ranges = [
            ['TWK', 1, 30],
            ['TIU', 31, 65],
            ['TKP', 66, 110],
        ];

        $questions = [];

        foreach ($ranges as [$subtest, $start, $end]) {
            $items = $pools[$subtest]['items'];
            $topics = $pools[$subtest]['topics'];
            $itemCount = count($items);
            $topicCount = count($topics);

            for ($number = $start; $number <= $end; $number++) {
                $offset = $number - $start;
                $item = $items[$offset % $itemCount];

                $questions[] = [
                    'number' => $number,
                    'subtest' => $subtest,
                    'topic' => $topics[$offset % $topicCount],
                    'stimulus' => $item['stimulus'],
                    'question' => $item['question'],
                    'options' => $item['options'],
                ];
            }
        }

        return $questions;
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @return array<string, array{start: int, end: int}>
     */
    private function subtestRanges(array $questions): array
    {
        $ranges = [];

        foreach ($questions as $question) {
            $subtest = (string) $question['subtest'];
            $number = (int) $question['number'];

            $ranges[$subtest] ??= ['start' => $number, 'end' => $number];
            $ranges[$subtest]['end'] = $number;
        }

        return $ranges;
    }
};
?>

@if ($questions === [])
    <div class="min-h-screen w-full flex items-center justify-center bg-surface px-4 py-10">
        <div class="w-full max-w-lg rounded-2xl bg-surface-container-lowest shadow-sm p-6 sm:p-8 flex flex-col gap-5 text-center">
            <div class="mx-auto w-14 h-14 rounded-xl bg-secondary-fixed/50 text-secondary flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>

            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold text-on-surface">Paket soal belum memiliki soal</h1>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    {{ $examTitle }}@if ($this->packet?->code) <span class="font-mono text-xs">({{ $this->packet->code }})</span>@endif
                    belum diisi soal aktif di Bank Soal, sehingga ujian belum dapat dimulai.
                </p>
            </div>

            <a
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-bold text-sm transition-colors"
                href="{{ route('member.simulation') }}"
            >
                Kembali ke Pilih Paket
            </a>
        </div>
    </div>
@else
    @include('livewire.member.partials.exam-room-content', [
        'questions' => $questions,
        'examTitle' => $examTitle,
        'durationSeconds' => $durationSeconds,
        'ranges' => $this->subtestRanges($questions),
        'packageCode' => $this->packet?->code,
        'antiCheat' => $this->antiCheatSettings(),
    ])
@endif
