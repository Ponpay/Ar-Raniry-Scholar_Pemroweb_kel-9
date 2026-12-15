# SIPRAK — Rencana Implementasi Lengkap (Project UAS Praktikum Laravel)

> **Status:** Tahap 0 SELESAI (skeleton + 9 migrasi + 10 model + 4 seeder + migrate --seed sukses di SQLite).
> Dokumen ini adalah acuan kerja sampai demo. Tidak ada kode yang ditulis di luar rencana ini tanpa update rencana.

**Goal:** Aplikasi web Laravel "SIPRAK" yang menutup 3 masalah nyata aslab — laporan ke dosen via WA, materi harus diminta manual, info tersebar di N grup WA — dengan 3 role (dosen, aslab, praktikan).

**Tech Stack:** Laravel 13.46 · PHP 8.3.30 · Tailwind (bawaan Laravel) · MySQL 8 (Laragon) untuk demo · SQLite untuk dev harian · SQLite→MySQL migrasi di akhir pekan 2.

**Lokasi proyek:** `C:\laragon\www\siprak` (vhost otomatis: `http://siprak.test`)

---

## 0. Keputusan yang SUDAH DIKUNCI (jangan dibuka lagi tanpa alasan baru)

| # | Keputusan | Alasan |
|---|---|---|
| D1 | Tema: SIPRAK (portal praktikum 3 role) | masalah nyata pembuatnya; relevansi maksimal |
| D2 | **Tanpa register.** Akun dibuat admin/seeder | ketentuan hanya minta Login+Logout; lebih realistis & kurangi 1 alur |
| D3 | **Laprak di-upload ke aplikasi**, bukan Google Drive | dosen tetap harus nanya "sudah berapa" kalau di Drive; upload in-app = poin materi + rekap otomatis |
| D4 | Nama file laprak dibentuk sistem (`{nim}_Modul{n}_Laprak_{acak}.pdf`), nama asli disimpan di kolom | anti "laporan-final-FIX-revisi2(2).pdf" |
| D5 | Kumpul ulang **mengganti** file lama (unique praktikan_id+modul_id, file lama dihapus dari storage) | aturan "terbaru menang", storage tak menumpuk |
| D6 | Status `terlambat` = perbandingan `now()` vs `modul.tenggat` **saat file masuk**, lalu disimpan | tidak dihitung ulang terus; kalau tenggat digeser, status lama tidak berubah |
| D7 | Deteksi bentrok di **level aplikasi** (bukan constraint DB) — diakui jujur saat ditanya | overlap interval tak bisa jadi constraint MySQL biasa |
| D8 | Dev pakai SQLite, demo pakai MySQL | dev tak tergantung Laragon nyala; migrasi DB dicek sebelum demo |
| D9 | Nama file/atribut mengikuti yang sudah dibuat (Inggris generik: `assignments`, `attendances`, dst.; istilah domain Indonesia: praktikum/praktikan/unit/modul) | sudah terlanjur jalan & konsisten; mengganti = kerja tanpa nilai |
| D10 | Semua teks UI **Bahasa Indonesia** + kamus istilah (unit, modul, materi, pertemuan, izin) | UX: pengguna merasa aplikasi "mengerti" pekerjaannya |

---

## 1. Pengguna & Peran (final)

| | Dosen (1) | Aslab (5) | Praktikan (~16) |
|---|---|---|---|
| Akun dibuat oleh | seeder | seeder | dosen/aslab via CRUD |
| Menu (maks 5 item) | Dashboard · Unit & Penugasan · Modul & Materi · Persetujuan · Rekap | Unit Saya · Input Kehadiran · Input Nilai · Materi · Pengajuan | Beranda · Materi · Nilai Saya · Kumpul Laprak · Ajukan Izin |
| Hak tulis | CRUD penuh + putuskan izin | koreksi absensi/nilai **unit sendiri** | upload laprak + ajukan izin |
| Hak baca | semua unit | unit yang diampu | **miliknya sendiri saja** |

