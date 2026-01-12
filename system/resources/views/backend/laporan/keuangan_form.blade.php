<x-backend>
<section class="content">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Laporan Keuangan Bulanan</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('laporan.keuangan.bulanan') }}" method="GET">
                            @php
                                $bulanList = [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                                    4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                                    10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                                ];
                            @endphp

                            <div class="form-group">
                                <label for="bulan">Bulan</label>
                                <select name="bulan" id="bulan" class="form-control" required>
                                    @foreach($bulanList as $i => $nama)
                                        <option value="{{ $i }}" {{ (int)$bulan === $i ? 'selected' : '' }}>
                                            {{ $nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="tahun">Tahun</label>
                                <input type="number"
                                       name="tahun"
                                       id="tahun"
                                       class="form-control"
                                       value="{{ $tahun }}"
                                       min="2020" max="2100" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                Tampilkan Laporan
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
</x-backend>
