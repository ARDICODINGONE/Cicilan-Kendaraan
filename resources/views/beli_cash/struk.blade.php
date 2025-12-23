<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian Cash</title>
    <style>
        body { font-family: "Courier New", Courier, monospace; color: #000; margin:0; padding:0; }
        /* Thermal-like receipt: make narrow and compact */
        .ticket { max-width: 240px; width:100%; margin:6px auto; font-size: 10px; padding:6px; }
        .center { text-align: center; }
        .header h3 { margin: 0; font-size: 12px; }
        .meta { font-size: 10px; color: #222; }
        .separator { border-top: 1px dashed #000; margin: 6px 0; }
        .row { display:flex; justify-content:space-between; padding:2px 0; }
        .label { flex:1; color:#111; }
        .value { text-align:right; min-width:100px; }
        .total { border-top:1px dashed #000; padding-top:4px; font-weight:700; }
        .note { margin-top:8px; text-align:center; font-size:10px; }
        @media print { .ticket { max-width: 210px; font-size: 9px; padding:4px; } }
    </style>
</head>

<body>
    @php
        $item = $item ?? $transaksi ?? null;
        try {
            $tanggal = \Carbon\Carbon::parse($item->Cash_tgl ?? $item->created_at)->format('d/m/Y');
        } catch(\Exception $e) {
            $tanggal = $item->Cash_tgl ?? '';
        }
    @endphp

    <div class="ticket">
        <div class="center header">
            <h3>MobilCash</h3>
            <div class="meta">Struk Pembelian Cash</div>
        </div>

        <div class="separator"></div>

        <div class="center meta">
            <div>No: {{ $item->Kode_cash ?? '-' }}</div>
            <div>Tanggal: {{ $tanggal }}</div>
        </div>

        <div class="separator"></div>

        <div class="row">
            <div class="label">Nama Pembeli</div>
            <div class="value">{{ optional($item->pembeli)->Nama_pembeli ?? ($item->Nama_pembeli ?? ($item->KTP ?? '-')) }}</div>
        </div>

        <div class="row">
            <div class="label">KTP</div>
            <div class="value">{{ $item->KTP ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Mobil</div>
            <div class="value">{{ optional($item->mobil)->Merk ?? ($item->Kode_mobil ?? '-') }}</div>
        </div>

        <div class="row">
            <div class="label">Harga</div>
            <div class="value">Rp {{ number_format($item->Cash_bayar ?? 0,0,',','.') }}</div>
        </div>

        <div class="row total">
            <div class="label">TOTAL</div>
            <div class="value">Rp {{ number_format($item->Cash_bayar ?? 0,0,',','.') }}</div>
        </div>

        <div class="separator"></div>

        <div class="note">Terima kasih telah bertransaksi</div>
    </div>
</body>

</html>
