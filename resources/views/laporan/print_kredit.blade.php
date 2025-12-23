<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kredit</title>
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
    <h4 class="center">Laporan Kredit</h4>
    <table>
        <thead>
            <tr>
                <th>Kode Kredit</th>
                <th>Pembeli</th>
                <th>Mobil</th>
                <th>Paket</th>
                <th class="text-right">Nilai Cicilan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $kAri)
            <tr>
                <td>{{ $kAri->Kode_kredit }}</td>
                <td>{{ optional($kAri->pembeli)->Nama_pembeli ?? '-' }}</td>
                <td>{{ optional($kAri->paket->mobil)->Merk ?? '-' }}</td>
                <td>{{ optional($kAri->paket)->Kode_paket ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format(optional($kAri->paket)->Nilai_cicilan ?? 0,0,',','.') }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($kAri->Tgl_kredit)->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>