<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function seedSiprak(): void
    {
        $this->seed(); // UserSeeder + DataSeeder + ActivitySeeder
    }

    public function test_dosen_login_dan_melihat_dashboard_dosen(): void
    {
        $this->seedSiprak();
        $dosen = User::where('role', User::DOSEN)->first();

        $res = $this->post('/login', [
            'email' => $dosen->email, 'password' => 'password',
        ]);

        $res->assertRedirect('/dosen/dashboard');
        $this->assertAuthenticatedAs($dosen);
        $this->get('/dosen/dashboard')->assertOk();
    }

    public function test_aslab_login_dan_melihat_unit_saya(): void
    {
        $this->seedSiprak();
        $aslab = User::where('role', User::ASLAB)->first();

        $this->post('/login', ['email' => $aslab->email, 'password' => 'password'])
             ->assertRedirect('/aslab/unit-saya');
        $this->get('/aslab/unit-saya')->assertOk();
    }

    public function test_praktikan_login_dan_melihat_beranda(): void
    {
        $this->seedSiprak();
        $mhs = User::where('role', User::PRAKTIKAN)->first();

        $this->post('/login', ['email' => $mhs->email, 'password' => 'password'])
             ->assertRedirect('/praktikan/beranda');
        $this->get('/praktikan/beranda')->assertOk();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->seedSiprak();
        $dosen = User::where('role', User::DOSEN)->first();

        $this->from('/login')->post('/login', [
            'email' => $dosen->email, 'password' => 'password-salah',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registrasi_student_berhasil_dan_role_praktikan(): void
    {
        $this->seedSiprak();

        $this->post('/register', [
            'name' => 'Uji Student', 'email' => '240799901@student.ar-raniry.ac.id',
            'password' => 'password-aman', 'password_confirmation' => 'password-aman',
        ])->assertRedirect('/praktikan/beranda');

        $this->assertDatabaseHas('users', ['email' => '240799901@student.ar-raniry.ac.id', 'role' => 'praktikan']);
        $this->assertDatabaseHas('praktikans', ['nim' => '240799901']);
    }

    public function test_registrasi_email_non_student_ditolak(): void
    {
        $this->seedSiprak();

        $this->from('/register')->post('/register', [
            'name' => 'Uji Gmail', 'email' => 'uji@gmail.com',
            'password' => 'password-aman', 'password_confirmation' => 'password-aman',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'uji@gmail.com']);
    }

    public function test_praktikan_tidak_bisa_akses_dashboard_dosen(): void
    {
        $this->seedSiprak();
        $mhs = User::where('role', User::PRAKTIKAN)->first();

        $this->actingAs($mhs)->get('/dosen/dashboard')->assertForbidden();
        $this->actingAs($mhs)->get('/aslab/unit-saya')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->seedSiprak();
        $this->get('/dosen/dashboard')->assertRedirect('/login');
        $this->get('/praktikan/beranda')->assertRedirect('/login');
    }
}
