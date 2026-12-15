# Tugas Hari-1 — Muttaqin: UI/UX: komponen + semua halaman + README + ERD + PPT

**Referensi:** PRD §9 (desain), §8 (aksesibilitas tunarungu); PRD F3.
**Baca dulu:** `docs/PRD.md` bagian yang kamu ambil + `app/Models/` (relasi sudah jadi, JANGAN ubah skema tanpa koordinasi).

## File yang kamu buat
- `resources/views/components/`: `badge`, `card`, `stat`, `empty`, `confirm`, `input`, `table` (semua halaman PAKAI ini - wajib sebelum orang lain lanjut)
- `resources/views/layouts/app.blade.php` + `layouts/auth.blade.php` (skeleton sudah ada; poles + responsif)
- Perbaiki tampilan semua halaman yang dibuat Riyan/Imam/Ulwais (jangan ubah logika mereka)
- `README.md` (setup: composer install, cp .env.example, key:generate, migrate --seed, storage:link, akun demo)
- ERD final (dbdiagram.io -> export PNG -> `docs/erd.png`) + kerangka PPT 14 slide (PRD plan bagian D)

## Skema yang kamu pakai
Token warna (PRD §9): primer Indigo-600 #4F46E5; latar Slate-50; teks Slate-900;
badge: hadir/disetujui = emerald-100/700, izin/menunggu = amber-100/700,
alpa/ditolak = red-100/700, terlambat = yellow-100/800, draf = slate-100/600.
Font: Inter/system. Skala 12/14/16/20/28/40. Line-height 1.5.

## Pola kerja (contoh referensi)
Aturan UX yang diukur (PRD §4): setiap status = warna+ikon+teks (jangan warna saja -
tunarungu & buta warna); label form selalu terlihat (bukan placeholder saja); semua
list kosong punya `<x-empty>` + tombol aksi; aksi hapus pakai `<x-confirm>` dengan
pesan konsekuensi; tabel jadi kartu di bawah 768px; semua halaman <=2 klik dari beranda.

## Checklist selesai (harus bisa didemokan)
- [ ] 7 komponen ada + dipakai minimal 3 halaman
- [ ] 9 screenshot (3 peran x 390/768/1440) tidak ada layout rusak
- [ ] Kontras teks >= 4.5:1 (cek manual dengan eyedropper)
- [ ] README bisa diikuti orang awam sampai aplikasi jalan
- [ ] ERD PNG + 14 slide PPT draf ada

## Git (WAJIB commit atas namamu sendiri)
```bash
git config user.name  "Muttaqin"
git config user.email "email-github-mu"
git checkout main && git pull origin main
git checkout -b fitur/ui/ux:-komponen-+-semua-halaman-+-readme-+-erd-+-ppt
# ... kerja + commit kecil per langkah:
git add -A && git commit -m "feat: ui/ux: komponen + semua halaman + readme + erd + ppt - <langkah>"
git push -u origin fitur/ui/ux:-komponen-+-semua-halaman-+-readme-+-erd-+-ppt
# lalu buka Pull Request di github.com -> Naufal yang merge
```

**Aturan:** jangan sentuh file orang lain; jangan commit `.env`; view taruh di `resources/views/` sesuai foldernya.
