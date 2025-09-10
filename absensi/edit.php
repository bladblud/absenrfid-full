<?php 
include "koneksi.php";

// Ambil ID dari URL (GET)
$id = $_GET['id'] ?? '';

// Ambil data siswa berdasarkan ID
$cari = mysqli_query($konek, "SELECT * FROM murid WHERE id = '$id'");
$hasil = mysqli_fetch_array($cari);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "header.php"; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
</head>
<body>

<?php include "menu.php"; ?>

<div class="container-fluid">
    <h3 style="text-align: center;">Edit Data Siswa/i</h3>

    <!-- FORM INPUT -->
    <form method="POST">
        <!-- Kirim ID sebagai hidden input -->
        <input type="hidden" name="id" value="<?php echo $hasil['id']; ?>">

        <div class="form-group" style="margin-left: 10px">
            <label>No.Kartu</label>
            <input type="text" name="nokartu" placeholder="Nomor kartu RFID" class="form-control" style="width: 200px" value="<?php echo $hasil['nokartu']; ?>">
        </div>

        <div class="form-group" style="margin-left: 10px">
            <label>Nama Siswa/i</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Lengkap" class="form-control" style="width: 200px" value="<?php echo $hasil['nama']; ?>">
        </div>

        <div class="form-group" style="margin-left: 10px">
            <label>Alamat</label>
            <textarea class="form-control" name="alamat" placeholder="Alamat" style="width: 400px;"><?php echo $hasil['alamat']; ?></textarea>
        </div>

        <button class="btn btn-primary" name="btnSimpan" style="margin-left: 10px;">Simpan</button>
    </form>
</div>

<?php
// Proses simpan jika tombol diklik
if (isset($_POST['btnSimpan'])) {
    $id = $_POST['id'];
    $nokartu = $_POST['nokartu'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    $simpan = mysqli_query($konek, "UPDATE murid SET nokartu = '$nokartu', nama = '$nama', alamat = '$alamat' WHERE id = '$id'");

    if ($simpan) {
        echo "<script>alert('Data berhasil diupdate'); location.replace('datamurid.php');</script>";
    } else {
        echo "<script>alert('Gagal update data'); location.replace('datamurid.php');</script>";
    }
}
?>

<?php include "footer.php"; ?>
</body>
</html>
