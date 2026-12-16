# PANDUAN HANDOFF — Lanjut ke Antigravity (Antigravity IDE)

> Dokumen ini untuk **agent/IDE berikutnya** yang melanjutkan proyek UAS Praktikum Pemrograman Web
> "Ar-Raniry Scholar". Baca seluruh dokumen sebelum menyentuh kode.

---

## 1. Identitas Proyek

| Item | Nilai |
|---|---|
| Nama produk (WAJIB dipakai) | **Ar-Raniry Scholar** (tampil: `Scholar.`) |
| Nama LAMA — JANGAN dipakai lagi | SIBEKU, SIPRAK, Silaprak (sudah di-rebrand total) |
| Jenis | Website informasi beasiswa UIN Ar-Raniry (Laravel) |
| Tujuan | UAS Praktikum Pemrograman Web — demo **17 Des 2026** |
| Kelompok | Naufal, Riyan, Imam, Ulwais, Muttaqin |
| Lokasi proyek | `C:\laragon\www\siprak` (nama folder tetap `siprak`, tidak perlu diubah) |
| Repo GitHub | `https://github.com/Ponpay/Ar-Raniry-Scholar_Pemroweb_kel-9.git` |
| Branch | `main` (push ke `origin/main`) |
| Identitas git | nama `Ponpay`, email `muhamadnoval983@gmail.com` |

### Stack
Laravel (MVC) · Blade + Tailwind CSS v4 (Vite) · SQLite (`database/database.sqlite`) · PHP 8.x di Laragon.

### Menjalankan
```bash
cd /c/laragon/www/siprak
npm run build                 # WAJIB setelah ubah CSS/kelas Tailwind baru
php artisan serve --host=127.0.0.1 --port=8002   # port 8002 (8000/8001 dipakai)
php artisan test              # harus 35/35 hijau
```
> Di terminal git-bash: jalankan artisan dengan `< /dev/null` agar tidak macet, mis. `php artisan test < /dev/null`.

---

## 2. Matriks Hak Akses (sudah diimplementasikan + diuji)

| Rute / Fitur | Tamu | Mahasiswa | Admin |
|---|---|---|---|
| `/` landing publik | ✅ | ✅ | ✅ |
| `/login`, `/register` | ✅ | — (middleware `guest`) | — |
| `/beranda` (rekomendasi + filter + skor) | ❌ 302 | ✅ | ❌ 403 |
| `/beasiswa/{id}` (detail + panel kecocokan) | ❌ 302 | ✅ | ❌ 404 (rute khusus mhs) |
| `/profil` (prodi, semester, IPK, IPS) | ❌ 302 | ✅ | ❌ 403 |
| `/admin/dashboard` (statistik) | ❌ 302 | ❌ 403 | ✅ |
| `/beasiswa` CRUD (index/create/store/edit/update/destroy) | ❌ 302 | ❌ 403 | ✅ |
| `POST /beasiswa/{id}/toggle` (draf ⇄ terbit) | ❌ 302 | ❌ 403 | ✅ |
| `/admin/beasiswa/{id}` (pratinjau termasuk draf) | ❌ 302 | ❌ 403 | ✅ |
| `/mahasiswa` (daftar mahasiswa + profilnya) | ❌ 302 | ❌ 403 | ✅ |

**Mekanisme:** `routes/web.php` mengelompokkan rute per `middleware(['auth','role:admin'])` / `role:mahasiswa`.
Middleware: `app/Http/Middleware/EnsureRole.php` (abort 403 bila role tak cocok). Role: `admin` | `mahasiswa`
(`app/Models/User.php` konstanta `ADMIN` / `MAHASISWA`). Admin **tidak** bisa membuka halaman mahasiswa & sebaliknya.

**Draf hanya untuk admin.** Mahasiswa hanya melihat beasiswa `status = terbit`. Sesudah admin menekan
"Terbitkan" (toggle), beasiswa langsung muncul di beranda mahasiswa.

---

## 3. Domain Data (untuk ERD UAS)

