<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        return view('backend.barang.index', compact('barang'));
    }

    public function create()
    {
        if (request()->ajax()) {
            $barang = new Barang();
            return view('backend.barang._form', compact('barang'));
        }

        return view('backend.barang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'satuan'      => 'required|string|max:50',
            'harga_jual'  => 'required|numeric|min:0',
            'tanggal'     => 'required|date',
            'stok'        => 'required|integer|min:0',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_webcam' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $barang = new Barang($validated);
            $barang->save();

            $barang->handleUploadFoto($request);

            DB::commit();

            return redirect()
                ->route('barang.index')
                ->with('popup_success', 'Barang berhasil ditambahkan.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withInput()->with('error', $th->getMessage());
        }
    }

    public function show($kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();
        return view('backend.barang.show', compact('barang'));
    }

    public function edit($kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();

        if (request()->ajax()) {
            return view('backend.barang._form', compact('barang'));
        }

        return view('backend.barang.edit', compact('barang'));
    }

    public function update(Request $request, $kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan'      => 'required|string|max:50',
            'harga_jual'  => 'required|numeric|min:0',
            'tanggal'     => 'required|date',
            'stok'        => 'required|integer|min:0',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_webcam' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $barang->update($validated);

            if ($request->hasFile('foto') || $request->filled('foto_webcam')) {
                $barang->handleUploadFoto($request, true);
            }

            DB::commit();

            if ($request->ajax()) {
                $row = view('backend.barang._row', compact('barang'))->render();
                return response()->json([
                    'message' => 'Data barang berhasil diperbarui!',
                    'row'     => $row,
                    'id'      => $barang->kode_barang,
                ]);
            }

            return redirect()
                ->route('barang.index')
                ->with('popup_success', 'Data barang berhasil diperbarui!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withInput()->with('error', $th->getMessage());
        }
    }

    public function foto($kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();
        if (!$barang->foto) abort(404);

        $path = base_path('../public/' . $barang->foto);
        if (!file_exists($path)) abort(404);

        return response()->file($path, [
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }

    public function destroy($kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();

        if ($barang->foto) {
            $p = base_path('../public/' . $barang->foto);
            if (file_exists($p) && is_file($p)) {
                @unlink($p);
            }
        }

        $barang->delete();

        if (request()->ajax()) {
            return response()->json([
                'message' => 'Data barang berhasil dihapus!',
                'id'      => $kode_barang,
            ]);
        }

        return redirect()
            ->route('barang.index')
            ->with('popup_success', 'Data barang berhasil dihapus!');
    }
}
