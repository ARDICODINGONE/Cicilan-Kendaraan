<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Beli Cash</title>
    <style>
        body{ font-family: DejaVu Sans, "Arial", sans-serif; font-size:12px; }
        table{ width:100%; border-collapse: collapse; }
        th,td{ border:1px solid #000; padding:6px; text-align:left; }
        th { background:#f0f0f0; }
        .text-right{ text-align:right; }
        .center{ text-align:center; }
    </style>
</head>
<body>
    <h3 class="center">{{ config('app.name', 'Aplikasi') }}</h3>
    <h4 class="center">Laporan Beli Cash</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pembeli</th>
                <th>Mobil</th>
                <th class="text-right">Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $itAri)
            <tr>
                <td>{{ $itAri->Kode_beli ?? $itAri->Kode_cash ?? '-' }}</td>
                <td>{{ optional($itAri->pembeli)->Nama_pembeli ?? '-' }}</td>
                <td>{{ optional($itAri->mobil)->Merk ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($itAri->Harga_beli ?? $itAri->Harga_cash ?? $itAri->Cash_bayar ?? 0,0,',','.') }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($itAri->Cash_tgl ?? $itAri->Tgl_cash ?? now())->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>