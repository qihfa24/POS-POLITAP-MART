<x-backend>
<section class="content">
    <div class="container-fluid">

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    Laporan Keuangan — {{ $namaBulan }}
                </h3>

                <a href="{{ route('laporan.keuangan.form') }}" class="btn btn-sm btn-secondary">
                    Ganti Bulan
                </a>
            </div>

            <div class="card-body">

                {{-- Ringkasan --}}
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box bg-success">
                            <span class="info-box-icon"><i class="fa fa-money-bill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Penjualan</span>
                                <span class="info-box-number">
                                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                                </span>
                                <small>Periode: {{ $awal->format('d/m/Y') }} - {{ $akhir->format('d/m/Y') }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fa fa-receipt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Jumlah Transaksi</span>
                                <span class="info-box-number">
                                    {{ $jumlahTransaksi }} Transaksi
                                </span>
                                <small>Hanya status <strong>Selesai</strong></small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fa fa-boxes"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Item Terjual</span>
                                <span class="info-box-number">
                                    {{ $totalItemTerjual }} pcs
                                </span>
                                <small>Akumulasi semua qty item</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel transaksi --}}
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width:50px;">No</th>
                                <th style="width:140px;">Tanggal</th>
                                <th>Kode Transaksi</th>
                                <th>Pelanggan</th>
                                <th style="width:120px;">Total</th>
                                <th style="width:90px;">Status</th>
                                <th style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $i => $t)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="text-center">
                                        {{ $t->tanggal ? \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td>{{ $t->kode_transaksi }}</td>
                                    <td>{{ $t->customer_name ?: '-' }}</td>
                                    <td class="text-right">
                                        Rp {{ number_format($t->total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($t->status === 'BATAL')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('transaksi.show', $t->id) }}"
                                           class="btn btn-sm btn-info">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        Belum ada transaksi untuk periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</section>
</x-backend>
