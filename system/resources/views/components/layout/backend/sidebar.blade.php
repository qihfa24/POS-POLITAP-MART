<aside class="main-sidebar elevation-4" style="background:rgba(30,60,40,0.9); backdrop-filter:blur(6px); color:white;">

  <!-- Brand -->
  <div style="background:#145A32; padding:12px; display:flex; align-items:center;">
    <img src="{{ url('public/backend/dist/img/PPM.jpg') }}" alt="Logo"
         style="width:48px; height:48px; border-radius:8px; object-fit:cover; margin-right:10px;">
    <span style="font-size:15px; font-weight:700;">POS POLITAP MART</span>
  </div>

  <div class="sidebar">

    <!-- User -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ url('public/backend/dist/img/PPM.jpg') }}" class="img-circle elevation-2"
             style="width:40px; height:40px; object-fit:cover;">
      </div>
      <div class="info">
        <a class="d-block" style="color:white; font-weight:600;">Admin POS</a>
      </div>
    </div>

    @php
      // helper cek aktif (route name / url path)
      $is = fn($patterns) => collect((array)$patterns)->some(function($p){
        return request()->routeIs($p) || request()->is($p);
      });

      // grup Admin POS terbuka jika salah satu submenu aktif
      $adminGroupOpen = $is([
        'backend/transaksi*','transaksi.*',
        'backend/stok-mutasi*','stok-mutasi.*',
        'backend/laporan*','laporan.keuangan.*',
      ]);
    @endphp

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" data-accordion="false">

        {{-- Dashboard --}}
        <li class="nav-item">
          <a href="{{ url('backend') }}"
             class="nav-link {{ $is(['backend','backend/']) ? 'active' : '' }}"
             style="color:white;">
            <i class="fa fa-home nav-icon"></i>
            <span class="nav-text">Dashboard</span>
          </a>
        </li>

        {{-- =================== ADMIN POS (Dropdown) =================== --}}
        <li class="nav-item {{ $adminGroupOpen ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $adminGroupOpen ? 'active' : '' }}" style="color:white;">
            <i class="fa fa-user-cog nav-icon"></i>
            <span class="nav-text">Admin POS</span>
            <i class="right fas fa-angle-left"></i>
          </a>

          <ul class="nav nav-treeview" style="padding-left:10px;">
            {{-- Transaksi --}}
            <li class="nav-item">
              <a href="{{ url('backend/transaksi') }}"
                 class="nav-link {{ $is(['backend/transaksi*','transaksi.*']) ? 'active' : '' }}"
                 style="color:white;">
                <i class="fa fa-receipt nav-icon"></i>
                <span class="nav-text">Transaksi</span>
              </a>
            </li>
            {{-- Laporan Keuangan --}}
            <li class="nav-item">
              <a href="{{ url('backend/laporan/keuangan') }}"
                 class="nav-link {{ $is(['backend/laporan*','laporan.keuangan.*']) ? 'active' : '' }}"
                 style="color:white;">
                <i class="fa fa-chart-line nav-icon"></i>
                <span class="nav-text">Laporan Keuangan</span>
              </a>
            </li>
          </ul>
        </li>
        {{-- ================= END ADMIN POS (Dropdown) ================= --}}

        {{-- Barang --}}
        <li class="nav-item">
          <a href="{{ url('backend/barang') }}"
             class="nav-link {{ $is(['backend/barang*']) ? 'active' : '' }}"
             style="color:white;">
            <i class="fa fa-cubes nav-icon"></i>
            <span class="nav-text">Barang</span>
          </a>
        </li>

        <hr style="border-color:rgba(255,255,255,0.15)">

      </ul>
    </nav>

    <!-- Styling: sejajarkan ikon-teks, aktif & treeview rapi -->
    <style>
      .nav-sidebar .nav-link{
        display:flex; align-items:center; gap:10px;
      }
      .nav-sidebar .nav-link .nav-icon{ margin-right:0; }
      .nav-sidebar .nav-link .right{ margin-left:auto; }

      .nav-sidebar .nav-link.active{
        background: rgba(255,255,255,0.12) !important;
        color:#fff !important;
        border-radius:8px;
      }
      .nav-treeview .nav-link{ color:#fff !important; }
      .nav-treeview .nav-link.active{
        background: rgba(255,255,255,0.08) !important;
        border-radius:8px;
      }
      .nav-sidebar .nav-link p{ margin:0; } /* buang margin default p */
    </style>

  </div>
</aside>
