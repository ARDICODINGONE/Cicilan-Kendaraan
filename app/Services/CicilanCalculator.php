<?php

namespace App\Services;

class CicilanCalculator
{
    /**
     * Compute a candidate total hutang (total to be paid) using sane fallbacks.
     *
     * @param float|null $hargaMobil
     * @param float|null $uangMuka
     * @param float|null $nilaiCicilan
     * @param float|null $paketJumlahCicilan
     * @return float
     */
    public static function computeTotalHutang(?float $hargaMobil, ?float $uangMuka, ?float $nilaiCicilan, ?float $paketJumlahCicilan): float
    {
        $hargaMobil = $hargaMobil ?? 0.0;
        $uangMuka = $uangMuka ?? 0.0;
        $nilaiCicilan = $nilaiCicilan ?? 0.0;
        $paketJumlahCicilan = $paketJumlahCicilan ?? 0.0;

        // Prefer explicit Harga mobil minus Uang muka when provided and non-zero
        if ($hargaMobil > 0 && $uangMuka >= 0) {
            $candidate = $hargaMobil - $uangMuka;
            if ($candidate > 0) {
                return (float) $candidate;
            }
        }

        // If nilai cicilan looks like a per-installment value and paket jumlah exists
        if ($nilaiCicilan > 0 && $paketJumlahCicilan > 0) {
            $multiplied = $nilaiCicilan * $paketJumlahCicilan;
            // If multiplication gives a reasonable number, return it
            if ($multiplied > 0) {
                return (float) $multiplied;
            }
        }

        // Fallback: treat nilai cicilan as the total amount
        return (float) $nilaiCicilan;
    }

    /**
     * Compute remaining sisa harga given total hutang and already paid amount.
     *
     * @param float $totalHutang
     * @param float $paidSum
     * @return float
     */
    public static function computeSisaHarga(float $totalHutang, float $paidSum): float
    {
        $sisa = $totalHutang - $paidSum;
        return $sisa > 0 ? (float) $sisa : 0.0;
    }
}
