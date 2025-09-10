<?php 
    include "koneksi.php";

    //BACA NOMOR KARTU DARI NODEMCU
    $nokartu = $_GET['nokartu']; 
    
    //KOSONGKAN TABEL TMPRFID 
    mysqli_query($konek, "DELETE FROM tmprfid");
    
    //SIMPAN NOMOR KARTU YANG BARU KE TABELTMPRFID 
    $simpan = mysqli_query($konek, "INSERT INTO tmprfid (nokartu)VALUES ('$nokartu)"); 
    if ($simpan) 
        echo "Berhasil";
    else 
        echo "Gagal"
?> 