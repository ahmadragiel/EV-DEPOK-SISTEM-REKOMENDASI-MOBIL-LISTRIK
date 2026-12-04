<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->enum('status_harga', ['terverifikasi', 'perlu_verifikasi'])->default('perlu_verifikasi')->after('harga');
            $table->date('tanggal_harga')->nullable()->after('status_harga');
            $table->string('kota_harga', 80)->nullable()->after('tanggal_harga');

            $table->string('standar_jarak', 20)->nullable()->after('jarak_tempuh');
            $table->unsignedInteger('jarak_tempuh_alternatif')->nullable()->after('standar_jarak');
            $table->string('standar_jarak_alternatif', 20)->nullable()->after('jarak_tempuh_alternatif');

            $table->decimal('daya_motor_kw', 7, 2)->unsigned()->nullable()->after('tipe_baterai');
            $table->unsignedSmallInteger('tenaga_hp')->nullable()->after('daya_motor_kw');
            $table->unsignedSmallInteger('torsi_nm')->nullable()->after('tenaga_hp');
            $table->string('penggerak', 20)->nullable()->after('torsi_nm');

            $table->unsignedTinyInteger('dc_soc_mulai')->nullable()->after('waktu_pengisian');
            $table->unsignedTinyInteger('dc_soc_akhir')->nullable()->after('dc_soc_mulai');
            $table->decimal('dc_daya_kw', 7, 2)->unsigned()->nullable()->after('dc_soc_akhir');
            $table->decimal('waktu_pengisian_ac_jam', 5, 2)->unsigned()->nullable()->after('dc_daya_kw');
            $table->decimal('ac_daya_kw', 7, 2)->unsigned()->nullable()->after('waktu_pengisian_ac_jam');
            $table->string('konektor', 100)->nullable()->after('ac_daya_kw');
            $table->text('catatan_pengisian')->nullable()->after('konektor');

            $table->unsignedSmallInteger('panjang_mm')->nullable()->after('catatan_pengisian');
            $table->unsignedSmallInteger('lebar_mm')->nullable()->after('panjang_mm');
            $table->unsignedSmallInteger('tinggi_mm')->nullable()->after('lebar_mm');
            $table->unsignedSmallInteger('jarak_sumbu_mm')->nullable()->after('tinggi_mm');
            $table->unsignedSmallInteger('kapasitas_bagasi_liter')->nullable()->after('jarak_sumbu_mm');
            $table->unsignedTinyInteger('kapasitas_kursi')->nullable()->after('kapasitas_bagasi_liter');

            $table->unsignedTinyInteger('garansi_kendaraan_tahun')->nullable()->after('batas_km_garansi');
            $table->unsignedInteger('garansi_kendaraan_km')->nullable()->after('garansi_kendaraan_tahun');
            $table->unsignedInteger('garansi_baterai_km')->nullable()->after('garansi_kendaraan_km');
            $table->string('layanan_gratis', 255)->nullable()->after('garansi_baterai_km');
            $table->string('bantuan_darurat', 255)->nullable()->after('layanan_gratis');

            $table->json('fitur_utama')->nullable()->after('bantuan_darurat');
            $table->unsignedTinyInteger('skor_layanan')->nullable()->after('fitur_utama');
            $table->text('catatan_layanan')->nullable()->after('skor_layanan');
            $table->unsignedTinyInteger('jumlah_dealer_depok')->nullable()->after('catatan_layanan');

            $table->string('sumber_utama', 255)->nullable()->after('url_sumber');
            $table->text('url_sumber_utama')->nullable()->after('sumber_utama');
            $table->date('tanggal_akses')->nullable()->after('url_sumber_utama');
            $table->date('terakhir_diperiksa')->nullable()->after('tanggal_akses');
            $table->date('kedaluwarsa_data')->nullable()->after('terakhir_diperiksa');
            $table->text('catatan_verifikasi')->nullable()->after('kedaluwarsa_data');

            $table->unique(['merek', 'model', 'varian'], 'mobil_varian_unik');
            $table->index('status_harga');
            $table->index('standar_jarak');
        });
    }

    public function down(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->dropUnique('mobil_varian_unik');
            $table->dropIndex(['status_harga']);
            $table->dropIndex(['standar_jarak']);
            $table->dropColumn([
                'status_harga', 'tanggal_harga', 'kota_harga',
                'standar_jarak', 'jarak_tempuh_alternatif', 'standar_jarak_alternatif',
                'daya_motor_kw', 'tenaga_hp', 'torsi_nm', 'penggerak',
                'dc_soc_mulai', 'dc_soc_akhir', 'dc_daya_kw', 'waktu_pengisian_ac_jam',
                'ac_daya_kw', 'konektor', 'catatan_pengisian',
                'panjang_mm', 'lebar_mm', 'tinggi_mm', 'jarak_sumbu_mm',
                'kapasitas_bagasi_liter', 'kapasitas_kursi',
                'garansi_kendaraan_tahun', 'garansi_kendaraan_km', 'garansi_baterai_km',
                'layanan_gratis', 'bantuan_darurat', 'fitur_utama', 'skor_layanan',
                'catatan_layanan', 'jumlah_dealer_depok',
                'sumber_utama', 'url_sumber_utama', 'tanggal_akses',
                'terakhir_diperiksa', 'kedaluwarsa_data', 'catatan_verifikasi',
            ]);
        });
    }
};