- `users` — id, name, email, password, role (`admin`|`mahasiswa`), remember_token, timestamps
- `profiles` — 1:1 ke `users` (user_id unik), nim, prodi, semester, ipk, ips
- `beasiswas` — nama, penyelenggara, deskripsi, jenis (`internal`|`eksternal`), semester_min, semester_max,
  ipk_min, prodi (CSV; **NULL = semua prodi**), kuota, tenggat, sumber_url, status (`draft`|`terbit`)

**Skor kecocokan** (`Beasiswa::cocokDengan()`): prodi 40 + semester 30 + IPK 30 = 100.
Label: ≥80 "Sangat Direkomendasikan" · ≥60 "Direkomendasikan" · <60 "Pertimbangkan".
Tanpa profil → skor `null` + banner "Lengkapi profil akademikmu".

---

## 4. Status Pekerjaan Saat Ini

**Sudah beres & terverifikasi:**
- Rebranding total ke Ar-Raniry Scholar (nama SIBEKU/SIPRAK/Silaprak **tidak ada lagi** di kode).
- Landing publik ala luarkampus.id (hero + panel pratinjau kartu + shortcut grid + daftar beasiswa terbuka).
- Role & akses (tabel di atas) + **35 tes PHPUnit hijau, 121 asersi**.
- CRUD beasiswa admin lengkap (buat → edit → toggle draf/terbit → hapus) + daftar mahasiswa.
- Beranda mahasiswa: greeting, shortcut, banner lengkapi profil, filter (cari/prodi/semester/jenis), skor, label.
- Detail beasiswa + panel kecocokan per syarat (prodi/semester/IPK).
- Profil mahasiswa (ubah prodi, semester, IPK, IPS) → skor langsung berubah.
- Registrasi (khusus domain `@student.ar-raniry.ac.id`) → login otomatis → diarahkan lengkapi profil.
- Design system: `resources/css/app.css` (token Tailwind v4 via `@theme`), komponen blade:
  `badge, card, input, stat, table, empty, bar, confirm, icon` (ikon SVG inline, **tanpa emoji**).

**Perubahan yang BELUM di-commit** (status `git status`):
```
 M app/Models/Beasiswa.php                      (tambah HasFactory)
 M database/migrations/0001_01_01_000000_create_users_table.php  (default role 'mahasiswa')
 M resources/css/app.css                        (font Onest + Bricolage Grotesque, skip-link, token display)
 M resources/views/admin/dashboard.blade.php     (ikon SVG, bukan glyph)
 M resources/views/components/badge.blade.php    (ikon SVG; PERBAIKI bug array → string)
 M resources/views/components/stat.blade.php
 M resources/views/layouts/app.blade.php         (title, brand, skip link)
 M resources/views/layouts/auth.blade.php        (copy beasiswa + widget kecocokan)
 M resources/views/mahasiswa/beranda.blade.php   (ikon SVG)
 M resources/views/welcome.blade.php             (hero: navy solid + dot-grid, panel pratinjau, favicon, main#konten)
 M tests/Feature/AksesRoleTest.php              (matriks akses lengkap)
?? database/factories/BeasiswaFactory.php
?? resources/views/components/icon.blade.php
?? _uji-akses.sh                                (skrip smoke curl — boleh dihapus / tidak di-commit)
```

**Bug yang sudah diperbaiki (jangan dibalik):**
1. `components/badge.blade.php` — `$kelas` pernah berupa array → `htmlspecialchars(): array given` → **500 di dashboard admin**. Perbaikan: `$kelas = is_array($kelas) ? $kelas[0] : $kelas;`
2. Migrasi users: default role `praktikan` → `mahasiswa` (konsistensi domain baru). Kalau DB dev masih punya role lama: `php artisan migrate:fresh --seed < /dev/null`.

---

## 5. Aturan Main (dari dosen/user — WAJIB dipatuhi)

