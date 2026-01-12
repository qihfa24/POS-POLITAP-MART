<x-backend>
    @push('styles')
    <style>
        .actions{display:inline-flex;align-items:center;gap:.4rem;white-space:nowrap}
        .actions form{margin:0;display:inline}
        .actions .btn{padding:.25rem .5rem}
    </style>
    @endpush

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            {{-- Tombol tambah (pakai route name) --}}
                            <a href="{{ route('barang.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Tambah
                            </a>
                            <h3 class="card-title mb-0">Data Barang</h3>
                        </div>

                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover align-middle">
                                <thead class="table-success">
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Satuan</th>
                                        <th>Harga Jual</th>
                                        <th>Tanggal</th>
                                        <th>Stok</th>
                                        <th>Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barang as $key => $item)
                                        @php
                                            // cache-buster supaya gambar terbaru tidak nyangkut
                                            $v = optional($item->updated_at)->timestamp ?? time();
                                        @endphp
                                        <tr class="text-center">
                                            <td>{{ $key + 1 }}</td>

                                            <td class="text-center">
                                                <div class="actions">
                                                    {{-- Edit (pakai route name) --}}
                                                    <a href="{{ route('barang.edit', $item->kode_barang) }}"
                                                       class="btn btn-warning btn-sm text-white">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                    {{-- Lihat/Detail --}}
                                                    <a href="{{ route('barang.show', $item->kode_barang) }}"
                                                       class="btn btn-info btn-sm text-white">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    {{-- Hapus (SweetAlert2 aktif karena class js-delete) --}}
                                                    <form action="{{ route('barang.destroy', $item->kode_barang) }}"
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm js-delete">
                                                            <i class="fas fa-trash-alt"></i>
                                                            <span class="d-none d-md-inline"> Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                            <td>{{ $item->kode_barang }}</td>
                                            <td>{{ $item->nama_barang }}</td>
                                            <td>{{ $item->satuan }}</td>
                                            <td>Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>

                                            {{-- opsional: format tanggal biar rapi --}}
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>

                                            <td>{{ $item->stok }}</td>

                                            <td class="text-center">
                                                @if ($item->foto)
                                                    <a href="{{ route('barang.foto', $item->kode_barang) }}?v={{ $v }}" target="_blank">
                                                        <img
                                                            src="{{ route('barang.foto', $item->kode_barang) }}?v={{ $v }}"
                                                            alt="Foto {{ $item->nama_barang }}"
                                                            loading="lazy"
                                                            style="width:70px;height:70px;object-fit:cover;border-radius:8px;box-shadow:0 0 6px rgba(0,0,0,.2);">
                                                    </a>
                                                @else
                                                    <span class="badge bg-secondary">Tidak ada</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-backend>
