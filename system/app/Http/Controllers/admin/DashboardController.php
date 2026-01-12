<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today      = Carbon::today();
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth   = Carbon::now()->endOfMonth();

        // === STATISTIK BARANG ===
        $totalBarang = Barang::count();

        $stokHabis = Barang::where('stok', '<=', 0)->count();

        $stokMenipis = Barang::where('stok', '>', 0)
            ->where('stok', '<=', 10)
            ->count();

        // === STATISTIK TRANSAKSI ===
        $penjualanHariIni = Transaksi::where('status', 'SUKSES')
            ->whereDate('tanggal', $today)
            ->sum('total');

        $jumlahTransaksiHariIni = Transaksi::where('status', 'SUKSES')
            ->whereDate('tanggal', $today)
            ->count();

        $penjualanBulanIni = Transaksi::where('status', 'SUKSES')
            ->whereBetween('tanggal', [$startMonth, $endMonth])
            ->sum('total');

        $transaksiTerbaru = Transaksi::orderByDesc('tanggal')
            ->limit(5)
            ->get();

        // === DATA GRAFIK: PENJUALAN 3 HARI TERAKHIR ===
        $chartLabels = [];
        $chartData   = [];

        // 3 hari ke belakang: H-2, H-1, H
        for ($i = 2; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);

            $chartLabels[] = $day->format('d/m'); // contoh: 01/11
            $chartData[]   = Transaksi::where('status', 'SUKSES')
                ->whereDate('tanggal', $day)
                ->sum('total');
        }

        // === TOP 5 MAKANAN/BARANG TERLARIS BULAN INI ===
        $topTerlaris = DB::table('transaksi_items')
            ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
            ->join('barang', 'transaksi_items.kode_barang', '=', 'barang.kode_barang')
            ->where('transaksis.status', 'SUKSES')
            ->whereBetween('transaksis.tanggal', [$startMonth, $endMonth])
            ->select(
                'barang.kode_barang',
                'barang.nama_barang',
                DB::raw('SUM(transaksi_items.qty) as total_qty')
            )
            ->groupBy('barang.kode_barang', 'barang.nama_barang')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('backend.index', compact(
            'totalBarang',
            'stokHabis',
            'stokMenipis',
            'penjualanHariIni',
            'jumlahTransaksiHariIni',
            'penjualanBulanIni',
            'transaksiTerbaru',
            'chartLabels',
            'chartData',
            'topTerlaris'
        ));
    }
}
