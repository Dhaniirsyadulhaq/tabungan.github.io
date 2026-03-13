<?php
include "config.php";

if(isset($_POST['settarget'])){

$jumlah=$_POST['jumlah'];

mysqli_query($conn,"DELETE FROM target");
mysqli_query($conn,"INSERT INTO target (jumlah) VALUES ('$jumlah')");

exit;

}

$tipe=$_POST['tipe'];
$jumlah=$_POST['jumlah'];

mysqli_query($conn,"INSERT INTO transaksi (tipe,jumlah)
VALUES ('$tipe','$jumlah')");