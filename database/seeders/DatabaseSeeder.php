<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pass = Hash::make('password');

        // 1 admin
        User::create([
            'name'     => 'Admin Beasiswa',
            'email'    => 'admin@ar-raniry.ac.id',
            'password' => $pass,
            'role'     => User::ADMIN,
        ]);

        // 8 mahasiswa: variasi prodi, semester, IPK
        $mhs = [
            ['Ahmad Fauzi',     'Sistem Informasi',            5, 3.75, 3.80],
            ['Siti Aisyah',     'Teknik Informatika',          3, 3.50, 3.60],
            ['Rizky Ramadhan',  'Manajemen',                   7, 3.20, 3.10],
            ['Cut Nyak Meutia', 'Ekonomi Syariah',             5, 3.90, 3.95],
            ['Baiq Hutami',     'Agribisnis',                  3, 2.85, 2.90],
            ['Teuku Zakaria',   'Psikologi',                   8, 3.60, 3.70],
            ['Nurul Aini',      'Hukum Keluarga Islam',        5, 3.05, 3.00],
            ['Fauzan Alfarizi', 'Komunikasi Penyiaran Islam',  6, 3.40, 3.55],
        ];
        foreach ($mhs as $i => [$nama, $prodi, $smt, $ipk, $ips]) {
            $user = User::create([
                'name'     => $nama,
                'email'    => (240705201 + $i) . '@student.ar-raniry.ac.id',
                'password' => $pass,
                'role'     => User::MAHASISWA,
            ]);
            Profile::create([
                'user_id'      => $user->id,
                'nama_lengkap' => $nama,
                'nim'          => (string) (240705201 + $i),
                'prodi'        => $prodi,
                'semester'     => $smt,
                'ipk'          => $ipk,
                'ips'          => $ips,
            ]);
        }

        // 10 beasiswa (2 draf)
        $be = [
            ['Beasiswa Prestasi Akademik UIN Ar-Raniry', 'UIN Ar-Raniry', 'internal',
             'Beasiswa internal untuk mahasiswa berprestasi akademik di UIN Ar-Raniry: uang pangkal pendidikan plus biaya hidup bulanan. Seleksi berupa verifikasi IPK dan wawancara singkat.',
             null, null, 3.50, null, 20, now()->addDays(14), 'terbit'],
            ['KIP Kuliah', 'Kemdiktisaintek', 'eksternal',
             'Pembiayaan pendidikan dari pemerintah untuk mahasiswa berprestasi dari keluarga tidak mampu. Mencakup seluruh biaya kuliah plus biaya hidup. Terbuka untuk semua prodi dan semua semester.',
             1, 8, 3.00, null, 50, now()->addDays(30), 'terbit'],
            ['Beasiswa BAZNAS Perguruan Tinggi', 'BAZNAS', 'eksternal',
             'Beasiswa pendamping biaya hidup untuk mahasiswa berprestasi dengan komitmen pengembangan diri di bidang sosial-keagamaan. Seleksi: administrasi, tes tulis, wawancara.',
             3, 7, 3.25, 'Sistem Informasi,Teknik Informatika,Ekonomi Syariah,Manajemen', 15, now()->addDays(21), 'terbit'],
            ['Beasiswa Dari Del', 'Yayasan Del', 'eksternal',
             'Beasiswa penuh untuk mahasiswa IT dengan fokus kecerdasan artifisial dan data. Mencakup kuliah, biaya hidup, dan magang di mitra.',
             4, 8, 3.40, 'Sistem Informasi,Teknik Informatika', 10, now()->addDays(45), 'terbit'],
            ['Beasiswa Bank Indonesia', 'Bank Indonesia', 'eksternal',
             'Beasiswa bergengsi dengan kesempatan magang dan rekrutmen di Bank Indonesia. Terbuka untuk prodi ekonomi-bisnis dan SI. Seleksi berjenjang.',
             4, 8, 3.50, 'Manajemen,Akuntansi,Ekonomi Syariah,Sistem Informasi', 8, now()->addDays(40), 'terbit'],
            ['Beasiswa Cendekia BAZNAS Daerah', 'BAZNAS Aceh', 'eksternal',
             'Beasiswa daerah untuk putra-putri Aceh di seluruh prodi dengan komitmen balik ke daerah setelah lulus.',
             1, null, 3.00, null, 25, now()->addDays(25), 'terbit'],
            ['Beasiswa Tahfidz UIN', 'UIN Ar-Raniry', 'internal',
             'Pengurangan UKT bagi mahasiswa penghafal Al-Qur-an minimal 10 juz. Ujian setoran tahfidz sebagai tahap seleksi utama.',
             null, null, null, null, 30, now()->addDays(18), 'terbit'],
            ['Beasiswa PPA (Peningkatan Prestasi Akademik)', 'UIN Ar-Raniry', 'internal',
             'Bantuan biaya pendidikan internal berdasarkan hasil studi semester sebelumnya dan keaktifan organisasi.',
             1, 8, 3.00, null, 40, now()->addDays(12), 'terbit'],
            ['Beasiswa Magang DPR RI', 'DPR RI', 'eksternal',
             'Program magang plus beasiswa untuk mahasiswa yang tertarik pada kebijakan publik. Seleksi administrasi, esai, wawancara.',
             6, null, 3.25, 'Manajemen,Hukum Keluarga Islam,Komunikasi Penyiaran Islam', 5, now()->addDays(60), 'draft'],
            ['Beasiswa Erasmus+ (Exchange)', 'Komisi Eropa', 'eksternal',
             'Pertukaran pelajar 1 semester ke universitas mitra di Eropa. Butuh skor bahasa Inggris (IELTS/TOEFL).',
             6, 8, 3.75, 'Sistem Informasi,Teknik Informatika,Psikologi', 3, now()->addDays(75), 'draft'],
        ];
        foreach ($be as [$nama, $penyelenggara, $jenis, $deskripsi, $smin, $smax, $ipkmin, $prodi, $kuota, $tenggat, $status]) {
            Beasiswa::create([
                'nama'          => $nama,
                'penyelenggara' => $penyelenggara,
                'deskripsi'     => $deskripsi,
                'jenis'         => $jenis,
                'semester_min'  => $smin,
                'semester_max'  => $smax,
                'ipk_min'       => $ipkmin,
                'prodi'         => $prodi,
                'kuota'         => $kuota,
                'tenggat'       => $tenggat,
                'sumber_url'    => null,
                'status'        => $status,
            ]);
        }
    }
}
