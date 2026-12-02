# Design System — ASNVERSE

> Source of truth untuk seluruh UI. Nilai di sini diturunkan langsung dari export Google Stitch
> (`design/screens/landing_page.html`, `design/screens/login.html`,
> `design/screens/register.html`) dan dipetakan ke
> `resources/css/design-tokens.css`.

## Brand & Intent

- Product: ASNVERSE — bimbel & tryout CAT CPNS/Kedinasan dengan simulasi resmi BKN.
- Tone: kredibel, tegas, terukur; biru logo sebagai warna utama dengan pita emas sebagai aksen.
- Audience: calon ASN 20–35 tahun, sebagian besar mengakses lewat ponsel.

## Color

Palet Material 3 "blue + gold", diturunkan dari logo aplikasi (biru `#0b5cf5` dengan pita
emas). Semua token tersedia sebagai utility Tailwind
(`bg-surface`, `text-primary`, `border-outline-variant`, dst).

| Token | Value | Usage |
| --- | --- | --- |
| `--color-primary` | `#072a7e` | Heading, teks brand, tombol gelap |
| `--color-primary-container` | `#0b5cf5` | Tombol utama, logo mark |
| `--color-on-primary` | `#ffffff` | Teks di atas primary |
| `--color-primary-fixed` | `#dbe6ff` | Chip/subtes TWK, badge lembut |
| `--color-secondary` | `#7a4b00` | Aksen prestasi, skor, TKP |
| `--color-secondary-container` | `#ffc21a` | Highlight, progress, garis bawah judul |
| `--color-secondary-fixed` | `#ffe7a3` | Badge hadiah, label hangat |
| `--color-tertiary` | `#075985` | Subtes TIU |
| `--color-tertiary-fixed` | `#d6ecff` | Chip subtes TIU |
| `--color-background` | `#f5f8ff` | Latar halaman |
| `--color-surface` | `#f5f8ff` | Latar section utama |
| `--color-surface-container-lowest` | `#ffffff` | Kartu |
| `--color-surface-container-low` | `#eef2fc` | Section bergantian |
| `--color-surface-container` | `#e8eefb` | Panel, metric box |
| `--color-surface-container-high` | `#e1e8f8` | Hover, header pill |
| `--color-surface-container-highest` | `#dae3f5` | Avatar netral, tag |
| `--color-on-surface` | `#0b1633` | Teks utama |
| `--color-on-surface-variant` | `#47506b` | Teks sekunder |
| `--color-outline` | `#6f7893` | Border kuat |
| `--color-outline-variant` | `#c3cbe0` | Border halus |
| `--color-error` | `#ba1a1a` | Status gagal |
| `--color-brand-hover` | `#0747c6` | Hover tombol brand admin |
| `--color-brand-soft` | `#e4ecff` | Latar lembut aksen brand admin |

Rules:
- Dark mode: belum didefinisikan di export. Landing page dirender light-only; jangan mengarang
  palet dark tanpa desain baru.
- Kontras: teks utama selalu `on-surface` di atas surface terang; teks di atas `primary` wajib
  `on-primary` atau `primary-fixed`. Jangan taruh `on-surface-variant` di atas primary.

## Typography

Font dimuat dari Google Fonts di layout landing (Bricolage Grotesque + Plus Jakarta Sans).

| Token | Value | Usage |
| --- | --- | --- |
| `--font-display-lg`, `--font-headline-*` | Bricolage Grotesque | Judul hero dan section |
| `--font-title-*`, `--font-body-*`, `--font-label-*` | Plus Jakarta Sans | Semua teks UI |
| `--font-tabular-timer` | Plus Jakarta Sans, tabular | Timer CAT |

Type scale: `display-lg` 40/48 700 · `headline-lg` 32/40 700 · `headline-lg-mobile` 26/34 700 ·
`headline-md` 24/32 600 · `headline-sm` 20/28 600 · `title-md` 18/26 600 · `title-sm` 16/24 600 ·
`body-lg` 17/28 · `body-md` 15/24 · `body-sm` 13/20 · `label-md` 14/20 600 · `label-sm` 12/16 600.

Gunakan utility `font-headline-lg text-headline-lg` berpasangan; jangan menulis `text-[32px]`.

## Layout & Spacing

