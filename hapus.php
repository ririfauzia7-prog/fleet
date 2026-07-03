<?php
include 'config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM kendaraan WHERE id=$id");
header("Location: index.php?status=hapus");
exit();