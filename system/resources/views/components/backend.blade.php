<!DOCTYPE html>
<html lang="en">

<head>
    {{-- FAVICON --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" type="image/x-icon">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Politap Mart</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
          href="{{ url('public/backend') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/summernote/summernote-bs4.min.css">
    {{-- DataTables --}}
    <link rel="stylesheet" href="{{ url('public/backend') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
          href="{{ url('public/backend') }}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet"
          href="{{ url('public/backend') }}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    {{-- 💚 BACKGROUND & PRELOADER KHUSUS POLITAP MART --}}
    <style>
        /* Background utama konten */
        .content-wrapper {
            background: url("{{ url('public/backend/dist/img/Bg.png') }}") no-repeat center top fixed;
            background-size: cover;
        }

        /* Biar area konten transparan, card tetap putih */
        .content-wrapper > .content {
            background: transparent;
        }

        /* PRELOADER HIJAU */
        .ppm-preloader {
            background: linear-gradient(135deg, #045025, #0a8a46);
            color: #ffffff;
        }

        .ppm-preloader-logo {
            width: 180px;
            height: 180px;
            object-fit: contain;
            border-radius: 24px;
            box-shadow: 0 0 18px rgba(0, 0, 0, 0.45);
            animation: ppm-spin 2.2s linear infinite;
        }

        .ppm-preloader-title {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 18px;
        }

        .ppm-preloader-sub {
            font-size: 13px;
            opacity: 0.9;
        }

        @keyframes ppm-spin {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    {{-- Halaman lain boleh nyuntik CSS tambahan --}}
    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center ppm-preloader">
        <img src="{{ url('public/backend') }}/dist/img/SPAN.png"
             alt="Politap Mart"
             class="ppm-preloader-logo mb-3">

        <div class="text-center">
            <div class="ppm-preloader-title">POLITAP MART</div>
            <div class="ppm-preloader-sub">Memuat sistem kasir, mohon tunggu sebentar...</div>
        </div>
    </div>

    <!-- Navbar -->
    <x-layout.backend.header />

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="{{ url('backend') }}" class="brand-link">
            <img src="{{ url('public/backend') }}/dist/img/PPM.jpg" alt="PPM"
                 class="brand-image img-circle elevation-3" style="opacity:.9; object-fit:cover;">
            <span class="brand-text font-weight-light">Admin POS</span>
        </a>

        <!-- Sidebar -->
        <x-layout.backend.sidebar />
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        {{ $slot }}
    </div>

    <x-layout.backend.footer />

    <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<!-- jQuery -->
<script src="{{ url('public/backend') }}/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ url('public/backend') }}/plugins/jquery-ui/jquery-ui.min.js"></script>
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ url('public/backend') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="{{ url('public/backend') }}/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="{{ url('public/backend') }}/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="{{ url('public/backend') }}/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob -->
<script src="{{ url('public/backend') }}/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="{{ url('public/backend') }}/plugins/moment/moment.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus -->
<script src="{{ url('public/backend') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="{{ url('public/backend') }}/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="{{ url('public/backend') }}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ url('public/backend') }}/dist/js/adminlte.js"></script>
<!-- DataTables -->
<script src="{{ url('public/backend') }}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/jszip/jszip.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/pdfmake/pdfmake.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/pdfmake/vfs_fonts.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{ url('public/backend') }}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

{{-- SweetAlert2 (global) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2200,
            timerProgressBar: true
        });

        @if (session('popup_success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('popup_success')),
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK',
            backdrop: true,
            allowOutsideClick: false,
        });
        @endif

        @if (session('error'))
        Toast.fire({
            icon: 'error',
            title: @json(session('error'))
        });
        @endif

        @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonText: 'Ok'
        });
        @endif
    });

    // Konfirmasi hapus untuk tombol dengan class .js-delete
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-delete');
        if (!btn) return;
        e.preventDefault();
        const form = btn.closest('form');

        Swal.fire({
            title: 'Hapus data ini?',
            text: 'Data yang dihapus tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then((res) => {
            if (res.isConfirmed) form.submit();
        });
    });

    // Konfirmasi simpan untuk form dengan class .js-confirm-save
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.classList.contains('js-confirm-save')) return;
        e.preventDefault();
        Swal.fire({
            title: 'Simpan perubahan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) form.submit();
        });
    });
</script>

{{-- Halaman boleh nyuntik script tambahan --}}
@stack('scripts')

</body>
</html>
