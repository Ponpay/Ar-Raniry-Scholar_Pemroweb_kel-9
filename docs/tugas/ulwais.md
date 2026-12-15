# Tugas Hari-1 — Ulwais: Tugas ala Classroom + unggah file + izin

**Referensi:** PRD F8, F9, F14, alur #5-#6, #8; Modul 5 (pivot).
**Baca dulu:** `docs/PRD.md` bagian yang kamu ambil + `app/Models/` (relasi sudah jadi, JANGAN ubah skema tanpa koordinasi).

## File yang kamu buat
- `app/Http/Controllers/Dosen/TugasController.php` — CRUD tugas (judul, deskripsi, lampiran, tenggat, per unit)
- `app/Http/Controllers/Praktikan/PengumpulanController.php` — unggah + daftar milikku + unduh balikan penilai
- `app/Http/Controllers/Dosen/PengumpulanReviewController.php` — lihat "x/y sudah kumpul" + daftar belum + nilai + komentar
- `resources/views/tugas/{index,create,edit,show}.blade.php` + `pengumpulan/{form,review}.blade.php`

## Skema yang kamu pakai
- `tugas`: unit_id, module_id (nullable), judul, deskripsi, lampiran_path, jenis(tugas/laprak), tenggat
- `pengumpulan`: tugas_id + praktikan_id **unique berdua**, path, nama_asli, ukuran,
  dikumpulkan_pada, status (dikumpulkan/terlambat/dinilai), skor, komentar, dinilai_pada
- **Nama file dibuat sistem**: `{nim}_{slug-judul}_{acak}.pdf` — nama asli disimpan kolom `nama_asli`
- Kumpul ulang = hapus file lama (`Storage::disk('public')->delete($lama->path)`) lalu updateOrCreate

## Pola kerja (contoh referensi)
Validasi file: `'file' => 'required|file|mimes:pdf|max:5120'`. Status terlambat:
```php
$status = now()->gt($tugas->tenggat) ? 'terlambat' : 'dikumpulkan';
```
Badge "6/8 sudah kumpul": `Tugas::withCount('pengumpulans')` dibagi praktikans count.
Yang belum kumpul: `$tugas->belumMengumpulkan()` (sudah ada di model).

## Checklist selesai (harus bisa didemokan)
- [ ] Buat tugas + lampiran + tenggat muncul untuk praktikan unit itu
- [ ] Unggah PDF -> muncul + bisa diunduh penilai; unggah .exe ditolak pesan Indonesia
- [ ] Kumpul ulang mengganti file (file lama hilang dari storage)
- [ ] Setelah tenggat lewat -> status otomatis "terlambat" (badge kuning)
- [ ] Penilai bisa isi skor+komentar -> praktikan lihat balikannya

## Git (WAJIB commit atas namamu sendiri)
```bash
git config user.name  "Ulwais"
git config user.email "email-github-mu"
git checkout main && git pull origin main
git checkout -b fitur/tugas-ala-classroom-+-unggah-file-+-izin
# ... kerja + commit kecil per langkah:
git add -A && git commit -m "feat: tugas ala classroom + unggah file + izin - <langkah>"
git push -u origin fitur/tugas-ala-classroom-+-unggah-file-+-izin
# lalu buka Pull Request di github.com -> Naufal yang merge
```

**Aturan:** jangan sentuh file orang lain; jangan commit `.env`; view taruh di `resources/views/` sesuai foldernya.
