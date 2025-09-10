<!-- PROSES TAMBAH -->
    <?php 
    include "koneksi.php";

    // jika tombol simpan diklik 
    if(isset($_POST['btnSimpan']))
    {
        // untuk baca isi form 
        $nokartu = $_POST['nokartu'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];

        //simpan ke tabel murid
        $simpan = mysqli_query($konek, "insert into murid(nokartu, nama, alamat) values('$nokartu','$nama', '$alamat') ");

        //jika tersimpan maka tampilkan pesan tersimpan
        //kembali ke data murid
        if($simpan){
            echo "
            <script>
                alert('Tersimpan');
                location.replace('datamurid.php');
            </script>
            ";
        } 
        else {
            echo "
            <script>
                alert('Gagal Menyimpan');
                location.replace('datamurid.php');
            </script>
            ";
        }

    }

    //KOSONGKAN TABEL TMPRFID
    mysqli_query($konek, "DELETE FROM tmprfid");
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <?php   include "header.php"; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>

    <!-- pembacaan nokartu otomatis -->
    <script>
        $(document).ready(function() {
            setInterval(function() {
                $("#norfid").load('nokartu.php')
            }, 0);
        }) 
    </script>
</head>
<body>

    <?php include "menu.php"; ?>
    <!-- isi -->
        <div class="container-fluid">
            <h3 style="text-align: center;">Tambah Data Siswa/i</h3>
        </div>

        <!-- FORM INPUT -->
        <form method="POST">
            <div id="norfid"></div>
            <div class="form-group" style="margin-left: 10px">
                <label>Nama</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan Nama Lengkap" class="form-control" style="width: 200px">
            </div>

            <div class="form-group" style="margin-left: 10px">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" id="alamat" placeholder="alamat" style="width: 400px;"></textarea>
            </div>

            <button class="btn btn-primary" name="btnSimpan" id="btnSimpan " style="margin-left: 10px;">Simpan</button>
        </form>
        

    <?php include "footer.php";?>

    
</body>
</html>