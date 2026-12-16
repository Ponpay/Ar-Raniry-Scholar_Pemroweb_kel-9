# Ar-Raniry Scholar — ERD & Struktur Database

**Aplikasi:** Ar-Raniry Scholar (Informasi Beasiswa UIN Ar-Raniry) — UAS Praktikum Pemrograman Web
**DBMS:** SQLite (dev) / MySQL (Laragon) · **ORM:** Eloquent (Laravel)

## Diagram Relasi (Mermaid)

```mermaid
erDiagram
    USERS ||--o| PROFILES : "1 mahasiswa : 1 profil akademik"
```

users (id, name, email unique, password, **role** admin|mahasiswa)
profiles (id, **user_id unique FK→users**, nama_lengkap, nim unique, prodi, semester, ipk, ips)
beasiswas (id, nama, penyelenggara, deskripsi, jenis internal|eksternal, semester_min, semester_max, ipk_min, prodi CSV nullable, kuota, tenggat, sumber_url, status draft|terbit)

## Tabel

| Tabel | Kolom kunci | Relasi |
|---|---|---|
| **users** | id, name, email (unique), password, role (admin/mahasiswa) | 1:1 → profiles |
| **profiles** | id, user_id (unique FK → users), nama_lengkap, nim (unique), prodi, semester, ipk, ips | basis perhitungan skor kecocokan |
| **beasiswas** | id, nama, penyelenggara, deskripsi, jenis, semester_min/max, ipk_min, prodi (CSV, NULL = semua prodi), kuota, tenggat, sumber_url, status | entitas yang dikelola admin; dibandingkan dengan profiles oleh logika skor |

## Aturan Bisnis

1. `users.role` menentukan akses (middleware `role:admin` / `role:mahasiswa`); registrasi mandiri selalu menghasilkan `mahasiswa`.
2. `profiles.user_id` UNIQUE — satu profil per akun; `nim` UNIQUE antar akun.
3. `beasiswas.prodi` NULL = terbuka semua prodi; `semester_min/max` NULL = semua semester; `ipk_min` NULL = tanpa syarat IPK.
4. `beasiswas.status` = draft/terbit — hanya `terbit` yang tampil ke mahasiswa.
5. Semua FK `cascadeOnDelete` — hapus user ikut menghapus profilnya.