**Dua aturan keamanan yang tidak bisa dilanggar** (dijaga di query, bukan di tampilan):
1. Praktikan TIDAK BOLEH melihat nilai/kehadiran praktikan lain → setiap query praktikan wajib `where('user_id', auth()->id())`.
2. Aslab hanya bisa menyentuh unit yang namanya ada di `penugasan` → middleware `EnsureUnitAccess`.

---

## 2. Skema Database Final (10 tabel)

| Tabel | Kolom | Constraint kunci |
|---|---|---|
| `users` | name, email uniq, password, **role** (dosen/aslab/praktikan) | index(role) |
| `praktikums` | kode uniq (PEMROWEB), nama, semester | — |
| `units` | praktikum_id FK, nama, hari, jam_mulai, jam_selesai, ruang | index(praktikum_id, hari) |
| `modules` | praktikum_id FK, nomor, judul, deskripsi?, materi_path?, materi_nama_asli?, status (draf/terbit), tenggat? | **unique(praktikum_id, nomor)** |
| `praktikans` | user_id FK **unique**, unit_id FK, nim **uniq** | — |
| `assignments` | unit_id FK, user_id FK, peran (utama/pendamping) | **unique(unit_id,user_id)** + index(user_id) ← untuk cek bentrok |
| `attendances` | praktikan_id FK, modul_id FK, status (hadir/izin/alpa), catatan? | **unique(praktikan_id,modul_id)** + index(modul_id) |
| `grades` | praktikan_id FK, modul_id FK, jenis (kuis/laprak), skor decimal(5,2) | **unique(praktikan_id,modul_id,jenis)** |
| `submissions` | praktikan_id FK, modul_id FK, path, nama_asli, ukuran, dikumpulkan_pada, status (dikumpulkan/terlambat/dinilai) | **unique(praktikan_id,modul_id)** + index(modul_id) |
| `leave_requests` | user_id FK, unit_id FK, modul_id? FK, jenis (izin/tukar), alasan, pengganti_id? FK, status (menunggu/disetujui/ditolak), catatan?, diputus_pada? | index(status, unit_id) |

Semua FK `cascadeOnDelete` (hapus unit → praktikan/penugasan/absensi ikut hilang) — bahan cerita integritas data. Semua FK `index()` bawaan FK + index tambahan untuk query filter.

**Relasi Eloquent yang wajib ada** (sudah ditulis di `app/Models/*`): `Unit::bentrokDengan(int $userId)` (deteksi bentrok), `User::unitsDiampu()`, `Praktikan::attendances/grades/submissions`, dst.

---

## 3. Rute & Controller (peta kerja)

**Middleware baru:** `EnsureRole:dosen,aslab` (comma-list) dan `EnsureUnitAccess` (aslab hanya unit yang diampu).

| Route | Ctrl@method | Role | Fungsi |
|---|---|---|---|
| GET / | redirect by role | semua | ke dashboard masing-masing |
| GET/POST /login, POST /logout | AuthController | tamu/auth | autentikasi |
| GET /dashboard | Dosen\DashboardController | dosen | **kartu per unit: kehadiran%, rata-rata kuis, laporan x/y, progres** |
| resource /praktikums, /units, /modules, /praktikans | Dosen\*Controller | dosen | CRUD |
| GET/POST /units/{unit}/penugasan | Dosen\AssignmentController | dosen | tugaskan aslab + **deteksi bentrok** |
| GET /persetujuan, POST /persetujuan/{id}/{setujui|tolak} | Dosen\ApprovalController | dosen | alur izin |
| GET /laporan | Dosen\LaporanController | dosen | rekap siap cetak (print CSS) |
| GET /unit-saya | Aslab\UnitSayaController | aslab | kartu per unit |
| GET/POST /absensi | Aslab\AbsensiController | aslab | **grid klik: 8 orang ≤10 detik, simpan otomatis** |
| GET/POST /nilai | Aslab\NilaiController | aslab | skor kuis/laprak |
| GET /materi | Aslab\MateriController | aslab | daftar + unduh |
| GET/POST /pengajuan | Aslab&Praktikan\PengajuanController | aslab+praktikan | ajukan izin/tukar |
| GET /beranda, /nilai-saya | Praktikan\*Controller | praktikan | miliknya sendiri |
| GET/POST /kumpul/{module} | Praktikan\KumpulController | praktikan | **unggah laprak** + daftar milikku |

