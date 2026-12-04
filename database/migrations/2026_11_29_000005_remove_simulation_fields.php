<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $simulationCars = DB::table('mobils')->where('is_simulasi', true)->pluck('id');
        $simulationRequests = DB::table('permintaan_rekomendasis')->where('mode', 'simulasi')->pluck('id');

        if ($simulationRequests->isNotEmpty()) {
            DB::table('hasil_rekomendasis')
                ->whereIn('permintaan_rekomendasi_id', $simulationRequests)
                ->delete();
        }

        if ($simulationCars->isNotEmpty()) {
            DB::table('hasil_rekomendasis')->whereIn('mobil_id', $simulationCars)->delete();
            DB::table('penilaians')->whereIn('mobil_id', $simulationCars)->delete();
        }

        DB::table('penilaians')->where('is_simulasi', true)->delete();
        DB::table('permintaan_rekomendasis')->where('mode', 'simulasi')->delete();
        DB::table('mobils')->where('is_simulasi', true)->delete();

        Schema::table('mobils', function (Blueprint $table) {
            $table->dropIndex(['is_simulasi']);
            $table->dropColumn('is_simulasi');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropIndex(['is_simulasi']);
            $table->dropColumn('is_simulasi');
        });

        Schema::table('permintaan_rekomendasis', function (Blueprint $table) {
            $table->dropIndex(['mode']);
            $table->dropColumn('mode');
        });
    }

    public function down(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->boolean('is_simulasi')->default(false)->after('status_verifikasi');
            $table->index('is_simulasi');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->boolean('is_simulasi')->default(false)->after('status_verifikasi');
            $table->index('is_simulasi');
        });

        Schema::table('permintaan_rekomendasis', function (Blueprint $table) {
            $table->enum('mode', ['simulasi', 'produksi'])->default('produksi')->after('wilayah');
            $table->index('mode');
        });
    }
};
