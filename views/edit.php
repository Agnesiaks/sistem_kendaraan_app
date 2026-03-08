<?php
require_once "../config/Database.php";
use Config\Database;
$db = new Database();
$conn = $db->connect();
$id = $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM kendaraan WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();
?>

<h2>Edit Data Kendaraan</h2>
<form action="../controllers/update.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    Nama <br>
    <input type="text" name="nama" value="<?= $row['nama'] ?>"><br><br>
    Merk <br>
    <input type="text" name="merk" value="<?= $row['merk'] ?>"><br><br>
    Tahun <br>
    <input type="number" name="tahun" value="<?= $row['tahun'] ?>"><br><br>
    Tipe <br>
    <input type="text" name="tipe" value="<?= $row['tipe'] ?>"><br><br>
    <button type="submit">Update</button>
</form>
