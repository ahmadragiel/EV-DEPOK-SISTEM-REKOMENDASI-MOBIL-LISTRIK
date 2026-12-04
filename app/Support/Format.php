<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Format
{
    public static function rupiah(float|int|string|null $value, int $decimals = 0): string
    {
        return 'Rp '.number_format((float) $value, $decimals, ',', '.');
    }

    public static function rupiahJuta(float|int|string|null $value): string
    {
        $juta = (float) $value / 1_000_000;
        $decimals = abs($juta - round($juta)) < 0.0001 ? 0 : 1;

        return 'Rp '.number_format($juta, $decimals, ',', '.').' juta';
    }

    public static function angka(float|int|string|null $value, int $decimals = 0): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }

    public static function desimal(float|int|string|null $value, int $decimals = 6): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }

    public static function persen(float|int|string|null $value, int $decimals = 2): string
    {
        return number_format((float) $value * 100, $decimals, ',', '.').'%';
    }

    public static function nilaiKriteria(string $kode, float|int|string|null $value, ?string $satuan = null): string
    {
        if ($kode === 'C1') {
            return self::rupiahJuta($value);
        }

        $decimals = abs((float) $value - round((float) $value)) < 0.0001 ? 0 : 2;
        $number = self::angka($value, $decimals);

        return trim($number.' '.($satuan ?? ''));
    }

    public static function tanggal(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return 'Belum diverifikasi';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
    }

    public static function tanggalWaktu(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y, H.i').' WIB';
    }
}
