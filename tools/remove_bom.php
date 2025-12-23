<?php

if ($argc < 2) {
    echo "Usage: php remove_bom.php <file>\n";
    exit(1);
}

$file = $argv[1];
if (!file_exists($file)) {
    echo "File not found: $file\n";
    exit(1);
}

$contents = file_get_contents($file);
// UTF-8 BOM
$bom = "\xEF\xBB\xBF";
if (substr($contents, 0, 3) === $bom) {
    $contents = substr($contents, 3);
    file_put_contents($file, $contents);
    echo "BOM removed from $file\n";
} else {
    echo "No BOM found in $file\n";
}

