<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $trx->kode_transaksi }}</title>
    <style>
        * { font-family: "Courier New", monospace; font-size: 12px; }
        body { margin: 0; padding: 10px; }
        .struk { width: 260px; margin: 0 auto; }
        h3 { margin: 0; padding: 0; text-align: center; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .right { text-align: right; }
        .small { font-size: 11px; }
        .mt-5 { margin-top: 5px; }
    </style>
</head>
<body onload="window.print()">

<div class="struk">

    <h3>POS POLITAP MART</h3>
    <div class="small center">Jl.Rangga Sentap, Dalong, Sukaharja, Kec. Delta Pawan</div>
    <div class="small center">Ketapang</div>

    <div class="line"></div>

    @if($trx->status === 'BATAL')
        <div class="center small" style="margin:4px 0; font-weight:bold;">
            *** TRANSAKSI DIBATALKAN ***
        </div>
        <div class="line"></div>
    @endif

    <table class="small">
        <tr><td>Kode</td><td>:</td><td>{{ $trx->kode_transaksi }}</td></tr>
        <tr><td>Tanggal</td><td>:</td>
            <td>{{ $trx->tanggal ? \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') : '-' }}</td></tr>
        <tr><td>Kasir</td><td>:</td><td>{{ optional($trx->user)->name ?? '-' }}</td></tr>
        @if($trx->customer_name)
        <tr><td>Pelanggan</td><td>:</td><td>{{ $trx->customer_name }}</td></tr>
        @endif
    </table>

    <div class="line"></div>

    <table class="small">
        @foreach($trx->items as $item)
            <tr>
                <td colspan="3">
                    {{ optional($item->barang)->nama_barang ?? $item->kode_barang }}
                </td>
            </tr>
            <tr>
                <td>{{ $item->qty }} x {{ number_format($item->harga,0,',','.') }}</td>
                <td></td>
                <td class="right">{{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table class="small">
        <tr><td>Total</td><td class="right">{{ number_format($trx->total,0,',','.') }}</td></tr>
        <tr><td>Bayar</td><td class="right">{{ number_format($trx->bayar,0,',','.') }}</td></tr>
        <tr><td>Kembali</td><td class="right">{{ number_format($trx->kembalian,0,',','.') }}</td></tr>
    </table>

    <div class="line"></div>

    <div class="center small mt-5">
        Terima kasih Telah Berbelanja di Politap Mart<br>
        *** Semoga Harimu Menyenangkan, dan Jangan Lupa Datang Kembali ***
    </div>

</div>

</body>
</html>
