<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KegiatanHarian extends Model
{
    protected $table = 'kegiatan_harian';

    protected $fillable = [
        'asrama_id',
        'kategori_kegiatan_id',
        'tanggal_kegiatan',
        'kategori',
        'nama_kegiatan',
        'jam_mulai',
        'jam_selesai',
        'deskripsi',
        'jumlah_peserta',
        'foto_dokumentasi',
        'penginput_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'jumlah_peserta' => 'integer',
        ];
    }

    public function kategoriKegiatan(): BelongsTo
    {
        return $this->belongsTo(KategoriKegiatan::class, 'kategori_kegiatan_id');
    }

    public function asrama(): BelongsTo
    {
        return $this->belongsTo(Asrama::class, 'asrama_id');
    }

    public function penginput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penginput_id');
    }

    public function dokumentasi(): HasMany
    {
        return $this->hasMany(DokumentasiKegiatan::class, 'kegiatan_id')->orderBy('urutan');
    }

    public function scopeByRole(Builder $query): Builder
    {
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isAdminPusat()) {
            return $query;
        }

        if ($user->isPimpinanPusat()) {
            return $query;
        }

        if ($user->isAdminCabang()) {
            if (empty($user->asrama_id)) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('asrama_id', $user->asrama_id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function getKategoriLabelAttribute(): string
    {
        if ($this->relationLoaded('kategoriKegiatan') && $this->kategoriKegiatan) {
            return $this->kategoriKegiatan->nama;
        }

        return match ($this->kategori) {
            'belajar' => 'Belajar',
            'muhadhoroh' => 'Muhadhoroh',
            'olahraga' => 'Olahraga',
            'acara_donatur' => 'Acara Donatur',
            'bersih_bersih' => 'Bersih-bersih',
            default => ucfirst(str_replace('_', ' ', (string) $this->kategori)),
        };
    }

    public function getJamMulaiFormatAttribute(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function getJamSelesaiFormatAttribute(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (filled($this->foto_dokumentasi)) {
            if (str_starts_with((string) $this->foto_dokumentasi, 'http://') || str_starts_with((string) $this->foto_dokumentasi, 'https://')) {
                return $this->foto_dokumentasi;
            }

            if (! empty($this->id)) {
                return route('kegiatan-harian.legacy-foto', ['id' => $this->id]);
            }

            return '/storage/'.ltrim((string) $this->foto_dokumentasi, '/');
        }

        if ($this->relationLoaded('dokumentasi') && $this->dokumentasi->isNotEmpty()) {
            return $this->dokumentasi->first()?->url;
        }

        if (! empty($this->id)) {
            try {
                return $this->dokumentasi()->first()?->url;
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    public function getSemuaFotoAttribute(): array
    {
        $fotos = [];

        // 1. Jika relasi dokumentasi sudah di-eager-load dan memiliki data
        if ($this->relationLoaded('dokumentasi') && $this->dokumentasi->isNotEmpty()) {
            foreach ($this->dokumentasi as $dok) {
                $fotos[] = [
                    'id' => $dok->id,
                    'url' => $dok->url,
                    'nama' => $dok->nama_asli ?? ('Dokumentasi #'.($dok->urutan + 1)),
                    'ukuran' => $dok->ukuran_formatted,
                    'is_legacy' => false,
                ];
            }

            return $fotos;
        }

        // 2. Jika relasi belum dimuat tetapi model memiliki ID di DB
        if (! $this->relationLoaded('dokumentasi') && ! empty($this->id)) {
            try {
                $docs = $this->dokumentasi()->get();
                if ($docs->isNotEmpty()) {
                    foreach ($docs as $dok) {
                        $fotos[] = [
                            'id' => $dok->id,
                            'url' => $dok->url,
                            'nama' => $dok->nama_asli ?? ('Dokumentasi #'.($dok->urutan + 1)),
                            'ukuran' => $dok->ukuran_formatted,
                            'is_legacy' => false,
                        ];
                    }

                    return $fotos;
                }
            } catch (\Throwable) {
                // Abaikan jika tabel dokumentasi_kegiatan belum dimigrasi
            }
        }

        // 3. Fallback foto historis (legacy) tanpa duplikasi
        if (filled($this->foto_dokumentasi)) {
            $fotos[] = [
                'id' => null,
                'url' => $this->foto_url,
                'nama' => 'Foto Dokumentasi',
                'ukuran' => null,
                'is_legacy' => true,
            ];
        }

        return $fotos;
    }

    public function getHasFotoAttribute(): bool
    {
        if (filled($this->foto_dokumentasi)) {
            return true;
        }

        return $this->relationLoaded('dokumentasi')
            ? $this->dokumentasi->isNotEmpty()
            : $this->dokumentasi()->exists();
    }
}
