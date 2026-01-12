<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /**
     * Form pilih bulan & tahun laporan keuangan.
     */
    public function keuanganForm(Request $request)
    {
        // default ke bulan & tahun sekarang
        $now   = Carbon::now();
        $bulan = (int) $request->get('bulan', $now->month);
        $tahun = (int) $request->get('tahun', $now->year);

        return view('backend.laporan.keuangan_form', compact('bulan', 'tahun'));
    }

    /**
     * Laporan keuangan bulanan:
     * - daftar transaksi sukses dalam bulan tsb
     * - total penjualan
     * - jumlah transaksi
     * - total item terjual
     */
    public function keuanganBulanan(Request $request)
    {
        // ambil bulan & tahun dari query, kalau kosong pakai sekarang
        $now   = Carbon::now();
        $bulan = (int) $request->get('bulan', $now->month);
        $tahun = (int) $request->get('tahun', $now->year);

        // tanggal awal & akhir bulan
        $awal  = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhir = (clone $awal)->endOfMonth()->endOfDay();

        // ambil transaksi status SUKSES di rentang tanggal tsb
        $transaksi = Transaksi::where('status', 'SUKSES')
            ->whereBetween('tanggal', [$awal, $akhir])
            ->orderBy('tanggal')
            ->get();

        // hitung ringkasan
        $totalPenjualan  = $transaksi->sum('total');
        $jumlahTransaksi = $transaksi->count();

        $ids = $transaksi->pluck('id');
        $totalItemTerjual = $ids->isEmpty()
            ? 0
            : TransaksiItem::whereIn('transaksi_id', $ids)->sum('qty');

        // nama bulan untuk ditampilkan
        $namaBulan = $awal->translatedFormat('F Y'); // contoh: "November 2025"

        return view('backend.laporan.keuangan_bulanan', [
            'transaksi'        => $transaksi,
            'totalPenjualan'   => $totalPenjualan,
            'jumlahTransaksi'  => $jumlahTransaksi,
            'totalItemTerjual' => $totalItemTerjual,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'namaBulan'        => $namaBulan,
            'awal'             => $awal,
            'akhir'            => $akhir,
        ]);
    }
}
