# PRD — Ar-Raniry Scholar (Informasi Beasiswa UIN Ar-Raniry)

**Versi:** 2.0 · **Tanggal:** 16 Des 2026 · **Status:** Dibangun
**Proyek:** UAS Praktikum Pemrograman Web — 1 kelompok (5 orang: Naufal, Riyan, Imam, Ulwais, Muttaqin)
**Tenggat waktu:** 17 Des 2026 · **Demo:** langsung di kelas
**Riwayat:** v1.0 = SIPRAK (sistem praktikum); v2.0 = pivot ke informasi beasiswa.

---

## 1. Ringkasan

Ar-Raniry Scholar adalah aplikasi web Laravel untuk menginformasikan **beasiswa** yang bisa
diikuti mahasiswa UIN Ar-Raniry: admin menerbitkan beasiswa (beserta semester,
prodi relevan, IPK minimal, kuota, tenggat), mahasiswa mencari & memfilter, lalu
sistem **menghitung skor kecocokan** berbasis data akademik (prodi, semester, IPK)
dan memberi **rekomendasi** berperingkat dengan alasan per syarat.

**Masalah yang dipecahkan:** info beasiswa tersebar di banyak kanal (WA, papan
pengumuman, IG), mahasiswa sulit tahu beasiswa mana yang relevan untuk prodi/
semester/IPK-nya, dan sering melewatkan tenggat.

---

## 2. Pengguna

| | **Admin** | **Mahasiswa** |
|---|---|---|
| Kebutuhan | Menerbitkan & mengelola info beasiswa | Menemukan beasiswa yang cocok dengannya |
| Menu | Dashboard · Kelola Beasiswa · Mahasiswa | Beranda · Profil |
| Akun | seeder | daftar mandiri — wajib email `@student.ar-raniry.ac.id` |

---

## 3. Ruang Lingkup

**Dibangun:** login/logout 2 role + middleware `role:` · CRUD beasiswa (draf/terbit,
toggle terbit) · profil akademik mahasiswa (prodi/semester/IPK/IPS) · daftar
beasiswa terbit dengan **filter** (prodi, semester, jenis, pencarian) · **skoring
kecocokan** + label rekomendasi + alasan · dashboard admin (statistik) · daftar
mahasiswa.

**Di luar lingkup:** pendaftaran/pendaftaran beasiswa online (hanya informasi),
upload dokumen, notifikasi email.

---

## 4. Formula Skoring (transparan)

Skor 0–100 = **Prodi (40) + Semester (30) + IPK (30)**; syarat kosong (NULL)
berarti "terbuka" dan poinnya penuh.

| Komponen | Poin | Penuh bila |
|---|---|---|
| Prodi | 40 | beasiswa tanpa batasan prodi, atau prodi mahasiswa ada di daftar prodi relevan |
| Semester | 30 | beasiswa tanpa rentang, atau semester mahasiswa dalam rentang min–maks |
| IPK | 30 | beasiswa tanpa syarat IPK, atau IPK ≥ IPK minimal |

Label rekomendasi: **≥ 80 "Sangat Direkomendasikan"** · **≥ 60 "Direkomendasikan"** ·
**< 60 "Pertimbangkan"**. Setiap komponen menampilkan alasan (✓/✕) agar mahasiswa
paham kenapa skornya begitu. IPS ditampilkan di profil sebagai info pembanding.

---

## 5. Alur Utama

1. Login → admin ke `/admin/dashboard`, mahasiswa ke `/beranda`.
2. Admin menambah beasiswa → isi syarat (semester, prodi, IPK, kuota, tenggat) →
   simpan sebagai draf → terbitkan saat siap.
3. Mahasiswa mendaftar (email student) → lengkapi profil akademik → beranda
   menampilkan beasiswa terbit diurutkan dari skor kecocokan tertinggi.
4. Mahasiswa memfilter (prodi/semester/jenis/cari) → membuka detail → melihat
   panel "Kecocokanmu": skor, label, dan alasan per syarat → membuka link sumber.

---

## 6. Persyaratan Fungsional

| # | Persyaratan |
|---|---|
| F1 | Login email+password; logout; redirect per role |
| F2 | Akses ditolak lintas role (middleware `EnsureRole`) |
| F3 | CRUD beasiswa dengan validasi (nama, penyelenggara, deskripsi, jenis, tenggat, status wajib; semester_min ≤ semester_max) |
| F4 | Draf tidak terlihat mahasiswa (404 di detail, tidak tampil di beranda) |
| F5 | Filter: prodi, semester, jenis, pencarian nama/penyelenggara |
| F6 | Skor kecocokan sesuai §4, ditampilkan beserta alasan |
| F7 | Profil akademik wajib untuk skor; NIM unik; prodi dari daftar tetap |
| F8 | Registrasi hanya email `@student.ar-raniry.ac.id`, selalu role mahasiswa |

## 7. Ketentuan UAS (7/7)

1. Laravel ✓ 2. Tema bebas ✓ 3. UI rapi/modern/responsif ✓ 4. MVC ✓
5. Login & logout ✓ 6. CRUD ✓ 7. Database ≥ 3 tabel berelasi (users 1—1 profiles, beasiswas berdiri sendiri sebagai entitas admin; total 3 tabel + relasi FK) ✓
