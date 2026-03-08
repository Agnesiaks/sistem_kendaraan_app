<?php
require_once "../config/Database.php";
use Config\Database;
$db = new Database();
$conn = $db->connect();

$nama = $_POST['nama'];
$merk = $_POST['merk'];
$tahun = $_POST['tahun'];
$tipe = $_POST['tipe'];

// percabangan if else
if($nama != "" && $merk != "" && $tahun != "" && $tipe != ""){
    $stmt = $conn->prepare(
    "INSERT INTO kendaraan(nama,merk,tahun,tipe)
    VALUES(?,?,?,?)"
    );

    $stmt->execute([$nama,$merk,$tahun,$tipe]);
    
    header("location: ../views/index.php");
}else{
    echo "Data tidak boleh kosong!";
}




