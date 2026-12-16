<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeasiswaCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ADMIN]);
    }

    private function dataValid(array $tambahan = []): array
    {
        return array_merge([
            'nama'          => 'Beasiswa Uji',
            'penyelenggara' => 'Penguji',
            'deskripsi'     => 'Deskripsi beasiswa uji.',
            'jenis'         => 'internal',
            'tenggat'       => now()->addDays(10)->toDateString(),
            'status'        => 'terbit',
        ], $tambahan);
    }

    public function test_admin_membuat_beasiswa()
    {
        $this->actingAs($this->admin())
            ->post('/beasiswa', $this->dataValid(['prodi' => ['Sistem Informasi', 'Manajemen']]))
            ->assertRedirect('/beasiswa');

        $b = Beasiswa::where('nama', 'Beasiswa Uji')->first();
        $this->assertNotNull($b);
        $this->assertSame('Sistem Informasi,Manajemen', $b->prodi);
    }

    public function test_validasi_beasiswa_ditolak_tanpa_nama()
    {
        $this->actingAs($this->admin())
            ->post('/beasiswa', $this->dataValid(['nama' => '']))
            ->assertSessionHasErrors('nama');
    }

    public function test_semester_min_harus_lebih_kecil_dari_max()
    {
        $this->actingAs($this->admin())
            ->post('/beasiswa', $this->dataValid(['semester_min' => 6, 'semester_max' => 3]))
            ->assertSessionHasErrors('semester_min');
    }

    public function test_admin_mengubah_beasiswa()
    {
        $b = Beasiswa::create($this->dataValid());

        $this->actingAs($this->admin())
            ->put("/beasiswa/{$b->id}", $this->dataValid(['nama' => 'Beasiswa Uji Revisi', 'ipk_min' => 3.5]))
            ->assertRedirect('/beasiswa');

        $this->assertDatabaseHas('beasiswas', ['id' => $b->id, 'nama' => 'Beasiswa Uji Revisi', 'ipk_min' => 3.5]);
    }

    public function test_admin_menghapus_beasiswa()
    {
        $b = Beasiswa::create($this->dataValid());

        $this->actingAs($this->admin())
            ->delete("/beasiswa/{$b->id}")
            ->assertRedirect('/beasiswa');

        $this->assertDatabaseMissing('beasiswas', ['id' => $b->id]);
    }

    public function test_toggle_status_dan_draf_disembunyikan_dari_mahasiswa()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);
        $b   = Beasiswa::create($this->dataValid(['status' => 'draft']));

        // draf: tidak di beranda & 404 di detail
        $this->actingAs($mhs)->get('/beranda')->assertDontSee($b->nama);
        $this->actingAs($mhs)->get("/beasiswa/{$b->id}")->assertNotFound();

        // terbitkan
        $this->actingAs($this->admin())->post("/beasiswa/{$b->id}/toggle")->assertRedirect();

        $this->actingAs($mhs)->get('/beranda')->assertSee($b->nama);
        $this->actingAs($mhs)->get("/beasiswa/{$b->id}")->assertOk();
    }
}
