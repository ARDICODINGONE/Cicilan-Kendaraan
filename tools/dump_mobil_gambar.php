<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$mobil = App\Models\Mobil::first();
if (!$mobil) {
    echo "No mobil records\n";
    exit;
}
echo $mobil->Gambar . PHP_EOL;
