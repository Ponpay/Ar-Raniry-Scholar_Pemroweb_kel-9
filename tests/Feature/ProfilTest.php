<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    private function dataProfil(array $tambahan = []): array
    {
        return array_merge([
            'nama_lengkap' => 'Mhs Uji',
            'nim'          => '240799998',
            'prodi'        => 'Sistem Informasi',
            'semester'     => 5,
            'ipk'          => 3.75,
            'ips'          => 3.80,
        ], $tambahan);
    }

    public function test_mahasiswa_mengisi_profil()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->get('/profil')->assertOk();
        $this->actingAs($mhs)->put('/profil', $this->dataProfil())
            ->assertRedirect('/beranda');

        $this->assertDatabaseHas('profiles', ['user_id' => $mhs->id, 'nim' => '240799998', 'ipk' => 3.75]);
    }

    public function test_nim_harus_unik()
    {
        $a = User::factory()->create(['role' => User::MAHASISWA]);
        $b = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($a)->put('/profil', $this->dataProfil())->assertRedirect();
        $this->actingAs($b)->put('/profil', $this->dataProfil(['nim' => '240799998']))
            ->assertSessionHasErrors('nim');
    }

    public function test_prodi_hanya_dari_daftar()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->put('/profil', $this->dataProfil(['prodi' => 'Kedokteran']))
            ->assertSessionHasErrors('prodi');
    }

    public function test_halaman_mahasiswa_tampil_setelah_profil_ada()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->put('/profil', $this->dataProfil());
        $this->actingAs($mhs)->get('/beranda')->assertOk();
    }
}
