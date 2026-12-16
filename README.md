# Ar-Raniry Scholar — Informasi Beasiswa UIN Ar-Raniry

Aplikasi web Laravel yang menghubungkan **admin** dan **mahasiswa**: admin
menerbitkan info beasiswa (semester, prodi relevan, IPK minimal, kuota, tenggat),
mahasiswa mencari & memfilter, dan sistem **menghitung skor kecocokan** berbasis
data akademik lalu memberi rekomendasi berperingkat beserta alasannya.

Dibuat untuk **UAS Praktikum Pemrograman Web** — Kelompok: Naufal, Riyan, Imam,
Ulwais, Muttaqin.

## Fitur

- **Autentikasi 2 role** (admin / mahasiswa) + middleware `role:`; registrasi mandiri khusus email `@student.ar-raniry.ac.id`
- **CRUD beasiswa** oleh admin: nama, penyelenggara, deskripsi, jenis (internal/eksternal), semester min–maks, IPK minimal, prodi relevan, kuota, tenggat, tautan sumber — dengan draf/terbit & toggle
- **Filter** daftar beasiswa: prodi, semester, jenis, pencarian nama/penyelenggara
- **Skoring kecocokan** (0–100) = prodi (40) + semester (30) + IPK (30), label **Sangat Direkomendasikan / Direkomendasikan / Pertimbangkan** + alasan per syarat
- **Profil akademik** mahasiswa (NIM unik, prodi dari daftar, semester, IPK/IPS)
- **Dashboard admin**: statistik + beasiswa terdekat
- **UI modern** Tailwind CSS v4, responsif

## Teknologi

Laravel (MVC) · Tailwind CSS v4 + Vite · SQLite (dev) / MySQL (Laragon) · Blade components · PHPUnit (28 feature tests)

## Menjalankan

Prasyarat: PHP 8.2+, Composer, Node 20+.

```bash
git clone https://github.com/Ponpay/Ar-Raniry-Scholar_Pemroweb_kel-9.git
cd siprak
composer install
cp .env.example .env          # sesuaikan DB_ bila pakai MySQL
php artisan key:generate
php artisan migrate --seed    # struktur + data demo + akun
npm install && npm run build
php artisan serve             # http://127.0.0.1:8000
```

## Akun demo (password semua: `password`)

| Role | Email |
|------|-------|
| Admin | `admin@ar-raniry.ac.id` |
| Mahasiswa | `240705201@student.ar-raniry.ac.id` s.d. `240705208@student.ar-raniry.ac.id` |

## Struktur

- `app/Models` — User (role), Profile (1:1), Beasiswa (logika `cocokDengan()` + `labelRekomendasi()`)
- `app/Http/Controllers` — `Admin/` (Dashboard, Beasiswa CRUD), `Mahasiswa/` (Beranda+filter, Detail, Profil), `AuthController`, `RegisterController`
- `app/Http/Middleware/EnsureRole.php` — penjaga akses per role
- `database/migrations` — users, profiles, beasiswas (FK + UNIQUE)
- `docs/PRD.md` — kebutuhan produk (termasuk formula skoring §4) · `docs/ERD.md` — relasi database
- `tests/Feature` — 28 tes: auth, akses role, CRUD, filter, scoring, profil
