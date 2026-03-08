<?php
require_once "../config/database.php";
use Config\Database;
$db = new Database();
$conn = $db->connect();

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM kendaraan WHERE id=?");
    $stmt->execute([$id]);
}else{
    echo "ID tidak ditemukan";
}

header("location: ../views/index.php");