- Page max width: `max-w-7xl` (80rem).
- Padding halaman: `px-margin` → `md:px-margin-md` → `lg:px-margin-lg`.
- Spacing scale: `space-xs` 4px, `space-sm` 8px, `space-md` 16px, `space-lg` 24px,
  `space-xl` 32px; `gutter` 16px, `gutter-md` 24px, `gutter-lg` 32px; `margin` 16px,
  `margin-md` 24px, `margin-lg` 40px.
- Section rhythm: `py-space-xl` dengan latar bergantian `surface` dan `surface-container-low`.
- Grid: 12 kolom untuk hero dan blok dua kolom; kartu memakai 1/2/3 kolom responsif.

## Radius, Border & Shadow

| Element | Value |
| --- | --- |
| Cards | `rounded-xl` (12px) |
| Panels / mockup | `rounded-2xl` (16px) |
| Hero mockup | `rounded-3xl` (24px) |
| Buttons | `rounded-lg` (8px), CTA hero `rounded-xl` |
| Inputs | `rounded-lg` |
| Pills / badges | `rounded-full` |
| Shadows | `shadow-sm` untuk kartu, `shadow-md` tombol utama, `shadow-xl` panel unggulan |

## Components

### Buttons

- Primary: `bg-primary-container` → hover `bg-primary`, teks `text-on-primary`, `rounded-lg`.
- CTA hero: `bg-primary-container`, `rounded-xl`, `font-bold`, ikon panah bergeser saat hover.
- Secondary: border `primary/30` dengan teks `primary`.
- Muted: `bg-surface-container`, hover `bg-surface-container-high`.
- Ukuran: tinggi ±40px (`py-space-xs` + label-md) untuk header, ±48px (`py-3.5`) untuk hero.

### Forms

- Belum ada form di landing page. Saat menambah, pakai komponen Flux dan token warna di atas;
  label `label-md`, helper `body-sm text-on-surface-variant`, error `text-error`.

### Navigation

- Header fixed, tinggi 80px, `bg-surface/80 backdrop-blur-md`, border bawah `primary/10`.
- Nav desktop tampil mulai `xl`; item aktif: `bg-surface-container-high text-primary font-bold`.
- Aksi kanan: "Masuk" (teks) dan "Coba Tryout Gratis" (primary container).

### Tables & Cards

- Kartu: `bg-surface-container-lowest`, `rounded-xl`, `shadow-sm`, padding `space-lg`.
- Kartu unggulan (Silver): `ring-2 ring-primary`, `shadow-xl`, badge menempel di atas tepi.
- Metric box: `bg-surface-container`, `rounded-lg`, padding `space-sm`, angka `headline-sm`.
- Leaderboard: baris `rounded-lg`; peringkat 1 memakai `bg-surface-container` + badge
  `bg-secondary`.

### State & Feedback

- Opsi jawaban terpilih: `bg-primary-fixed/40`, `ring-1 ring-primary`, ikon `check_circle`.
- FAQ: satu item terbuka; ikon `expand_more` diputar 180°.
- Video modal: overlay `bg-on-surface/80 backdrop-blur-md`, panel `rounded-2xl`, kontrol
  progress `bg-secondary-container`.

## Motion

- Duration: 150–300ms untuk hover dan transisi warna; 200ms untuk transform.
- Easing: default Tailwind (`ease-out`).
- Hover: `group-hover:scale-105` untuk logo/thumbnail, panah CTA bergeser 4px.
- Reduced motion: hormati `prefers-reduced-motion`; animasi hanya dekoratif (`animate-ping`,
  `animate-pulse`) dan tidak boleh menyembunyikan informasi.

## Screens

| Screen | File | Route |
| --- | --- | --- |
| Landing page | `design/screens/landing_page.html` | `/` (`landing-page` Volt component) |
| Masuk / Login | `design/screens/login.html` | `/login` (`auth.login` Volt component) |
| Register | `design/screens/register.html` | `/register` (`auth.register` Volt component) |

## Do / Don't

- Do: pakai token (`bg-surface`, `text-on-surface-variant`, `px-margin`) dan komponen Flux.
- Do: pertahankan hierarki hero → bukti (statistik, trailer) → materi → harga → sosial proof → FAQ → CTA.
- Don't: menulis hex baru, `text-[#0F4C45]`, atau font-family langsung di Blade.
- Don't: menambah warna keempat di luar palet primary/secondary/tertiary tanpa update file ini.
