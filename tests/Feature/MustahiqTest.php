<?php

namespace Tests\Feature;

use App\Models\Asrama;
use App\Models\Mustahiq;
use App\Models\User;
use App\Shared\Services\NomorIndukGenerator;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MustahiqTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role, ?int $asramaId = null): User
    {
        return User::create([
            'name' => 'Pengguna Uji Mustahiq',
            'email' => 'mustahiq-'.uniqid().'@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_aktif' => true,
            'asrama_id' => $asramaId,
        ]);
    }

    public function test_admin_pendik_and_all_cabang_can_access_mustahiq_while_manager_is_forbidden(): void
    {
        $this->get(route('mustahiq.index'))->assertRedirect('/login');

        $asramaA = Asrama::forceCreate([
            'kode_asrama' => 'ASR-980',
            'nama_asrama' => 'Asrama Uji Akses A',
            'status_aktif' => true,
        ]);
        $asramaB = Asrama::forceCreate([
            'kode_asrama' => 'ASR-989',
            'nama_asrama' => 'Asrama Uji Akses B',
            'status_aktif' => true,
        ]);

        // Manager tetap tidak boleh mengakses modul Data Mustahiq
        $manager = $this->createUser(User::ROLE_PIMPINAN_PUSAT);
        $this->actingAs($manager)->get(route('mustahiq.index'))->assertForbidden();
        $this->actingAs($manager)->get(route('pusat.dashboard'))
            ->assertOk()
            ->assertDontSee(__('Data Mustahiq'))
            ->assertDontSee(route('mustahiq.index'));

        // Staff Cabang melihat menu Data Anak Asuh & Data Mustahiq dan dapat mengelola mustahiq di cabangnya sendiri
        $staffCabang = $this->createUser(User::ROLE_ADMIN_CABANG, $asramaA->id);
        $this->actingAs($staffCabang)->get(route('cabang.dashboard'))
            ->assertOk()
            ->assertSee(route('anak-asuh.index'))
            ->assertSee(route('mustahiq.index'))
            ->assertSee(__('Data Mustahiq'));
        $this->actingAs($staffCabang)->get(route('mustahiq.index'))->assertOk()->assertSee('Manajemen Data Mustahiq');
        $this->actingAs($staffCabang)->get(route('mustahiq.create'))->assertOk();

        // Buat mustahiq melalui cabang (otomatis terkunci ke asrama A meski mencoba kirim asrama B)
        $this->actingAs($staffCabang)->post(route('mustahiq.store'), [
            'asrama_id' => $asramaB->id,
            'nama_lengkap' => 'Mustahiq Cabang A',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Cabang A No. 1',
            'usia' => 33,
            'golongan' => 'Fakir',
            'tanggal_masuk' => '2026-03-01',
        ])->assertRedirect(route('mustahiq.index'));

        $mustahiqCabangA = Mustahiq::where('nama_lengkap', 'Mustahiq Cabang A')->firstOrFail();
        $this->assertSame($asramaA->id, $mustahiqCabangA->asrama_id);

        // Staff Cabang A bisa detail & edit data cabangnya sendiri
        $this->actingAs($staffCabang)->get(route('mustahiq.show', $mustahiqCabangA))->assertOk();
        $this->actingAs($staffCabang)->get(route('mustahiq.edit', $mustahiqCabangA))->assertOk();

        // Staff Cabang A tidak boleh detail/edit data mustahiq milik cabang B
        $mustahiqCabangB = Mustahiq::create([
            'asrama_id' => $asramaB->id,
            'nomor_induk' => 'MB-2026-999',
            'nama_lengkap' => 'Mustahiq Cabang B',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Cabang B No. 2',
            'usia' => 45,
            'golongan' => 'Miskin',
            'tanggal_masuk' => '2026-03-01',
        ]);
        $this->actingAs($staffCabang)->get(route('mustahiq.show', $mustahiqCabangB))->assertForbidden();
        $this->actingAs($staffCabang)->get(route('mustahiq.edit', $mustahiqCabangB))->assertForbidden();
        $this->actingAs($staffCabang)->put(route('mustahiq.update', $mustahiqCabangB), [
            'asrama_id' => $asramaB->id,
            'nama_lengkap' => 'Manipulasi',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Manipulasi',
            'usia' => 45,
            'golongan' => 'Miskin',
            'tanggal_masuk' => '2026-03-01',
        ])->assertForbidden();

        // Admin Pendik tetap dapat melihat & mengakses seluruh data
        $adminPendik = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($adminPendik)->get(route('pusat.dashboard'))->assertOk()->assertSee(__('Data Mustahiq'));
        $this->actingAs($adminPendik)->get(route('mustahiq.index'))->assertOk()->assertSee('Manajemen Data Mustahiq');
        $this->actingAs($adminPendik)->get(route('mustahiq.show', $mustahiqCabangB))->assertOk();
    }

    public function test_mustahiq_validation_enforces_valid_fields_and_dates(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        $asrama = Asrama::forceCreate([
            'kode_asrama' => 'ASR-981',
            'nama_asrama' => 'Asrama Uji Validasi',
            'status_aktif' => true,
        ]);

        // Uji jenis kelamin tidak valid, golongan tidak valid, usia negatif, tanggal_keluar < tanggal_masuk
        $this->post(route('mustahiq.store'), [
            'asrama_id' => $asrama->id,
            'nama_lengkap' => 'Mustahiq Invalid',
            'jenis_kelamin' => 'X',
            'alamat' => 'Jl. Merdeka No. 2',
            'usia' => -5,
            'golongan' => 'BukanGolongan',
            'tanggal_masuk' => '2026-05-10',
            'tanggal_keluar' => '2026-05-01',
        ])->assertSessionHasErrors(['jenis_kelamin', 'usia', 'golongan', 'tanggal_keluar']);
    }

    public function test_mustahiq_preview_endpoint_and_automatic_nomor_induk(): void
    {
        $asramaA = Asrama::forceCreate([
            'kode_asrama' => 'ASR-984',
            'nama_asrama' => 'Asrama Preview A',
            'status_aktif' => true,
        ]);

        $manager = $this->createUser(User::ROLE_PIMPINAN_PUSAT);
        $this->actingAs($manager)
            ->getJson(route('mustahiq.preview-nomor-induk', [
                'nama_lengkap' => 'Ahmad Fakir',
                'tanggal_masuk' => '2026-02-01',
            ]))->assertForbidden();

        $staffCabang = $this->createUser(User::ROLE_ADMIN_CABANG, $asramaA->id);
        $this->actingAs($staffCabang)
            ->getJson(route('mustahiq.preview-nomor-induk', [
                'nama_lengkap' => 'Ahmad Fakir',
                'tanggal_masuk' => '2026-02-01',
            ]))->assertOk();

        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        $expectedUrut = app(NomorIndukGenerator::class)->getNextUrutan(false, Mustahiq::class);

        $this->getJson(route('mustahiq.preview-nomor-induk', [
            'nama_lengkap' => 'Ahmad Fakir',
            'tanggal_masuk' => '2026-02-01',
            'asrama_id' => $asramaA->id,
        ]))->assertOk()->assertJson([
            'success' => true,
            'nomor_induk' => sprintf('AF-2026-%03d', $expectedUrut),
            'nomor_urut' => $expectedUrut,
            'tahun' => 2026,
            'inisial' => 'AF',
        ]);
    }

    public function test_mustahiq_crud_detail_search_and_all_filters(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        $baseUrut = app(NomorIndukGenerator::class)->getNextUrutan(false, Mustahiq::class);

        $asramaA = Asrama::forceCreate([
            'kode_asrama' => 'ASR-982',
            'nama_asrama' => 'Asrama Mustahiq A',
            'status_aktif' => true,
        ]);
        $asramaB = Asrama::forceCreate([
            'kode_asrama' => 'ASR-983',
            'nama_asrama' => 'Asrama Mustahiq B',
            'status_aktif' => true,
        ]);

        // 1. Create mustahiq aktif (tanggal_keluar kosong, nomor induk otomatis meski field kosong)
        $this->post(route('mustahiq.store'), [
            'asrama_id' => $asramaA->id,
            'nama_lengkap' => 'Ahmad Fakir',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Melati No. 12, Karawang',
            'usia' => 42,
            'golongan' => "Mu'allaf",
            'tanggal_masuk' => '2026-02-01',
            'tanggal_keluar' => '',
        ])->assertRedirect(route('mustahiq.index'))->assertSessionHas('success');

        $m1 = Mustahiq::where('nama_lengkap', 'Ahmad Fakir')->firstOrFail();
        $expectedInduk1 = sprintf('AF-2026-%03d', $baseUrut);
        $this->assertSame($expectedInduk1, $m1->nomor_induk);
        $this->assertTrue($m1->is_aktif);
        $this->assertNull($m1->tanggal_keluar);

        // 2. Create mustahiq sudah keluar (urutan berlanjut & abaikan nomor_induk palsu dari client)
        $this->post(route('mustahiq.store'), [
            'asrama_id' => $asramaB->id,
            'nomor_induk' => 'FAKE-TAMPERED-999',
            'nama_lengkap' => 'Siti Miskin',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Anggrek No. 5, Bekasi',
            'usia' => 35,
            'golongan' => 'Gharim',
            'tanggal_masuk' => '2027-01-15',
            'tanggal_keluar' => '2027-06-30',
        ])->assertRedirect(route('mustahiq.index'))->assertSessionHas('success');

        $m2 = Mustahiq::where('nama_lengkap', 'Siti Miskin')->firstOrFail();
        $expectedInduk2 = sprintf('SM-2027-%03d', $baseUrut + 1);
        $this->assertSame($expectedInduk2, $m2->nomor_induk);
        $this->assertFalse($m2->is_aktif);

        // 3. Detail halaman menampilkan seluruh info termasuk alamat & tanggal masuk/keluar
        $this->get(route('mustahiq.show', $m1))
            ->assertOk()
            ->assertSee($expectedInduk1)
            ->assertSee('Ahmad Fakir')
            ->assertSee('Jl. Melati No. 12, Karawang')
            ->assertSee("Mu'allaf")
            ->assertSee('Asrama Mustahiq A')
            ->assertSee('Masih aktif');

        // 4. Pencarian nomor induk & nama lengkap
        $this->get(route('mustahiq.index', ['cari' => $expectedInduk1]))
            ->assertOk()
            ->assertSee('Ahmad Fakir')
            ->assertDontSee('Siti Miskin');

        $this->get(route('mustahiq.index', ['cari' => 'Siti Miskin']))
            ->assertOk()
            ->assertSee('Siti Miskin')
            ->assertDontSee('Ahmad Fakir');

        // 5. Filter Asrama, Jenis Kelamin, Golongan, dan Status (Aktif vs Sudah Keluar)
        $this->get(route('mustahiq.index', ['asrama_id' => $asramaA->id]))
            ->assertOk()
            ->assertSee('Ahmad Fakir')
            ->assertDontSee('Siti Miskin');

        $this->get(route('mustahiq.index', ['jenis_kelamin' => 'P']))
            ->assertOk()
            ->assertSee('Siti Miskin')
            ->assertDontSee('Ahmad Fakir');

        $this->get(route('mustahiq.index', ['golongan' => "Mu'allaf"]))
            ->assertOk()
            ->assertSee('Ahmad Fakir')
            ->assertDontSee('Siti Miskin');

        $this->get(route('mustahiq.index', ['status' => 'aktif', 'cari' => 'Ahmad Fakir']))
            ->assertOk()
            ->assertSee('Ahmad Fakir')
            ->assertDontSee('Siti Miskin');

        $this->get(route('mustahiq.index', ['status' => 'keluar', 'cari' => 'Siti Miskin']))
            ->assertOk()
            ->assertSee('Siti Miskin')
            ->assertDontSee('Ahmad Fakir');

        // 6. Edit data mustahiq (nomor induk tetap permanen meski request mengirim nilai baru)
        $this->get(route('mustahiq.edit', $m1))
            ->assertOk()
            ->assertSee('Jl. Melati No. 12, Karawang');

        $this->put(route('mustahiq.update', $m1), [
            'asrama_id' => $asramaB->id,
            'nomor_induk' => 'UBAH-MANUAL-001',
            'nama_lengkap' => 'Ahmad Fakir Diperbarui',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Baru No. 88',
            'usia' => 43,
            'golongan' => 'Ibnu Sabil',
            'tanggal_masuk' => '2026-02-01',
            'tanggal_keluar' => '2026-10-01',
        ])->assertRedirect(route('mustahiq.index'))->assertSessionHas('success');

        $m1->refresh();
        $this->assertSame($expectedInduk1, $m1->nomor_induk);
        $this->assertSame('Ahmad Fakir Diperbarui', $m1->nama_lengkap);
        $this->assertSame('Ibnu Sabil', $m1->golongan);
        $this->assertFalse($m1->is_aktif);

        // 7. Pastikan fitur hapus tidak tersedia (tombol Hapus tidak tampil & endpoint DELETE ditolak)
        $this->get(route('mustahiq.index'))
            ->assertOk()
            ->assertDontSee('Hapus Mustahiq');

        $this->get(route('mustahiq.show', $m1))
            ->assertOk()
            ->assertDontSee('Hapus Mustahiq');

        $this->delete('/mustahiq/'.$m1->id)->assertStatus(405);
    }
}
