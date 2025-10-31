<?php
include '../includes/koneksi.php';
$jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal_ibadah ORDER BY tanggal ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jadwal Ibadah</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h3>Jadwal Ibadah Gereja HKBP Bengkalis</h3>
  <table class="table table-striped mt-3">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Kegiatan</th>
        <th>Tempat</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; while($data = mysqli_fetch_assoc($jadwal)) { ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['tanggal']; ?></td>
        <td><?= $data['waktu']; ?></td>
        <td><?= $data['kegiatan']; ?></td>
        <td><?= $data['tempat']; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
