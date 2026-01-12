<x-backend>
<section class="content">
    <div class="container-fluid">

        @if(session('popup_success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('popup_success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    Detail Transaksi — {{ $trx->kode_transaksi }}
                </h3>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th style="width:120px;">Kode</th>
                                <td>{{ $trx->kode_transaksi }}</td>
                            </tr>
                            <tr>
                                <th>Pelanggan</th>
                                <td>{{ $trx->customer_name ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($trx->status === 'BATAL')
                                        <span class="badge badge-danger">Dibatalkan</span>
                                    @else
                                        <span class="badge badge-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <table class="table table-sm">
                            <tr>
                                <th style="width:120px;">Tanggal</th>
                                <td>
                                    {{ $trx->tanggal ? \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Kasir</th>
                                <td>{{ optional($trx->user)->name ?? '-' }}</td>
                            </tr>
                            @if($trx->status === 'BATAL')
                                <tr>
                                    <th>Dibatalkan</th>
                                    <td>
                                        {{ $trx->cancelled_at
                                            ? \Carbon\Carbon::parse($trx->cancelled_at)->format('d/m/Y H:i')
                                            : '-' }}
                                        oleh {{ optional($trx->cancelledBy)->name ?? '-' }}
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width:40px;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width:70px;">Qty</th>
                                <th style="width:120px;">Harga</th>
                                <th style="width:130px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trx->items as $i => $item)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $item->kode_barang }}</td>
                                    <td>{{ optional($item->barang)->nama_barang ?? '-' }}</td>
                                    <td class="text-center">{{ $item->qty }}</td>
                                    <td class="text-right">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="text-right">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="card mb-3" style="border:2px solid #28a745;">
                            <div class="card-body text-right">
                                <div class="text-muted" style="font-size:14px;">TOTAL</div>
                                <div style="font-size:28px; font-weight:700; color:#28a745;">
                                    Rp {{ number_format($trx->total, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <table class="table table-sm">
                            <tr>
                                <th style="width:130px;">Subtotal</th>
                                <td class="text-right">
                                    Rp {{ number_format($trx->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Bayar</th>
                                <td class="text-right">
                                    Rp {{ number_format($trx->bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Kembalian</th>
                                <td class="text-right">
                                    Rp {{ number_format($trx->kembalian, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    @if($trx->status === 'SUKSES')
                        <a href="{{ route('transaksi.print', $trx->id) }}"
                           target="_blank"
                           class="btn btn-primary">
                            Cetak Struk
                        </a>
                    @else
                        <button type="button" class="btn btn-primary" disabled>
                            Cetak Struk (dibatalkan)
                        </button>
                    @endif
                </div>

            </div>
        </div>

    </div>
</section>
</x-backend>
