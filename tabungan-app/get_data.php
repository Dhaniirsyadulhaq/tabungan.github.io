<?php
include "config.php";

$data=mysqli_query($conn,"SELECT * FROM transaksi ORDER BY id DESC");

$total=0;
$history=[];

while($row=mysqli_fetch_assoc($data)){

if($row['tipe']=="tabungan"){
$total+=$row['jumlah'];
}else{
$total-=$row['jumlah'];
}

$history[]=$row;

}

$t=mysqli_query($conn,"SELECT jumlah FROM target LIMIT 1");
$target=mysqli_fetch_assoc($t)['jumlah'];

$sisa=$target-$total;

echo json_encode([
"total"=>$total,
"target"=>$target,
"sisa"=>$sisa,
"history"=>$history
]);