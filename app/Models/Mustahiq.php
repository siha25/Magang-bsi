<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mustahiq extends Model
{
    /**
     * Daftar delapan golongan mustahiq yang valid.
     *
     * @var list<string>
     */
    public const GOLONGAN_OPTIONS = [
        'Fakir',
        'Miskin',
        'Amil',
        "Mu'allaf",
        'Riqab',
        'Gharim',
        'Fisabilillah',
        'Ibnu Sabil',
    ];

    /**
     * Nama tabel database yang terkait dengan model.
     *
     * @var string
     */
    protected $table = 'mustahiq';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var list<string>
     */
    protected $fillable = [
        'asrama_id',
        'nomor_induk',
        'nama_lengkap',
        'jenis_kelamin',
        'alamat',
        'usia',
        'golongan',
        'tanggal_masuk',
        'tanggal_keluar',
    ];

    /**
     * Tipe data casting atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'usia' => 'integer',
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
        ];
    }

    /**
     * Relasi ke data asrama tempat mustahiq bernaung.
     *
     * @return BelongsTo<Asrama, $this>
     */
    public function asrama(): BelongsTo
    {
        return $this->belongsTo(Asrama::class, 'asrama_id');
    }

    /**
     * Scope pencarian mustahiq berdasarkan nomor induk atau nama lengkap.
     *
     * @param  Builder<Mustahiq>  $query
     * @return Builder<Mustahiq>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        $term = trim($keyword);

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nomor_induk', 'like', "%{$term}%")
                ->orWhere('nama_lengkap', 'like', "%{$term}%");
        });
    }

    /**
     * Scope penyaringan status aktif atau sudah keluar berdasarkan tanggal keluar.
     *
     * @param  Builder<Mustahiq>  $query
     * @return Builder<Mustahiq>
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'aktif' => $query->whereNull('tanggal_keluar'),
            'keluar' => $query->whereNotNull('tanggal_keluar'),
            default => $query,
        };
    }

    /**
     * Status aktif mustahiq berdasarkan ketiadaan tanggal keluar.
     */
    public function getIsAktifAttribute(): bool
    {
        return $this->tanggal_keluar === null;
    }

    /**
     * Label representasi jenis kelamin.
     */
    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
