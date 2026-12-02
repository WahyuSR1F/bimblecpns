# Design System (Google Stitch)

Folder ini adalah **sumber acuan desain** aplikasi. Semua pekerjaan UI harus mengikuti isi
`design/DESIGN.md`, bukan menebak warna, font, radius, atau spacing baru.

## Cara export dari Google Stitch

1. Buka project di [stitch.withgoogle.com](https://stitch.withgoogle.com).
2. Klik menu (tiga garis) di kiri atas dashboard, lalu pilih **Download** untuk mengunduh
   seluruh project.
3. Extract hasil download. Isinya biasanya:
   - `DESIGN.md` — aturan design system (warna, tipografi, spacing, komponen).
   - Satu file `.html` per screen (Tailwind utility + CDN).
   - Satu file screenshot `.png` per screen.
4. Salin hasilnya ke folder ini:
   - `DESIGN.md` → timpa `design/DESIGN.md`
   - semua `.html` dan `.png` → `design/screens/`
5. Hapus penanda `<!-- STITCH_TEMPLATE -->` di `design/DESIGN.md` setelah diganti dengan
   export asli. Selama penanda itu masih ada, file dianggap belum berisi desain final.
6. Samakan nilai token di `resources/css/design-tokens.css` dengan `DESIGN.md`.

Jika hanya butuh satu screen, buka screen tersebut lalu gunakan tampilan code untuk copy atau
download HTML-nya.

## Struktur

```text
design/
├── DESIGN.md          # design system dari Stitch (source of truth)
├── README.md          # alur kerja ini
└── screens/           # HTML + screenshot per screen
```

Implementasi token ada di `resources/css/design-tokens.css` dan di-import oleh
`resources/css/app.css`. File itu adalah lapisan token yang dipakai Tailwind/Flux.

## Aturan implementasi

- Jangan menulis hex, `px` radius, atau font-family langsung di Blade jika sudah ada token yang
  setara. Gunakan token dari `resources/css/design-tokens.css` atau utility Tailwind yang
  memetakan ke token tersebut.
- Utamakan komponen Flux yang sudah ada (`<flux:button>`, `<flux:input>`, dan seterusnya) dan
  sesuaikan lewat token, bukan dengan menimpa style per halaman.
- Setiap screen baru harus mengacu ke `design/screens/` untuk layout dan hierarki visual.
- Jika sebuah nilai tidak ada di `DESIGN.md`, jangan mengarang token baru. Tambahkan dulu ke
  `DESIGN.md` dan `design-tokens.css`, baru pakai.
- Setelah mengubah desain, jalankan `npm run build` agar perubahan CSS masuk ke Vite manifest.
