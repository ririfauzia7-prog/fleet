<?php
include 'config.php';

$nomor_plat = $_POST['nomor_plat'];
$merk_model = $_POST['merk_model'];
$jenis = $_POST['jenis'];
$tahun = $_POST['tahun'];
$status = $_POST['status'];
$spesifikasi_mesin = $_POST['spesifikasi_mesin'];
$nomor_rangka = $_POST['nomor_rangka'];
$jadwal_pajak = $_POST['jadwal_pajak'];
$riwayat_servis = $_POST['riwayat_servis'];
$pengemudi_terakhir = $_POST['pengemudi_terakhir'];

$foto = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $namaFile = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $namaFile);
    $foto = $namaFile;
}

$stmt = $conn->prepare("INSERT INTO kendaraan (nomor_plat, merk_model, jenis, tahun, status, spesifikasi_mesin, nomor_rangka, jadwal_pajak, riwayat_servis, pengemudi_terakhir, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssisssssss", $nomor_plat, $merk_model, $jenis, $tahun, $status, $spesifikasi_mesin, $nomor_rangka, $jadwal_pajak, $riwayat_servis, $pengemudi_terakhir, $foto);
$stmt->execute();

header("Location: index.php?status=tambah");
exit();