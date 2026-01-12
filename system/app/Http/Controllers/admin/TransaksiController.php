<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q', '');

        $data = Transaksi::when($q, function ($w) use ($q) {
                    $w->where('kode_transaksi', 'like', "%$q%");
                })
                ->orderByDesc('tanggal')
                ->paginate(20);

        return view('backend.transaksi.index', compact('data', 'q'));
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')
            ->get(['kode_barang', 'nama_barang', 'harga_jual', 'stok']);

        return view('backend.transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'               => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.qty'         => 'required|integer|min:1',
            'items.*.harga'       => 'required|numeric|min:0',
            'bayar'               => 'required|numeric|min:0',
        ], [
            'items.required' => 'Minimal 1 item transaksi harus diisi.',
        ]);

        DB::beginTransaction();
        try {
            $kode    = 'TRX-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
            $tanggal = now();

            $subtotal = collect($request->items)->sum(function ($it) {
                return $it['qty'] * $it['harga'];
            });

            $total  = $subtotal; // tanpa diskon & pajak
            $bayar  = (float) $request->bayar;
            $kembalian = max(0, $bayar - $total);

            $trx = Transaksi::create([
                'kode_transaksi' => $kode,
                'tanggal'        => $tanggal,
                'customer_name'  => $request->customer_name,
                'user_id'        => auth()->id() ?? null,
                'subtotal'       => $subtotal,
                'total'          => $total,
                'bayar'          => $bayar,
                'kembalian'      => $kembalian,
                'status'         => 'SUKSES',
            ]);

            foreach ($request->items as $it) {
                $kodeBarang = $it['kode_barang'];

                $barang = Barang::lockForUpdate()
                    ->where('kode_barang', $kodeBarang)
                    ->firstOrFail();

                $qty   = (int) $it['qty'];
                $harga = (float) $it['harga'];

                if ($barang->stok < $qty) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi.");
                }

                TransaksiItem::create([
                    'transaksi_id' => $trx->id,
                    'kode_barang'  => $barang->kode_barang,
                    'qty'          => $qty,
                    'harga'        => $harga,
                    'subtotal'     => $qty * $harga,
                ]);

                $barang->decrement('stok', $qty);
            }

            DB::commit();

            return redirect()
                ->route('transaksi.show', $trx->id)
                ->with('popup_success', 'Transaksi berhasil disimpan.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withInput()->with('error', $th->getMessage());
        }
    }

    public function show($id)
    {
        $trx = Transaksi::with('items.barang', 'user', 'cancelledBy')->findOrFail($id);
        return view('backend.transaksi.show', compact('trx'));
    }

    public function print($id)
    {
        $trx = Transaksi::with('items.barang', 'user')->findOrFail($id);
        return view('backend.transaksi.print', compact('trx'));
    }

    // tidak dipakai
    public function edit($id){ abort(404); }
    public function update(Request $request, $id){ abort(404); }

    public function cancel($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $trx = Transaksi::with('items')->lockForUpdate()->findOrFail($id);

            if ($trx->status === 'BATAL') {
                return redirect()
                    ->route('transaksi.show', $trx->id)
                    ->with('error', 'Transaksi sudah dibatalkan sebelumnya.');
            }

            foreach ($trx->items as $item) {
                $barang = Barang::lockForUpdate()
                    ->where('kode_barang', $item->kode_barang)
                    ->first();

                if ($barang) {
                    $barang->increment('stok', $item->qty);
                }
            }

            $trx->status       = 'BATAL';
            $trx->cancelled_at = now();
            $trx->cancelled_by = auth()->id() ?? null;
            $trx->alasan_batal = $request->input('alasan_batal');
            $trx->save();

            DB::commit();

            return redirect()
                ->route('transaksi.show', $trx->id)
                ->with('popup_success', 'Transaksi berhasil dibatalkan. Stok dikembalikan.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $trx = Transaksi::with('items')->findOrFail($id);

            if ($trx->status === 'SUKSES') {
                return back()->with('error', 'Batalkan transaksi dulu sebelum menghapus.');
            }

            TransaksiItem::where('transaksi_id', $trx->id)->delete();
            $trx->delete();

            DB::commit();

            return redirect()
                ->route('transaksi.index')
                ->with('popup_success', 'Transaksi (status BATAL) berhasil dihapus permanen.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }
}
