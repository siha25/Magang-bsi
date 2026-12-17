<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\Asrama;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AsramaAnakAsuhUpdateTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role, ?int $asramaId = null): User
    {
        return User::create([
            'name' => 'Pengguna Uji',
            'email' => 'uji-'.uniqid().'@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_aktif' => true,
            'asrama_id' => $asramaId,
        ]);
    }

    public function test_asrama_crud_detail_and_safe_deletion(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        // 1. Halaman daftar & tambah asrama memiliki field Kode Asrama dan Nama Asrama terpisah, serta tanpa tombol Hapus di daftar
        $this->get(route('asrama.index'))
            ->assertOk()
            ->assertSee('Kode Asrama')
            ->assertSee('Nama Asrama')
            ->assertSee('Wilayah')
            ->assertSee('Alamat')
            ->assertSee('Penanggung Jawab')
            ->assertDontSee('Hapus Data Asrama');

        $this->get(route('asrama.create'))
            ->assertOk()
            ->assertSee('Kode Asrama')
            ->assertSee('Nama Asrama')
            ->assertDontSee('name="kode_asrama"', false);

        // 2. Tambah asrama baru
        $this->post(route('asrama.store'), [
            'nama_asrama' => 'Asrama Uji Terpadu',
            'wilayah' => 'Bogor',
            'alamat' => 'Jl. Kebun Raya No. 10, Bogor',
            'penanggung_jawab' => 'Ust. Ahmad Fauzi',
            'nomor_telepon' => '081234567890',
            'status_aktif' => '1',
        ])->assertRedirect(route('asrama.index'))->assertSessionHas('success');

        $asrama = Asrama::where('nama_asrama', 'Asrama Uji Terpadu')->firstOrFail();

        // 3. Halaman detail asrama menampilkan informasi lengkap
        $this->get(route('asrama.show', $asrama))
            ->assertOk()
            ->assertSee($asrama->kode_asrama)
            ->assertSee('Asrama Uji Terpadu')
            ->assertSee('Jl. Kebun Raya No. 10, Bogor')
            ->assertSee('Ust. Ahmad Fauzi')
            ->assertSee('081234567890')
            ->assertSee('Edit Asrama');

        // 4. Edit asrama menyimpan perubahan
        $this->get(route('asrama.edit', $asrama))
            ->assertOk()
            ->assertSee($asrama->kode_asrama)
            ->assertDontSee('name="kode_asrama"', false);

        $this->put(route('asrama.update', $asrama), [
            'nama_asrama' => 'Asrama Uji Terpadu Revisi',
            'wilayah' => 'Depok',
            'alamat' => 'Jl. Margonda Raya No. 25, Depok',
            'penanggung_jawab' => 'Ust. Salman Al Farisi',
            'nomor_telepon' => '081299998888',
            'status_aktif' => '1',
        ])->assertRedirect(route('asrama.index'))->assertSessionHas('success');

        $asrama->refresh();
        $this->assertSame('Asrama Uji Terpadu Revisi', $asrama->nama_asrama);
        $this->assertSame('Depok', $asrama->wilayah);
        $this->assertSame('Jl. Margonda Raya No. 25, Depok', $asrama->alamat);
        $this->assertSame('Ust. Salman Al Farisi', $asrama->penanggung_jawab);

        // 5. Hapus asrama yang tidak memiliki relasi berhasil
        $this->delete(route('asrama.destroy', $asrama))
            ->assertRedirect(route('asrama.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('asrama', ['id' => $asrama->id]);
    }

    public function test_asrama_cannot_be_deleted_when_linked_to_anak_asuh(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        $asrama = Asrama::forceCreate([
            'kode_asrama' => 'ASR-991',
            'nama_asrama' => 'Asrama Berrelasi',
            'status_aktif' => true,
        ]);

        AnakAsuh::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'AU-2026-991',
            'nama_lengkap' => 'Anak Relasi',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2026-01-10',
            'status_aktif' => true,
        ]);

        $this->from(route('asrama.index'))
            ->delete(route('asrama.destroy', $asrama))
            ->assertRedirect(route('asrama.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('asrama', ['id' => $asrama->id]);
    }

    public function test_anak_asuh_new_fields_validation_filter_edit_and_detail(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN_PUSAT);
        $this->actingAs($admin);

        $asrama = Asrama::forceCreate([
            'kode_asrama' => 'ASR-992',
            'nama_asrama' => 'Asrama Uji Anak Asuh',
            'wilayah' => 'Bandung',
            'status_aktif' => true,
        ]);

        // 1. Validasi status_anak dan tahun_keluar harus format 4 digit tahun
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $asrama->id,
            'nama_lengkap' => 'Santri Invalid',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SMP',
            'tanggal_masuk' => '2026-01-15',
            'status_anak' => 'Lainnya',
            'tahun_keluar' => '2026-05-01',
        ])->assertSessionHasErrors(['status_anak', 'tahun_keluar']);

        // 2. Tambah anak asuh dengan seluruh field baru
        $this->post(route('anak-asuh.store'), [
            'asrama_id' => $asrama->id,
            'nama_lengkap' => 'Zaidan Alamsyah',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Garut',
            'tanggal_lahir' => '2014-05-12',
            'alamat' => 'Kp. Sukamaju RT 02/04, Garut',
            'nama_ayah' => 'Bapak Hasan',
            'nama_ibu' => 'Ibu Aminah',
            'status_anak' => 'Yatim',
            'jenjang_pendidikan' => 'SMP',
            'kelas' => '7',
            'tanggal_masuk' => '2025-07-10',
            'tahun_keluar' => '',
            'status_aktif' => '1',
            'catatan' => 'Rajin mengaji',
        ])->assertRedirect(route('anak-asuh.index'))->assertSessionHas('success');

        $anakYatim = AnakAsuh::where('nama_lengkap', 'Zaidan Alamsyah')->firstOrFail();
        $this->assertSame('Yatim', $anakYatim->status_anak);
        $this->assertNull($anakYatim->tahun_keluar);
        $this->assertTrue($anakYatim->status_aktif);

        // Tambah data kedua dengan status Piatu dan ketiga Dhuafa
        AnakAsuh::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'NP-2026-992',
            'nama_lengkap' => 'Nadia Putri',
            'jenis_kelamin' => 'P',
            'status_anak' => 'Piatu',
            'jenjang_pendidikan' => 'SD',
            'tanggal_masuk' => '2025-07-10',
            'status_aktif' => true,
        ]);
        AnakAsuh::create([
            'asrama_id' => $asrama->id,
            'nomor_induk' => 'RD-2026-993',
            'nama_lengkap' => 'Rizki Dhuafa',
            'jenis_kelamin' => 'L',
            'status_anak' => 'Dhuafa',
            'jenjang_pendidikan' => 'SMA',
            'tanggal_masuk' => '2025-07-10',
            'status_aktif' => true,
        ]);

        // 3. Filter Status Anak (Yatim / Piatu / Dhuafa) benar-benar memfilter data
        $this->get(route('anak-asuh.index', ['status_anak' => 'Yatim', 'asrama_id' => $asrama->id]))
            ->assertOk()
            ->assertSee('Zaidan Alamsyah')
            ->assertDontSee('Nadia Putri')
            ->assertDontSee('Rizki Dhuafa');

        $this->get(route('anak-asuh.index', ['status_anak' => 'Piatu', 'asrama_id' => $asrama->id]))
            ->assertOk()
            ->assertSee('Nadia Putri')
            ->assertDontSee('Zaidan Alamsyah');

        $this->get(route('anak-asuh.index', ['status_anak' => 'Dhuafa', 'asrama_id' => $asrama->id]))
            ->assertOk()
            ->assertSee('Rizki Dhuafa')
            ->assertDontSee('Zaidan Alamsyah');

        // 4. Halaman detail anak asuh menampilkan seluruh field + relasi asrama
        $this->get(route('anak-asuh.show', $anakYatim))
            ->assertOk()
            ->assertSee('Zaidan Alamsyah')
            ->assertSee('Kp. Sukamaju RT 02/04, Garut')
            ->assertSee('Bapak Hasan')
            ->assertSee('Ibu Aminah')
            ->assertSee('Yatim')
            ->assertSee('Asrama Uji Anak Asuh');

        // 5. Form edit menampilkan data tersimpan & mampu mengisi maupun mengosongkan tahun keluar tanpa mengubah status aktif secara paksa
        $this->get(route('anak-asuh.edit', $anakYatim))
            ->assertOk()
            ->assertSee('Kp. Sukamaju RT 02/04, Garut')
            ->assertSee('Bapak Hasan')
            ->assertSee('Ibu Aminah');

        $this->put(route('anak-asuh.update', $anakYatim), [
            'asrama_id' => $asrama->id,
            'nomor_induk' => $anakYatim->nomor_induk,
            'nama_lengkap' => 'Zaidan Alamsyah',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Garut',
            'tanggal_lahir' => '2014-05-12',
            'alamat' => 'Jl. Baru No. 9, Bandung',
            'nama_ayah' => 'Bapak Hasan',
            'nama_ibu' => 'Ibu Aminah',
            'status_anak' => 'Piatu',
            'jenjang_pendidikan' => 'SMP',
            'kelas' => '8',
            'tanggal_masuk' => '2025-07-10',
            'tahun_keluar' => '2026',
            'status_aktif' => '1',
        ])->assertRedirect(route('anak-asuh.index'))->assertSessionHas('success');

        $anakYatim->refresh();
        $this->assertSame('Piatu', $anakYatim->status_anak);
        $this->assertSame(2026, $anakYatim->tahun_keluar);
        $this->assertTrue($anakYatim->status_aktif); // Status aktif tidak dipaksa berubah hanya karena tahun keluar diisi

        // Kosongkan tahun keluar kembali
        $this->put(route('anak-asuh.update', $anakYatim), [
            'asrama_id' => $asrama->id,
            'nomor_induk' => $anakYatim->nomor_induk,
            'nama_lengkap' => 'Zaidan Alamsyah',
            'jenis_kelamin' => 'L',
            'jenjang_pendidikan' => 'SMP',
            'status_anak' => 'Piatu',
            'tahun_keluar' => '',
            'status_aktif' => '1',
        ])->assertRedirect(route('anak-asuh.index'));

        $anakYatim->refresh();
        $this->assertNull($anakYatim->tahun_keluar);

        // Pastikan tombol Nonaktifkan/Aktifkan tidak ditampilkan di halaman daftar Anak Asuh
        $this->get(route('anak-asuh.index'))
            ->assertOk()
            ->assertDontSee('Nonaktifkan Anak Asuh')
            ->assertDontSee('Aktifkan Anak Asuh');
    }
}
