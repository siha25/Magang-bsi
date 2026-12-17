<?php

namespace Tests\Feature;

use App\Models\Asrama;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use DatabaseTransactions;

    private function createTestUser(string $role, bool $active = true, ?int $asramaId = null): User
    {
        return User::create([
            'name' => 'Pengguna Uji Landing',
            'email' => 'landing-'.uniqid().'@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_aktif' => $active,
            'asrama_id' => $asramaId,
        ]);
    }

    public function test_guest_can_view_public_landing_page_with_monitoring_ansuh_rh_branding(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Monitoring Ansuh');
        $response->assertSee('Yayasan Rumah Harapan Pinus Indonesia');
        $response->assertSee('Satu Platform, Pantau Perkembangan Anak Asuh Lebih Terarah.');
        $response->assertSee('Masuk ke Sistem');
        $response->assertSee('Pelajari Lebih Lanjut');
        $response->assertSee('Mengenal Monitoring Ansuh RH');
        $response->assertSee('Manajemen Data Anak Asuh');
        $response->assertSee('Monitoring Kegiatan Harian');
        $response->assertSee('Evaluasi Pendidikan Diniyah');
        $response->assertSee('Dashboard dan Laporan');
        $response->assertSee('Login Monitoring Ansuh RH');
        $response->assertDontSee('SIPEPA');
    }

    public function test_authenticated_users_are_redirected_to_role_dashboard_from_root(): void
    {
        $adminPusat = $this->createTestUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($adminPusat)->get('/')->assertRedirect(route('pusat.dashboard'));

        $manager = $this->createTestUser(User::ROLE_PIMPINAN_PUSAT);
        $this->actingAs($manager)->get('/')->assertRedirect(route('pusat.dashboard'));

        $asrama = Asrama::forceCreate([
            'nama_asrama' => 'Asrama Uji Landing',
            'kode_asrama' => 'ASR-999',
            'status_aktif' => true,
        ]);
        $staffCabang = $this->createTestUser(User::ROLE_ADMIN_CABANG, true, $asrama->id);
        $this->actingAs($staffCabang)->get('/')->assertRedirect(route('cabang.dashboard'));
    }

    public function test_inactive_user_and_protected_routes_still_enforce_guards(): void
    {
        $inactiveUser = $this->createTestUser(User::ROLE_ADMIN_PUSAT, false);
        $this->actingAs($inactiveUser)->get('/')->assertRedirect(route('dashboard'));
        $this->actingAs($inactiveUser)->get('/dashboard')->assertForbidden();

        auth()->logout();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/pusat')->assertRedirect('/login');
        $this->get('/cabang')->assertRedirect('/login');
    }
}
