<?php
//function untuk generate kode barang otomatis
function generatedKodeBarang($koneksi){
    //1.ambil kode terakhir yang dimulai dengan 'BR' urutkan deskoding, batasi 1 = limit 1
    $sql = "SELECT barang_id
            FROM barang 
            WHERE barang_id LIKE 'BR%'
            ORDER BY barang_id DESC
            LIMIT 1
            ";
    $result = mysqli_query($koneksi, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastid = $row['barang_id']; //misal BRG006
        $numPart = intval(substr($lastid, 2)); //ambil '006' -> integer 0
        $nemNum = $numPart + 1; // tambah 1 -> 6+1 = 7
    }else {
        // jika belum ada data, mulai dari 1
        $nemNum = 1;
    }
    //2.format nomor jadi 3 digit
    $nemNumPadded = str_pad($nemNum, 3, '0', STR_PAD_LEFT); //006
    // 3.Gabungan profile + nomor 
    return 'BR' . $nemNumPadded; // 'BR006'
}


?>