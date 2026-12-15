# Tugas Hari-1 — Riyan: CRUD Unit + Praktikan

**Referensi:** PRD F4, alur #2; Modul 3 (CRUD & Validasi).
**Baca dulu:** `docs/PRD.md` bagian yang kamu ambil + `app/Models/` (relasi sudah jadi, JANGAN ubah skema tanpa koordinasi).

## File yang kamu buat
- `app/Http/Controllers/Dosen/UnitController.php` — resource: index, create, store, edit, update, destroy
- `app/Http/Controllers/Dosen/PraktikanController.php` — idem
- `app/Http/Requests/StoreUnitRequest.php`, `UpdateUnitRequest.php` (validasi: nama required, hari in:Senin..Minggu, jam_mulai < jam_selesai)
- `resources/views/dosen/units/{index,create,edit}.blade.php`
- `resources/views/dosen/praktikans/{index,create,edit}.blade.php`

## Skema yang kamu pakai
- `units`: praktikum_id, nama, hari, jam_mulai(time), jam_selesai(time), ruang
- `praktikans`: user_id (unique), unit_id (nullable = belum tergabung), nim (unique)
- Relasi: `Unit::praktikans()`, `Praktikan::user()`, `Praktikan::unit()` — sudah ada di `app/Models/`

## Pola kerja (contoh referensi)
Lihat satu contoh penuh: `app/Http/Controllers/Dosen/ModuleController.php` (kalau belum ada,
tunggu Naufal push branch `contoh/crud` — tanya di grup). Form pakai `<x-input>`,
tabel pakai `<x-table>`, error tampil inline Bahasa Indonesia:
`@error('jam_selesai') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror`

## Checklist selesai (harus bisa didemokan)
- [ ] Buat unit baru muncul di list
- [ ] Jam selesai < jam mulai -> ditolak dengan pesan Indonesia
- [ ] Daftar praktikan per unit tampil + bisa tambah/edit/hapus
- [ ] Hapus unit konfirmasi (`<x-confirm>`) + praktikan ikut terhapus (cascade)

## Git (WAJIB commit atas namamu sendiri)
```bash
git config user.name  "Riyan"
git config user.email "email-github-mu"
git checkout main && git pull origin main
git checkout -b fitur/crud-unit-+-praktikan
# ... kerja + commit kecil per langkah:
git add -A && git commit -m "feat: crud unit + praktikan - <langkah>"
git push -u origin fitur/crud-unit-+-praktikan
# lalu buka Pull Request di github.com -> Naufal yang merge
```

**Aturan:** jangan sentuh file orang lain; jangan commit `.env`; view taruh di `resources/views/` sesuai foldernya.
