<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\Asrama;
use App\Models\Mustahiq;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExportDataTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role, ?int $asramaId = null): User
    {
        return User::create([
            'name' => 'Pengguna Uji Export',
            'email' => 'export-'.uniqid().'@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_aktif' => true,
            'asrama_id' => $asramaId,
        ]);
    }

    public function test_admin_pusat_and_cabang_can_access_exports_scoped_properly_while_manager_is_forbidden(): void
    {
        $this->get(route('anak-asuh.export'))->assertRedirect('/login');
        $this->get(route('mustahiq.export'))->assertRedirect('/login');

        $asramaA = Asrama::forceCreate([
            'kode_asrama' => 'ASR-970',
            'nama_asrama' => 'Asrama Uji Ekspor A',
            'status_aktif' => true,
        ]);
        $asramaB = Asrama::forceCreate([
            'kode_asrama' => 'ASR-979',
            'nama_asrama' => 'Asrama Uji Ekspor B',
            'status_aktif' => true,
        ]);

        AnakAsuh::create([
            'asrama_id' => $asramaA->id,
            'nomor_induk' => 'EXP-CA-001',
            'nama_lengkap' => 'Santri Cabang Ekspor A',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2026-01-01',
            'status_aktif' => true,
        ]);
        AnakAsuh::create([
            'asrama_id' => $asramaB->id,
            'nomor_induk' => 'EXP-CB-001',
            'nama_lengkap' => 'Santri Cabang Ekspor B',
            'jenis_kelamin' => 'P',
            'jenjang_pendidikan' => 'SMP',
            'tanggal_masuk' => '2026-01-01',
            'status_aktif' => true,
        ]);

        Mustahiq::create([
            'asrama_id' => $asramaA->id,
            'nomor_induk' => 'EXP-MA-001',
            'nama_lengkap' => 'Mustahiq Cabang Ekspor A',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Cabang A',
            'usia' => 30,
            'golongan' => 'Fakir',
            'tanggal_masuk' => '2026-01-01',
        ]);
        Mustahiq::create([
            'asrama_id' => $asramaB->id,
            'nomor_induk' => 'EXP-MB-001',
            'nama_lengkap' => 'Mustahiq Cabang Ekspor B',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Cabang B',
            'usia' => 35,
            'golongan' => 'Miskin',
            'tanggal_masuk' => '2026-01-01',
        ]);

        // Staff Cabang A melihat tombol unduh dan hanya mengunduh data cabangnya sendiri
        $staffCabang = $this->createUser(User::ROLE_ADMIN_CABANG, $asramaA->id);
        $this->actingAs($staffCabang)->get(route('anak-asuh.index'))->assertOk()->assertSee('Unduh CSV (Excel)');
        $this->actingAs($staffCabang)->get(route('mustahiq.index'))->assertOk()->assertSee('Unduh CSV (Excel)');

        $cabangAnakCsv = $this->actingAs($staffCabang)->get(route('anak-asuh.export', ['asrama_id' => $asramaB->id]))->assertOk()->streamedContent();
        $this->assertStringContainsString('Santri Cabang Ekspor A', $cabangAnakCsv);
        $this->assertStringNotContainsString('Santri Cabang Ekspor B', $cabangAnakCsv);

        $cabangMustahiqCsv = $this->actingAs($staffCabang)->get(route('mustahiq.export', ['asrama_id' => $asramaB->id]))->assertOk()->streamedContent();
        $this->assertStringContainsString('Mustahiq Cabang Ekspor A', $cabangMustahiqCsv);
        $this->assertStringNotContainsString('Mustahiq Cabang Ekspor B', $cabangMustahiqCsv);

        // Manager dilarang mengunduh dan tidak melihat tombol unduh
        $manager = $this->createUser(User::ROLE_PIMPINAN_PUSAT);
        $this->actingAs($manager)->get(route('anak-asuh.export'))->assertForbidden();
        $this->actingAs($manager)->get(route('mustahiq.export'))->assertForbidden();
        $this->actingAs($manager)->get(route('anak-asuh.index'))->assertOk()->assertDontSee('Unduh CSV (Excel)');

        // Admin Pusat dapat melihat tombol unduh pada kedua menu & mengakses endpoint unduh
        $adminPusat = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($adminPusat)->get(route('anak-asuh.index'))->assertOk()->assertSee('Unduh CSV (Excel)');
        $this->actingAs($adminPusat)->get(route('mustahiq.index'))->assertOk()->assertSee('Unduh CSV (Excel)');
    }

    public function test_admin_pusat_can_download_filtered_anak_asuh_csv(): void
    {
        $adminPusat = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($adminPusat);

        $asrama = Asrama::forceCreate([
            'kode_asrama' => 'ASR-971',
            'nama_asrama' => 'Asrama Ekspor Santri',
            'status_aktif' => true,
        ]);

        AnakAsuh::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'EXP-AA-001',
            'nama_lengkap' => 'Santri Ekspor Yatim',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2014-05-10',
            'alamat' => 'Jl. Cendana No. 1',
            'nama_ayah' => 'Bapak Satu',
            'nama_ibu' => 'Ibu Satu',
            'status_anak' => AnakAsuh::STATUS_ANAK_YATIM,
            'jenjang_pendidikan' => 'SMP',
            'kelas' => '8',
            'tanggal_masuk' => '2025-07-01',
            'tahun_keluar' => null,
            'status_aktif' => true,
        ]);

        AnakAsuh::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'EXP-AA-002',
            'nama_lengkap' => 'Santri Ekspor Dhuafa',
            'jenis_kelamin' => 'P',
            'status_anak' => AnakAsuh::STATUS_ANAK_DHUAFA,
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2025-07-01',
            'status_aktif' => true,
        ]);

        $response = $this->get(route('anak-asuh.export', [
            'asrama_id' => $asrama->id,
            'status_anak' => AnakAsuh::STATUS_ANAK_YATIM,
        ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('data-anak-asuh-', (string) $response->headers->get('Content-Disposition'));

        $csvContent = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('Nomor Induk', $csvContent);
        $this->assertStringContainsString('Santri Ekspor Yatim', $csvContent);
        $this->assertStringNotContainsString('Santri Ekspor Dhuafa', $csvContent);
    }

    public function test_admin_pusat_can_download_filtered_mustahiq_csv(): void
    {
        $adminPusat = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($adminPusat);

        $asrama = Asrama::forceCreate([
            'kode_asrama' => 'ASR-972',
            'nama_asrama' => 'Asrama Ekspor Mustahiq',
            'status_aktif' => true,
        ]);

        Mustahiq::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'EXP-MS-001',
            'nama_lengkap' => 'Mustahiq Ekspor Gharim',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Dahlia No. 7',
            'usia' => 41,
            'golongan' => 'Gharim',
            'tanggal_masuk' => '2026-01-10',
            'tanggal_keluar' => null,
        ]);

        Mustahiq::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'EXP-MS-002',
            'nama_lengkap' => 'Mustahiq Ekspor Fakir',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Mawar No. 8',
            'usia' => 50,
            'golongan' => 'Fakir',
            'tanggal_masuk' => '2026-01-12',
            'tanggal_keluar' => '2026-08-01',
        ]);

        $response = $this->get(route('mustahiq.export', [
            'asrama_id' => $asrama->id,
            'golongan' => 'Gharim',
        ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('data-mustahiq-', (string) $response->headers->get('Content-Disposition'));

        $csvContent = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('Golongan Mustahiq', $csvContent);
        $this->assertStringContainsString('Mustahiq Ekspor Gharim', $csvContent);
        $this->assertStringNotContainsString('Mustahiq Ekspor Fakir', $csvContent);
    }
}
