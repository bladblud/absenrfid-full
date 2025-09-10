<?php 
    include "koneksi.php";

    //BACA MODE ABSENSI TERAKHIR 
    $mode = mysqli_query($konek, "SELECT * FROM status"); 
    $data_mode = mysqli_fetch_array($mode);
    $mode_absen = $data_mode['mode'];

    //STATUS TERAKHIR KEMUDIAN DITAMBAH SATU 
    $mode_absen = $mode_absen + 1; 
    if($mode_absen > 4) 
        $mode_absen = 1

    //SIMPAN MODE ABSEN DI TABEL STATUS DENGAN CARA UPDATE 
    $simpan = mysqli_query($konek, "UPDATE status SET mode='$mode_absen'"); 
    if($simpan)
        echo "Berhasil"; 
    else
        echo "Gagal";
?> 