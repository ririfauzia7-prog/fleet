<?php
include 'config.php';

$id = $_POST['id'];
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

$foto = $_POST['foto_lama'];
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $namaFile = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $namaFile);
    $foto = $namaFile;
}

$stmt = $conn->prepare("UPDATE kendaraan SET nomor_plat=?, merk_model=?, jenis=?, tahun=?, status=?, spesifikasi_mesin=?, nomor_rangka=?, jadwal_pajak=?, riwayat_servis=?, pengemudi_terakhir=?, foto=? WHERE id=?");
$stmt->bind_param("sssisssssssi", $nomor_plat, $merk_model, $jenis, $tahun, $status, $spesifikasi_mesin, $nomor_rangka, $jadwal_pajak, $riwayat_servis, $pengemudi_terakhir, $foto, $id);
$stmt->execute();

header("Location: index.php?status=edit");
exit();