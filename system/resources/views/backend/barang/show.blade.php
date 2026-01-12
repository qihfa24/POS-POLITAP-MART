<x-backend>
    @php $v = optional($barang->updated_at)->timestamp ?? time(); @endphp

    <section class="content">
        <div class="container-fluid mt-4">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">

                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                        {{-- Header --}}
                        <div class="card-header bg-success text-white d-flex align-items-center">
                            <i class="fas fa-box-open me-2"></i>
                            <h4 class="mb-0">Detail Barang</h4>
                        </div>

                        {{-- Body --}}
                        <div class="card-body p-4">
                            <div class="row g-4">

                                {{-- Foto Barang --}}
                                <div class="col-md-5 text-center">
                                    <div class="p-3 bg-light rounded shadow-sm">
                                        @if ($barang->foto)
                                            <a href="{{ route('barang.foto', $barang->kode_barang) }}?v={{ $v }}" target="_blank" class="d-inline-block">
                                                <img src="{{ route('barang.foto', $barang->kode_barang) }}?v={{ $v }}"
                                                     class="img-fluid rounded-3 shadow-sm border"
                                                     alt="Foto {{ $barang->nama_barang }}"
                                                     style="max-height: 250px; object-fit: cover;">
                                            </a>
                                            <p class="text-muted mt-2 small">Klik gambar untuk melihat ukuran penuh</p>
                                        @else
                                            <div class="text-muted py-5">
                                                <i class="fas fa-image fa-3x mb-2"></i>
                                                <p class="mb-0">Tidak ada foto</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Detail Barang --}}
                                <div class="col-md-7">
                                    <table class="table table-borderless align-middle">
                                        <tr>
                                            <th class="text-muted" width="40%">Kode Barang</th>
                                            <td class="fw-semibold">{{ $barang->kode_barang }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Nama Barang</th>
                                            <td class="fw-semibold">{{ $barang->nama_barang }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Satuan</th>
                                            <td>{{ $barang->satuan }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Harga Jual</th>
                                            <td>
                                                <span class="badge bg-success fs-6">
                                                    Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Stok</th>
                                            <td>{{ $barang->stok }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Tanggal</th>
                                            <td>{{ \Carbon\Carbon::parse($barang->tanggal)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Diperbarui</th>
                                            <td>{{ optional($barang->updated_at)->diffForHumans() }}</td>
                                        </tr>
                                    </table>

                                    {{-- Tombol Aksi --}}
                                    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('barang.edit', $barang->kode_barang) }}" class="btn btn-warning text-white">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('barang.destroy', $barang->kode_barang) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger js-delete">
                                                    <i class="fas fa-trash-alt"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="card-footer bg-light text-end text-muted small">
                            Terakhir diperbarui: {{ optional($barang->updated_at)->diffForHumans() ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-backend>
