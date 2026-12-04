<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    private const AKSES = '2026-11-29';

    public function run(): void
    {
        $criteria = Kriteria::query()->pluck('id', 'kode');
        $cars = Mobil::query()->get()->keyBy('kode_alternatif');

        foreach ($this->rows() as $kodeMobil => $row) {
            $mobil = $cars->get($kodeMobil);

            if (! $mobil) {
                continue;
            }

            foreach ($row as $kodeKriteria => $data) {
                $kriteriaId = $criteria->get($kodeKriteria);

                if (! $kriteriaId) {
                    continue;
                }

                Penilaian::query()->updateOrCreate(
                    ['mobil_id' => $mobil->id, 'kriteria_id' => $kriteriaId],
                    [
                        'nilai' => $data['nilai'],
                        'sumber_data' => $data['sumber'],
                        'url_sumber' => $data['url'],
                        'tanggal_verifikasi' => $data['status'] === 'terverifikasi' ? ($data['tanggal_verifikasi'] ?? self::AKSES) : null,
                        'catatan' => $data['catatan'] ?? null,
                        'status_verifikasi' => $data['status'],
                    ]
                );
            }
        }
    }

    /**
     * @return array<string, array<string, array{nilai: int|float, sumber: string, url: string, status: string, catatan?: string, tanggal_verifikasi?: string}>>
     */
    private function rows(): array
    {
        $wulingBinguo = 'https://wuling.id/id/binguo-ev';
        $wulingBinguoPrice = 'https://wuling.arista-group.co.id/produk/new-binguo-ev-jakarta/';
        $wulingPriceArticle = 'https://wuling.id/id/blog/lifestyle/harga-mobil-listrik-wuling-kelebihan-masing-masing';
        $wulingCloud = 'https://wuling.id/id/cloud-ev';
        $wulingService = 'https://wuling.id/id/purna-jual';
        $wulingDealer = 'https://wuling.id/id/dealer/depok';
        $cheryE5 = 'https://chery.co.id/id/model/bev/tipe/chery-e5';
        $cheryCharge = 'https://chery.co.id/en/tips-and-tricks/ac-vs-dc-charging';
        $cheryWarranty = 'https://chery.co.id/id/news/the-futuristic-reborn-chery-c5-dan-e5-resmi-menyapa-publik-tanah-air';
        $cheryDealer = 'https://chery.co.id/id/dealer?city_id=3276';
        $hyundaiSpec = 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification';
        $hyundaiPrice = 'https://www.hyundai.com/id/id/build-a-car/build-and-price/build-and-price-steps?productCode=ioniq5';
        $hyundaiBrochure = 'https://www.hyundai.com/content/dam/hyundai/id/id/images/local/hyundai-indonesia/brochure/ioniq-5/IONIQ5_Brochure_Jan-2025.pdf';
        $hyundaiDealer = 'https://www.hyundai.com/id/id/myhyundaicare/pembelian/dealer-hyundai';

        return [
            'BINGUO-LITE' => [
                'C1' => [
                    'nilai' => 318_000_000,
                    'sumber' => 'Wuling Arista — New BinguoEV Lite Jakarta; publikasi harga Wuling',
                    'url' => $wulingBinguoPrice,
                    'status' => 'terverifikasi',
                    'catatan' => 'Harga OTR Jakarta Rp318.000.000 untuk New BinguoEV Lite non-MY26. New BinguoEV Lite MY26 Rp289.000.000 adalah varian terpisah dan tidak dipakai. Pembanding: '.$wulingPriceArticle,
                    'tanggal_verifikasi' => '2026-12-04',
                ],
                'C2' => [
                    'nilai' => 333,
                    'sumber' => 'Wuling Indonesia — halaman produk New BinguoEV',
                    'url' => $wulingBinguo,
                    'status' => 'terverifikasi',
                    'catatan' => 'Klaim 333 km memakai standar CLTC; tidak dikonversi ke WLTP.',
                ],
                'C3' => [
                    'nilai' => 3,
                    'sumber' => 'Wuling Indonesia — halaman purna jual',
                    'url' => $wulingService,
                    'status' => 'terverifikasi',
                    'catatan' => 'Garansi kendaraan 3 tahun/100.000 km. Komponen inti EV memiliki ketentuan terpisah.',
                ],
                'C4' => [
                    'nilai' => 5,
                    'sumber' => 'Wuling Indonesia — dealer Depok',
                    'url' => $wulingDealer,
                    'status' => 'terverifikasi',
                    'catatan' => 'Dua dealer resmi di area Depok/Cibubur; skor 5 dari rubrik C4.',
                ],
                'C5' => [
                    'nilai' => 35,
                    'sumber' => 'Wuling Indonesia — halaman produk New BinguoEV',
                    'url' => $wulingBinguo,
                    'status' => 'terverifikasi',
                    'catatan' => 'DC 30–80% ±35 menit. Daya charger DC tidak dicantumkan resmi sehingga tidak diisi.',
                ],
            ],
            'CLOUD-LITE' => [
                'C1' => [
                    'nilai' => 415_000_000,
                    'sumber' => 'Wuling Indonesia — halaman produk New Cloud EV',
                    'url' => $wulingCloud,
                    'status' => 'terverifikasi',
                    'catatan' => 'Harga New Cloud EV Lite non-SE. SE Lite Rp299.000.000 adalah varian terpisah.',
                ],
                'C2' => [
                    'nilai' => 460,
                    'sumber' => 'Wuling Indonesia — halaman produk New Cloud EV',
                    'url' => $wulingCloud,
                    'status' => 'terverifikasi',
                    'catatan' => 'Klaim 460 km memakai standar CLTC; tidak dikonversi ke WLTP.',
                ],
                'C3' => [
                    'nilai' => 3,
                    'sumber' => 'Wuling Indonesia — halaman purna jual',
                    'url' => $wulingService,
                    'status' => 'terverifikasi',
                    'catatan' => 'Garansi kendaraan 3 tahun/100.000 km. Komponen inti EV memiliki ketentuan terpisah.',
                ],
                'C4' => [
                    'nilai' => 5,
                    'sumber' => 'Wuling Indonesia — dealer Depok',
                    'url' => $wulingDealer,
                    'status' => 'terverifikasi',
                    'catatan' => 'Dua dealer resmi di area Depok/Cibubur; skor 5 dari rubrik C4.',
                ],
                'C5' => [
                    'nilai' => 30,
                    'sumber' => 'Wuling Indonesia — halaman produk New Cloud EV',
                    'url' => $wulingCloud,
                    'status' => 'terverifikasi',
                    'catatan' => 'DC 30–80% ±30 menit. Daya charger DC tidak dicantumkan resmi sehingga tidak diisi.',
                ],
            ],
            'CHERY-E5' => [
                'C1' => [
                    'nilai' => 419_900_000,
                    'sumber' => 'Chery Indonesia — halaman produk Chery E5',
                    'url' => $cheryE5,
                    'status' => 'terverifikasi',
                    'catatan' => 'Harga berlaku Rp419.900.000. Harga peluncuran Rp399.900.000 disimpan sebagai riwayat.',
                ],
                'C2' => [
                    'nilai' => 430,
                    'sumber' => 'Chery Indonesia — halaman produk Chery E5',
                    'url' => $cheryE5,
                    'status' => 'terverifikasi',
                    'catatan' => 'Klaim 430 km memakai standar WLTP. Klaim 505 km NEDC disimpan terpisah dan tidak digabung.',
                ],
                'C3' => [
                    'nilai' => 6,
                    'sumber' => 'Chery Indonesia — artikel peluncuran Chery C5 dan E5',
                    'url' => $cheryWarranty,
                    'status' => 'terverifikasi',
                    'catatan' => 'Garansi kendaraan 6 tahun/160.000 km; garansi baterai 8 tahun/180.000 km ditampilkan terpisah.',
                ],
                'C4' => [
                    'nilai' => 5,
                    'sumber' => 'Chery Indonesia — halaman dealer',
                    'url' => $cheryDealer,
                    'status' => 'terverifikasi',
                    'catatan' => 'Tiga dealer resmi di Depok, Cinere, dan Parung; skor 5 dari rubrik C4.',
                ],
                'C5' => [
                    'nilai' => 28,
                    'sumber' => 'Chery Indonesia — panduan pengisian AC vs DC',
                    'url' => $cheryCharge,
                    'status' => 'terverifikasi',
                    'catatan' => 'DC 30–80% 28 menit. Daya puncak DC belum dicantumkan resmi sehingga tidak diisi.',
                ],
            ],
            'IONIQ5-PRIME-LR' => [
                'C1' => [
                    'nilai' => 851_500_000,
                    'sumber' => 'Hyundai Indonesia — Build and Price IONIQ 5',
                    'url' => $hyundaiPrice,
                    'status' => 'terverifikasi',
                    'catatan' => 'Harga Prime Long Range Rp851.500.000.',
                ],
                'C2' => [
                    'nilai' => 481,
                    'sumber' => 'Hyundai Indonesia — brosur IONIQ 5 Januari 2025',
                    'url' => $hyundaiBrochure,
                    'status' => 'terverifikasi',
                    'catatan' => 'Klaim 481 km memakai standar WLTP.',
                ],
                'C3' => [
                    'nilai' => 3,
                    'sumber' => 'Hyundai Indonesia — brosur IONIQ 5 Januari 2025',
                    'url' => $hyundaiBrochure,
                    'status' => 'terverifikasi',
                    'catatan' => 'Garansi kendaraan 3 tahun/100.000 km; garansi baterai 8 tahun/160.000 km ditampilkan terpisah.',
                ],
                'C4' => [
                    'nilai' => 5,
                    'sumber' => 'Hyundai Indonesia — dealer Hyundai',
                    'url' => $hyundaiDealer,
                    'status' => 'terverifikasi',
                    'catatan' => 'Tiga dealer resmi di area Depok; skor 5 dari rubrik C4.',
                ],
                'C5' => [
                    'nilai' => 18,
                    'sumber' => 'Hyundai Indonesia — brosur IONIQ 5 Januari 2025',
                    'url' => $hyundaiBrochure,
                    'status' => 'terverifikasi',
                    'catatan' => 'DC 10–80% sekitar 18 menit pada charger 350 kW. Pada charger 50 kW, brosur mencantumkan sekitar 57 menit; angka tidak disetarakan.',
                ],
            ],
        ];
    }
}
