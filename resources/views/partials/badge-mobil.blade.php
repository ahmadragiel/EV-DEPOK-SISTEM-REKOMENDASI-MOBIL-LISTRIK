@if ($mobil->status_verifikasi === 'terverifikasi')
    <span class="badge badge-verified"><i class="bi bi-patch-check me-1" aria-hidden="true"></i>Terverifikasi</span>
@else
    <span class="badge badge-draft">Draft</span>
@endif

@if ($mobil->status_harga !== 'terverifikasi')
    <span class="badge badge-warning"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Harga perlu verifikasi</span>
@endif

@if (! $mobil->is_aktif)
    <span class="badge badge-draft">Nonaktif</span>
@endif
