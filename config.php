<?php
$conn = mysqli_connect("localhost", "root", "", "buku_tamu") or die ("Gagal terhubung ke database");

//unc input tamu
if(isset($_POST['submit'])){
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp     = $_POST['hp'];

   if($_SERVER['REQUEST_METHOD']  == 'POST'){
    if(!empty($pesan_eror)){
         $_SESSION['validasi'] = implode("<br>", $pesan_eror);
        }else{
            $tamu = mysqli_query($conn, "insert into tamu (nama, alamat, hp)
            values ('$nama', '$alamat', '$hp')");

            header('location: index.php');
            $_SESSION['berhasil'] = 'Data berhasil disubmit';
            exit;
        }
   }
}

//func input url jadi barcode
if(isset($_POST['url'])){
    //call lib qrcode
    require 'vendor/phpqrcode/qrlib.php';
    
    $url    = $_POST['url'];
    $qrname = time() . '.png';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(!empty($pesan_eror)){
            $_SESSION['validasi'] = implode("<br>, $pesan_eror");
        } else{
            $url = mysqli_query($conn, "insert into qrcode (url, qrname) values ('$url', '$qrname')");

            //generate qr code
            QRcode::png($_POST['url'], 'assets/img/barcode/' . $qrname);

            header('location: qrcode.php');
            $_SESSION['berhasil'] = 'Data berhasil disimpan';
            exit;
        }
    }
}