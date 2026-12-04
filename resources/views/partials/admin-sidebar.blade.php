@php
    $navItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-speedometer2'],
        ['route' => 'admin.mobil.index', 'label' => 'Data mobil', 'icon' => 'bi-car-front'],
        ['route' => 'admin.kriteria.index', 'label' => 'Kriteria dan bobot', 'icon' => 'bi-sliders'],
        ['route' => 'admin.subkriteria.index', 'label' => 'Subkriteria', 'icon' => 'bi-list-check'],
        ['route' => 'admin.penilaian.index', 'label' => 'Penilaian', 'icon' => 'bi-clipboard-data'],
        ['route' => 'admin.perhitungan.index', 'label' => 'Perhitungan SAW', 'icon' => 'bi-calculator'],
        ['route' => 'admin.riwayat.index', 'label' => 'Riwayat rekomendasi', 'icon' => 'bi-clock-history'],
        ['route' => 'admin.pengaturan.index', 'label' => 'Pengaturan akun', 'icon' => 'bi-gear'],
    ];
@endphp

<div class="sidebar-brand">
    <span class="brand-plate">
        <img class="sidebar-logo" src="{{ asset('images/brand/ev-depok-logo.svg') }}" alt="EV Depok" width="165" height="44">
    </span>
    <span class="brand-sub">Panel administrator</span>
</div>

<nav aria-label="{{ isset($mobile) && $mobile ? 'Navigasi administrator seluler' : 'Navigasi administrator' }}">
    <div class="sidebar-section">Ruang kerja</div>
    @foreach ($navItems as $item)
        @php
            $isActive = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route']));
        @endphp
        <a class="sidebar-link {{ $isActive ? 'active' : '' }}" href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif>
            <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach

    <div class="sidebar-section">Antrean verifikasi</div>
    <a class="sidebar-link" href="{{ route('admin.mobil.index', ['status_harga' => 'perlu_verifikasi']) }}">
        <i class="bi bi-exclamation-diamond" aria-hidden="true"></i>
        <span>Harga perlu verifikasi</span>
    </a>
    <a class="sidebar-link" href="{{ route('admin.mobil.index', ['status' => 'draft']) }}">
        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
        <span>Mobil draft</span>
    </a>
    <a class="sidebar-link" href="{{ route('admin.penilaian.index', ['status' => 'belum_verifikasi']) }}">
        <i class="bi bi-clipboard-check" aria-hidden="true"></i>
        <span>Penilaian belum verifikasi</span>
    </a>
</nav>

<div class="sidebar-foot">
    <a class="sidebar-link" href="{{ route('home') }}" target="_blank" rel="noopener">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        <span>Lihat situs publik</span>
    </a>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Keluar</span>
        </button>
    </form>
    <p class="small mb-0 mt-2 px-2 sidebar-user">Masuk sebagai {{ auth()->user()->username }}</p>
</div>
