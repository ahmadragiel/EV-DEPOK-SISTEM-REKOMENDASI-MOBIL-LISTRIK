@php use App\Support\Format; @endphp

<div class="form-section">
    <h2>Definisi kriteria</h2>
    <p class="form-section-lead">Kode harus unik. Jenis menentukan arah normalisasi SAW.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="kode">Kode kriteria</label>
            <input class="form-control @error('kode') is-invalid @enderror" type="text" id="kode" name="kode" value="{{ old('kode', $kriteria->kode) }}" maxlength="10" required placeholder="Contoh: C6">
            <p class="form-text">Huruf dan angka saja, tanpa spasi.</p>
            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="nama_kriteria">Nama kriteria</label>
            <input class="form-control @error('nama_kriteria') is-invalid @enderror" type="text" id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" maxlength="100" required>
            @error('nama_kriteria')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="jenis">Jenis</label>
            <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                <option value="benefit" @selected(old('jenis', $kriteria->jenis) === 'benefit')>Benefit (lebih besar lebih baik)</option>
                <option value="cost" @selected(old('jenis', $kriteria->jenis) === 'cost')>Cost (lebih kecil lebih baik)</option>
            </select>
            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="bobot">Bobot</label>
            <input class="form-control @error('bobot') is-invalid @enderror" type="number" id="bobot" name="bobot" value="{{ old('bobot', (float) $kriteria->bobot) }}" min="0" max="1" step="0.0001" required>
            <p class="form-text">Total semua kriteria aktif harus 1,0000.</p>
            @error('bobot')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="satuan">Satuan</label>
            <input class="form-control @error('satuan') is-invalid @enderror" type="text" id="satuan" name="satuan" value="{{ old('satuan', $kriteria->satuan) }}" maxlength="30" placeholder="Contoh: km, tahun, skor">
            @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" maxlength="2000">{{ old('deskripsi', $kriteria->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-check mt-3">
        <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1" {{ old('is_aktif', $kriteria->is_aktif ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_aktif">Aktifkan kriteria ini</label>
        <p class="form-text mb-0">Mengaktifkan kriteria mengubah total bobot. Pastikan total tetap 1,0000.</p>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan...">
        <i class="bi bi-save" aria-hidden="true"></i>
        {{ $tombol ?? 'Simpan kriteria' }}
    </button>
    <a class="btn btn-outline-secondary" href="{{ $batal ?? route('admin.kriteria.index') }}">Batal</a>
</div>
