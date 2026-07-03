<?php
$conn = new mysqli('localhost', 'root', '', 'fleet_management');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}