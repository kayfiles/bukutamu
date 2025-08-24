<?php
session_start();
require 'config.php';

$qr = mysqli_query($conn, "select * from qrcode");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Page</title>
   <!-- Custom fonts for this template-->
    <!-- icons -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-light">
    <div class="head">
        <a href="admin.php">
            <h2 class="h3 bg-gradient-light text-dark p-2">Qr Code Page</h2>
        </a>
    </div>

<div class="row p-4">
    <div class="col-lg-5 p-4">
       <div class="card">
        <div class="card-body">
             <form action="" method="post">
            <input type="text" class="form-control" name="url" placeholder="Masukan URL disini">
            <button type="submit" class="btn btn-primary mt-3" name="url">Simpan</button>
        </form>
        </div>
       </div>
    </div>

     <div class="col-lg-7 p-4">
       <div class="card">
        <div class="card-body">
             <table class="table table-bordered" id="dataTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>URL</th>
                    <th>Barcode</th>
                    <th>aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>www.com</td>
                    <td>www.png</td>
                    <td>
                        <button class="btn-danger"><i class="fa-solid fa-trash-can fa-lg"></i></button>
                        <button class="btn-warning"><i class="fa-solid fa-pen-to-square fa-lg"></i></button>
                    </td>
                    
                </tr>
            </tbody>
        </table>
        </div>
       </div>
    </div>
</div>


    
</body>
</html>