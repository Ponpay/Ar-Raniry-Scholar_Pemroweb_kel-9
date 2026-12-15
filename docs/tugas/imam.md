# Tugas Hari-1 — Imam: Kehadiran (absensi) + Nilai

**Referensi:** PRD F6, F7, F11, alur #3-#4; Modul 4 (relasi) & 5 (pivot). FITUR PALING SERING DIPAKAI - prioritas UX.
**Baca dulu:** `docs/PRD.md` bagian yang kamu ambil + `app/Models/` (relasi sudah jadi, JANGAN ubah skema tanpa koordinasi).

## File yang kamu buat
- `app/Http/Controllers/Aslab/AbsensiController.php` — GET form (unit+modul -> grid praktikan), POST simpan
- `app/Http/Controllers/Aslab/NilaiController.php` — GET form, POST simpan
- `resources/views/aslab/absensi.blade.php`, `nilai.blade.php`
- `resources/views/components/badge.blade.php` (warna+ikon+teks: hadir hijau, izin kuning, alpa merah)

## Skema yang kamu pakai
- `attendances`: praktikan_id + module_id (**unique berdua**), status (hadir/izin/alpa)
- `grades`: praktikan_id + module_id + jenis(kuis/laprak) **unique 3 kolom**, skor 0-100
- Relasi: `Praktikan::attendances()`, `Module::attendances()`

## Pola kerja (contoh referensi)
Simpan pakai `updateOrCreate` (karena unique constraint) - inilah jawaban saat ditanya
"kenapa satu orang cuma satu status per pertemuan". Auto-save: form submit via fetch(),
tanpa reload. Dashboard dosen (F11) pakai agregasi: `withCount`, `avg` - BUKAN kolom tersimpan:
```php
Unit::withCount(['praktikans'])->with(['attendances' => ...])->get();
$persen = $unit->attendances()->where('status','hadir')->count() * 100 / max(1, $total);
```

## Checklist selesai (harus bisa didemokan)
- [ ] 8 praktikan bisa dicatat <10 detik, tanpa reload
- [ ] Klik dua kali status yang sama tidak bikin error/duplikat
- [ ] Nilai 0-100 divalidasi (99.5 oke, 150 ditolak, pesan Indonesia)
- [ ] Cek: praktikan A tidak bisa lihat nilai praktikan B (query where user_id)

## Git (WAJIB commit atas namamu sendiri)
```bash
git config user.name  "Imam"
git config user.email "email-github-mu"
git checkout main && git pull origin main
git checkout -b fitur/kehadiran-(absensi)-+-nilai
# ... kerja + commit kecil per langkah:
git add -A && git commit -m "feat: kehadiran (absensi) + nilai - <langkah>"
git push -u origin fitur/kehadiran-(absensi)-+-nilai
# lalu buka Pull Request di github.com -> Naufal yang merge
```

**Aturan:** jangan sentuh file orang lain; jangan commit `.env`; view taruh di `resources/views/` sesuai foldernya.
