<?php

namespace App\Shared\Requests;

use App\Models\Mustahiq;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMustahiqRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Mustahiq::class) ?? false;
    }

    /**
     * Siapkan data sebelum divalidasi.
     * Field nomor_induk dibuat otomatis oleh server saat penyimpanan,
     * dan cabang dikunci sesuai asrama petugas cabang.
     */
    protected function prepareForValidation(): void
    {
        if ($this->user()?->isAdminCabang() && $this->user()?->asrama_id) {
            $this->merge([
                'asrama_id' => (int) $this->user()->asrama_id,
            ]);
        }

        if (blank($this->input('nomor_induk')) && $this->filled('nama_lengkap') && $this->filled('tanggal_masuk')) {
            $this->merge([
                'nomor_induk' => 'AUTO-GENERATED',
            ]);
        }
    }

    /**
     * Aturan validasi untuk penambahan data mustahiq baru.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'asrama_id' => ['required', 'integer', 'exists:asrama,id'],
            'nomor_induk' => ['required', 'string', 'max:50'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat' => ['required', 'string', 'max:1000'],
            'usia' => ['required', 'integer', 'min:0', 'max:150'],
            'golongan' => ['required', 'string', Rule::in(Mustahiq::GOLONGAN_OPTIONS)],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_keluar' => ['nullable', 'date', 'after_or_equal:tanggal_masuk'],
        ];
    }

    /**
     * Pesan kustom validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'asrama_id.required' => 'Pilihan asrama wajib dipilih.',
            'asrama_id.exists' => 'Asrama yang dipilih tidak valid atau belum terdaftar.',
            'nomor_induk.required' => 'Nomor induk mustahiq wajib diisi.',
            'nomor_induk.max' => 'Nomor induk tidak boleh melebihi 50 karakter.',
            'nama_lengkap.required' => 'Nama lengkap mustahiq wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap tidak boleh melebihi 255 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.max' => 'Alamat tidak boleh melebihi 1000 karakter.',
            'usia.required' => 'Usia wajib diisi.',
            'usia.integer' => 'Usia harus berupa angka.',
            'usia.min' => 'Usia minimal 0 tahun.',
            'usia.max' => 'Usia maksimal 150 tahun.',
            'golongan.required' => 'Golongan mustahiq wajib dipilih.',
            'golongan.in' => 'Golongan mustahiq yang dipilih tidak valid.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_keluar.date' => 'Format tanggal keluar tidak valid.',
            'tanggal_keluar.after_or_equal' => 'Tanggal keluar tidak boleh lebih awal dari tanggal masuk.',
        ];
    }
}
