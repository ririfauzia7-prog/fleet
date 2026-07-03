<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Fleet Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <?php if (isset($_GET['status'])): ?>
      <?php if ($_GET['status'] == 'tambah'): ?>
        <div class="alert alert-success">✅ Data berhasil ditambahkan!</div>
      <?php elseif ($_GET['status'] == 'edit'): ?>
        <div class="alert alert-info">✅ Data berhasil diubah!</div>
      <?php elseif ($_GET['status'] == 'hapus'): ?>
        <div class="alert alert-danger">🗑️ Data berhasil dihapus!</div>
      <?php endif; ?>
    <?php endif; ?>
    <p class="text-uppercase fw-semibold text-secondary mb-1" style="font-size:13px; letter-spacing:2px;">Sistem Pengelolaan Aset Kendaraan</p>
    <h2 class="mb-4">Fleet Management</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>
    <table class="table table-bordered table-striped bg-white">
      <thead class="table-dark">
        <tr>
          <th>Nomor Plat</th>
          <th>Merk/Model</th>
          <th>Jenis</th>
          <th>Tahun</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM kendaraan");
        while ($row = $result->fetch_assoc()) {
            $badge = $row['status'] == 'Tersedia' ? 'success' : ($row['status'] == 'Dipakai' ? 'warning' : 'danger');
            echo "<tr>
              <td>{$row['nomor_plat']}</td>
              <td>{$row['merk_model']}</td>
              <td>{$row['jenis']}</td>
              <td>{$row['tahun']}</td>
              <td><span class='badge bg-$badge'>{$row['status']}</span></td>
              <td>
                <a href='detail.php?id={$row['id']}' class='btn btn-sm btn-outline-primary'>Detail</a>
                <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-outline-secondary'>Edit</a>
                <a href='hapus.php?id={$row['id']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
              </td>
            </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
  <script>
    setTimeout(function() {
      var alertBox = document.querySelector('.alert');
      if (alertBox) {
        alertBox.style.transition = 'opacity 0.5s';
        alertBox.style.opacity = '0';
        setTimeout(function() {
          alertBox.remove();
        }, 500);
      }
    }, 3000);
  </script>
</body>
</html>