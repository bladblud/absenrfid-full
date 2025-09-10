<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "header.php"; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Kartu</title>
</head>
<body>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
    <script type="text/javascript">
        $(document).ready(function() {
            setInterval(function() {
                $("#cekkartu").load('bacakartu.php')
            }, 3000);
        });

    </script>
    <?php include "menu.php"; ?>

    <!-- isi -->
    <div class="container-fluid" syle= "padding-top : 10%">; 
        <div id="cekkartu"></div>
    </div>
    <br>

    <?php include "footer.php"; ?>
</body>
</html>