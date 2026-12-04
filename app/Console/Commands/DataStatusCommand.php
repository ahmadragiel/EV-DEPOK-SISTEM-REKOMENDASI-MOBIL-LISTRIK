<?php

namespace App\Console\Commands;

use App\Models\Kriteria;
use App\Models\Mobil;
use App\Services\KelayakanMobilService;
use Illuminate\Console\Command;

class DataStatusCommand extends Command
{
    protected $signature = 'ev:data-status {--json : Tampilkan status sebagai JSON}';

    protected $description = 'Periksa kelengkapan, kesegaran, dan kelayakan SAW data mobil listrik';

    public function handle(KelayakanMobilService $kelayakan): int
    {
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $mobils = Mobil::query()
            ->with(['penilaians', 'gambars', 'sumberData'])
            ->orderByRaw('kode_alternatif IS NULL, kode_alternatif ASC')
            ->orderBy('id')
            ->get();

        $rows = $mobils->map(function (Mobil $mobil) use ($kriteria, $kelayakan) {
            $alasan = $kelayakan->alasan($mobil, $kriteria);
            $kedaluwarsa = $mobil->kedaluwarsa_data;

            return [
                'kode' => $mobil->kode_label,
                'nama' => $mobil->nama_lengkap,
                'verifikasi' => $mobil->status_label,
                'harga' => $mobil->status_harga_label,
                'freshness' => $kedaluwarsa === null
                    ? 'Belum diisi'
                    : ($kedaluwarsa->isBefore(today()) ? 'Kedaluwarsa '.$kedaluwarsa->format('d-m-Y') : $kedaluwarsa->format('d-m-Y')),
                'galeri' => $mobil->gambars->count(),
                'sumber' => $mobil->sumberData->count(),
                'saw' => $alasan === [] ? 'Siap' : 'Tidak siap',
                'alasan' => implode(' ', $alasan),
            ];
        });

        $summary = [
            'total' => $mobils->count(),
            'aktif' => $mobils->where('is_aktif', true)->count(),
            'terverifikasi' => $mobils->where('status_verifikasi', 'terverifikasi')->count(),
            'harga_perlu_verifikasi' => $mobils->where('status_harga', 'perlu_verifikasi')->count(),
            'kedaluwarsa' => $mobils->filter(
                fn (Mobil $mobil) => $mobil->kedaluwarsa_data !== null && $mobil->kedaluwarsa_data->isBefore(today())
            )->count(),
            'tanpa_galeri' => $mobils->filter(fn (Mobil $mobil) => $mobil->gambars->isEmpty())->count(),
            'tanpa_sumber_atribut' => $mobils->filter(fn (Mobil $mobil) => $mobil->sumberData->isEmpty())->count(),
            'siap_saw' => $rows->where('saw', 'Siap')->count(),
            'kriteria_aktif' => $kriteria->count(),
            'total_bobot' => (float) $kriteria->sum('bobot'),
        ];

        if ($this->option('json')) {
            $this->line((string) json_encode([
                'ringkasan' => $summary,
                'mobil' => $rows->values(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return self::SUCCESS;
        }

        $this->info('EV Depok — status data katalog');
        $this->line('Total mobil: '.$summary['total']
            .' | Aktif: '.$summary['aktif']
            .' | Terverifikasi: '.$summary['terverifikasi']
            .' | Siap SAW: '.$summary['siap_saw']);
        $this->line('Harga perlu verifikasi: '.$summary['harga_perlu_verifikasi']
            .' | Kedaluwarsa: '.$summary['kedaluwarsa']
            .' | Tanpa galeri: '.$summary['tanpa_galeri']
            .' | Tanpa sumber atribut: '.$summary['tanpa_sumber_atribut']);
        $this->line('Kriteria aktif: '.$summary['kriteria_aktif']
            .' | Total bobot: '.number_format($summary['total_bobot'], 4, ',', '.'));

        $this->newLine();
        $this->table(
            ['Kode', 'Kendaraan', 'Verifikasi', 'Harga', 'Freshness', 'Galeri', 'Sumber', 'SAW', 'Alasan'],
            $rows->map(fn (array $row) => [
                $row['kode'],
                $row['nama'],
                $row['verifikasi'],
                $row['harga'],
                $row['freshness'],
                $row['galeri'],
                $row['sumber'],
                $row['saw'],
                $row['alasan'] !== '' ? $row['alasan'] : '-',
            ])->all()
        );

        return self::SUCCESS;
    }
}
