# AI Agent Guidelines & Token Optimization (Codebase Memory)

Sistem ini menggunakan **Codebase Memory Bank** di direktori `memory-bank/` untuk menghemat penggunaan token dan menjaga kesinambungan konteks antar sesi.

## Aturan Konsumsi Token & Memori
1. **Baca Memori Dulu Sebelum Scan Kode**:
   - Di awal sesi atau saat memahami status proyek, **JANGAN** memindai/membaca seluruh file codebase sekaligus.
   - Cukup baca `memory-bank/activeContext.md` dan `memory-bank/progress.md` untuk memahami fokus saat ini.
   - Baca `memory-bank/systemPatterns.md` dan `memory-bank/techContext.md` hanya jika membutuhkan detail arsitektur atau dependensi spesifik.
2. **Targeted Reading**:
   - Hanya buka file kode yang berhubungan langsung dengan tugas yang sedang dikerjakan.
3. **Pembaruan Memori Berkala**:
   - Setiap kali menyelesaikan tugas besar, implementasi fitur, atau refactoring penting, perbarui `memory-bank/activeContext.md` dan `memory-bank/progress.md` agar sesi berikutnya tetap sinkron tanpa perlu analisis ulang dari nol.

## Aturan Khusus Kode Skansaba.dev
- Ikuti standar Laravel 12 + Livewire 4.
- Gunakan Tailwind CSS 4 untuk komponen tampilan (ikuti standar skill `anti-ai-slop`: desain bersih, border halus daripada shadow tebal, densitas data pas, tanpa gradient/emoji alay).
- Patuhi aturan role middleware (`admin`, `guru`, `siswa`) dan audit log.

### Gaya UI — DILARANG (ai-slop)
- **Jangan** pakai glow / neon, border tebal/terang (mis. `border-2 border-[warna-neon]`), hard/offset shadow tebal (`shadow-[4px_4px_0_0_...]`), atau panel semi-transparan (`bg-white/5`, `border-white/15`, `bg-white/80`, dsb) **kecuali** operator secara eksplisit meminta desain referensi yang memang memakai gaya itu (mis. kartu profil siswa yang mengikuti referensi `.card` neobrutalis).
- **Jangan** bikin ulang gaya tombol/kartu sendiri. Selalu tiru komponen yang sudah ada di repo.
- Kartu Profil Siswa (`partials/profil-grid.blade.php`) sengaja memakai referensi neobrutalis `.card`: `border 2px` + `hard shadow 4px` + sudut 5px, dengan warna adaptif tema. Ini pengecualian yang diminta operator — jangan "dirapikan" jadi kartu situs biasa.

### Gaya UI — WAJIB (pakai yang sudah ada)
- Kartu mengikuti pola `resources/views/livewire/partials/karya-grid.blade.php`: `rounded-2xl border border-slate-200/90 bg-white ... hover:border-sky-500/60 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/50`. Tanpa shadow tebal.
- Interaksi/hover memakai utilitas animasi yang sudah ada: `.btn-morph` (+ `.btn-morph__icon` / `--back`, varian `.btn-morph--primary`), `.morph-sweep` / `.morph-chip` (chip filter), `.icon-pop`, `.btn-lift`, `.link-underline`. Lihat `resources/css/app.css`.
- Contoh tombol CTA: `<a class="btn-morph type-button inline-flex">Lihat Semua <svg class="btn-morph__icon h-4 w-4">...</svg></a>`.
- Kalau ragu soal arah desain, **tanya dulu** sebelum implementasi.

## Koordinasi Multi-Sesi (WAJIB saat bekerja paralel di worktree)

Repo ini bisa dikerjakan beberapa panel OpenCode sekaligus, masing-masing di
worktree git sendiri (lihat `D:\project\Skansaba-panel-a` dan
`D:\project\Skansaba-panel-b`). Agar tidak saling tabrakan dan saling tahu
progres:

1. **Baca papan dulu.** Sebelum mulai tugas, baca
   `D:\project\opencode-coordination\board.md` (sengaja di luar repo supaya
   satu untuk semua worktree).
2. **Klaim tugas.** Cari baris dengan path worktree kamu, isi kolom Tugas,
   Klaim (file/dir yang akan disentuh), dan ubah status jadi `AKTIF`.
3. **Hormati klaim.** Jangan menyentuh file/dir yang diklaim panel lain. Bila
   butuh file itu, tulis `BUTUH: <path> — <alasan>` di papan dan tunggu, atau
   pilih area lain.
4. **Selesai = update papan.** Setelah commit, isi kolom Hasil (hash + ringkasan)
   dan ubah status jadi `SELESAI`, lalu tambahkan satu baris di bagian Log.
5. **Database dibagi bersama.** Migration/schema harus dikoordinasikan lewat
   papan sebelum dijalankan — jangan ada dua panel menjalankan migration
   bersamaan. `npm run build` dan `php artisan view:clear` aman dijalankan
   per-worktree karena outputnya terisolasi.
6. **Commit per worktree.** Stage hanya file milikmu (jangan `git add -A`), dan
   jangan pernah commit file yang diklaim panel lain.

## Aturan Commit (WAJIB)
- Setiap kali selesai **memperbaiki bug** atau **menambah/mengubah fitur**, langsung buat commit untuk perubahan itu — tanpa menunggu diminta lagi.
- Stage **hanya** file yang relevan dengan tugas yang sedang dikerjakan (`git add <file>`, jangan `git add -A`).
- **JANGAN** commit `.gitignore` dan `vite.config.js` (perubahan lokal yang tidak terkait).
- **JANGAN** commit file "anomali" lain: file yang berubah tetapi tidak berhubungan dengan tugas/tidak sengaja tersentuh. Biarkan tetap `Modified` di working tree.
- Format pesan commit mengikuti gaya repo: `type(scope): ringkasan` (mis. `feat(beranda): ...`, `fix(prestasi): ...`), boleh dengan body poin-poin.
