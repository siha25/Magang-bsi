<?php

namespace App\Shared\Services;

use App\Models\AnakAsuh;
use App\Models\Mustahiq;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;

class NomorIndukGenerator
{
    /**
     * Ekstrak 2 huruf inisial kapital dari nama lengkap anak asuh.
     * Contoh: "Muhammad Ilham" -> "MI", "Abid" -> "AB".
     *
     * @throws InvalidArgumentException
     */
    public function extractInisialNama(string $namaLengkap): string
    {
        $ascii = Str::ascii(trim($namaLengkap));
        if (preg_match_all('/[a-zA-Z]+/', $ascii, $matches) !== 1 && empty($matches[0])) {
            throw new InvalidArgumentException('Nama lengkap anak asuh wajib diisi minimal 1 huruf untuk membentuk inisial nomor induk.');
        }

        $words = array_values(array_filter($matches[0]));
        if (empty($words)) {
            throw new InvalidArgumentException('Nama lengkap anak asuh wajib diisi minimal 1 huruf untuk membentuk inisial nomor induk.');
        }

        if (count($words) >= 2) {
            return strtoupper($words[0][0].$words[1][0]);
        }

        $firstWord = strtoupper($words[0]);
        if (strlen($firstWord) >= 2) {
            return substr($firstWord, 0, 2);
        }

        return $firstWord.$firstWord;
    }

    /**
     * Ekstrak tahun penuh (4 digit) dan 2 digit tahun (YY) dari tanggal masuk asrama.
     *
     * @return array{0: int, 1: string} [tahunPenuh, yy]
     *
     * @throws InvalidArgumentException
     */
    public function extractTahunMasuk(string|DateTimeInterface|null $tanggalMasuk): array
    {
        if (blank($tanggalMasuk)) {
            throw new InvalidArgumentException('Tanggal masuk asrama wajib diisi.');
        }

        try {
            $carbon = $tanggalMasuk instanceof DateTimeInterface
                ? Carbon::instance($tanggalMasuk)
                : Carbon::parse($tanggalMasuk);

            $year = (int) $carbon->format('Y');
            $yy = $carbon->format('y');

            return [$year, $yy];
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Format tanggal masuk asrama tidak valid.');
        }
    }

    /**
     * Format string nomor induk dengan pola INISIAL-TAHUN-URUTAN.
     * Contoh: AB-2026-001, MI-2026-005.
     * Urutan menggunakan minimal 3 digit (001-999) dan otomatis melebar jika >= 1000.
     */
    public function formatNomorInduk(string $inisial, int $tahunMasuk, int $nomorUrut): string
    {
        $cleanInisial = strtoupper(trim($inisial));

        return sprintf('%s-%04d-%03d', $cleanInisial, $tahunMasuk, $nomorUrut);
    }

    /**
     * Dapatkan nomor urut global berikutnya berdasarkan MAX(urutan) + 1 dari tabel target.
     * BUKAN menggunakan count() dan tidak direset per tahun agar urutan terus berlanjut meski tahun masuk berbeda atau ada data yang dihapus.
     *
     * @param  class-string<AnakAsuh|Mustahiq>  $modelClass
     */
    public function getNextUrutan(bool $withLock = false, string $modelClass = AnakAsuh::class): int
    {
        $tableName = (new $modelClass)->getTable();

        // 1. Periksa nomor_induk seluruh entitas pada tabel target yang berformat *-NNN di bagian akhir
        $indukQuery = $modelClass::query();

        if ($withLock) {
            $indukQuery->lockForUpdate();
        }

        $existingIndukList = $indukQuery->pluck('nomor_induk');
        $highestFromInduk = 0;

        foreach ($existingIndukList as $induk) {
            $trimmed = trim((string) $induk);
            if (preg_match('/^[A-Za-z]+-\d{4}-(\d+)$/', $trimmed, $matches) === 1) {
                $highestFromInduk = max($highestFromInduk, (int) $matches[1]);
            }
        }

        // 2. Periksa juga kolom nomor_urut bila tersedia pada tabel target
        $maxFromCol = 0;
        if (Schema::hasColumn($tableName, 'nomor_urut')) {
            $colQuery = $modelClass::query();

            if ($withLock) {
                $colQuery->lockForUpdate();
            }

            $maxFromCol = (int) $colQuery->max('nomor_urut');
        }

        return max($maxFromCol, $highestFromInduk) + 1;
    }

    /**
     * Buat pratinjau nomor induk untuk kebutuhan antarmuka (frontend).
     *
     * @param  class-string<AnakAsuh|Mustahiq>  $modelClass
     * @return array{nomor_induk: string, nomor_urut: int, tahun: int, inisial: string}
     */
    public function preview(string $namaLengkap, string|DateTimeInterface $tanggalMasuk, string $modelClass = AnakAsuh::class): array
    {
        $inisial = $this->extractInisialNama($namaLengkap);
        [$tahunPenuh] = $this->extractTahunMasuk($tanggalMasuk);

        $nextUrut = $this->getNextUrutan(false, $modelClass);
        $nomorInduk = $this->formatNomorInduk($inisial, $tahunPenuh, $nextUrut);

        while ($modelClass::where('nomor_induk', $nomorInduk)->exists()) {
            $nextUrut++;
            $nomorInduk = $this->formatNomorInduk($inisial, $tahunPenuh, $nextUrut);
        }

        return [
            'nomor_induk' => $nomorInduk,
            'nomor_urut' => $nextUrut,
            'tahun' => $tahunPenuh,
            'inisial' => $inisial,
        ];
    }

    /**
     * Hitung ulang dan pastikan nomor induk final aman dari race condition (locking transaksi server).
     * Nilai dari browser tidak dipercaya, nomor dihitung langsung di dalam transaksi database.
     *
     * @param  class-string<AnakAsuh|Mustahiq>  $modelClass
     * @return array{nomor_induk: string, nomor_urut: int}
     */
    public function generateForCreation(string $namaLengkap, string|DateTimeInterface $tanggalMasuk, string $modelClass = AnakAsuh::class): array
    {
        $inisial = $this->extractInisialNama($namaLengkap);
        [$tahunPenuh] = $this->extractTahunMasuk($tanggalMasuk);

        $nextUrut = $this->getNextUrutan(true, $modelClass);
        $nomorInduk = $this->formatNomorInduk($inisial, $tahunPenuh, $nextUrut);

        // Safety loop ganda: jika nomor induk masih bentrok, increment urutan hingga benar-benar unik
        while ($modelClass::where('nomor_induk', $nomorInduk)->exists()) {
            $nextUrut++;
            $nomorInduk = $this->formatNomorInduk($inisial, $tahunPenuh, $nextUrut);
        }

        return [
            'nomor_induk' => $nomorInduk,
            'nomor_urut' => $nextUrut,
        ];
    }
}
