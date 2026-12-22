<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\Asrama;
use App\Models\User;
use App\Shared\Services\NomorIndukGenerator;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NomorIndukAnakAsuhTest extends TestCase
{
    use DatabaseTransactions;

    private User $adminPusat;

    private Asrama $asrama;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPusat = User::factory()->create([
            'role' => User::ROLE_ADMIN_PUSAT,
            'status_aktif' => true,
        ]);

        $this->asrama = Asrama::forceCreate([
            'nama_asrama' => 'Asrama Uji Penomoran',
            'kode_asrama' => 'ASR-888',
            'status_aktif' => true,
        ]);
    }

    public function test_preview_endpoint_authorization(): void
    {
        // 1. Guest tidak diizinkan
        $this->getJson(route('anak-asuh.preview-nomor-induk', [
            'nama_lengkap' => 'Muhammad Ilham',
            'asrama_id' => $this->asrama->id,
            'tanggal_masuk' => '2026-01-15',
        ]))->assertUnauthorized();

        // 2. Manager (pimpinan_pusat) tidak diizinkan (403)
        $manager = User::factory()->create([
            'role' => User::ROLE_PIMPINAN_PUSAT,
            'status_aktif' => true,
        ]);

        $this->actingAs($manager)
            ->getJson(route('anak-asuh.preview-nomor-induk', [
                'nama_lengkap' => 'Muhammad Ilham',
                'asrama_id' => $this->asrama->id,
                'tanggal_masuk' => '2026-01-15',
            ]))->assertForbidden();

        // 3. Staff Cabang & Admin Pusat diizinkan (200)
        $adminCabang = User::factory()->create([
            'role' => User::ROLE_ADMIN_CABANG,
            'status_aktif' => true,
            'asrama_id' => $this->asrama->id,
        ]);

        $this->actingAs($adminCabang)
            ->getJson(route('anak-asuh.preview-nomor-induk', [
                'nama_lengkap' => 'Muhammad Ilham',
                'asrama_id' => $this->asrama->id,
                'tanggal_masuk' => '2026-01-15',
            ]))->assertOk();

        // 3. Admin Pusat diizinkan (200)
        $this->actingAs($this->adminPusat)
            ->getJson(route('anak-asuh.preview-nomor-induk', [
                'nama_lengkap' => 'Muhammad Ilham',
                'asrama_id' => $this->asrama->id,
                'tanggal_masuk' => '2026-01-15',
            ]))->assertOk();
    }

    public function test_preview_endpoint_validation(): void
    {
        $this->actingAs($this->adminPusat);

        // Tanpa parameter
        $this->getJson(route('anak-asuh.preview-nomor-induk'))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nama_lengkap', 'tanggal_masuk']);

        // Asrama tidak ada
        $this->getJson(route('anak-asuh.preview-nomor-induk', [
            'nama_lengkap' => 'Muhammad Ilham',
            'asrama_id' => 9999999,
            'tanggal_masuk' => '2026-01-15',
        ]))->assertStatus(422)
            ->assertJsonValidationErrors(['asrama_id']);
    }

    public function test_preview_endpoint_returns_expected_format(): void
    {
        $this->actingAs($this->adminPusat);

        $expectedUrut = app(NomorIndukGenerator::class)->getNextUrutan(false);
        $expectedInduk = sprintf('SU-2099-%03d', $expectedUrut);

        $response = $this->getJson(route('anak-asuh.preview-nomor-induk', [
            'nama_lengkap' => 'Santri Uji',
            'asrama_id' => $this->asrama->id,
            'tanggal_masuk' => '2099-05-10',
        ]));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'nomor_induk' => $expectedInduk,
                'nomor_urut' => $expectedUrut,
                'tahun' => 2099,
                'inisial' => 'SU',
            ]);
    }

    public function test_store_generates_sequential_nomor_induk_continuing_across_years_and_asrama(): void
    {
        $this->actingAs($this->adminPusat);

        $baseUrut = app(NomorIndukGenerator::class)->getNextUrutan(false);

        $asramaLain = Asrama::forceCreate([
            'nama_asrama' => 'Asrama Uji Lain',
            'kode_asrama' => 'ASR-889',
            'status_aktif' => true,
        ]);

        // Anak ke-1 di tahun 2098
        $res1 = $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Santri Satu',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2098-02-01',
            'status_aktif' => '1',
        ]);
        $res1->assertRedirect(route('anak-asuh.index'));

        $child1 = AnakAsuh::where('nama_lengkap', 'Santri Satu')->firstOrFail();
        $this->assertSame(sprintf('SS-2098-%03d', $baseUrut), $child1->nomor_induk);

        // Anak ke-2 di tahun 2098 pada asrama berbeda -> urutan global berlanjut
        $res2 = $this->post(route('anak-asuh.store'), [
            'asrama_id' => $asramaLain->id,
            'nama_lengkap' => 'Santri Dua',
            'jenis_kelamin' => 'P',
            'jenjang_pendidikan' => 'SMP',
            'tanggal_masuk' => '2098-03-01',
            'status_aktif' => '1',
        ]);
        $res2->assertRedirect(route('anak-asuh.index'));

        $child2 = AnakAsuh::where('nama_lengkap', 'Santri Dua')->firstOrFail();
        $this->assertSame(sprintf('SD-2098-%03d', $baseUrut + 1), $child2->nomor_induk);

        // Anak ke-3 di tahun berbeda (2099) -> urutan TIDAK reset, terus berlanjut
        $res3 = $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Santri Tiga',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SMA',
            'tanggal_masuk' => '2099-01-10',
            'status_aktif' => '1',
        ]);
        $res3->assertRedirect(route('anak-asuh.index'));

        $child3 = AnakAsuh::where('nama_lengkap', 'Santri Tiga')->firstOrFail();
        $this->assertSame(sprintf('ST-2099-%03d', $baseUrut + 2), $child3->nomor_induk);
    }

    public function test_store_uses_max_plus_one_not_count_when_record_deleted(): void
    {
        $this->actingAs($this->adminPusat);

        $baseUrut = app(NomorIndukGenerator::class)->getNextUrutan(false);

        // Buat anak 1
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Anak Satu',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2097-06-01',
        ]);

        // Buat anak 2
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Anak Dua',
            'jenis_kelamin' => 'P',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2097-06-02',
        ]);

        $child1 = AnakAsuh::where('nama_lengkap', 'Anak Satu')->firstOrFail();
        $this->assertSame(sprintf('AS-2097-%03d', $baseUrut), $child1->nomor_induk);

        // Hapus anak 1
        $child1->delete();

        // Buat anak 3: dengan MAX() + 1, wajib meneruskan setelah anak 2
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Anak Tiga',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2097-06-03',
        ]);

        $child3 = AnakAsuh::where('nama_lengkap', 'Anak Tiga')->firstOrFail();
        $this->assertSame(sprintf('AT-2097-%03d', $baseUrut + 2), $child3->nomor_induk);
    }

    public function test_server_ignores_client_supplied_nomor_induk(): void
    {
        $this->actingAs($this->adminPusat);

        $baseUrut = app(NomorIndukGenerator::class)->getNextUrutan(false);

        // Klien mengirim nomor induk manipulatif
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nomor_induk' => 'FAKE-999-TAMPERED',
            'nama_lengkap' => 'Anak Manipulasi',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2096-08-01',
        ]);

        $child = AnakAsuh::where('nama_lengkap', 'Anak Manipulasi')->firstOrFail();
        $this->assertSame(sprintf('AM-2096-%03d', $baseUrut), $child->nomor_induk);
        $this->assertNotSame('FAKE-999-TAMPERED', $child->nomor_induk);
    }

    public function test_update_does_not_modify_nomor_induk(): void
    {
        $this->actingAs($this->adminPusat);

        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Anak Asli',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2026-09-01',
        ]);

        $child = AnakAsuh::where('nama_lengkap', 'Anak Asli')->firstOrFail();
        $originalNomorInduk = $child->nomor_induk;

        // Coba kirim update dengan nomor induk berbeda
        $this->put(route('anak-asuh.update', $child), [
            'asrama_id' => $this->asrama->id,
            'nomor_induk' => '9999999',
            'nama_lengkap' => 'Anak Diperbarui',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SMP',
            'tanggal_masuk' => '2026-09-01',
        ]);

        $child->refresh();
        $this->assertSame('Anak Diperbarui', $child->nama_lengkap);
        $this->assertSame($originalNomorInduk, $child->nomor_induk);
    }

    public function test_destroy_anak_asuh_success(): void
    {
        $this->actingAs($this->adminPusat);

        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $this->asrama->id,
            'nama_lengkap' => 'Anak Untuk Dihapus',
            'jenis_kelamin' => 'P',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2026-09-15',
        ]);

        $child = AnakAsuh::where('nama_lengkap', 'Anak Untuk Dihapus')->firstOrFail();

        $response = $this->delete(route('anak-asuh.destroy', $child));
        $response->assertRedirect(route('anak-asuh.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('anak_asuh', [
            'id' => $child->id,
        ]);
    }

    public function test_destroy_anak_asuh_allowed_for_own_cabang_and_forbidden_for_other_cabang(): void
    {
        $asramaLain = Asrama::forceCreate([
            'nama_asrama' => 'Asrama Uji Lain Hapus',
            'kode_asrama' => 'ASR-890',
            'status_aktif' => true,
        ]);

        $adminCabangLain = User::factory()->create([
            'role' => User::ROLE_ADMIN_CABANG,
            'status_aktif' => true,
            'asrama_id' => $asramaLain->id,
        ]);

        $adminCabangSendiri = User::factory()->create([
            'role' => User::ROLE_ADMIN_CABANG,
            'status_aktif' => true,
            'asrama_id' => $this->asrama->id,
        ]);

        $payload = [
            'asrama_id' => $this->asrama->id,
            'nomor_induk' => 'SC-2026-099',
            'nama_lengkap' => 'Santri Cabang',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SMP',
            'tanggal_masuk' => '2026-01-01',
            'status_aktif' => true,
        ];
        if (Schema::hasColumn('anak_asuh', 'nomor_urut')) {
            $payload['nomor_urut'] = 99;
        }

        $child = AnakAsuh::create($payload);

        // Cabang lain dilarang menghapus
        $this->actingAs($adminCabangLain)
            ->delete(route('anak-asuh.destroy', $child))
            ->assertForbidden();

        $this->assertDatabaseHas('anak_asuh', [
            'id' => $child->id,
        ]);

        // Cabang pemilik asrama diizinkan menghapus
        $this->actingAs($adminCabangSendiri)
            ->delete(route('anak-asuh.destroy', $child))
            ->assertRedirect(route('anak-asuh.index'));

        $this->assertDatabaseMissing('anak_asuh', [
            'id' => $child->id,
        ]);
    }
}
