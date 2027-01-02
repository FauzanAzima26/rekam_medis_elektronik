@php
use Illuminate\Support\Facades\Auth;
@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z"
                        fill="#7367F0" />
                    <path
                        opacity="0.06"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z"
                        fill="#161616" />
                    <path
                        opacity="0.06"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z"
                        fill="#161616" />
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z"
                        fill="#7367F0" />
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bold">RME</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Page -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        @if (in_array(Auth::user()->role, ['OWNER', 'RESEPSIONIS']))
        <li class="menu-item {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
            <a href="{{ route('pasien.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Data Pasien">Data Pasien</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
            <a href="{{ route('pendaftaran.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Pendaftaran Pasien">Pendaftaran Pasien</div>
            </a>
        </li>
        @endif

        @if (in_array(Auth::user()->role, ['OWNER', 'RESEPSIONIS', 'DOKTER']))
        <li class="menu-item {{ request()->routeIs('antrean-pemeriksaan.*') ? 'active' : '' }}">
            <a href="{{ route('antrean-pemeriksaan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Antrean Pemeriksaan">Antrean Pemeriksaan</div>
            </a>
        </li>
        @endif

        @if (in_array(Auth::user()->role, ['OWNER', 'RESEPSIONIS']))
        <li class="menu-item {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
            <a href="{{ route('pembayaran.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Pembayaran Pasien">Pembayaran Pasien</div>
            </a>
        </li>
        @endif

        @if (Auth::user()->role === 'OWNER')
        <li class="menu-item {{ request()->routeIs('keuangan.*') ? 'active' : '' }}">
            <a href="{{ route('keuangan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Laporan Keuangan">Laporan Keuangan</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <a href="{{ route('users.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Manajemen Pengguna">Manajemen Pengguna</div>
            </a>
        </li>
        @endif

        @if (in_array(Auth::user()->role, ['OWNER', 'RESEPSIONIS', 'DOKTER']))
        <li class="menu-item {{ request()->routeIs('arsip.*') ? 'active' : '' }}">
            <a href="{{ route('arsip.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div data-i18n="Baru Dihapus">Baru Dihapus</div>
            </a>
        </li>
        @endif
    </ul>
</aside>