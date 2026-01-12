<x-backend>
<section class="content">
    <div class="container-fluid">

        {{-- ROW: STATISTIK UTAMA --}}
        <div class="row">

            {{-- Total Barang --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalBarang }}</h3>
                        <p>Total Barang</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-cubes"></i>
                    </div>
                    <a href="{{ route('barang.index') }}" class="small-box-footer">
                        Lihat Data Barang <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- Stok Habis --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $stokHabis }}</h3>
                        <p>Stok Habis</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <a href="{{ route('barang.index') }}" class="small-box-footer">
                        Cek Barang Habis <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- Stok Menipis --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stokMenipis }}</h3>
                        <p>Stok Menipis (&le; 10)</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-boxes"></i>
                    </div>
                    <a href="{{ route('barang.index') }}" class="small-box-footer">
                        Cek Stok Menipis <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- Penjualan Hari Ini --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h3>
                        <p>Penjualan Hari Ini ({{ $jumlahTransaksiHariIni }} trx)</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-cash-register"></i>
                    </div>
                    <a href="{{ route('transaksi.index') }}" class="small-box-footer">
                        Lihat Transaksi <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

        {{-- ROW: PENJUALAN BULAN & TRANSAKSI TERBARU --}}
        <div class="row">

            {{-- Penjualan Bulan Ini --}}
            <div class="col-md-4">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Penjualan Bulan Ini</h3>
                    </div>
                    <div class="card-body">
                        <h2 class="text-success mb-1">
                            Rp {{ number_format($penjualanBulanIni, 0, ',', '.') }}
                        </h2>
                        <p class="text-muted mb-0">
                            Akumulasi transaksi dengan status <strong>SUKSES</strong> dalam bulan berjalan.
                        </p>
                        <a href="{{ route('laporan.keuangan.form') }}" class="btn btn-sm btn-outline-success mt-3">
                            Lihat Laporan Keuangan
                        </a>
                    </div>
                </div>
            </div>

            {{-- Transaksi Terbaru --}}
            <div class="col-md-8">
                <div class="card card-outline card-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Transaksi Terbaru</h3>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-primary">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width:40px;">#</th>
                                        <th>Kode</th>
                                        <th style="width:140px;">Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th style="width:120px;">Total</th>
                                        <th style="width:90px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksiTerbaru as $i => $t)
                                        <tr>
                                            <td class="text-center">{{ $i + 1 }}</td>
                                            <td>
                                                <a href="{{ route('transaksi.show', $t->id) }}">
                                                    {{ $t->kode_transaksi }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                {{ $t->tanggal ? \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y H:i') : '-' }}
                                            </td>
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
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada transaksi.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ROW: GRAFIK 3 HARI & TOP 5 TERLARIS --}}
        <div class="row">

            {{-- Grafik Penjualan 3 Hari Terakhir --}}
            <div class="col-md-8">
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            Penjualan 3 Hari Terakhir
                        </h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartPenjualan3Hari" style="max-height:320px;"></canvas>
                        <small class="text-muted d-block mt-2">
                            Menampilkan total nilai transaksi (status <strong>SUKSES</strong>) per hari.
                        </small>
                    </div>
                </div>
            </div>

            {{-- Top 5 Makanan/Barang Terlaris Bulan Ini --}}
            <div class="col-md-4">
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            Top 5 Makanan Terlaris Bulan Ini
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        @if($topTerlaris->count())
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th style="width:60px;" class="text-center">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topTerlaris as $b)
                                        <tr>
                                            <td>
                                                <strong>{{ $b->nama_barang }}</strong><br>
                                                <small class="text-muted">{{ $b->kode_barang }}</small>
                                            </td>
                                            <td class="text-center">
                                                {{ $b->total_qty }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-3 text-muted">
                                Belum ada data penjualan bulan ini.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

@push('scripts')
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('chartPenjualan3Hari').getContext('2d');

        const labels = @json($chartLabels);  // contoh: ["01/11","02/11","03/11"]
        const data   = @json($chartData);    // contoh: [15000, 0, 32000]

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: data,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed.y || 0;
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
    </script>
@endpush
</x-backend>
