<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Kendaraan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm" style="max-width:600px; margin:auto;">
      <div class="card-body">
        <h3 class="mb-4">Tambah Kendaraan Baru</h3>
        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Nomor Plat</label>
            <input type="text" name="nomor_plat" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Merk/Model</label>
            <input type="text" name="merk_model" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-select">
              <option value="Mobil">Mobil</option>
              <option value="Motor">Motor</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" min="1990" max="2026" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="Tersedia">Tersedia</option>
              <option value="Dipakai">Dipakai</option>
              <option value="Servis">Servis</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Spesifikasi Mesin</label>
            <input type="text" name="spesifikasi_mesin" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Rangka</label>
            <input type="text" name="nomor_rangka" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Jadwal Pajak Tahunan</label>
            <input type="date" name="jadwal_pajak" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Riwayat Servis</label>
            <textarea name="riwayat_servis" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Pengemudi Terakhir</label>
            <input type="text" name="pengemudi_terakhir" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Foto Kendaraan</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>