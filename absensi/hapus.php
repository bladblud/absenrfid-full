<?php 
include "koneksi.php";

// Membaca ID dari URL
$id = $_GET['id'] ?? '';

// Hapus data dari tabel murid
$hapus = mysqli_query($konek, "DELETE FROM murid WHERE id='$id'");

if ($hapus) {
    echo "
    <script>
        alert('Data berhasil dihapus');
        location.replace('datamurid.php');
    </script>
    ";
} else {
    echo "
    <script>
        alert('Gagal menghapus data');
        location.replace('datamurid.php');
    </script>
    ";
}
?>
