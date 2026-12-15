# PRD — SIPRAK (Sistem Informasi Praktikum)

**Versi:** 1.0 · **Tanggal:** 15 Des 2026 · **Status:** Disetujui untuk dibangun
**Proyek:** UAS Praktikum Pemrograman Web — 1 kelompok (5 orang: Naufal, Riyan, Imam, Ulwais, Muttaqin)
**Tenggat waktu:** 17 Des 2026 · **Demo:** langsung di kelas

---

## 1. Ringkasan

SIPRAK adalah aplikasi web Laravel yang menghubungkan **dosen pengampu**, **asisten laboratorium**, dan **mahasiswa** dalam satu tempat untuk kegiatan praktikum: jadwal unit, materi, kehadiran, nilai, pengumpulan laporan praktikum, dan persetujuan izin.

**Masalah yang dipecahkan** (pengalaman nyata pembuatnya saat menjadi asisten laboratorium):
1. Dosen bertanya melalui WA: *perkembangan, kehadiran, rekap nilai, nilai kuis* — berulang, per kelas.
2. Materi kuliah harus diminta secara manual ke dosen melalui WA.
3. Satu asisten laboratorium yang mengampu 3 unit = 3 grup WA yang harus dijawab satu per satu.

**Pernyataan posisi:** *SIPRAK melengkapi Google Classroom, bukan menggantikannya.* Classroom = materi & tugas untuk mahasiswa. SIPRAK = operasional asisten lab + pelaporan ke dosen — tiga hal yang tidak ada di Classroom dan saat ini berlangsung melalui WA.

**Kalimat satu kalimat saat demo:** *"Dosen melihat rekap tanpa bertanya, asisten lab memasukkan data tanpa grup WA, mahasiswa melihat nilainya tanpa bertanya."*

---

## 2. Tujuan & Ukuran Keberhasilan

| Tujuan | Metrik |
|---|---|
| Menghilangkan pertanyaan berulang dosen via WA | Semua pertanyaan umum terjawab di dashboard (kehadiran %, rata-rata kuis, laporan x/y, progres) |
| Input kehadiran tidak melelahkan | 8 mahasiswa tercatat ≤ 10 detik, tanpa memuat ulang halaman |
| Mahasiswa mandiri | Melihat nilai + kehadiran + materi tanpa bertanya siapa pun |
| Memenuhi 7 ketentuan UAS | Matriks kepatuhan 7/7 (lihat PRD §7) |

---

## 3. Pengguna

| | **Dosen** (1) | **Asisten Lab** (5) | **Mahasiswa/Praktikan** (~16) |
|---|---|---|---|
| Kebutuhan utama | Melihat ringkasan semua unit tanpa bertanya | Mencatat kehadiran/nilai dengan cepat; mengelola unit yang diampu | Melihat nilai/kehadiran sendiri; mengunduh materi; mengunggah laporan praktikum |
| Menu (maks. 5) | Dashboard · Unit & Penugasan · Modul & Materi · Persetujuan · Laporan | Unit Saya · Input Kehadiran · Input Nilai · Materi · Pengajuan | Beranda · Materi · Nilai Saya · Kumpulkan Laprak · Ajukan Izin |
| Akun dibuat oleh | seeder | seeder | **daftar mandiri** — wajib email `@student.ar-raniry.ac.id` (D2 revisi); NIM otomatis dari awalan email; dosen/aslab **tidak bisa** daftar mandiri (hanya seeder) |

**Pengguna dengan disabilitas — tunarungu (wajib, lihat §8):** seluruh UI harus berfungsi tanpa suara, berbasis teks, dan bahasanya sederhana.

---

## 4. Ruang Lingkup

**Dalam lingkup (dibangun):** login/logout + 3 role & middleware · CRUD praktikum/unit/modul/praktikan · penugasan asisten lab + deteksi konflik jadwal · kehadiran per (praktikan, modul) · nilai per (praktikan, modul, jenis) · unggah materi (draf/terbit) · unggah laporan praktikum (PDF, tenggat waktu, status terlambat) · pengajuan & persetujuan izin · dashboard dosen dengan agregasi · tampilan cetak CSS.

