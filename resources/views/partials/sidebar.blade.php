<aside class="sidebar shadow">

    {{-- Header --}}
    <div class="sidebar-header text-center py-4">

        <i class="bi bi-tools text-white display-5"></i>

        <h5 class="text-white fw-bold mt-2 mb-0">

            Bengkel Maju Motor

        </h5>

        <small class="text-light">

            Management System

        </small>

    </div>

    <ul class="nav flex-column">

        {{-- Dashboard --}}
        <li class="nav-item">

            <a
                href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                <span>Dashboard</span>

            </a>

        </li>

        {{-- MASTER DATA --}}
        <li class="sidebar-title">

            <i class="bi bi-folder2-open"></i>

            Master Data

        </li>

        <li class="nav-item">

            <a
                href="{{ route('pelanggan.index') }}"
                class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">

                <i class="bi bi-people-fill"></i>

                <span>Pelanggan</span>

            </a>

        </li>

        <li class="nav-item">

            <a
                href="{{ route('kendaraan.index') }}"
                class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}">

                <i class="bi bi-car-front-fill"></i>

                <span>Kendaraan</span>

            </a>

        </li>

        <li class="nav-item">

            <a
                href="{{ route('mekanik.index') }}"
                class="nav-link {{ request()->routeIs('mekanik.*') ? 'active' : '' }}">

                <i class="bi bi-person-workspace"></i>

                <span>Mekanik</span>

            </a>

        </li>

        <li class="nav-item">

            <a
                href="{{ route('sparepart.index') }}"
                class="nav-link {{ request()->routeIs('sparepart.*') ? 'active' : '' }}">

                <i class="bi bi-box-seam-fill"></i>

                <span>Sparepart</span>

            </a>

        </li>

        {{-- TRANSAKSI --}}
        <li class="sidebar-title">

            <i class="bi bi-tools"></i>

            Transaksi

        </li>

        <li class="nav-item">

            <a
                href="{{ route('servis.index') }}"
                class="nav-link {{ request()->routeIs('servis.*') ? 'active' : '' }}">

                <i class="bi bi-wrench-adjustable-circle-fill"></i>

                <span>Servis</span>

            </a>

        </li>

        {{-- LAPORAN --}}
        <li class="sidebar-title">

            <i class="bi bi-file-earmark-bar-graph"></i>

            Laporan

        </li>

        <li class="nav-item">

            <a
                href="{{ route('laporan.index') }}"
                class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">

                <i class="bi bi-file-earmark-text-fill"></i>

                <span>Laporan Servis</span>

            </a>

        </li>

    </ul>

    {{-- Footer --}}
    <div class="sidebar-footer">

        <hr>

        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                class="btn btn-danger w-100">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

</aside>