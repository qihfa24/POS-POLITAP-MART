<nav class="main-header navbar navbar-expand navbar-white navbar-light"
     style="box-shadow:0 2px 4px rgba(0,0,0,.08);">

    {{-- LEFT NAVBAR LINKS --}}
    <ul class="navbar-nav">
        {{-- tombol untuk buka/close sidebar --}}
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        {{-- judul aplikasi kecil di kiri --}}
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('backend.dashboard') }}" class="nav-link font-weight-bold">
                POS POLITAP MART
            </a>
        </li>
    </ul>

    {{-- RIGHT NAVBAR LINKS --}}
    <ul class="navbar-nav ml-auto">

        {{-- SHORTCUT: TRANSAKSI BARU --}}
        <li class="nav-item d-none d-sm-inline-block mr-2">
            <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-success">
                <i class="fa fa-cash-register"></i> Transaksi Baru
            </a>
        </li>
        {{-- LABEL USER SEDERHANA (TANPA DROPDOWN / LOGIN) --}}
        <li class="nav-item d-flex align-items-center px-2">
            <i class="fa fa-user-circle mr-1"></i>
            <span class="text-muted small">Admin POS</span>
        </li>
    </ul>
</nav>
