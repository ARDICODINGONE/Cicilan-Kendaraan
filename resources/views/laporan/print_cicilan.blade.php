<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pembayaran Cicilan</title>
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
    <h4 class="center">Laporan Pembayaran Cicilan</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kredit</th>
                <th>Pembeli</th>
                <th>Tanggal</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $itAri)
            <tr>
                <td>{{ $itAri->Kode_cicilan }}</td>
                <td>{{ optional($itAri->kredit)->Kode_kredit ?? '-' }}</td>
                <td>{{ optional($itAri->kredit->pembeli)->Nama_pembeli ?? '' }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($itAri->Tgl_cicilan)->format('d M Y') }}</td>
                <td class="text-right">Rp {{ number_format($itAri->Jumlah_cicilan,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>