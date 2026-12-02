# Plan: Fitur Bank Soal (Admin) & Keterkaitan ke Plan

## Tujuan
Menyediakan halaman admin untuk mengelola bank soal (butir soal CAT SKD) dan
mengaitkan setiap butir soal ke plan (free/bronze/silver/gold) yang berhak
mengaksesnya, sehingga peserta hanya melihat soal sesuai plan yang dimiliki.

## Scope (MVP)
- Admin: CRUD bank soal + filter + penandaan plan yang boleh akses.
- Data: tabel `questions` dengan opsi jawaban (JSON) dan daftar plan yang diizinkan.
- Akses: route `question-bank` (permission `questions.view` / `questions.manage`).

## Skema Data
Tabel `questions`:
- `id`, `code` (unique), `text` (text), `category` (TWK/TIU/TKP),
  `subtopic` (varchar, nullable), `difficulty` (mudah/sedang/sulit/hots),
  `weight` (int, default 5), `answer_key` (varchar, nullable),
  `explanation` (text, nullable), `status` (active/pending/review/archived),
  `allowed_plans` (json, array slug plan), `options` (json, array
  `{label, text, weight, is_correct}`), timestamps.

## Komponen
- Model: `App\Models\Question` (casts: allowed_plans, options => array).
- Livewire Volt: `resources/views/livewire/admin/question-bank.blade.php`
  dengan layout `components.layouts.app`.
- Route: `Volt::route('question-bank', 'admin.question-bank')` + middleware
  permission `questions.view` dan `questions.manage` untuk aksi tulis.

## Alur Admin
1. Buka `question-bank` → tabel soal + filter (kategori/status/pencarian).
2. Tambah butir soal: modal dengan form (kode, teks, kategori, subtopik,
   kesulitan, bobot, kunci, pembahasan, opsi A–E, plan yang diizinkan).
3. Edit / hapus butir soal.
4. Plan gating: checkbox plan (free/bronze/silver/gold) per soal; soal tanpa
   plan = hanya admin/internal.

## Langkah Implementasi
1. Migration `questions`.
2. Model `Question`.
3. Volt component + view (list + modal CRUD + filter).
4. Update route `question-bank`.
5. Verifikasi: `php artisan migrate`, `php artisan view:cache`, `npm run build`.

## Tahap Berikutnya (di luar MVP)
- Halaman peserta: latihan bank soal sesuai plan.
- Statistik akurasi per butir soal.
- Impor/ekspor CSV.
- Relasi soal ke paket belajar (packages).
