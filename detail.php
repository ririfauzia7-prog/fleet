<?php
include 'config.php';
$id = $_GET['id'];
$row = $conn->query("SELECT * FROM kendaraan WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Detail Kendaraan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title"><?= $row['nomor_plat'] ?> - <?= $row['merk_model'] ?></h3>

        <?php if (!empty($row['foto'])): ?>
          <img src="uploads/<?= $row['foto'] ?>" class="img-fluid rounded mb-3" style="max-width:400px;">
        <?php else: ?>
          <p class="text-muted">Belum ada foto kendaraan.</p>
        <?php endif; ?>

        <table class="table">
          <tr><th>Jenis</th><td><?= $row['jenis'] ?></td></tr>
          <tr><th>Tahun</th><td><?= $row['tahun'] ?></td></tr>
          <tr><th>Status</th><td><?= $row['status'] ?></td></tr>
          <tr><th>Spesifikasi Mesin</th><td><?= $row['spesifikasi_mesin'] ?></td></tr>
          <tr><th>Nomor Rangka</th><td><?= $row['nomor_rangka'] ?></td></tr>
          <tr><th>Jadwal Pajak Tahunan</th><td><?= $row['jadwal_pajak'] ?></td></tr>
          <tr><th>Riwayat Servis</th><td><?= $row['riwayat_servis'] ?></td></tr>
          <tr><th>Pengemudi Terakhir</th><td><?= $row['pengemudi_terakhir'] ?></td></tr>
        </table>
        <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
      </div>
    </div>
  </div>
</body>
</html>