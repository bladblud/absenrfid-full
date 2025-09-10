<?php 
    include "koneksi.php"; 

    $sql = mysqli_query($konek, "SELECT * FROM tmprfid");
    $data = mysqli_fetch_array($sql);
    $nokartu = $data ? $data['nokartu'] : "";
?>

    <div class="form-group" style="margin-left: 10px;">
        <label>no.kartu</label>
        <input type="text" name="nokartu" id="nokartu" placeholder="Tempelkan Kartu RFID Anda" class="form-control" style = "width: 205px;" value = "<?php echo $nokartu; ?>">
    </div>