**Di luar lingkup (tidak dibangun — D11–D13):** halaman CRUD UI `praktikum` (hanya data seeder) · alur UI `leave_requests` (tabel ada, UI dipangkas) · CSS cetak · notifikasi email/WA · impor Excel · **pendaftaran mandiri non-mahasiswa** (dosen/aslab hanya lewat seeder) · streaming video.

**Aturan sprint:** setelah hari ke-2 siang, tidak ada fitur baru; bug > poles > fitur baru.

---

## 5. Alur Utama (7 alur + 1)

1. **Login → arahkan berdasarkan peran:** dosen→`/dashboard`, aslab→`/unit-saya`, praktikan→`/beranda`. Middleware `role:` menjaga setiap grup rute.
2. **Dosen menyiapkan struktur:** buat unit (hari/jam/ruang) → tetapkan asisten lab (sistem **menolak jika bentrok**: unit lain di hari yang sama dengan rentang waktu yang tumpang tindih: `mulai₁ < selesai₂ && selesai₁ > mulai₂`) → buat modul + unggah materi + tetapkan tenggat waktu → masukkan daftar praktikan.
3. **Aslab mencatat kehadiran:** pilih unit + modul → grid mahasiswa, klik status (hadir/izin/alpa) → **auto-save**, tanpa tombol simpan → notifikasi hijau "Tersimpan · 8 orang". Dijaga `unique(praktikan_id, modul_id)`.
4. **Aslab memasukkan nilai:** pilih unit + modul + jenis (kuis/laprak) → skor 0–100 → simpan.
5. **Praktikan mengumpulkan laporan praktikum:** pilih modul yang sudah diterbitkan → unggah PDF maks. 5 MB → **sistem yang menamai file** (`{nim}_Modul{n}_Laprak_{acak}.pdf`) → status otomatis `tepat waktu`/`terlambat` (dibandingkan `modul.tenggat` saat unggah) → kumpul ulang **mengganti** file lama (file lama dihapus dari penyimpanan).
6. **Alur izin:** aslab/praktikan mengajukan (jenis izin/tukar + alasan + pengganti?) → status `menunggu` → dosen menyetujui/menolak + catatan → jika disetujui: status kehadiran menjadi `izin` / penugasan menjadi `diganti`. Penolakan tetap tercatat.
7. **Rekap dosen (pembunuh "tanya via WA"):** dasbor per unit — persentase kehadiran · rata-rata kuis · "laporan 6/8" (klik → daftar siapa yang belum) · progres modul. Semua angka = **hasil agregasi kueri** (`withCount`, `avg`), bukan kolom yang diketik manual.
8. **Materi:** unggah (draf/terbit) → yang terbit terlihat & bisa diunduh aslab + praktikan. Tidak ada lagi "kak, minta materi modul 3".

---

## 6. Persyaratan Fungsional (dapat diuji)

| # | Persyaratan |
|---|---|
| F1 | Login dengan email+password; logout mengakhiri sesi; redirect per role |
| F2 | Akses ditolak lintas role (middleware `EnsureRole`) — diuji tes #2, #3 |
| F3 | Aslab hanya mengakses unit yang diampu (middleware `EnsureUnitAccess`) — tes #4 |
| F4 | CRUD praktikum(seeder saja)/unit/modul/praktikan dengan validasi inline |
| F5 | Penugasan aslab: tolak bentrok jadwal (`Unit::bentrokDengan()`) |
| F6 | Kehadiran: satu status per (praktikan, modul), auto-save |
| F7 | Nilai: per (praktikan, modul, jenis), skor 0–100 |
| F8 | Unggah file (laprak & tugas): hanya PDF maks. 5 MB, hanya praktikan unit tersebut, **nama file dibuat oleh sistem**, kumpul ulang = **mengganti** file lama (yang lama dihapus), status otomatis terlambat dibandingkan `tugas.tenggat` |
| F9 | Materi: unggah + status draf/terbit; unduh hanya yang terbit |
| F10 | Pengajuan izin: status menunggu→disetujui/ditolak + catatan; keputusan tercatat `diputus_pada` |
| F11 | Dashboard dosen: %kehadiran, rata-rata kuis, jumlah laporan, progres modul — semua agregasi kueri |
| F12 | Daftar kosong di setiap list + ajakan bertindak |
| F14 | **Tugas seperti Classroom**: dosen/aslab membuat tugas per unit (judul, deskripsi, lampiran, tenggat); laprak = tugas otomatis per modul; praktikan melihat daftar tugas + lencana status (belum/kumpul/terlambat/dinilai); penilai melihat "x/y sudah kumpul" + daftar yang belum + langsung memberi nilai + komentar (dikembalikan) |
| F13 | Registrasi mandiri (praktikan saja): email wajib diakhiri `@student.ar-raniry.ac.id`; NIM otomatis dari bagian sebelum `@` (tanpa validasi format); password min 8 + konfirmasi; otomatis membuat baris `praktikans` (unit_id null = "belum tergabung"); role dikode-keras `praktikan` |

