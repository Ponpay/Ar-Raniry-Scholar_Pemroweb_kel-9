<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_register_tampil()
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_tamu_lihat_landing_dan_proteksi_halaman_member()
    {
        $this->get('/')->assertOk();            // landing publik
        $this->get('/beranda')->assertRedirect('/login');
    }

    public function test_login_admin_ke_dashboard()
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_mahasiswa_ke_beranda()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);

        $this->post('/login', ['email' => $mhs->email, 'password' => 'password'])
            ->assertRedirect(route('mahasiswa.beranda'));
    }

    public function test_register_hanya_email_student()
    {
        // bukan email student -> ditolak
        $this->post('/register', [
            'name' => 'Tamu', 'email' => 'tamu@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        // email student -> jadi mahasiswa
        $this->post('/register', [
            'name' => 'Mhs Baru', 'email' => '240799999@student.ar-raniry.ac.id',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('mahasiswa.profil'));

        $this->assertDatabaseHas('users', ['email' => '240799999@student.ar-raniry.ac.id', 'role' => User::MAHASISWA]);
    }

    public function test_logout_mengakhiri_sesi()
    {
        $mhs = User::factory()->create(['role' => User::MAHASISWA]);
        $this->actingAs($mhs)->post('/logout')->assertRedirect('/login');
        $this->get('/beranda')->assertRedirect('/login');
    }
}
