<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Mobil;
use App\Models\MobilHargaRiwayat;
use App\Models\MobilSumberData;
use Illuminate\Database\Seeder;

class MobilSeeder extends Seeder
{
    private const AKSES = '2026-11-29';

    public function run(): void
    {
        $adminId = Admin::query()->value('id');

        foreach ($this->mobil() as $data) {
            $sumber = $data['sumber'];
            $hargaRiwayat = $data['harga_riwayat'];
            $galeri = $data['galeri'];
            unset($data['sumber'], $data['harga_riwayat'], $data['galeri']);

            $mobil = Mobil::query()->updateOrCreate(
                ['kode_alternatif' => $data['kode_alternatif']],
                $data + ['admin_id' => $adminId, 'is_aktif' => true]
            );

            $mobil->sumberData()->delete();
            foreach ($sumber as $item) {
                $mobil->sumberData()->create($item + ['tanggal_akses' => self::AKSES]);
            }

            foreach ($hargaRiwayat as $item) {
                $mobil->hargaRiwayats()->updateOrCreate(
                    [
                        'harga' => $item['harga'],
                        'tanggal' => $item['tanggal'],
                        'kota' => $item['kota'] ?? null,
                    ],
                    $item
                );
            }

            $mobil->gambars()->where('path', 'images/mobil/placeholder-ev.svg')->delete();
            $punyaUtama = $mobil->gambars()->where('is_utama', true)->exists();

            foreach ($galeri as $urutan => $item) {
                $gambar = $mobil->gambars()->firstOrNew(['path' => $item['path']]);
                $gambar->fill($item + ['urutan' => $urutan + 1]);

                if (! $gambar->exists && ! $punyaUtama && $urutan === 0) {
                    $gambar->is_utama = true;
                }

                $gambar->save();
            }

            if (! $mobil->gambars()->where('is_utama', true)->exists()) {
                $mobil->gambars()->orderBy('urutan')->first()?->update(['is_utama' => true]);
            }

            $pathUtama = $mobil->gambars()->where('is_utama', true)->value('path');
            if ($pathUtama && (! $mobil->gambar || $mobil->gambar === 'images/mobil/placeholder-ev.svg')) {
                $mobil->update(['gambar' => $pathUtama]);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mobil(): array
    {
        return [
            [
                'kode_alternatif' => 'BINGUO-LITE',
                'merek' => 'Wuling',
                'model' => 'New BinguoEV',
                'varian' => 'Lite',
                'slug' => 'wuling-new-binguoev-lite',
                'harga' => 318_000_000,
                'status_harga' => 'terverifikasi',
                'tanggal_harga' => '2026-12-04',
                'kota_harga' => 'Jakarta',
                'jarak_tempuh' => 333,
                'standar_jarak' => 'CLTC',
                'kapasitas_baterai' => 31.9,
                'tipe_baterai' => 'LFP',
                'daya_motor_kw' => 50,
                'torsi_nm' => 125,
                'penggerak' => 'FWD',
                'garansi_kendaraan_tahun' => 3,
                'garansi_kendaraan_km' => 100_000,
                'waktu_pengisian' => 35,
                'dc_soc_mulai' => 30,
                'dc_soc_akhir' => 80,
                'dc_daya_kw' => null,
                'waktu_pengisian_ac_jam' => 5.5,
                'konektor' => 'GB/T',
                'catatan_pengisian' => 'DC 30–80% ±35 menit; AC 20–100% ±5,5 jam. Daya charger DC mengikuti konfigurasi konektor GB/T.',
                'standar_pengisian' => 'GB/T',
                'panjang_mm' => 3950,
                'lebar_mm' => 1708,
                'tinggi_mm' => 1580,
                'jarak_sumbu_mm' => 2560,
                'kapasitas_kursi' => 4,
                'layanan_gratis' => 'Servis berkala gratis s.d. 100.000 km / 3 tahun',
                'bantuan_darurat' => 'ERA roadside assistance untuk kendaraan di bawah 3 tahun',
                'skor_layanan' => 5,
                'jumlah_dealer_depok' => 2,
                'catatan_layanan' => 'Arista Depok, Jl. RA Kartini No. 46, Kota Depok; Prima Cibubur, Jl. Transyogi No. 18, Cibubur.',
                'deskripsi' => 'New BinguoEV Lite adalah varian termurah BinguoEV dengan baterai LFP 31,9 kWh. Harga OTR Jakarta Rp318.000.000 berlaku untuk New BinguoEV Lite non-MY26; New BinguoEV Lite MY26 Rp289.000.000 adalah varian terpisah dan tidak dicampurkan ke record ini.',
                'sumber_data' => 'Wuling Arista — New BinguoEV Lite Jakarta; Wuling Indonesia — publikasi harga dan data produk',
                'url_sumber' => 'https://wuling.arista-group.co.id/produk/new-binguo-ev-jakarta/',
                'sumber_utama' => 'Wuling Indonesia — New BinguoEV',
                'url_sumber_utama' => 'https://wuling.id/id/binguo-ev',
                'tanggal_akses' => '2026-11-29',
                'tanggal_verifikasi' => '2026-12-04',
                'terakhir_diperiksa' => '2026-12-04',
                'kedaluwarsa_data' => '2027-02-28',
                'catatan_data' => 'Harga aktif Rp318.000.000 OTR Jakarta untuk New BinguoEV Lite non-MY26, dikonfirmasi dealer Wuling Arista dan publikasi harga Wuling pada 4 Desember 2026. Harga New BinguoEV Lite MY26 Rp289.000.000 tidak dipakai karena variannya berbeda.',
                'catatan_verifikasi' => 'Spesifikasi, dimensi, garansi, dan layanan terverifikasi dari sumber resmi. Harga New BinguoEV Lite non-MY26 Rp318.000.000 OTR Jakarta terverifikasi; harga MY26 dicatat sebagai varian terpisah.',
                'status_verifikasi' => 'terverifikasi',
                'sumber' => [
                    ['atribut' => 'harga', 'nilai' => 'Rp318.000.000 OTR Jakarta — New BinguoEV Lite non-MY26', 'nama_sumber' => 'Wuling Arista — New BinguoEV Lite Jakarta; publikasi harga Wuling', 'url' => 'https://wuling.arista-group.co.id/produk/new-binguo-ev-jakarta/', 'tanggal_akses' => '2026-12-04', 'status' => 'terverifikasi', 'catatan' => 'Harga OTR Jakarta untuk New BinguoEV Lite non-MY26. New BinguoEV Lite MY26 Rp289.000.000 adalah varian terpisah. Pembanding publikasi: https://wuling.id/id/blog/lifestyle/harga-mobil-listrik-wuling-kelebihan-masing-masing'],
                    ['atribut' => 'jarak_tempuh', 'nilai' => '333 km CLTC', 'nama_sumber' => 'Wuling Indonesia — New BinguoEV', 'url' => 'https://wuling.id/id/binguo-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'baterai', 'nilai' => '31,9 kWh LFP', 'nama_sumber' => 'Wuling Indonesia — New BinguoEV', 'url' => 'https://wuling.id/id/binguo-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'motor', 'nilai' => '50 kW, 125 Nm', 'nama_sumber' => 'Wuling Indonesia — New BinguoEV', 'url' => 'https://wuling.id/id/binguo-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'pengisian_dc', 'nilai' => '30–80% ±35 menit', 'nama_sumber' => 'Wuling Indonesia — New BinguoEV', 'url' => 'https://wuling.id/id/binguo-ev', 'status' => 'terverifikasi', 'catatan' => 'Halaman resmi tidak mencantumkan daya charger DC secara eksplisit.'],
                    ['atribut' => 'dimensi', 'nilai' => '3.950 × 1.708 × 1.580 mm; wheelbase 2.560 mm', 'nama_sumber' => 'Wuling Indonesia — New BinguoEV', 'url' => 'https://wuling.id/id/binguo-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'garansi', 'nilai' => 'Kendaraan 3 tahun/100.000 km; komponen inti EV seumur hidup', 'nama_sumber' => 'Wuling Indonesia — Purna jual', 'url' => 'https://wuling.id/id/purna-jual', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'layanan', 'nilai' => '2 dealer resmi di Depok/Cibubur; skor layanan 5', 'nama_sumber' => 'Wuling Indonesia — Dealer Depok', 'url' => 'https://wuling.id/id/dealer/depok', 'status' => 'terverifikasi', 'catatan' => 'Skor 5 dari rubrik C4: layanan, garansi, dan suku cadang resmi mudah diverifikasi untuk pengguna Depok.'],
                ],
                'harga_riwayat' => [
                    ['harga' => 289_000_000, 'tanggal' => '2026-11-29', 'kota' => 'Jakarta', 'sumber' => 'Wuling/Arista — New BinguoEV Lite MY26', 'url_sumber' => 'https://wuling.arista-group.co.id/produk/new-binguo-ev-jakarta/', 'status' => 'perlu_verifikasi', 'catatan' => 'Harga New BinguoEV Lite MY26 Rp289.000.000; bukan varian Lite non-MY26. Disimpan sebagai riwayat, tidak dipakai sebagai harga aktif atau C1.'],
                    ['harga' => 318_000_000, 'tanggal' => '2026-12-04', 'kota' => 'Jakarta', 'sumber' => 'Wuling Arista — New BinguoEV Lite Jakarta; publikasi harga Wuling', 'url_sumber' => 'https://wuling.arista-group.co.id/produk/new-binguo-ev-jakarta/', 'status' => 'terverifikasi', 'catatan' => 'Harga OTR Jakarta untuk New BinguoEV Lite non-MY26. MY26 Rp289.000.000 adalah varian terpisah. Pembanding: https://wuling.id/id/blog/lifestyle/harga-mobil-listrik-wuling-kelebihan-masing-masing'],
                ],
                'galeri' => [
                    [
                        'path' => 'images/mobil/wuling-new-binguoev-lite-utama.webp',
                        'alt_text' => 'Wuling New BinguoEV Lite hijau muda, tampak samping di stan Wuling',
                        'sumber' => 'Wuling Indonesia — rilis pers New BinguoEV Lite/Pro, 11 Juli 2025; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/blog/press-release/wuling-new-binguoev-mobil-listrik-hatchback-be-the-icon-kini-hadir-dalam-varian-lite-dan-pro',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: Lite berdasarkan konteks rilis dan interior fabric, badge varian tidak terlihat',
                    ],
                    [
                        'path' => 'images/mobil/wuling-new-binguoev-lite-depan.webp',
                        'alt_text' => 'Render produk Wuling New BinguoEV Lite, tampak depan tiga per empat',
                        'sumber' => 'Wuling Indonesia — halaman produk New BinguoEV, gambar varian Lite; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/binguo-ev',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; render varian Lite dari halaman produk resmi; kanvas 4:3 ditambahkan tanpa mengubah kendaraan',
                    ],
                    [
                        'path' => 'images/mobil/wuling-new-binguoev-lite-interior.webp',
                        'alt_text' => 'Interior Wuling New BinguoEV Lite dengan jok fabric dan dasbor Mocha Latte',
                        'sumber' => 'Wuling Indonesia — rilis pers New BinguoEV Lite/Pro, 11 Juli 2025; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/blog/press-release/wuling-new-binguoev-mobil-listrik-hatchback-be-the-icon-kini-hadir-dalam-varian-lite-dan-pro',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: interior Lite dengan jok fabric dan setir polyurethane',
                    ],
                ],
            ],
            [
                'kode_alternatif' => 'CLOUD-LITE',
                'merek' => 'Wuling',
                'model' => 'New Cloud EV',
                'varian' => 'Lite',
                'slug' => 'wuling-new-cloud-ev-lite',
                'harga' => 415_000_000,
                'status_harga' => 'terverifikasi',
                'tanggal_harga' => '2026-11-29',
                'kota_harga' => 'Jakarta',
                'jarak_tempuh' => 460,
                'standar_jarak' => 'CLTC',
                'kapasitas_baterai' => 50.6,
                'tipe_baterai' => 'LFP',
                'daya_motor_kw' => 100,
                'tenaga_hp' => 134,
                'torsi_nm' => 200,
                'penggerak' => 'FWD',
                'garansi_kendaraan_tahun' => 3,
                'garansi_kendaraan_km' => 100_000,
                'waktu_pengisian' => 30,
                'dc_soc_mulai' => 30,
                'dc_soc_akhir' => 80,
                'dc_daya_kw' => null,
                'waktu_pengisian_ac_jam' => 7,
                'konektor' => 'GB/T dan CCS2',
                'catatan_pengisian' => 'DC 30–80% ±30 menit; AC 20–100% sekitar 7 jam. Tersedia pilihan konektor GB/T dan CCS2.',
                'standar_pengisian' => 'GB/T / CCS2',
                'panjang_mm' => 4295,
                'lebar_mm' => 1850,
                'tinggi_mm' => 1652,
                'jarak_sumbu_mm' => 2700,
                'kapasitas_kursi' => 5,
                'layanan_gratis' => 'Servis berkala gratis s.d. 100.000 km / 3 tahun',
                'bantuan_darurat' => 'ERA roadside assistance untuk kendaraan di bawah 3 tahun',
                'skor_layanan' => 5,
                'jumlah_dealer_depok' => 2,
                'catatan_layanan' => 'Arista Depok, Jl. RA Kartini No. 46, Kota Depok; Prima Cibubur, Jl. Transyogi No. 18, Cibubur.',
                'deskripsi' => 'New Cloud EV Lite adalah varian non-SE dengan baterai LFP 50,6 kWh dan jarak tempuh 460 km CLTC. Varian SE Lite memiliki harga dan posisi berbeda dan tidak dicampur dalam pencatatan ini.',
                'sumber_data' => 'Wuling Indonesia — halaman produk New Cloud EV dan halaman purna jual',
                'url_sumber' => 'https://wuling.id/id/cloud-ev',
                'sumber_utama' => 'Wuling Indonesia — New Cloud EV',
                'url_sumber_utama' => 'https://wuling.id/id/cloud-ev',
                'tanggal_akses' => '2026-11-29',
                'tanggal_verifikasi' => '2026-11-29',
                'terakhir_diperiksa' => '2026-11-29',
                'kedaluwarsa_data' => '2027-02-28',
                'catatan_data' => 'Harga Rp415.000.000 adalah New Cloud EV Lite non-SE. Jangan mencampur dengan SE Lite Rp299.000.000.',
                'catatan_verifikasi' => 'Harga, spesifikasi, dimensi, garansi, dan layanan tercatat dari sumber resmi Wuling.',
                'status_verifikasi' => 'terverifikasi',
                'sumber' => [
                    ['atribut' => 'harga', 'nilai' => 'Rp415.000.000 (Lite non-SE)', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => 'SE Lite Rp299.000.000 adalah varian terpisah.'],
                    ['atribut' => 'jarak_tempuh', 'nilai' => '460 km CLTC', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'baterai', 'nilai' => '50,6 kWh LFP', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'motor', 'nilai' => '100 kW / 134 hp, 200 Nm, FWD', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'pengisian_dc', 'nilai' => '30–80% ±30 menit; AC 20–100% ±7 jam', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => 'Daya charger DC tidak dirinci eksplisit pada halaman produk.'],
                    ['atribut' => 'dimensi', 'nilai' => '4.295 × 1.850 × 1.652 mm; wheelbase 2.700 mm', 'nama_sumber' => 'Wuling Indonesia — New Cloud EV', 'url' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'garansi', 'nilai' => 'Kendaraan 3 tahun/100.000 km; komponen inti EV seumur hidup', 'nama_sumber' => 'Wuling Indonesia — Purna jual', 'url' => 'https://wuling.id/id/purna-jual', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'layanan', 'nilai' => '2 dealer resmi di Depok/Cibubur; skor layanan 5', 'nama_sumber' => 'Wuling Indonesia — Dealer Depok', 'url' => 'https://wuling.id/id/dealer/depok', 'status' => 'terverifikasi', 'catatan' => 'Skor 5 dari rubrik C4.'],
                ],
                'harga_riwayat' => [
                    ['harga' => 415_000_000, 'tanggal' => '2026-11-29', 'kota' => 'Jakarta', 'sumber' => 'Halaman produk New Cloud EV', 'url_sumber' => 'https://wuling.id/id/cloud-ev', 'status' => 'terverifikasi', 'catatan' => 'Harga Lite non-SE.'],
                ],
                'galeri' => [
                    [
                        'path' => 'images/mobil/wuling-new-cloud-ev-lite-utama.webp',
                        'alt_text' => 'Wuling New Cloud EV Lite abu-abu, tampak depan tiga per empat di pameran',
                        'sumber' => 'Wuling Indonesia — rilis pers New Cloud EV Lite, 18 Februari 2025; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/blog/press-release/wuling-new-cloud-ev-driving-the-future-of-comfort-hadir-dengan-inovasi-baru-dan-versi-lite',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: New Cloud EV, varian Lite mengikuti konteks rilis pers dan signage pameran',
                    ],
                    [
                        'path' => 'images/mobil/wuling-new-cloud-ev-lite-studio.webp',
                        'alt_text' => 'Render Wuling New Cloud EV warna Pristine White, tampak depan tiga per empat',
                        'sumber' => 'Wuling Indonesia — halaman produk New Cloud EV, pilihan warna Pristine White; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/cloud-ev',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; render warna resmi New Cloud EV; kanvas 4:3 ditambahkan tanpa mengubah kendaraan',
                    ],
                    [
                        'path' => 'images/mobil/wuling-new-cloud-ev-lite-kabin.webp',
                        'alt_text' => 'Kabin Wuling New Cloud EV Lite dengan jok fabric',
                        'sumber' => 'Wuling Indonesia — rilis pers New Cloud EV Lite, 18 Februari 2025; diakses 4 Desember 2026',
                        'url_sumber' => 'https://wuling.id/id/blog/press-release/wuling-new-cloud-ev-driving-the-future-of-comfort-hadir-dengan-inovasi-baru-dan-versi-lite',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: kabin Lite dengan jok fabric',
                    ],
                ],
            ],
            [
                'kode_alternatif' => 'CHERY-E5',
                'merek' => 'Chery',
                'model' => 'E5',
                'varian' => 'Regular',
                'slug' => 'chery-e5',
                'harga' => 419_900_000,
                'status_harga' => 'terverifikasi',
                'tanggal_harga' => '2026-11-29',
                'kota_harga' => 'Jakarta',
                'jarak_tempuh' => 430,
                'standar_jarak' => 'WLTP',
                'jarak_tempuh_alternatif' => 505,
                'standar_jarak_alternatif' => 'NEDC',
                'kapasitas_baterai' => 61.06,
                'tipe_baterai' => 'LFP',
                'daya_motor_kw' => null,
                'tenaga_hp' => 201,
                'torsi_nm' => 340,
                'penggerak' => 'FWD',
                'garansi_baterai' => 8,
                'garansi_baterai_km' => 180_000,
                'garansi_kendaraan_tahun' => 6,
                'garansi_kendaraan_km' => 160_000,
                'waktu_pengisian' => 28,
                'dc_soc_mulai' => 30,
                'dc_soc_akhir' => 80,
                'dc_daya_kw' => null,
                'ac_daya_kw' => 11,
                'konektor' => 'CCS2',
                'catatan_pengisian' => 'DC 30–80% 28 menit. Halaman resmi mencantumkan AC hingga 11 kW, tetapi durasi AC penuh dan daya puncak DC belum tersedia pada sumber resmi.',
                'standar_pengisian' => 'CCS2',
                'panjang_mm' => 4424,
                'lebar_mm' => null,
                'tinggi_mm' => null,
                'jarak_sumbu_mm' => 2630,
                'kapasitas_kursi' => 5,
                'layanan_gratis' => 'Servis dan suku cadang gratis 5 tahun / 75.000 km',
                'bantuan_darurat' => 'Layanan darurat 24 jam selama 1 tahun',
                'fitur_utama' => [
                    'Layar melengkung 24,6 inci',
                    '8 speaker SONY',
                    'Sunroof',
                    'Kamera panoramik 540°',
                    'Wireless charger 50 W',
                    'Kursi depan berventilasi',
                ],
                'skor_layanan' => 5,
                'jumlah_dealer_depok' => 3,
                'catatan_layanan' => 'Chery SMS Depok, Jl. Margonda Raya No. 42; Chery CAM Cinere, Jl. Cinere Raya No. 18; Chery Gallerie Parung, Jl. Raya Parung-Ciputat KM 29.',
                'deskripsi' => 'Chery E5 adalah SUV listrik dengan baterai LFP 61,06 kWh. Halaman produk mencantumkan dua klaim jarak tempuh resmi, 430 km WLTP dan 505 km NEDC; keduanya disimpan terpisah dan tidak dikonversi. Harga peluncuran Rp399,9 juta dicatat sebagai riwayat, sedangkan harga berlaku yang dipakai adalah Rp419,9 juta.',
                'sumber_data' => 'Chery Indonesia — halaman produk E5, artikel peluncuran, dan halaman dealer',
                'url_sumber' => 'https://chery.co.id/id/model/bev/tipe/chery-e5',
                'sumber_utama' => 'Chery Indonesia — Chery E5',
                'url_sumber_utama' => 'https://chery.co.id/id/model/bev/tipe/chery-e5',
                'tanggal_akses' => '2026-11-29',
                'tanggal_verifikasi' => '2026-11-29',
                'terakhir_diperiksa' => '2026-11-29',
                'kedaluwarsa_data' => '2027-02-28',
                'catatan_data' => 'Dua standar jarak tempuh resmi: 430 km WLTP dan 505 km NEDC. Harga peluncuran Rp399,9 juta (artikel 25 Juni 2025) berbeda dari harga berlaku Rp419,9 juta; harga peluncuran disimpan sebagai riwayat, bukan harga aktif. Lebar, tinggi, dan daya puncak DC belum tersedia pada sumber resmi sehingga dikosongkan.',
                'catatan_verifikasi' => 'Spesifikasi dan harga berlaku dicatat dari halaman produk resmi. Lebar/tinggi dan daya puncak DC tidak diisi karena belum ada angka resmi.',
                'status_verifikasi' => 'terverifikasi',
                'sumber' => [
                    ['atribut' => 'harga', 'nilai' => 'Rp419.900.000', 'nama_sumber' => 'Chery Indonesia — Chery E5', 'url' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => 'Harga peluncuran Rp399.900.000 dicatat di riwayat harga.'],
                    ['atribut' => 'jarak_tempuh', 'nilai' => '430 km WLTP dan 505 km NEDC', 'nama_sumber' => 'Chery Indonesia — Chery E5', 'url' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => 'Dua klaim resmi, tidak dikonversi atau digabung.'],
                    ['atribut' => 'baterai', 'nilai' => '61,06 kWh LFP', 'nama_sumber' => 'Chery Indonesia — Chery E5', 'url' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'motor', 'nilai' => '201 hp, 340 Nm, 0–100 km/j 7,2 detik', 'nama_sumber' => 'Chery Indonesia — Chery E5', 'url' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'pengisian_dc', 'nilai' => '30–80% 28 menit; AC hingga 11 kW', 'nama_sumber' => 'Chery Indonesia — Panduan pengisian', 'url' => 'https://chery.co.id/en/tips-and-tricks/ac-vs-dc-charging', 'status' => 'terverifikasi', 'catatan' => 'Daya puncak DC belum tercantum di halaman produk resmi sehingga tidak diisi.'],
                    ['atribut' => 'dimensi', 'nilai' => 'Panjang 4.424 mm; wheelbase 2.630 mm; lebar/tinggi belum tersedia', 'nama_sumber' => 'Chery Indonesia — Chery E5', 'url' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => 'Hanya panjang dan wheelbase yang tercantum resmi.'],
                    ['atribut' => 'garansi', 'nilai' => 'Kendaraan 6 tahun/160.000 km; baterai 8 tahun/180.000 km', 'nama_sumber' => 'Chery Indonesia — artikel peluncuran', 'url' => 'https://chery.co.id/id/news/the-futuristic-reborn-chery-c5-dan-e5-resmi-menyapa-publik-tanah-air', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'layanan', 'nilai' => '3 dealer resmi di Depok/Cinere/Parung; skor layanan 5', 'nama_sumber' => 'Chery Indonesia — Dealer', 'url' => 'https://chery.co.id/id/dealer?city_id=3276', 'status' => 'terverifikasi', 'catatan' => 'Skor 5 dari rubrik C4.'],
                ],
                'harga_riwayat' => [
                    ['harga' => 419_900_000, 'tanggal' => '2026-11-29', 'kota' => 'Jakarta', 'sumber' => 'Halaman produk Chery E5', 'url_sumber' => 'https://chery.co.id/id/model/bev/tipe/chery-e5', 'status' => 'terverifikasi', 'catatan' => 'Harga berlaku yang dipakai untuk SAW.'],
                    ['harga' => 399_900_000, 'tanggal' => '2025-06-25', 'sumber' => 'Artikel peluncuran Chery C5 dan E5', 'url_sumber' => 'https://chery.co.id/id/news/the-futuristic-reborn-chery-c5-dan-e5-resmi-menyapa-publik-tanah-air', 'status' => 'perlu_verifikasi', 'catatan' => 'Harga peluncuran; bukan harga berlaku saat ini.'],
                ],
                'galeri' => [
                    [
                        'path' => 'images/mobil/chery-e5-utama.webp',
                        'alt_text' => 'Chery E5 hijau muda, tampak depan tiga per empat',
                        'sumber' => 'Chery Indonesia — halaman produk Chery E5, hero banner; diakses 4 Desember 2026',
                        'url_sumber' => 'https://chery.co.id/id/model/bev/tipe/chery-e5',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: Chery E5, badge varian Regular tidak terlihat',
                    ],
                    [
                        'path' => 'images/mobil/chery-e5-depan.webp',
                        'alt_text' => 'Chery E5, tampak depan',
                        'sumber' => 'Chery Indonesia — halaman produk Chery E5, galeri eksterior; diakses 4 Desember 2026',
                        'url_sumber' => 'https://chery.co.id/id/model/bev/tipe/chery-e5',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: Chery E5',
                    ],
                    [
                        'path' => 'images/mobil/chery-e5-belakang.webp',
                        'alt_text' => 'Chery E5, tampak belakang tiga per empat',
                        'sumber' => 'Chery Indonesia — halaman produk Chery E5, galeri eksterior; diakses 4 Desember 2026',
                        'url_sumber' => 'https://chery.co.id/id/model/bev/tipe/chery-e5',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: Chery E5',
                    ],
                ],
            ],
            [
                'kode_alternatif' => 'IONIQ5-PRIME-LR',
                'merek' => 'Hyundai',
                'model' => 'IONIQ 5',
                'varian' => 'Prime Long Range',
                'slug' => 'hyundai-ioniq-5-prime-long-range',
                'harga' => 851_500_000,
                'status_harga' => 'terverifikasi',
                'tanggal_harga' => '2026-11-29',
                'kota_harga' => 'Jakarta',
                'jarak_tempuh' => 481,
                'standar_jarak' => 'WLTP',
                'kapasitas_baterai' => 72.6,
                'tipe_baterai' => 'Liquid cooled Lithium Ion',
                'daya_motor_kw' => 160,
                'tenaga_hp' => 217,
                'torsi_nm' => 350,
                'penggerak' => 'RWD',
                'garansi_baterai' => 8,
                'garansi_baterai_km' => 160_000,
                'garansi_kendaraan_tahun' => 3,
                'garansi_kendaraan_km' => 100_000,
                'waktu_pengisian' => 18,
                'dc_soc_mulai' => 10,
                'dc_soc_akhir' => 80,
                'dc_daya_kw' => 350,
                'waktu_pengisian_ac_jam' => 6.1,
                'konektor' => 'CCS2 (DC) / Type 2 (AC)',
                'catatan_pengisian' => 'DC 10–80% sekitar 18 menit pada charger 350 kW. Pada charger 50 kW, waktu yang dicantumkan sekitar 57 menit. Angka tidak disetarakan karena kondisi charger berbeda.',
                'standar_pengisian' => 'CCS2 / Type 2',
                'panjang_mm' => 4635,
                'lebar_mm' => 1890,
                'tinggi_mm' => 1605,
                'jarak_sumbu_mm' => 3000,
                'kapasitas_bagasi_liter' => 527,
                'kapasitas_kursi' => 5,
                'layanan_gratis' => 'Jasa dan suku cadang servis berkala gratis 4 tahun / 60.000 km',
                'bantuan_darurat' => 'Roadside assistance 24 jam',
                'fitur_utama' => [
                    'Vision Roof',
                    'BOSE Premium Sound System',
                    'Vehicle to Load (V2L) 3,6 kW',
                    'Hyundai SmartSense',
                    'Bluelink gratis 3 tahun',
                    'Relaxation Seat',
                ],
                'skor_layanan' => 5,
                'jumlah_dealer_depok' => 3,
                'catatan_layanan' => 'Dealer Hyundai di Jl. Raya Bogor KM 29, Cimanggis; Jl. Margonda Raya 234–228, Beji; Jl. Raya Ciputat Parung, Bojongsari.',
                'deskripsi' => 'IONIQ 5 Prime Long Range memakai baterai 72,6 kWh dan motor 160 kW/217 ps dengan penggerak roda belakang. Jarak tempuh 481 km WLTP dan pengisian DC 10–80% sekitar 18 menit pada charger 350 kW; pada charger 50 kW waktu yang dicantumkan berbeda.',
                'sumber_data' => 'Hyundai Indonesia — halaman spesifikasi, brosur IONIQ 5 Januari 2025, build and price, dan garansi',
                'url_sumber' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification',
                'sumber_utama' => 'Hyundai Indonesia — IONIQ 5 Specification dan Brosur Januari 2025',
                'url_sumber_utama' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification',
                'tanggal_akses' => '2026-11-29',
                'tanggal_verifikasi' => '2026-11-29',
                'terakhir_diperiksa' => '2026-11-29',
                'kedaluwarsa_data' => '2027-02-28',
                'catatan_data' => 'Harga Prime Long Range Rp851.500.000 dari build and price. Pengisian DC 18 menit hanya berlaku pada charger 350 kW; pada 50 kW sekitar 57 menit.',
                'catatan_verifikasi' => 'Spesifikasi, harga, jarak tempuh, pengisian, dan garansi tercatat dari halaman resmi Hyundai dan brosur resmi Januari 2025.',
                'status_verifikasi' => 'terverifikasi',
                'sumber' => [
                    ['atribut' => 'harga', 'nilai' => 'Rp851.500.000 (Prime Long Range)', 'nama_sumber' => 'Hyundai Indonesia — Build and Price IONIQ 5', 'url' => 'https://www.hyundai.com/id/id/build-a-car/build-and-price/build-and-price-steps?productCode=ioniq5', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'jarak_tempuh', 'nilai' => '481 km WLTP', 'nama_sumber' => 'Hyundai Indonesia — Brosur IONIQ 5 Januari 2025', 'url' => 'https://www.hyundai.com/content/dam/hyundai/id/id/images/local/hyundai-indonesia/brochure/ioniq-5/IONIQ5_Brochure_Jan-2025.pdf', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'baterai', 'nilai' => '72,6 kWh liquid cooled lithium-ion', 'nama_sumber' => 'Hyundai Indonesia — Spesifikasi IONIQ 5', 'url' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'motor', 'nilai' => '160 kW / 217 ps, 350 Nm, RWD', 'nama_sumber' => 'Hyundai Indonesia — Spesifikasi IONIQ 5', 'url' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'pengisian_dc', 'nilai' => '10–80% sekitar 18 menit pada 350 kW; sekitar 57 menit pada 50 kW', 'nama_sumber' => 'Hyundai Indonesia — Brosur IONIQ 5 Januari 2025', 'url' => 'https://www.hyundai.com/content/dam/hyundai/id/id/images/local/hyundai-indonesia/brochure/ioniq-5/IONIQ5_Brochure_Jan-2025.pdf', 'status' => 'terverifikasi', 'catatan' => 'Dua kondisi charger dicatat terpisah.'],
                    ['atribut' => 'dimensi', 'nilai' => '4.635 × 1.890 × 1.605 mm; wheelbase 3.000 mm', 'nama_sumber' => 'Hyundai Indonesia — Spesifikasi IONIQ 5', 'url' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/specification', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'garansi', 'nilai' => 'Kendaraan 3 tahun/100.000 km; baterai 8 tahun/160.000 km', 'nama_sumber' => 'Hyundai Indonesia — Brosur IONIQ 5 Januari 2025', 'url' => 'https://www.hyundai.com/content/dam/hyundai/id/id/images/local/hyundai-indonesia/brochure/ioniq-5/IONIQ5_Brochure_Jan-2025.pdf', 'status' => 'terverifikasi', 'catatan' => null],
                    ['atribut' => 'layanan', 'nilai' => '3 dealer resmi di area Depok; skor layanan 5', 'nama_sumber' => 'Hyundai Indonesia — Dealer', 'url' => 'https://www.hyundai.com/id/id/myhyundaicare/pembelian/dealer-hyundai', 'status' => 'terverifikasi', 'catatan' => 'Skor 5 dari rubrik C4.'],
                ],
                'harga_riwayat' => [
                    ['harga' => 851_500_000, 'tanggal' => '2026-11-29', 'kota' => 'Jakarta', 'sumber' => 'Build and Price IONIQ 5', 'url_sumber' => 'https://www.hyundai.com/id/id/build-a-car/build-and-price/build-and-price-steps?productCode=ioniq5', 'status' => 'terverifikasi', 'catatan' => 'Prime Long Range.'],
                ],
                'galeri' => [
                    [
                        'path' => 'images/mobil/hyundai-ioniq-5-prime-long-range-utama.webp',
                        'alt_text' => 'Hyundai IONIQ 5, tampak depan tiga per empat di jalan pesisir',
                        'sumber' => 'Hyundai Indonesia — halaman eksterior IONIQ 5; diakses 4 Desember 2026',
                        'url_sumber' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/exterior',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: IONIQ 5, trim Prime Long Range tidak dapat dipastikan dari badge',
                    ],
                    [
                        'path' => 'images/mobil/hyundai-ioniq-5-prime-long-range-depan.webp',
                        'alt_text' => 'Hyundai IONIQ 5, tampak samping depan tiga per empat',
                        'sumber' => 'Hyundai Indonesia — halaman eksterior IONIQ 5; diakses 4 Desember 2026',
                        'url_sumber' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/exterior',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: IONIQ 5',
                    ],
                    [
                        'path' => 'images/mobil/hyundai-ioniq-5-prime-long-range-belakang.webp',
                        'alt_text' => 'Detail lampu belakang Parametric Pixel Hyundai IONIQ 5',
                        'sumber' => 'Hyundai Indonesia — halaman eksterior IONIQ 5; diakses 4 Desember 2026',
                        'url_sumber' => 'https://www.hyundai.com/id/id/find-a-car/ioniq5/exterior',
                        'lisensi' => 'Pending — hak redistribusi belum dikonfirmasi; kecocokan model: IONIQ 5',
                    ],
                ],
            ],
        ];
    }
}
