<x-backend>
<section class="content">
    <div class="container-fluid">
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Data Transaksi</h3>

                <div class="d-flex align-items-center">
                    <form class="form-inline" method="GET">
                        <input type="text"
                               name="q"
                               value="{{ $q ?? '' }}"
                               class="form-control form-control-sm"
                               placeholder="Cari kode transaksi...">
                        <button class="btn btn-sm btn-secondary ml-2" type="submit">Cari</button>
                    </form>

                    <a href="{{ route('transaksi.create') }}"
                       class="btn btn-sm btn-primary ml-3">
                        + Transaksi Baru
                    </a>
                </div>
            </div>

            <div class="card-body">

                @if(session('popup_success'))
                    <div class="alert alert-success">{{ session('popup_success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width:50px;">No</th>
                                <th>Kode Transaksi</th>
                                <th style="width:140px;">Tanggal</th>
                                <th>Pelanggan</th>
                                <th style="width:90px;">Status</th>
                                <th style="width:130px;">Total</th>
                                <th style="width:220px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $r)
                                <tr>
                                    <td class="text-center">
                                        {{ ($data->currentPage() - 1) * $data->perPage() + $i + 1 }}
                                    </td>
                                    <td>{{ $r->kode_transaksi }}</td>
                                    <td class="text-center">
                                        {{ $r->tanggal ? \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td>{{ $r->customer_name ?: '-' }}</td>
                                    <td class="text-center">
                                        @if($r->status === 'BATAL')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        Rp {{ number_format($r->total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        {{-- DETAIL --}}
                                        <a href="{{ route('transaksi.show', $r->id) }}"
                                           class="btn btn-sm btn-info">
                                            Detail
                                        </a>

                                        {{-- BATALKAN (hanya jika SUKSES) --}}
                                        @if($r->status === 'SUKSES')
                                            <button type="button"
                                                    class="btn btn-sm btn-warning js-btn-batal"
                                                    data-id="{{ $r->id }}"
                                                    data-kode="{{ $r->kode_transaksi }}">
                                                Batalkan
                                            </button>

                                            {{-- form batalkan (tetap pakai route lama) --}}
                                            <form id="form-batal-{{ $r->id }}"
                                                  action="{{ route('transaksi.cancel', $r->id) }}"
                                                  method="POST"
                                                  class="d-none">
                                                @csrf
                                            </form>
                                        @else
                                            {{-- HAPUS (hanya jika BATAL) --}}
                                            <button type="button"
                                                    class="btn btn-sm btn-danger js-btn-hapus"
                                                    data-id="{{ $r->id }}"
                                                    data-kode="{{ $r->kode_transaksi }}">
                                                Hapus
                                            </button>

                                            {{-- form hapus (tetap pakai route lama) --}}
                                            <form id="form-hapus-{{ $r->id }}"
                                                  action="{{ route('transaksi.destroy', $r->id) }}"
                                                  method="POST"
                                                  class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $data->withQueryString()->links() }}

            </div>
        </div>
    </div>
</section>

@push('scripts')
{{-- kalau SweetAlert belum pernah dimuat, boleh pakai CDN ini --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== POPUP BATALKAN =====
    document.querySelectorAll('.js-btn-batal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const kode = this.dataset.kode;

            Swal.fire({
                title: 'Batalkan transaksi?',
                html:
                    'Kode: <strong>' + kode + '</strong><br>' +
                    'Transaksi akan diberi status <b>DIBATALKAN</b><br>' +
                    'dan stok barang akan dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, batalkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-batal-' + id).submit();
                }
            });
        });
    });

    // ===== POPUP HAPUS =====
    document.querySelectorAll('.js-btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const kode = this.dataset.kode;

            Swal.fire({
                title: 'Hapus transaksi?',
                html:
                    'Kode: <strong>' + kode + '</strong><br>' +
                    '<span style="color:#e3342f;">Data transaksi (status BATAL) akan dihapus permanen.</span>',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hapus-' + id).submit();
                }
            });
        });
    });

});
</script>
@endpush
</x-backend>
