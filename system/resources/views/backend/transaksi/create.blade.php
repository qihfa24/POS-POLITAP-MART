<x-backend>
<section class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">Transaksi Baru</h3>
            </div>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    {{-- ALERT --}}
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali input berikut:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- NAMA PELANGGAN --}}
                    <div class="form-group">
                        <label>Nama Pelanggan (opsional)</label>
                        <input type="text" name="customer_name" class="form-control"
                               value="{{ old('customer_name') }}">
                    </div>

                    {{-- SCAN / KODE BARANG --}}
                    <div class="form-group">
                        <label>Scan / Kode Barang</label>
                        <input type="text"
                               id="scan_kode"
                               class="form-control"
                               placeholder="Fokuskan di sini, lalu scan barcode atau ketik kode lalu Enter">
                        <small class="text-muted">
                            Posisi kursor harus di kolom ini. Scanner barcode akan mengisi kode_barang lalu menekan Enter.
                        </small>
                    </div>

                    {{-- TABEL ITEM --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" id="tblItems">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th style="width:80px;">Kode</th>
                                    <th>Nama</th>
                                    <th style="width:80px;">Qty</th>
                                    <th style="width:120px;">Harga</th>
                                    <th style="width:130px;">Subtotal</th>
                                    <th style="width:40px;">#</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- baris item diisi via JavaScript --}}
                            </tbody>
                        </table>
                    </div>

                    {{-- RINGKASAN TOTAL --}}
                    <div class="row mt-3">
                        <div class="col-md-4 offset-md-8">
                            <table class="table table-sm">
                                <tr>
                                    <th style="width:120px;">Total</th>
                                    <td>
                                        <input type="text"
                                               id="total_display"
                                               class="form-control text-right font-weight-bold"
                                               readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Bayar</th>
                                    <td>
                                        <input type="number"
                                               name="bayar"
                                               id="bayar"
                                               class="form-control text-right"
                                               min="0"
                                               value="{{ old('bayar', 0) }}">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

@push('scripts')
{{-- SweetAlert (kalau di layout belum ada, ini akan memuatnya) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ==== DATA BARANG DARI SERVER ====
    // berisi: kode_barang, nama_barang, harga_jual, stok
    const BARANG_LIST = @json($barang);

    // array item transaksi yang akan dikirim ke server
    let items = []; // {kode_barang, nama, harga, qty}

    function findBarang(kode) {
        kode = (kode || '').trim();
        if (!kode) return null;

        // sesuaikan: kita anggap barcode == kode_barang
        return BARANG_LIST.find(
            b => b.kode_barang.toUpperCase() === kode.toUpperCase()
        ) || null;
    }

    function renderTable() {
        const tbody = document.querySelector('#tblItems tbody');
        tbody.innerHTML = '';

        let total = 0;

        items.forEach((it, idx) => {
            const subtotal = it.qty * it.harga;
            total += subtotal;

            const tr = document.createElement('tr');

            tr.innerHTML = `
                <td>
                    ${it.kode_barang}
                    <input type="hidden" name="items[${idx}][kode_barang]" value="${it.kode_barang}">
                </td>
                <td>${it.nama}</td>
                <td class="text-center">
                    <input type="number"
                           class="form-control form-control-sm text-center js-qty"
                           data-index="${idx}"
                           min="1"
                           value="${it.qty}">
                    <input type="hidden" name="items[${idx}][qty]" value="${it.qty}">
                </td>
                <td class="text-right">
                    <input type="number"
                           class="form-control form-control-sm text-right js-harga"
                           data-index="${idx}"
                           min="0"
                           value="${it.harga}">
                    <input type="hidden" name="items[${idx}][harga]" value="${it.harga}">
                </td>
                <td class="text-right">
                    Rp ${subtotal.toLocaleString('id-ID')}
                </td>
                <td class="text-center">
                    <button type="button"
                            class="btn btn-sm btn-danger js-del"
                            data-index="${idx}">X</button>
                </td>
            `;

            tbody.appendChild(tr);
        });

        document.getElementById('total_display').value =
            'Rp ' + total.toLocaleString('id-ID');
    }

    // ==== EVENT: SCAN BARCODE / ENTER KODE ====
    const inputScan = document.getElementById('scan_kode');

    // auto fokus saat page dibuka
    window.addEventListener('load', function() {
        inputScan.focus();
    });

    // shortcut F8 untuk fokus ke kolom scan
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F8') {
            e.preventDefault();
            inputScan.focus();
        }
    });

    inputScan.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            const kode = this.value.trim();
            if (!kode) return;

            const barang = findBarang(kode);
            if (!barang) {
                // 🔔 POPUP JIKA BARANG TIDAK DITEMUKAN
                Swal.fire({
                    icon: 'error',
                    title: 'Barang tidak ditemukan',
                    html: 'Kode / barcode: <b>' + kode + '</b> tidak ada di Data Barang.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    inputScan.focus();
                });

                this.select();
                return;
            }

            // kalau sudah ada di list, qty +1
            const existing = items.find(it => it.kode_barang === barang.kode_barang);
            if (existing) {
                existing.qty += 1;
            } else {
                items.push({
                    kode_barang: barang.kode_barang,
                    nama: barang.nama_barang,
                    harga: Number(barang.harga_jual),
                    qty: 1,
                });
            }

            this.value = '';
            renderTable();
        }
    });

    // ==== EVENT: UBAH QTY / HARGA / HAPUS ITEM ====
    document.querySelector('#tblItems tbody').addEventListener('input', function(e) {
        if (e.target.classList.contains('js-qty')) {
            const idx = e.target.dataset.index;
            let qty = parseInt(e.target.value || '1', 10);
            if (qty < 1) qty = 1;
            items[idx].qty = qty;
            renderTable();
        }

        if (e.target.classList.contains('js-harga')) {
            const idx = e.target.dataset.index;
            let harga = parseFloat(e.target.value || '0');
            if (harga < 0) harga = 0;
            items[idx].harga = harga;
            renderTable();
        }
    });

    document.querySelector('#tblItems tbody').addEventListener('click', function(e) {
        if (e.target.classList.contains('js-del')) {
            const idx = e.target.dataset.index;
            items.splice(idx, 1);
            renderTable();
        }
    });

    // inisialisasi tampilan awal
    renderTable();
</script>
@endpush

</x-backend>