1. **Brand tetap "Ar-Raniry Scholar"**. Kalau ketemu kata SIBEKU/SIPRAK di view/menu/seed → bersihkan.
2. **Jangan pakai emoji sebagai ikon** — pakai `<x-icon name="..." />` (SVG inline, `resources/views/components/icon.blade.php`).
3. **Hindari "AI slop"**: jangan hero gradient ungu‑biru + blob + glassmorphism berlebihan, jangan teks generik.
   Hero sekarang: navy solid `#14123A` + `.dot-grid` + satu glow radial. Teks putih, aksen fuchsia hanya untuk frasa kunci.
4. **Font**: body `Onest`, heading/angka besar `Bricolage Grotesque` (keduanya Google Fonts).
   Jangan balik ke Inter/Roboto/Space Grotesk — dideteksi "overused font" (slop).
5. **Halaman login** harus tetap utuh: greeting, logo, form, validasi, dan link daftar.
6. **Ketentuan UAS tetap jalan**: MVC Laravel, auth, CRUD, ≥3 tabel berelasi, UI rapi, dokumentasi (PRD, ERD, PPT, README).
7. Jangan matikan dev server port 8002. Jangan commit `.env`, `vendor/`, `node_modules/`.

---

## 6. Todos Berikutnya (urutan prioritas)

1. **Commit & push** perubahan di atas:
   ```bash
   cd /c/laragon/www/siprak
   git add -A
   git commit -m "feat: fix badge 500, ikon SVG, font Onest+Bricolage, hero panel, matriks akses 35 tes"
   git push origin main
   ```
   Repo tujuan: `Ponpay/Ar-Raniry-Scholar_Pemroweb_kel-9` branch `main` (remote `origin` sudah benar).
2. Smoke test manual di browser: daftar → login → beranda → isi profil → lihat skor → detail beasiswa;
   admin: login → dashboard → tambah beasiswa (draf) → terbitkan → hapus → daftar mahasiswa.
3. Update `docs/PRD.md`, `docs/ERD.md`, `README.md` bila matriks akses/fitur berubah;
   deck presentasi ada di `docs/Presentasi-ArRaniryScholar.pptx` (butuh update kalau ada fitur baru).
4. Opsi polish (kalau waktu): halaman "Semua beasiswa" untuk mahasiswa sebagai halaman katalog terpisah
   (sekarang katalog + filter menyatu di `/beranda`), dan halaman detail admin yang lebih informatif.

---

## 7. Gotcha Teknis (bikin hemat waktu)

- **Tailwind v4**: kelas baru di blade **tidak** aktif sampai `npm run build`. Kalau kelas "tidak ADA" saat preview → build dulu.
- **Tampilan admin 500** → cek `storage/logs/laravel.log` (pakai `grep -o "ERROR.*" ... | tail`).
- **Curl smoke test** sering kena **419** (CSRF) kalau token diambil dari halaman yang berbeda/jar kedaluwarsa;
  ambil token dari halaman form yang sama, pakai cookie jar yang sama, dan jalankan tiap request berurutan.
  PHPUnit suite (`php artisan test`) jauh lebih andal untuk verifikasi akses.
- **Session flash** dari admin bisa bocor ke halaman mahasiswa di test yang sama → gunakan `$this->withSession(['status' => null])`.
- **`php artisan` di git-bash** → pakai `< /dev/null` kalau macet.
- **`Beasiswa::factory()`** butuh `database/factories/BeasiswaFactory.php` (sudah dibuat, pastikan model punya `HasFactory`).
- **Vision/screenshot**: `vision_analyze` sempat mati berkali-kali (upstream error); kalau Claims overlap dari vision, **verifikasi pakai
  `getBoundingClientRect()`** — beberapa "overlap" ternyata false positive.
- **Jangan pakai `emoji` di UI**; `x-icon` punya: target, grid, user, clock, award, doc, link, check, close, dot, arrow, spark.

## 8. Kredensial Demo (semua password: `password`)

| Peran | Email |
|---|---|
| Admin | `admin@ar-raniry.ac.id` |
| Mahasiswa | `240705201@student.ar-raniry.ac.id` … `240705216@student.ar-raniry.ac.id` (+ `naufal@student.ar-raniry.ac.id`) |
