<?php

require_once "../vendor/autoload.php"; // autoload composer

include "../config/Database.php";

require_once "../Interfaces/KendaraanInterface.php";
require_once "../models/Kendaraan.php";
require_once "../models/Mobil.php";
require_once "../models/Motor.php";

use Config\Database;
use Models\Mobil;
use Models\Motor;

// membuat koneksi database
$db = new Database();
$conn = $db->connect();

// membuat data kendaraan
$data = $conn->query("SELECT * FROM kendaraan");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kendaraan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">
    <h2 class="mb-3">Data Kendaraan</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>
    <table class="table table-bordered table-striped">
        <tr class="table-dark">
        <th>No</th>
        <th>ID</th>
        <th>Nama</th>
        <th>Merk</th>
        <th>Tahun</th>
        <th>Tipe</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    // Foreach
    foreach($data as $row){
    ?>

    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['tahun'] ?></td>
        <td><?= $row['tipe'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="../controllers/hapus.php?id=<?= $row['id']?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
        </tr>
        <?php } ?>
</table>

<hr>
<h4>While</h4>
<?php
// while
$data2 = $conn->query("SELECT * FROM kendaraan");

while($row = $data2->fetch()){
    echo $row['nama']." - ".$row['merk']."<br>";
}
?>

<hr>
<h4>Do While</h4>
<?php
// do while
$data3 = $conn->query("SELECT * FROM kendaraan");
$row = $data3->fetch();

if($row){
    do{
        echo $row['nama']." - ".$row['tahun']."<br>";
    }while($row = $data3->fetch());
}
?>

<hr>
<h4>For</h4>
<?php
$data4 = $conn->query("SELECT * FROM kendaraan");
$rows = $data4->fetchAll();

for($i = 0; $i < count($rows); $i++){
    echo $rows[$i]['nama']." - ".$rows[$i]['merk']."<br>";
}
?>
<hr>
<h4>Inheritance & Polymorpishm</h4>
<?php
$mobil = new Mobil("Avanza","Toyota",2022,"SUV");
$motor = new Motor("Vario","Honda",2023);
echo $mobil->getInfo();
echo "<br>";
echo $mobil->getInfo();
?>

</div>
</body>
</html>