Total ±14 controller, dikelompokkan `app/Http/Controllers/{Dosen,Aslab,Praktikan}/`.

---

## 4. Spesifikasi UX (prioritas tertinggi pengguna)

**Design system:** Tailwind; warna: indigo-600 primer, slate netral; badge semantik konsisten di seluruh aplikasi:
`hadir`/`disetujui`/`terbit` = hijau · `izin`/`menunggu` = amber · `alpa` = merah · `terlambat` = kuning · `ditolak`/`draf` = abu.

**Komponen yang dibuat sekali lalu dipakai semua halaman** (`resources/views/components/`):
`<x-badge>`, `<x-card>`, `<x-stat>`, `<x-empty>` (keadaan kosong + aksi), `<x-confirm>` (konfirmasi hapus), `<x-input>` (label + error inline), `<x-table>` (jadi kartu di layar sempit).

**Aturan UX yang diukur (bukan selera):**
1. **Absensi 8 praktikan ≤ 10 detik, tanpa reload** — klik ganti status + simpan otomatis (fetch); tombol "Tandai semua hadir" dulu lalu koreksi.
2. **Semua halaman ≤ 2 klik dari beranda masing-masing role.**
3. Setiap daftar kosong punya `<x-empty>` dengan ajakan bertindak ("Belum ada praktikan — Tambah").
4. Semua aksi merusak pakai `<x-confirm>` dan menyebut konsekuensi ("Unit + 8 praktikan + seluruh absensinya akan terhapus").
5. Semua validasi tampil **inline dalam Bahasa Indonesia** ("Berkas harus PDF, maksimal 5 MB"), bukan `The file field is required`.
6. Responsif 3 titik: 390 / 768 / 1440 px — tabel menjadi kartu di bawah 768px.
7. Setiap unggahan ada umpan balik progres + status akhir (🟢 tepat waktu / 🟡 terlambat).
8. Aksesibilitas dasar: kontras AA, label terhubung ke input, fokus terlihat (audit pakai skill `better-accessibility` + `better-interface` di pekan 3).

**Kamus istilah** (dipakai konsisten di UI + PPT): Unit, Modul, Materi, Pertemuan, Izin, Tukar, Terlambat, Kehadiran, Peran (utama/pendamping).

---

## 5. Garis waktu (ASLI - 4 pekan; TIDAK TERPAKAI, lihat 5b)

Arsip: dipakai sebagai daftar periksa cakupan, bukan jadwal.

## 5b. JADWAL TERSAINGGASI — sprint 3 hari (15-17 Des)

| Hari | Kerja | Gerbang lolos (harus terbukti) |
|---|---|---|
| **Hari 1 (15 Des)** | npm install + komponen UI inti + auth (login/logout) + middleware role + layout 3 peran + CRUD inti (unit/modul/praktikan) | login 3 role masuk halaman benar; CRUD unit+modul+praktikan jalan; repo ter-push |
| **Hari 2 (16 Des)** | kehadiran (simpan otomatis) + nilai + unggah laprak + deteksi bentrok + dashboard dosen + 4 tes | alur demo 3 menit jalan tanpa error; badge "6/8 mengumpulkan" muncul |
| **Hari 3 pagi (17 Des)** | poles UI + 9 tangkapan layar (3 peran x 3 lebar) + ERD final + PPT + gladi bersih + video cadangan 3 menit | migrasi baru dari nol di mesin lain sukses ikuti README; semua anggota bisa bercerita |
| **Hari 3 (17 Des)** | DEMO | — |

Aturan sprint: tidak ada fitur baru yang dibahas setelah hari-2 siang; bug > poles > fitur baru.

## 6. Pembagian tugas + ketergantungan

