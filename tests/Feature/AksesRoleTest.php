<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_tidak_bisa_akses_admin()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->actingAs($mhs)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($mhs)->get('/beasiswa')->assertForbidden();
        $this->actingAs($mhs)->post('/beasiswa', [])->assertForbidden();
    }

    public function test_admin_tidak_bisa_akses_halaman_mahasiswa()
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);

        $this->actingAs($admin)->get('/beranda')->assertForbidden();
        $this->actingAs($admin)->get('/profil')->assertForbidden();
    }
}
