<?php

namespace Tests\Unit;

use App\Support\Format;
use Tests\TestCase;

class FormatTest extends TestCase
{
    public function test_formats_rupiah_and_millions(): void
    {
        $this->assertSame('Rp 450.000.000', Format::rupiah(450_000_000));
        $this->assertSame('Rp 450 juta', Format::rupiahJuta(450_000_000));
        $this->assertSame('Rp 450,5 juta', Format::rupiahJuta(450_500_000));
    }

    public function test_formats_decimal_with_indonesian_separator(): void
    {
        $this->assertSame('0,900481', Format::desimal(0.900481, 6));
        $this->assertSame('86,54%', Format::persen(0.8654, 2));
    }

    public function test_formats_criterion_values_by_code(): void
    {
        $this->assertSame('Rp 450 juta', Format::nilaiKriteria('C1', 450_000_000, 'Rp'));
        $this->assertSame('410 km', Format::nilaiKriteria('C2', 410, 'km'));
        $this->assertSame('8 tahun', Format::nilaiKriteria('C3', 8, 'tahun'));
    }
}
