@php
    use App\Support\Format;

    $fiturValue = old('fitur_utama', $mobil->fitur_utama);
    if (is_array($fiturValue)) {
        $fiturValue = implode("\n", $fiturValue);
    }

    $tanggal = fn (string $field) => old($field, $mobil->{$field}?->format('Y-m-d'));
@endphp

<div class="form-section">
    <h2>Identitas kendaraan</h2>
    <p class="form-section-lead">Kode alternatif dipakai pada tabel perhitungan. Merek, model, dan varian tampil di katalog.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="kode_alternatif">Kode alternatif <span class="text-muted fw-normal">(opsional)</span></label>
            <input class="form-control @error('kode_alternatif') is-invalid @enderror" type="text" id="kode_alternatif" name="kode_alternatif" value="{{ old('kode_alternatif', $mobil->kode_alternatif) }}" maxlength="20" placeholder="Contoh: CLOUD-LITE">
            <p class="form-text">Bila kosong, sistem memakai label MBL-ID. Kode harus unik dan tanpa spasi.</p>
            @error('kode_alternatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="merek">Merek</label>
            <input class="form-control @error('merek') is-invalid @enderror" type="text" id="merek" name="merek" value="{{ old('merek', $mobil->merek) }}" maxlength="80" required>
            @error('merek')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="model">Model</label>
            <input class="form-control @error('model') is-invalid @enderror" type="text" id="model" name="model" value="{{ old('model', $mobil->model) }}" maxlength="80" required>
            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="varian">Varian</label>
            <input class="form-control @error('varian') is-invalid @enderror" type="text" id="varian" name="varian" value="{{ old('varian', $mobil->varian) }}" maxlength="100" required>
            @error('varian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" maxlength="5000" placeholder="Ringkasan kendaraan berdasarkan sumber resmi, tanpa klaim yang tidak tercatat.">{{ old('deskripsi', $mobil->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Harga dan status harga</h2>
    <p class="form-section-lead">Harga harus berasal dari sumber resmi. Tanggal dan kota wajib diisi bila harga dinyatakan terverifikasi.</p>

    <div class="form-grid-3">
        <div>
            <label class="form-label" for="harga">Harga pembelian</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input class="form-control @error('harga') is-invalid @enderror" type="number" id="harga" name="harga" value="{{ old('harga', $mobil->harga ? (int) $mobil->harga : '') }}" min="1" step="1" required>
            </div>
            <p class="form-text">Rupiah penuh. Contoh: 419900000.</p>
            @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="status_harga">Status harga</label>
            <select class="form-select @error('status_harga') is-invalid @enderror" id="status_harga" name="status_harga" required>
                <option value="perlu_verifikasi" @selected(old('status_harga', $mobil->status_harga) === 'perlu_verifikasi')>Perlu verifikasi</option>
                <option value="terverifikasi" @selected(old('status_harga', $mobil->status_harga) === 'terverifikasi')>Terverifikasi</option>
            </select>
            @error('status_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="kota_harga">Kota harga</label>
            <input class="form-control @error('kota_harga') is-invalid @enderror" type="text" id="kota_harga" name="kota_harga" value="{{ old('kota_harga', $mobil->kota_harga) }}" maxlength="80" placeholder="Contoh: Depok">
            @error('kota_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tanggal_harga">Tanggal harga</label>
            <input class="form-control @error('tanggal_harga') is-invalid @enderror" type="date" id="tanggal_harga" name="tanggal_harga" value="{{ $tanggal('tanggal_harga') }}" max="{{ now()->format('Y-m-d') }}">
            @error('tanggal_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Jarak tempuh</h2>
    <p class="form-section-lead">Simpan klaim sesuai standar aslinya. Jangan mengonversi WLTP, CLTC, atau NEDC.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="jarak_tempuh">Jarak tempuh utama</label>
            <div class="input-group">
                <input class="form-control @error('jarak_tempuh') is-invalid @enderror" type="number" id="jarak_tempuh" name="jarak_tempuh" value="{{ old('jarak_tempuh', $mobil->jarak_tempuh) }}" min="1" max="2000" step="1" required>
                <span class="input-group-text">km</span>
            </div>
            @error('jarak_tempuh')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="standar_jarak">Standar jarak utama</label>
            <select class="form-select @error('standar_jarak') is-invalid @enderror" id="standar_jarak" name="standar_jarak">
                <option value="">Belum dicatat</option>
                @foreach (['CLTC', 'WLTP', 'NEDC'] as $standar)
                    <option value="{{ $standar }}" @selected(old('standar_jarak', $mobil->standar_jarak) === $standar)>{{ $standar }}</option>
                @endforeach
            </select>
            @error('standar_jarak')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="jarak_tempuh_alternatif">Klaim jarak alternatif <span class="text-muted fw-normal">(opsional)</span></label>
            <div class="input-group">
                <input class="form-control @error('jarak_tempuh_alternatif') is-invalid @enderror" type="number" id="jarak_tempuh_alternatif" name="jarak_tempuh_alternatif" value="{{ old('jarak_tempuh_alternatif', $mobil->jarak_tempuh_alternatif) }}" min="1" max="2000" step="1">
                <span class="input-group-text">km</span>
            </div>
            @error('jarak_tempuh_alternatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="standar_jarak_alternatif">Standar jarak alternatif</label>
            <select class="form-select @error('standar_jarak_alternatif') is-invalid @enderror" id="standar_jarak_alternatif" name="standar_jarak_alternatif">
                <option value="">Belum dicatat</option>
                @foreach (['CLTC', 'WLTP', 'NEDC'] as $standar)
                    <option value="{{ $standar }}" @selected(old('standar_jarak_alternatif', $mobil->standar_jarak_alternatif) === $standar)>{{ $standar }}</option>
                @endforeach
            </select>
            @error('standar_jarak_alternatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Baterai, motor, dan penggerak</h2>

    <div class="form-grid-3">
        <div>
            <label class="form-label" for="kapasitas_baterai">Kapasitas baterai</label>
            <div class="input-group">
                <input class="form-control @error('kapasitas_baterai') is-invalid @enderror" type="number" id="kapasitas_baterai" name="kapasitas_baterai" value="{{ old('kapasitas_baterai', $mobil->kapasitas_baterai) }}" min="0.1" max="1000" step="0.01">
                <span class="input-group-text">kWh</span>
            </div>
            @error('kapasitas_baterai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tipe_baterai">Tipe baterai</label>
            <input class="form-control @error('tipe_baterai') is-invalid @enderror" type="text" id="tipe_baterai" name="tipe_baterai" value="{{ old('tipe_baterai', $mobil->tipe_baterai) }}" maxlength="50" placeholder="Contoh: LFP">
            @error('tipe_baterai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="penggerak">Penggerak</label>
            <input class="form-control @error('penggerak') is-invalid @enderror" type="text" id="penggerak" name="penggerak" value="{{ old('penggerak', $mobil->penggerak) }}" maxlength="20" placeholder="Contoh: FWD atau RWD">
            @error('penggerak')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="daya_motor_kw">Daya motor</label>
            <div class="input-group">
                <input class="form-control @error('daya_motor_kw') is-invalid @enderror" type="number" id="daya_motor_kw" name="daya_motor_kw" value="{{ old('daya_motor_kw', $mobil->daya_motor_kw) }}" min="0.1" max="2000" step="0.01">
                <span class="input-group-text">kW</span>
            </div>
            @error('daya_motor_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tenaga_hp">Tenaga</label>
            <div class="input-group">
                <input class="form-control @error('tenaga_hp') is-invalid @enderror" type="number" id="tenaga_hp" name="tenaga_hp" value="{{ old('tenaga_hp', $mobil->tenaga_hp) }}" min="1" max="2000" step="1">
                <span class="input-group-text">HP</span>
            </div>
            @error('tenaga_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="torsi_nm">Torsi</label>
            <div class="input-group">
                <input class="form-control @error('torsi_nm') is-invalid @enderror" type="number" id="torsi_nm" name="torsi_nm" value="{{ old('torsi_nm', $mobil->torsi_nm) }}" min="1" max="3000" step="1">
                <span class="input-group-text">Nm</span>
            </div>
            @error('torsi_nm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Pengisian daya</h2>
    <p class="form-section-lead">Waktu DC wajib disertai rentang SOC. Daya charger diisi hanya bila tercatat di sumber resmi.</p>

    <div class="form-grid-3">
        <div>
            <label class="form-label" for="waktu_pengisian">Waktu pengisian DC</label>
            <div class="input-group">
                <input class="form-control @error('waktu_pengisian') is-invalid @enderror" type="number" id="waktu_pengisian" name="waktu_pengisian" value="{{ old('waktu_pengisian', $mobil->waktu_pengisian) }}" min="0.1" max="1440" step="0.1">
                <span class="input-group-text">menit</span>
            </div>
            @error('waktu_pengisian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="dc_soc_mulai">SOC awal DC</label>
            <div class="input-group">
                <input class="form-control @error('dc_soc_mulai') is-invalid @enderror" type="number" id="dc_soc_mulai" name="dc_soc_mulai" value="{{ old('dc_soc_mulai', $mobil->dc_soc_mulai) }}" min="0" max="99" step="1">
                <span class="input-group-text">%</span>
            </div>
            @error('dc_soc_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="dc_soc_akhir">SOC akhir DC</label>
            <div class="input-group">
                <input class="form-control @error('dc_soc_akhir') is-invalid @enderror" type="number" id="dc_soc_akhir" name="dc_soc_akhir" value="{{ old('dc_soc_akhir', $mobil->dc_soc_akhir) }}" min="1" max="100" step="1">
                <span class="input-group-text">%</span>
            </div>
            @error('dc_soc_akhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="dc_daya_kw">Daya charger DC</label>
            <div class="input-group">
                <input class="form-control @error('dc_daya_kw') is-invalid @enderror" type="number" id="dc_daya_kw" name="dc_daya_kw" value="{{ old('dc_daya_kw', $mobil->dc_daya_kw) }}" min="0.1" max="1000" step="0.1">
                <span class="input-group-text">kW</span>
            </div>
            <p class="form-text">Kosongkan bila sumber tidak menyebutkan daya charger.</p>
            @error('dc_daya_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="waktu_pengisian_ac_jam">Waktu pengisian AC</label>
            <div class="input-group">
                <input class="form-control @error('waktu_pengisian_ac_jam') is-invalid @enderror" type="number" id="waktu_pengisian_ac_jam" name="waktu_pengisian_ac_jam" value="{{ old('waktu_pengisian_ac_jam', $mobil->waktu_pengisian_ac_jam) }}" min="0.1" max="100" step="0.1">
                <span class="input-group-text">jam</span>
            </div>
            @error('waktu_pengisian_ac_jam')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="ac_daya_kw">Daya charger AC</label>
            <div class="input-group">
                <input class="form-control @error('ac_daya_kw') is-invalid @enderror" type="number" id="ac_daya_kw" name="ac_daya_kw" value="{{ old('ac_daya_kw', $mobil->ac_daya_kw) }}" min="0.1" max="1000" step="0.1">
                <span class="input-group-text">kW</span>
            </div>
            @error('ac_daya_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="konektor">Konektor</label>
            <input class="form-control @error('konektor') is-invalid @enderror" type="text" id="konektor" name="konektor" value="{{ old('konektor', $mobil->konektor) }}" maxlength="100" placeholder="Contoh: CCS2">
            @error('konektor')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="standar_pengisian">Standar pengisian</label>
            <input class="form-control @error('standar_pengisian') is-invalid @enderror" type="text" id="standar_pengisian" name="standar_pengisian" value="{{ old('standar_pengisian', $mobil->standar_pengisian) }}" maxlength="50" placeholder="Contoh: CCS2">
            @error('standar_pengisian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="catatan_pengisian">Catatan pengisian</label>
            <textarea class="form-control @error('catatan_pengisian') is-invalid @enderror" id="catatan_pengisian" name="catatan_pengisian" rows="2" maxlength="1000" placeholder="Contoh: waktu 18 menit hanya berlaku pada charger 350 kW.">{{ old('catatan_pengisian', $mobil->catatan_pengisian) }}</textarea>
            @error('catatan_pengisian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Dimensi dan kabin</h2>

    <div class="form-grid-3">
        <div>
            <label class="form-label" for="panjang_mm">Panjang</label>
            <div class="input-group">
                <input class="form-control @error('panjang_mm') is-invalid @enderror" type="number" id="panjang_mm" name="panjang_mm" value="{{ old('panjang_mm', $mobil->panjang_mm) }}" min="1000" max="10000" step="1">
                <span class="input-group-text">mm</span>
            </div>
            @error('panjang_mm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="lebar_mm">Lebar</label>
            <div class="input-group">
                <input class="form-control @error('lebar_mm') is-invalid @enderror" type="number" id="lebar_mm" name="lebar_mm" value="{{ old('lebar_mm', $mobil->lebar_mm) }}" min="1000" max="5000" step="1">
                <span class="input-group-text">mm</span>
            </div>
            @error('lebar_mm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tinggi_mm">Tinggi</label>
            <div class="input-group">
                <input class="form-control @error('tinggi_mm') is-invalid @enderror" type="number" id="tinggi_mm" name="tinggi_mm" value="{{ old('tinggi_mm', $mobil->tinggi_mm) }}" min="1000" max="5000" step="1">
                <span class="input-group-text">mm</span>
            </div>
            @error('tinggi_mm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="jarak_sumbu_mm">Jarak sumbu roda</label>
            <div class="input-group">
                <input class="form-control @error('jarak_sumbu_mm') is-invalid @enderror" type="number" id="jarak_sumbu_mm" name="jarak_sumbu_mm" value="{{ old('jarak_sumbu_mm', $mobil->jarak_sumbu_mm) }}" min="1000" max="5000" step="1">
                <span class="input-group-text">mm</span>
            </div>
            @error('jarak_sumbu_mm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="kapasitas_bagasi_liter">Kapasitas bagasi</label>
            <div class="input-group">
                <input class="form-control @error('kapasitas_bagasi_liter') is-invalid @enderror" type="number" id="kapasitas_bagasi_liter" name="kapasitas_bagasi_liter" value="{{ old('kapasitas_bagasi_liter', $mobil->kapasitas_bagasi_liter) }}" min="0" max="5000" step="1">
                <span class="input-group-text">liter</span>
            </div>
            @error('kapasitas_bagasi_liter')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="kapasitas_kursi">Kapasitas kursi</label>
            <input class="form-control @error('kapasitas_kursi') is-invalid @enderror" type="number" id="kapasitas_kursi" name="kapasitas_kursi" value="{{ old('kapasitas_kursi', $mobil->kapasitas_kursi) }}" min="1" max="9" step="1">
            @error('kapasitas_kursi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Garansi dan layanan purna jual</h2>
    <p class="form-section-lead">Garansi kendaraan dipakai untuk C3. Garansi baterai ditampilkan terpisah dan tidak dihitung sebagai C3.</p>

    <div class="form-grid-3">
        <div>
            <label class="form-label" for="garansi_kendaraan_tahun">Garansi kendaraan</label>
            <div class="input-group">
                <input class="form-control @error('garansi_kendaraan_tahun') is-invalid @enderror" type="number" id="garansi_kendaraan_tahun" name="garansi_kendaraan_tahun" value="{{ old('garansi_kendaraan_tahun', $mobil->garansi_kendaraan_tahun) }}" min="0" max="30" step="1">
                <span class="input-group-text">tahun</span>
            </div>
            @error('garansi_kendaraan_tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="garansi_kendaraan_km">Batas kilometer kendaraan</label>
            <div class="input-group">
                <input class="form-control @error('garansi_kendaraan_km') is-invalid @enderror" type="number" id="garansi_kendaraan_km" name="garansi_kendaraan_km" value="{{ old('garansi_kendaraan_km', $mobil->garansi_kendaraan_km) }}" min="0" max="1000000" step="1">
                <span class="input-group-text">km</span>
            </div>
            @error('garansi_kendaraan_km')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="garansi_baterai">Garansi baterai</label>
            <div class="input-group">
                <input class="form-control @error('garansi_baterai') is-invalid @enderror" type="number" id="garansi_baterai" name="garansi_baterai" value="{{ old('garansi_baterai', $mobil->garansi_baterai) }}" min="0" max="30" step="1">
                <span class="input-group-text">tahun</span>
            </div>
            @error('garansi_baterai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="garansi_baterai_km">Batas kilometer baterai</label>
            <div class="input-group">
                <input class="form-control @error('garansi_baterai_km') is-invalid @enderror" type="number" id="garansi_baterai_km" name="garansi_baterai_km" value="{{ old('garansi_baterai_km', $mobil->garansi_baterai_km) }}" min="0" max="1000000" step="1">
                <span class="input-group-text">km</span>
            </div>
            @error('garansi_baterai_km')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="batas_km_garansi">Batas kilometer garansi lain</label>
            <div class="input-group">
                <input class="form-control @error('batas_km_garansi') is-invalid @enderror" type="number" id="batas_km_garansi" name="batas_km_garansi" value="{{ old('batas_km_garansi', $mobil->batas_km_garansi) }}" min="0" max="1000000" step="1">
                <span class="input-group-text">km</span>
            </div>
            @error('batas_km_garansi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="skor_layanan">Skor layanan C4</label>
            <select class="form-select @error('skor_layanan') is-invalid @enderror" id="skor_layanan" name="skor_layanan">
                <option value="">Belum dinilai</option>
                @for ($skor = 1; $skor <= 5; $skor++)
                    <option value="{{ $skor }}" @selected((string) old('skor_layanan', $mobil->skor_layanan) === (string) $skor)>Skor {{ $skor }}</option>
                @endfor
            </select>
            <p class="form-text">Rubrik 1–5 berdasarkan cakupan dealer dan layanan resmi.</p>
            @error('skor_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="jumlah_dealer_depok">Dealer resmi di Depok/Jabodetabek</label>
            <input class="form-control @error('jumlah_dealer_depok') is-invalid @enderror" type="number" id="jumlah_dealer_depok" name="jumlah_dealer_depok" value="{{ old('jumlah_dealer_depok', $mobil->jumlah_dealer_depok) }}" min="0" max="100" step="1">
            @error('jumlah_dealer_depok')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="layanan_gratis">Layanan gratis</label>
            <input class="form-control @error('layanan_gratis') is-invalid @enderror" type="text" id="layanan_gratis" name="layanan_gratis" value="{{ old('layanan_gratis', $mobil->layanan_gratis) }}" maxlength="255" placeholder="Contoh: gratis jasa dan suku cadang 5 tahun/75.000 km">
            @error('layanan_gratis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="bantuan_darurat">Bantuan darurat</label>
            <input class="form-control @error('bantuan_darurat') is-invalid @enderror" type="text" id="bantuan_darurat" name="bantuan_darurat" value="{{ old('bantuan_darurat', $mobil->bantuan_darurat) }}" maxlength="255" placeholder="Contoh: layanan darurat 24 jam">
            @error('bantuan_darurat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="catatan_layanan">Catatan layanan</label>
            <textarea class="form-control @error('catatan_layanan') is-invalid @enderror" id="catatan_layanan" name="catatan_layanan" rows="2" maxlength="2000">{{ old('catatan_layanan', $mobil->catatan_layanan) }}</textarea>
            @error('catatan_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="fitur_utama">Fitur utama <span class="text-muted fw-normal">(satu fitur per baris)</span></label>
            <textarea class="form-control @error('fitur_utama') is-invalid @enderror" id="fitur_utama" name="fitur_utama" rows="4" placeholder="Contoh: Layar multimedia 10 inci&#10;Kamera belakang">{{ $fiturValue }}</textarea>
            @error('fitur_utama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('fitur_utama.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Foto kendaraan</h2>
    <p class="form-section-lead">Galeri dikelola setelah data mobil disimpan. Setiap unggahan membutuhkan teks alternatif, sumber, dan informasi lisensi/hak penggunaan.</p>

    @if ($mobil->exists)
        <div class="d-flex flex-wrap align-items-center gap-3">
            @if ($mobil->gambar_url)
                <img class="admin-thumb" src="{{ $mobil->gambar_url }}" alt="{{ $mobil->gambar_utama?->alt_text ?? 'Gambar '.$mobil->nama_lengkap }}">
            @else
                <span class="text-muted small">Belum ada gambar; placeholder desain digunakan pada katalog.</span>
            @endif
            <a class="btn btn-outline-primary" href="{{ route('admin.mobil.show', $mobil) }}#galeri">Kelola galeri</a>
        </div>
    @else
        <p class="text-muted mb-0">Simpan kendaraan terlebih dahulu, lalu tambahkan gambar berlisensi dari halaman detail kendaraan.</p>
    @endif
</div>

<div class="form-section">
    <h2>Sumber dan verifikasi</h2>
    <p class="form-section-lead">Status terverifikasi membutuhkan sumber utama, tautan, tanggal akses, dan seluruh atribut wajib. Sumber per atribut dikelola dari halaman detail.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="sumber_data">Catatan sumber data</label>
            <input class="form-control @error('sumber_data') is-invalid @enderror" type="text" id="sumber_data" name="sumber_data" value="{{ old('sumber_data', $mobil->sumber_data) }}" maxlength="255" placeholder="Ringkasan sumber yang dipakai">
            @error('sumber_data')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="url_sumber">Tautan sumber data</label>
            <input class="form-control @error('url_sumber') is-invalid @enderror" type="url" id="url_sumber" name="url_sumber" value="{{ old('url_sumber', $mobil->url_sumber) }}" maxlength="2048" placeholder="https://...">
            @error('url_sumber')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="sumber_utama">Nama sumber utama</label>
            <input class="form-control @error('sumber_utama') is-invalid @enderror" type="text" id="sumber_utama" name="sumber_utama" value="{{ old('sumber_utama', $mobil->sumber_utama) }}" maxlength="255" placeholder="Contoh: Situs resmi Wuling Indonesia">
            @error('sumber_utama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="url_sumber_utama">Tautan sumber utama</label>
            <input class="form-control @error('url_sumber_utama') is-invalid @enderror" type="url" id="url_sumber_utama" name="url_sumber_utama" value="{{ old('url_sumber_utama', $mobil->url_sumber_utama) }}" maxlength="2048" placeholder="https://...">
            @error('url_sumber_utama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tanggal_akses">Tanggal akses sumber</label>
            <input class="form-control @error('tanggal_akses') is-invalid @enderror" type="date" id="tanggal_akses" name="tanggal_akses" value="{{ $tanggal('tanggal_akses') }}" max="{{ now()->format('Y-m-d') }}">
            @error('tanggal_akses')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tanggal_verifikasi">Tanggal verifikasi</label>
            <input class="form-control @error('tanggal_verifikasi') is-invalid @enderror" type="date" id="tanggal_verifikasi" name="tanggal_verifikasi" value="{{ $tanggal('tanggal_verifikasi') }}" max="{{ now()->format('Y-m-d') }}">
            @error('tanggal_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="terakhir_diperiksa">Terakhir diperiksa</label>
            <input class="form-control @error('terakhir_diperiksa') is-invalid @enderror" type="date" id="terakhir_diperiksa" name="terakhir_diperiksa" value="{{ $tanggal('terakhir_diperiksa') }}" max="{{ now()->format('Y-m-d') }}">
            @error('terakhir_diperiksa')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="kedaluwarsa_data">Pemeriksaan berikutnya</label>
            <input class="form-control @error('kedaluwarsa_data') is-invalid @enderror" type="date" id="kedaluwarsa_data" name="kedaluwarsa_data" value="{{ $tanggal('kedaluwarsa_data') }}">
            @error('kedaluwarsa_data')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="status_verifikasi">Status verifikasi</label>
            <select class="form-select @error('status_verifikasi') is-invalid @enderror" id="status_verifikasi" name="status_verifikasi" required>
                <option value="draft" @selected(old('status_verifikasi', $mobil->status_verifikasi) === 'draft')>Draft</option>
                <option value="terverifikasi" @selected(old('status_verifikasi', $mobil->status_verifikasi) === 'terverifikasi')>Terverifikasi</option>
            </select>
            @error('status_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="catatan_data">Catatan data</label>
            <textarea class="form-control @error('catatan_data') is-invalid @enderror" id="catatan_data" name="catatan_data" rows="3" maxlength="2000" placeholder="Batasan, konflik sumber, atau atribut yang belum tersedia">{{ old('catatan_data', $mobil->catatan_data) }}</textarea>
            @error('catatan_data')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="catatan_verifikasi">Catatan verifikasi</label>
            <textarea class="form-control @error('catatan_verifikasi') is-invalid @enderror" id="catatan_verifikasi" name="catatan_verifikasi" rows="3" maxlength="2000" placeholder="Alasan status harga atau data masih draft">{{ old('catatan_verifikasi', $mobil->catatan_verifikasi) }}</textarea>
            @error('catatan_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-check mt-3">
        <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1" {{ old('is_aktif', $mobil->is_aktif ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_aktif">Tampilkan di katalog publik</label>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan...">
        <i class="bi bi-save" aria-hidden="true"></i>
        {{ $tombol ?? 'Simpan data mobil' }}
    </button>
    <a class="btn btn-outline-secondary" href="{{ $batal ?? route('admin.mobil.index') }}">Batal</a>
</div>
