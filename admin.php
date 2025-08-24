<?php
session_start();
require 'config.php';

//ambil data tabel
$data = mysqli_query($conn, "select * from tamu");

//hitung jumlah tamu
$harini = date('Y-m-d');
$hitung = mysqli_query($conn, "select * from tamu where CAST(tanggal AS DATE) = '$harini' ");
$statik = mysqli_num_rows($hitung);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Home Administrator</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>

<body class="bg-gradient-primary text-center">
    <!-- section head start -->
    <div class="head mt-3">
        <a href="index.php">
        <img style="width: 5rem; height: 5rem; " src="assets/img/logo2.jpeg" alt=""></a>
        <h2 class="text-white mt-2 mb-2">Sistem Informasi Buku Tamu <br> Haryaloka Organizer</h2>
    </div>
    <!-- section head end -->
    <div class="row mt-2 p-3">
        <div class="col-lg-8 p-4">
            <div class="card ">
                <div class="card-body">
                    <div class="p-2">
                        <div class="text-center">
                            <h2 class="h4 text-grey mb-4">Table Data Pengunjung</h2>
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Tamu</th>
                                        <th>Alamat</th>
                                        <th>No Hp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $i = 1;
                                    while($row = mysqli_fetch_array($data)) { ?>
                                    <tr>
                                        <td><?=$i++?></td>
                                        <td><?=$row['nama']?></td>
                                        <td><?=$row['alamat']?></td>
                                        <td><?=$row['hp']?></td>
                                    </tr>
                                   
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 p-4">
             <div class="card ">
                <div class="card-body">
                    <div class="p-2">
                        <div class="text-center">
                            <h2 class="h4 text-grey mb-4">Statistik Pengunjung</h2>
                            <table class="table text-left">
                                <thead>
                                    <tr>
                                        <th>Hari ini </th>
                                        <th>: <?=$statik . " Tamu"?></th>
                                    </tr>
                                    <tr>
                                        <th>Kemarin</th>
                                        <th>: 0 Tamu</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <button class="btn btn-primary">Cetak Pdf</button>
                </div>
            </div>
        </div>
    </div>
           
<!-- section footer start -->
 <footer>
    <div class="link">
        <p class="text-white mt-4">Design Invitation By <a href="https://www.instagram.com/haryaloka.organizer/" class="text-white" target="_blank">@Haryaloka Organizer</a></p>
    </div>
 </footer>
<!-- section footer end -->


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

     <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>