<?php
include "koneksi.php";
// tampilkan error sementara untuk debug (hapus di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// baca status
$sql = mysqli_query($konek, "SELECT * FROM status");
$data = mysqli_fetch_array($sql);
$mode_absen = isset($data['mode']) ? $data['mode'] : 1;

// ubah angka jadi teks
$mode = "";
if ($mode_absen == 1) $mode = "Masuk";
elseif ($mode_absen == 2) $mode = "Istirahat";
elseif ($mode_absen == 3) $mode = "Kembali";
elseif ($mode_absen == 4) $mode = "Pulang";

// baca tmprfid (ambil 1 baris)
$baca_kartu = mysqli_query($konek, "SELECT * FROM tmprfid LIMIT 1");
$data_kartu = mysqli_fetch_array($baca_kartu);
$nokartu = isset($data_kartu['nokartu']) ? $data_kartu['nokartu'] : "";
?>

<div class="container-fluid" style="text-align:center;">
<?php if ($nokartu == "") { ?>
    <h1>Absen : <?php echo $mode; ?></h1>
    <h3>Silahkan Tempelkan Kartu Anda</h3>
    <img src="images/rfid.png" style="width: 200px;"><br>
    <img src="images/animasi2.gif" style="width: 200px;">
<?php } else {
    // escape untuk mencegah SQL injection sederhana (lebih baik pakai prepared statement)
    $nokartu_esc = mysqli_real_escape_string($konek, $nokartu);
    $cari_murid = mysqli_query($konek, "SELECT * FROM murid WHERE nokartu = '$nokartu_esc'");
    $jumlah_data = mysqli_num_rows($cari_murid);

    if ($jumlah_data == 0) {
        echo "<h1>Maaf Kartu Anda Belum Terdaftar</h1>";
    } else {
        $data_murid = mysqli_fetch_array($cari_murid);
        $nama = $data_murid['nama'];

        date_default_timezone_set('Asia/Jakarta');
        $tanggal = date('Y-m-d');
        $jam = date('H:i:s');

        $cari_absen = mysqli_query($konek, "SELECT * FROM absensi WHERE nokartu = '$nokartu_esc' AND tanggal = '$tanggal'");
        $jumlah_absen = mysqli_num_rows($cari_absen);

        if ($jumlah_absen == 0) {
            echo "<h1> Selamat Datang <br> $nama</h1>";
            mysqli_query($konek, "INSERT INTO absensi (nokartu, tanggal, jam_masuk) VALUES ('$nokartu_esc', '$tanggal', '$jam')");
        } else {
            if ($mode_absen == 2) {
                echo "<h1>Selamat Istirahat <br> $nama</h1>";
                mysqli_query($konek, "UPDATE absensi SET jam_istirahat = '$jam' WHERE nokartu = '$nokartu_esc' AND tanggal = '$tanggal'");
            } elseif ($mode_absen == 3) {
                echo "<h1>Selamat Datang Kembali <br> $nama</h1>";
                mysqli_query($konek, "UPDATE absensi SET jam_kembali = '$jam' WHERE nokartu = '$nokartu_esc' AND tanggal = '$tanggal'");
            } elseif ($mode_absen == 4) {
                echo "<h1>Hati Hati Dijalan <br> $nama</h1>";
                mysqli_query($konek, "UPDATE absensi SET jam_pulang = '$jam' WHERE nokartu = '$nokartu_esc' AND tanggal = '$tanggal'");
            }
        }
    }

    // kosongkan tmprfid
    mysqli_query($konek, "DELETE FROM tmprfid");
} ?>
</div>
