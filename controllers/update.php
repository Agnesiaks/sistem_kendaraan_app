<?php
require_once "../config/Database.php";
use Config\Database;
$db = new Database();
$conn = $db->connect();

$id = $_POST['id'];
$nama = $_POST['nama'];
$merk = $_POST['merk'];
$tahun = $_POST['tahun'];
$tipe = $_POST['tipe'];

$stmt = $conn->prepare(
    "UPDATE kendaraan
    SET nama=?, merk=?, tahun=?, tipe=?
    WHERE id=?"
);
$stmt->execute([$nama,$merk,$tahun,$tipe,$id]);
header("Location: ../views/index.php");
