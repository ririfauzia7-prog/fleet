<?php
include 'config.php';
$id = $_GET['id'];
$row = $conn->query("SELECT * FROM kendaraan WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Kendaraan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm" style="max-width:600px; margin:auto;">
      <div class="card-body">
        <h3 class="mb-4">Edit Kendaraan</h3>

        <?php if (!empty($row['foto'])): ?>
          <img src="uploads/<?= $row['foto'] ?>" class="img-fluid rounded mb-3" style="max-width:300px;">
        <?php endif; ?>

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="hidden" name="foto_lama" value="<?= $row['foto'] ?>">

          <div class="mb-3">
            <label class="form-label">Nomor Plat</label>
            <input type="text" name="nomor_plat" class="form-control" value="<?= $row['nomor_plat'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Merk/Model</label>
            <input type="text" name="merk_model" class="form-control" value="<?= $row['merk_model'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-select">
              <option value="Mobil" <?= $row['jenis']=='Mobil' ? 'selected' : '' ?>>Mobil</option>
              <option value="Motor" <?= $row['jenis']=='Motor' ? 'selected' : '' ?>>Motor</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= $row['tahun'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="Tersedia" <?= $row['status']=='Tersedia' ? 'selected' : '' ?>>Tersedia</option>
              <option value="Dipakai" <?= $row['status']=='Dipakai' ? 'selected' : '' ?>>Dipakai</option>
              <option value="Servis" <?= $row['status']=='Servis' ? 'selected' : '' ?>>Servis</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Spesifikasi Mesin</label>
            <input type="text" name="spesifikasi_mesin" class="form-control" value="<?= $row['spesifikasi_mesin'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Rangka</label>
            <input type="text" name="nomor_rangka" class="form-control" value="<?= $row['nomor_rangka'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Jadwal Pajak Tahunan</label>
            <input type="date" name="jadwal_pajak" class="form-control" value="<?= $row['jadwal_pajak'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Riwayat Servis</label>
            <textarea name="riwayat_servis" class="form-control"><?= $row['riwayat_servis'] ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Pengemudi Terakhir</label>
            <input type="text" name="pengemudi_terakhir" class="form-control" value="<?= $row['pengemudi_terakhir'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Ganti Foto (kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>