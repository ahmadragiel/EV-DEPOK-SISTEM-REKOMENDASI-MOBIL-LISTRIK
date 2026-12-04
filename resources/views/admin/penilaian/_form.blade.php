<div class="form-section">
    <h2>Pasangan mobil dan kriteria</h2>
    <p class="form-section-lead">Satu mobil hanya boleh punya satu nilai untuk setiap kriteria. Gunakan tombol edit bila pasangan sudah ada.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="mobil_id">Mobil</label>
            <select class="form-select @error('mobil_id') is-invalid @enderror" id="mobil_id" name="mobil_id" required>
                <option value="">Pilih mobil</option>
                @foreach ($mobils as $mobil)
                    <option value="{{ $mobil->id }}" @selected((string) old('mobil_id', $penilaian->mobil_id) === (string) $mobil->id)>{{ $mobil->kode_label }} {{ $mobil->nama_lengkap }}</option>
                @endforeach
            </select>
            @error('mobil_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="kriteria_id">Kriteria</label>
            <select class="form-select @error('kriteria_id') is-invalid @enderror" id="kriteria_id" name="kriteria_id" required>
                <option value="">Pilih kriteria</option>
                @foreach ($kriterias as $kriteria)
                    <option value="{{ $kriteria->id }}" @selected((string) old('kriteria_id', $penilaian->kriteria_id) === (string) $kriteria->id)>{{ $kriteria->kode }} {{ $kriteria->nama_kriteria }} ({{ $kriteria->satuan ?: 'tanpa satuan' }})</option>
                @endforeach
            </select>
            @error('kriteria_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="nilai">Nilai</label>
            <input class="form-control @error('nilai') is-invalid @enderror" type="number" id="nilai" name="nilai" value="{{ old('nilai', $penilaian->nilai !== null ? (float) $penilaian->nilai : '') }}" min="0" step="0.0001" required>
            <p class="form-text">Untuk C1 harga, isi rupiah penuh. Untuk C5, isi menit.</p>
            @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="status_verifikasi">Status verifikasi</label>
            <select class="form-select @error('status_verifikasi') is-invalid @enderror" id="status_verifikasi" name="status_verifikasi" required>
                <option value="belum_verifikasi" @selected(old('status_verifikasi', $penilaian->status_verifikasi) === 'belum_verifikasi')>Belum terverifikasi</option>
                <option value="terverifikasi" @selected(old('status_verifikasi', $penilaian->status_verifikasi) === 'terverifikasi')>Terverifikasi</option>
            </select>
            <p class="form-text">Status terverifikasi wajib disertai tanggal dan sumber yang dapat diperiksa.</p>
            @error('status_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Sumber dan catatan</h2>
    <p class="form-section-lead">Setiap nilai harus dapat ditelusuri. Sumber data wajib diisi.</p>

    <div class="form-grid">
        <div class="form-span-2">
            <label class="form-label" for="sumber_data">Sumber data</label>
            <input class="form-control @error('sumber_data') is-invalid @enderror" type="text" id="sumber_data" name="sumber_data" value="{{ old('sumber_data', $penilaian->sumber_data) }}" maxlength="255" required placeholder="Contoh: halaman harga resmi produsen atau rubrik layanan">
            @error('sumber_data')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="url_sumber">Tautan sumber</label>
            <input class="form-control @error('url_sumber') is-invalid @enderror" type="url" id="url_sumber" name="url_sumber" value="{{ old('url_sumber', $penilaian->url_sumber) }}" maxlength="2048" placeholder="https://...">
            @error('url_sumber')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="tanggal_verifikasi">Tanggal verifikasi</label>
            <input class="form-control @error('tanggal_verifikasi') is-invalid @enderror" type="date" id="tanggal_verifikasi" name="tanggal_verifikasi" value="{{ old('tanggal_verifikasi', $penilaian->tanggal_verifikasi?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}">
            <p class="form-text">Wajib bila status terverifikasi.</p>
            @error('tanggal_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="catatan">Catatan</label>
            <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3" maxlength="2000">{{ old('catatan', $penilaian->catatan) }}</textarea>
            @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan...">
        <i class="bi bi-save" aria-hidden="true"></i>
        {{ $tombol ?? 'Simpan penilaian' }}
    </button>
    <a class="btn btn-outline-secondary" href="{{ $batal ?? route('admin.penilaian.index') }}">Batal</a>
</div>
