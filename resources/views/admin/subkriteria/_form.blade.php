<div class="form-section">
    <h2>Rubrik skor</h2>
    <p class="form-section-lead">Satu kombinasi kriteria dan skor hanya boleh ada satu. Skor 1 sampai 5.</p>

    <div class="form-grid">
        <div>
            <label class="form-label" for="kriteria_id">Kriteria</label>
            <select class="form-select @error('kriteria_id') is-invalid @enderror" id="kriteria_id" name="kriteria_id" required>
                <option value="">Pilih kriteria</option>
                @foreach ($kriteria as $item)
                    <option value="{{ $item->id }}" @selected((string) old('kriteria_id', $subkriteria->kriteria_id) === (string) $item->id)>{{ $item->kode }} {{ $item->nama_kriteria }}</option>
                @endforeach
            </select>
            @error('kriteria_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="skor">Skor</label>
            <input class="form-control @error('skor') is-invalid @enderror" type="number" id="skor" name="skor" value="{{ old('skor', $subkriteria->skor) }}" min="1" max="5" step="1" required>
            @error('skor')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-span-2">
            <label class="form-label" for="deskripsi">Deskripsi skor</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" maxlength="1000" required placeholder="Jelaskan kondisi yang menghasilkan skor ini.">{{ old('deskripsi', $subkriteria->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan...">
        <i class="bi bi-save" aria-hidden="true"></i>
        {{ $tombol ?? 'Simpan subkriteria' }}
    </button>
    <a class="btn btn-outline-secondary" href="{{ $batal ?? route('admin.subkriteria.index') }}">Batal</a>
</div>
