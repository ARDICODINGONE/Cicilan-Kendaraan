<?php

use PHPUnit\Framework\TestCase;
use App\Services\CicilanCalculator;

class CicilanCalculatorTest extends TestCase
{
    public function test_compute_total_prefers_harga_minus_uang_muka()
    {
        $total = CicilanCalculator::computeTotalHutang(100000000.0, 20000000.0, 3000000.0, 15.0);
        $this->assertEquals(80000000.0, $total);
    }

    public function test_compute_total_uses_nilai_mul_paket_when_harga_missing()
    {
        $total = CicilanCalculator::computeTotalHutang(null, null, 3000000.0, 15.0);
        $this->assertEquals(45000000.0, $total);
    }

    public function test_compute_total_fallback_to_nilai_cicilan()
    {
        $total = CicilanCalculator::computeTotalHutang(null, null, 33600000.0, null);
        $this->assertEquals(33600000.0, $total);
    }

    public function test_compute_sisa_harga_never_negative()
    {
        $sisa = CicilanCalculator::computeSisaHarga(33600000.0, 33600000.0);
        $this->assertEquals(0.0, $sisa);

        $sisa2 = CicilanCalculator::computeSisaHarga(33600000.0, 30000000.0);
        $this->assertEquals(3600000.0, $sisa2);
    }
}
