<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran Cicilan</title>
    <style>
        body { font-family: "Courier New", Courier, monospace; color: #000; margin:0; padding:0; }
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
        $item = $item ?? null;
        try {
            $tanggal = \Carbon\Carbon::parse($item->Tgl_cicilan ?? $item->created_at)->format('d/m/Y');
        } catch(\Exception $e) {
            $tanggal = $item->Tgl_cicilan ?? '';
        }
    @endphp

    <div class="ticket">
        <div class="center header">
            <h3>MobilCicilan</h3>
            <div class="meta">Struk Pembayaran Cicilan</div>
        </div>

        <div class="separator"></div>

        <div class="center meta">
            <div>No: {{ $item->Kode_cicilan ?? '-' }}</div>
            <div>Tanggal: {{ $tanggal }}</div>
        </div>

        <div class="separator"></div>

        <div class="row">
            <div class="label">Kredit</div>
            <div class="value">{{ $item->Kode_kredit ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Nama</div>
            <div class="value">{{ optional($item->kredit->pembeli)->Nama_pembeli ?? ($item->kredit->KTP ?? '-') }}</div>
        </div>

        <div class="row">
            <div class="label">KTP</div>
            <div class="value">{{ optional($item->kredit->pembeli)->KTP ?? ($item->kredit->KTP ?? '-') }}</div>
        </div>

        <div class="row">
            <div class="label">Mobil</div>
            <div class="value">{{ optional($item->kredit->paket->mobil)->Merk ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Cicilan Ke</div>
            <div class="value">{{ $item->Cicilan_ke ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Jumlah</div>
            <div class="value">Rp {{ number_format($item->Jumlah_cicilan ?? 0,0,',','.') }}</div>
        </div>

        <div class="row">
            <div class="label">Denda</div>
            <div class="value">Rp {{ number_format($item->Denda ?? 0,0,',','.') }}</div>
        </div>

        <div class="row total">
            <div class="label">Sisa Harga</div>
            <div class="value">Rp {{ number_format($item->Cicilan_sisa_harga ?? 0,0,',','.') }}</div>
        </div>

        <div class="separator"></div>

        <div class="note">Terima kasih telah bertransaksi</div>
    </div>
</body>

</html>
