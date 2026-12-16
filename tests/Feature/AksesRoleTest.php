<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Matriks hak akses penuh:
 * - Tamu   : landing + auth saja; sisanya diarahkan login.
 * - Mahasiswa : beranda, detail beasiswa terbit, profil; dilarang area admin.
 * - Admin  : dashboard, CRUD beasiswa, daftar mahasiswa, pratinjau; dilarang area mahasiswa.
 */
class AksesRoleTest extends TestCase
{
    use RefreshDatabase;

    // ================= TAMU =================

    public function test_tamu_bisa_buka_landing_dan_halaman_auth()
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_tamu_diarahkan_login_untuk_semua_halaman_terlindungi()
    {
        foreach (['/beranda', '/profil', '/admin/dashboard', '/beasiswa', '/beasiswa/create', '/mahasiswa'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_tamu_bisa_daftar_lalu_langsung_login()
    {
        $respons = $this->post('/register', [
            'name'     => 'Calon Maba',
            'email'    => 'maba@student.ar-raniry.ac.id',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'maba@student.ar-raniry.ac.id',
            'role'  => User::MAHASISWA,
        ]);
        $respons->assertRedirect(route('mahasiswa.profil'));
        $this->assertAuthenticatedAs(User::where('email', 'maba@student.ar-raniry.ac.id')->first());
    }

    // ================= MAHASISWA =================

    public function test_mahasiswa_bisa_akses_fungsinya()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->get('/beranda')->assertOk();
        $this->actingAs($mhs)->get('/profil')->assertOk();
    }

    public function test_mahasiswa_hanya_melihat_beasiswa_terbit_bukan_draf()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);
        $terbit = Beasiswa::factory()->create(['status' => Beasiswa::TERBIT]);
        $draf   = Beasiswa::factory()->create(['status' => Beasiswa::DRAFT]);

        $this->actingAs($mhs)->get('/beasiswa/' . $terbit->id)->assertOk();
        $this->actingAs($mhs)->get('/beranda')
            ->assertOk()
            ->assertDontSee($draf->nama)
            ->assertSee($terbit->nama);
    }

    public function test_mahasiswa_dilarang_seluruh_area_admin()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($mhs)->get('/beasiswa')->assertForbidden();
        $this->actingAs($mhs)->get('/beasiswa/create')->assertForbidden();
        $this->actingAs($mhs)->post('/beasiswa', [])->assertForbidden();
        $this->actingAs($mhs)->get('/mahasiswa')->assertForbidden();
        $this->actingAs($mhs)->post('/logout')->assertRedirect();
    }

    // ================= ADMIN =================

    public function test_admin_bisa_akses_fungsinya()
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $beasiswa = Beasiswa::factory()->create();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/beasiswa')->assertOk();
        $this->actingAs($admin)->get('/beasiswa/create')->assertOk();
        $this->actingAs($admin)->get('/beasiswa/' . $beasiswa->id . '/edit')->assertOk();
        $this->actingAs($admin)->get('/mahasiswa')->assertOk();
        $this->actingAs($admin)->get('/admin/beasiswa/' . $beasiswa->id)->assertOk();
    }

    public function test_admin_bisa_melakukan_siklus_crud_lengkap()
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);

        $data = [
            'nama'          => 'Beasiswa Uji Siklus',
            'penyelenggara' => 'Tim Uji',
            'deskripsi'     => 'Uji CRUD otomatis.',
            'jenis'         => 'internal',
            'semester_min'  => 3,
            'semester_max'  => 8,
            'ipk_min'       => 3.0,
            'kuota'         => 5,
            'tenggat'       => now()->addMonth()->toDateString(),
            'status'        => Beasiswa::DRAFT,
        ];

        // Buat
        $this->actingAs($admin)->post('/beasiswa', $data)->assertRedirect('/beasiswa');
        $beasiswa = Beasiswa::where('nama', 'Beasiswa Uji Siklus')->first();
        $this->assertNotNull($beasiswa);

        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($admin)->post('/beasiswa/' . $beasiswa->id . '/toggle')->assertRedirect();
        $this->assertSame(Beasiswa::TERBIT, $beasiswa->fresh()->status);

        // Sekarang terlihat mahasiswa (buang flash sesi admin agar tidak bocor ke halaman mhs)
        $this->withSession(['status' => null]);
        $this->actingAs($mhs)->get('/beranda')->assertSee('Beasiswa Uji Siklus');

        // Update
        $data['nama'] = 'Beasiswa Uji Siklus v2';
        $this->actingAs($admin)->put('/beasiswa/' . $beasiswa->id, $data)->assertRedirect();
        $this->assertDatabaseHas('beasiswas', ['id' => $beasiswa->id, 'nama' => 'Beasiswa Uji Siklus v2']);

        // Hapus
        $this->actingAs($admin)->delete('/beasiswa/' . $beasiswa->id)->assertRedirect();
        $this->assertDatabaseMissing('beasiswas', ['id' => $beasiswa->id]);
    }

    public function test_admin_dilarang_seluruh_area_mahasiswa()
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);

        $this->actingAs($admin)->get('/beranda')->assertForbidden();
        $this->actingAs($admin)->get('/profil')->assertForbidden();
        $this->actingAs($admin)->get('/beasiswa/1')->assertNotFound(); // rute detail mhs tak ada utk admin
    }
}