| Orang | Modul | Tergantung pada | Definisi selesai |
|---|---|---|---|
| **Naufal** | auth, middleware role, layout, dashboard dosen, GitHub, koordinasi | — | login 3 role masuk ke halaman benar; repo rapi |
| **Muttaqin** | komponen UI + halaman responsif + seeder lanjutan + ERD gambar + PPT | skema (selesai) | komponen terpakai ≥3 halaman; ERD final ada |
| **Riyan** | CRUD praktikum/unit/praktikan | komponen UI | CRUD jalan + validasi inline |
| **Imam** | kehadiran + nilai (+ agregasi) | komponen UI + Riyan (praktikan) | simpan otomatis jalan; kehadiran% benar |
| **Ulwais** | modul+materi (unggah) + penugasan+bentrok + pengajuan + unduh laprak | komponen UI + Riyan | bentrok terdeteksi; unggah tervalidasi |

Aturan kolaborasi: semua orang `git config user.name` sendiri sebelum commit pertama; komit **per fitur** (bukan satu komit raksasa); branch `fitur/<nama>` → merge ke `main` setelah Naufal review. Riwayat komit = bukti kontribusi per orang (penting jika output diminta per orang).

---

## 7. Uji & verifikasi (Pest, minimal 8 tes)

`php artisan test` — target hijau sebelum pekan 3 berakhir:

1. `test_login_per_role_menuju_halaman_benar` — 3 role → 3 halaman
2. `test_praktikan_tidak_bisa_melihat_nilai_praktikan_lain` (keamanan #1)
3. `test_praktikan_tidak_bisa_mengakses_rute_dosen` (middleware)
4. `test_aslab_hanya_bisa_mengakses_unit_yang_diampu` (middleware #2)
5. `test_absensi_unik_per_praktikan_dan_modul` (pelanggaran unique → 422/validasi)
6. `test_penugasan_aslab_bentrok_ditolak` (Unit::bentrokDengan)
7. `test_upload_laprak_validasi_pdf_5mb_dan_ganti_file_lama`
8. `test_status_terlambat_diset_saat_melewati_tenggat`

Plus pemeriksaan manual terjadwal: `php artisan route:list` semua rute terdaftar; semua GET status 200 (skrip `curl` per peran); `migrate:fresh --seed` dari nol di mesin lain.

---

## 8. Risiko (pemilik + mitigasi)

| Risiko | Pemilik | Mitigasi |
|---|---|---|
| Output "per orang" (5 repo + 5 PPT) belum dipastikan | Naufal → tanya aslab **sebelum pekan 1** | jika per orang: fork repo + tiap orang komit di bagiannya; arsitektur tidak berubah |
| Tenggat belum diketahui | Naufal | garis waktu relatif; dipatok begitu diketahui |
| Laragon/MySQL mati saat demo | semua | gladi demo H-1 + video cadangan 3 menit + akun demo di README |
| Lupa `storage:link` di mesin baru | Naufal | masuk README langkah 5 + seeder menulis file dummy |
| N+1 query membuat dashboard lambat | Imam | `with()` di semua daftar; cek dengan `DB::enableQueryLog` sekali di pekan 2 |
| Konflik merge antar anggota | Naufal | pembagian per folder controller berbeda; komit kecil harian |
| Praktikan melihat data orang lain (bencana nilai) | Imam/Naufal | tes #2 wajib hijau sebelum fitur lain |

---

## 9. Urutan pemangkasan jika waktu mepet (aplikasi tetap sah)

1. `leave_requests` (alur izin) → 2. `praktikums` (gabung jadi teks di unit) → 3. cetak CSS.
**Jangan pernah dipotong:** users, units, modules, praktikans, assignments, attendances, grades, submissions (inti + M:N).

---

## 10. Masih terbuka (penghalang mulai pekan 1)

1. Output **per orang atau per kelompok?** (tanya aslab)
2. **Tenggat & tanggal demo?**
3. Persetujuan nama "SIPRAK" + akun dosen memakai nama asli (Masrura Mailany) di seeder — atau nama fiktif?
