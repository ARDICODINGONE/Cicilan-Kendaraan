<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kredit;
use App\Models\BayarCicilan;

$kode = $argv[1] ?? 'KRD001';
$k = Kredit::with(['paket','mobil'])->where('Kode_kredit', $kode)->first();
if (! $k) {
    echo "Kredit not found: $kode\n";
    exit(1);
}
$payments = BayarCicilan::where('Kode_kredit', $kode)->orderBy('Tgl_cicilan','desc')->get();

$result = [
    'kredit' => $k->toArray(),
    'payments' => $payments->toArray(),
    'paid_sum' => array_sum(array_map(function($p){ return (float) ($p['Jumlah_cicilan'] ?? 0); }, $payments->toArray())),
];

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
