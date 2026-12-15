<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $pass = Hash::make('password');

        User::create([
            'name' => 'Masrura Mailany, S.T., M.T.I.',
            'email' => 'dosen.pemweb@ar-raniry.ac.id',
            'password' => $pass,
            'role' => User::DOSEN,
        ]);

        // 5 asisten lab (anggota kelompok) - email pendek agar mudah dipanggil di seeder lain
        foreach (['naufal' => 'Muhammad Naufal Alifaturrafif',
                  'riyan' => 'Riyan',
                  'imam' => 'Imam',
                  'ulwais' => 'Ulwais',
                  'muttaqin' => 'Muttaqin'] as $slug => $nama) {
            User::create([
                'name' => $nama,
                'email' => $slug.'@student.ar-raniry.ac.id',
                'password' => $pass,
                'role' => User::ASLAB,
            ]);
        }

        // 16 mahasiswa praktikum (8 per unit) - NIM 240705201..240705216 (tidak bentrok NIM aslab)
        $nama = ['Ahmad Fauzi', 'Siti Aisyah', 'Rizky Ramadhan', 'Cut Nyak Meutia',
                 'Baiq Hutami', 'Teuku Zakaria', 'Nurul Aini', 'Fauzan Alfarizi',
                 'Salsabila', 'Muhammad Iqbal', 'Cut Farah', 'Reza Pahlevi',
                 'Aisyah Humaira', 'Ilham Maulana', 'Siti Khadijah', 'Yusuf Qardhawi'];
        foreach ($nama as $i => $n) {
            $nim = 240705201 + $i;
            User::create([
                'name' => $n,
                'email' => $nim.'@student.ar-raniry.ac.id',
                'password' => $pass,
                'role' => User::PRAKTIKAN,
            ]);
        }
    }
}
