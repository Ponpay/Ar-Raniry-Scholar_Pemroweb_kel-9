<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterScoringTest extends TestCase
{
    use RefreshDatabase;

    private function mahasiswaDenganProfil(array $profil = []): User
    {
        $user = User::factory()->create(['role' => User::MAHASISWA]);
        Profile::create(array_merge([
            'user_id'      => $user->id,
            'nama_lengkap' => $user->name,
            'nim'          => (string) random_int(10000000, 99999999),
            'prodi'        => 'Sistem Informasi',
            'semester'     => 5,
            'ipk'          => 3.75,
            'ips'          => 3.80,
        ], $profil));

        return $user;
    }

    private function buatBeasiswa(array $data = []): Beasiswa
    {
        return Beasiswa::create(array_merge([
            'nama'          => 'Beasiswa Kocok',
            'penyelenggara' => 'Penguji',
            'deskripsi'     => 'Deskripsi.',
            'jenis'         => 'internal',
            'tenggat'       => now()->addDays(10),
            'status'        => 'terbit',
        ], $data));
    }

    // ===== Scoring =====

    public function test_cocok_penuh_skor_100()
    {
        $b   = $this->buatBeasiswa(['prodi' => 'Sistem Informasi,Manajemen', 'semester_min' => 3, 'semester_max' => 7, 'ipk_min' => 3.0]);
        $mhs = $this->mahasiswaDenganProfil();

        $hasil = $b->cocokDengan($mhs->profile);
        $this->assertSame(100, $hasil['skor']);
        $this->assertSame('Sangat Direkomendasikan', Beasiswa::labelRekomendasi($hasil['skor'])[0]);
    }

    public function test_semua_syarat_gagal_skor_0()
    {
        $b   = $this->buatBeasiswa(['prodi' => 'Manajemen', 'semester_min' => 1, 'semester_max' => 2, 'ipk_min' => 3.9]);
        $mhs = $this->mahasiswaDenganProfil();

        $hasil = $b->cocokDengan($mhs->profile);
        $this->assertSame(0, $hasil['skor']);
        $this->assertSame('Pertimbangkan', Beasiswa::labelRekomendasi($hasil['skor'])[0]);
    }

    public function test_syarat_null_berarti_penuh()
    {
        $b   = $this->buatBeasiswa(); // tanpa prodi/semester/ipk
        $mhs = $this->mahasiswaDenganProfil(['ipk' => 2.0]);

        $this->assertSame(100, $b->cocokDengan($mhs->profile)['skor']);
    }

    public function test_tanpa_profil_skor_null()
    {
        $b   = $this->buatBeasiswa();
        $mhs = User::factory()->create(['role' => User::MAHASISWA]); // tanpa profile

        $this->assertNull($b->cocokDengan(null)['skor']);
        $this->assertNull(Beasiswa::labelRekomendasi(null));
    }

    public function test_label_diri_label_rekomendasi()
    {
        $this->assertSame('Direkomendasikan', Beasiswa::labelRekomendasi(70)[0]);
        $this->assertSame('Pertimbangkan', Beasiswa::labelRekomendasi(59)[0]);
        $this->assertSame('Sangat Direkomendasikan', Beasiswa::labelRekomendasi(100)[0]);
    }

    // ===== Filter =====

    public function test_filter_prodi()
    {
        $this->buatBeasiswa(['nama' => 'Khusus SI', 'prodi' => 'Sistem Informasi']);
        $this->buatBeasiswa(['nama' => 'Khusus Psikologi', 'prodi' => 'Psikologi']);
        $this->buatBeasiswa(['nama' => 'Bebas Prodi']);
        $mhs = $this->mahasiswaDenganProfil();

        $res = $this->actingAs($mhs)->get('/beranda?prodi=Sistem%20Informasi');
        $res->assertSee('Khusus SI')->assertSee('Bebas Prodi')->assertDontSee('Khusus Psikologi');
    }

    public function test_filter_semester()
    {
        $this->buatBeasiswa(['nama' => 'Untuk Smt 4-6', 'semester_min' => 4, 'semester_max' => 6]);
        $this->buatBeasiswa(['nama' => 'Hanya Smt 1-2', 'semester_min' => 1, 'semester_max' => 2]);
        $this->buatBeasiswa(['nama' => 'Bebas Semester']);
        $mhs = $this->mahasiswaDenganProfil(); // semester 5

        $res = $this->actingAs($mhs)->get('/beranda?semester=5');
        $res->assertSee('Untuk Smt 4-6')->assertSee('Bebas Semester')->assertDontSee('Hanya Smt 1-2');
    }

    public function test_filter_jenis_dan_pencarian()
    {
        $this->buatBeasiswa(['nama' => 'Internal Kocok', 'jenis' => 'internal']);
        $this->buatBeasiswa(['nama' => 'Eksternal Kocok', 'jenis' => 'eksternal', 'penyelenggara' => 'BAZNAS']);

        $mhs = $this->mahasiswaDenganProfil();
        $this->actingAs($mhs)->get('/beranda?jenis=eksternal')->assertSee('Eksternal Kocok')->assertDontSee('Internal Kocok');
        $this->actingAs($mhs)->get('/beranda?cari=BAZNAS')->assertSee('Eksternal Kocok')->assertDontSee('Internal Kocok');
    }

    public function test_urutan_skor_tertinggi_dulu_dan_skor_tampil()
    {
        $rendah = $this->buatBeasiswa(['nama' => 'Rendah', 'ipk_min' => 3.9]);
        $tinggi = $this->buatBeasiswa(['nama' => 'Tinggi', 'ipk_min' => 3.0]);
        $mhs    = $this->mahasiswaDenganProfil(); // IPK 3.75

        $res = $this->actingAs($mhs)->get('/beranda');
        $posisiTinggi = mb_strpos($res->getContent(), 'Tinggi');
        $posisiRendah = mb_strpos($res->getContent(), 'Rendah');
        $this->assertLessThan($posisiRendah, $posisiTinggi);
    }
}