---

## 7. Kepatuhan Ketentuan UAS

| Ketentuan | Terpenuhi oleh |
|---|---|
| 1. Laravel | Laravel 13.46, PHP 8.3.30 |
| 2. Tema bebas | masalah nyata pembuat (aslab) |
| 3. UI rapi, responsif | sistem desain §9 + uji 390/768/1440 |
| 4. MVC | Controller / Model(Eloquent) / Blade, + Form Request |
| 5. Login & Logout | F1–F2 + 3 role (melebihi) |
| 6. CRUD | F4 + F6–F10 |
| 7. ≥3 tabel berelasi | **11 tabel, 4 pivot M:N** (penugasan, kehadiran, nilai) + 4 relasi 1:N |

---

## 8. Aksesibilitas — Pengguna Tunarungu (wajib)

Prinsip: **seluruh informasi harus sampai tanpa suara, dalam bahasa yang sederhana.**

| Aturan | Implementasi konkret |
|---|---|
| A1. Tidak ada informasi audio-only | Tidak ada alert/suara; semua notifikasi = visual + teks (toast + badge + ikon) |
| A2. Jangan andalkan warna saja | Setiap status = **warna + ikon + teks** ("✔ Hadir", "✕ Alpa") — sekaligus aman untuk buta warna |
| A3. Bahasa sederhana | Kalimat pendek & langsung, tanpa idiom; label pakai kosakata kampus (unit/modul/materi); pesan error menyebut **cara memperbaiki** ("Gunakan file PDF, maksimal 5 MB") |
| A4. Label selalu terlihat | Tidak ada label yang hanya placeholder; setiap input punya label permanen |
| A5. Struktur visual jelas | Judul halaman jelas, langkah bernomor, urutan baca konsisten kiri→atas→bawah |
| A6. Video wajib subtitle | Video demo cadangan (output #4) **wajib subtitle Bahasa Indonesia** — ini juga jadi nilai plus saat presentasi |
| A7. Tenggat terlihat, bukan diingatkan | Tenggat tampil sebagai badge tanggal permanen di dashboard (visual), bukan notifikasi |
| A8. Kontras WCAG AA |
| A9. Keadaan "belum tergabung unit" | Mahasiswa yang baru mendaftar melihat pesan jelas + alamat asisten lab (bukan halaman kosong) — dosen/asisten lab yang menempatkannya di unit via CRUD | Semua teks ≥4.5:1, komponen ≥3:1 (dicek audit minggu ke-3) |

Catatan jujur: A1–A5, A7, A8 adalah praktik UX yang bagus untuk semua orang (curb-cut effect); hanya A6 yang spesifik tambahan. Biayanya mendekati nol karena memang tidak ada fitur audio sejak awal — **ini layak disebut di slide PPT sebagai keputusan desain, bukan fitur tambahan.**

---

## 9. Desain Visual

### Gaya: **Flat Design** (dasar) + **Minimalism** (dashboard) — bukan tiga lainnya

| Gaya | Keputusan | Alasan |
|---|---|---|
| **Flat** | ✅ dipilih | alat kerja harian: kontras jelas, murah dirender, tabel padat tetap terbaca, tidak ada utang dekorasi |
| **Minimalism** | ✅ dipinjam untuk dashboard dosen | banyak ruang kosong + hierarki tipografi = angka penting terlihat dulu |
| Glassmorphism | ❌ | blur di atas tabel padat = kontras runtuh + biaya komposit; butuh foto di belakangnya |
| Neumorphism | ❌ keras | kontras permukaan ~1.2:1 → gagal WCAG (tabrakan dengan §8) |
| Neobrutalism | ❌ | terlalu berisik untuk alat harian; sulit dipadukan dengan tabel padat |

### Warna (Flat: 2 warna merek + netral + semantik)

| Peran | Token | Nilai |
|---|---|---|
| Primer (aksi, tautan, aktif) | `--primary` | Indigo 600 `#4F46E5` (konsisten dengan library-app) |
| Latar | `--bg` / `--card` | Slate 50 `#F8FAFC` / putih |
| Teks | `--ink` / `--muted` | Slate 900 `#0F172A` / Slate 500 `#64748B` |
| Hadir / Disetujui | `--ok` | Emerald 100 bg + Emerald 700 teks |
| Izin / Menunggu | `--warn` | Amber 100 + Amber 700 |
| Alpa / Ditolak | `--danger` | Red 100 + Red 700 |
| Terlambat | `--late` | Yellow 100 + Yellow 800 |
| Draf / Netral | `--muted-bg` | Slate 100 + Slate 600 |

**Tipografi:** 1 keluarga font (Inter/system), skala 12/14/16/20/28/40, tinggi baris 1.5.
**Komponen inti** (dibuat sekali, dipakai di 15 halaman): `<x-badge> <x-card> <x-stat> <x-empty> <x-confirm> <x-input> <x-table>` — tabel berubah menjadi kartu yang ditumpuk di bawah 768px.

---

## 10. Model Data (ringkas — detail di migrasi)

`users` (role: dosen/aslab/praktikan) · `praktikums` · `units` (hari/jam_mulai/jam_selesai/ruang) · `modules` (materi_path, status, tenggat) · `praktikans` (user_id uniq, unit_id, nim uniq) · `assignments` (unit↔aslab M:N, peran) · `attendances` (praktikan↔modul M:N, status) · `grades` (praktikan↔modul M:N, jenis+skor) · `submissions` (praktikan↔modul M:N, path+status) · `leave_requests` (status alur).

**10 tabel, 4 pivot M:N** — persyaratan "minimal 3 tabel berelasi" terpenuhi 3× lipat.

---

## 11. Rencana 3 Hari (tenggat 17 Des)

| Hari | Kerja | Gerbang lolos |
|---|---|---|
| **H1 (15)** | komponen UI inti + auth/middleware + layout 3 peran + CRUD inti | login 3 role masuk halaman benar; CRUD jalan; push pertama |
| **H2 (16)** | kehadiran + nilai + unggah laprak + deteksi bentrok + dashboard + 4 tes wajib | alur demo 3 menit jalan tanpa error; badge "6/8" muncul |
| **H3 pagi (17)** | poles UI + 9 tangkapan layar (3 peran × 3 lebar) + ERD final + PPT + gladi + **video cadangan bersubtitle** | `migrate:fresh --seed` sukses dari nol di mesin lain; semua anggota bisa bercerita |
| **H3 (17)** | **DEMO** | — |

---

## 12. Risiko

| Risiko | Pemilik | Mitigasi |
|---|---|---|
| Waktu 2 hari — cakupan melebar | Naufal | Aturan sprint (§4); pemangkasan D11–D13 |
| Laragon/MySQL mati saat demo | Semua | Gladi H-1 + video cadangan + akun demo di README |
| Lupa `storage:link` di mesin lain | Naufal | Langkah 5 README + seeder menulis file dummy |
| Praktikan melihat data orang lain (bencana) | Imam/Naufal | Tes wajib #2 hijau sebelum fitur lain |
| N+1 query membuat dashboard lambat | Imam | `with()` di semua list; cek query log H2 |
| Konflik merge 5 orang | Naufal | Pemisahan folder controller + komit kecil harian |

---

## 13. Terbuka

1. Akun dosen memakai nama asli (Masrura Mailany) di seeder — konfirmasi akhir.
2. Apakah demo menggunakan MySQL (Laragon harus aktif) — gladi H-1 menentukan.
