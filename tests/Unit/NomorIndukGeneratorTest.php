<?php

namespace Tests\Unit;

use App\Shared\Services\NomorIndukGenerator;
use Carbon\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class NomorIndukGeneratorTest extends TestCase
{
    private NomorIndukGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->generator = new NomorIndukGenerator;
    }

    public function test_extract_inisial_nama(): void
    {
        $this->assertSame('MI', $this->generator->extractInisialNama('Muhammad Ilham'));
        $this->assertSame('MH', $this->generator->extractInisialNama('Muhammad Helmi Basyar'));
        $this->assertSame('AN', $this->generator->extractInisialNama('Adhyastha Naufal'));
        $this->assertSame('DB', $this->generator->extractInisialNama('Dimas Bilan Alfarizi'));
        $this->assertSame('AB', $this->generator->extractInisialNama('Abid'));
        $this->assertSame('AA', $this->generator->extractInisialNama('A'));
    }

    public function test_extract_inisial_nama_throws_exception_on_invalid_input(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->generator->extractInisialNama('12345---');
    }

    public function test_extract_tahun_masuk(): void
    {
        [$tahun, $yy] = $this->generator->extractTahunMasuk('2026-11-17');
        $this->assertSame(2026, $tahun);
        $this->assertSame('26', $yy);

        [$tahun27, $yy27] = $this->generator->extractTahunMasuk(Carbon::create(2027, 1, 15));
        $this->assertSame(2027, $tahun27);
        $this->assertSame('27', $yy27);
    }

    public function test_extract_tahun_masuk_throws_exception_on_blank(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->generator->extractTahunMasuk(null);
    }

    public function test_format_nomor_induk_standard_three_digits(): void
    {
        $this->assertSame('AB-2026-001', $this->generator->formatNomorInduk('AB', 2026, 1));
        $this->assertSame('MH-2026-002', $this->generator->formatNomorInduk('mh', 2026, 2));
        $this->assertSame('MI-2023-009', $this->generator->formatNomorInduk('MI', 2023, 9));
        $this->assertSame('MI-2026-010', $this->generator->formatNomorInduk('MI', 2026, 10));
        $this->assertSame('MI-2026-999', $this->generator->formatNomorInduk('MI', 2026, 999));
    }

    public function test_format_nomor_induk_widens_cleanly_when_exceeding_999(): void
    {
        $this->assertSame('MI-2026-1000', $this->generator->formatNomorInduk('MI', 2026, 1000));
        $this->assertSame('MI-2026-1500', $this->generator->formatNomorInduk('MI', 2026, 1500));
    }
}
