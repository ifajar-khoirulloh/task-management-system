<?php
include "config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM tugas WHERE id=$id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo htmlspecialchars($data['judul']); ?> | Ibnu Fajar</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Ibnu Fajar | <span>Academic Archive</span></div>
</div>

<div class="detail-container">

  <div class="detail-title">
    <?php echo htmlspecialchars($data['judul']); ?>
  </div>

  <div class="detail-meta">
    Ditulis oleh <?php echo htmlspecialchars($data['dosen']); ?> • 
    <?php echo date('d F Y', strtotime($data['created_at'])); ?>
  </div>

  <div class="detail-content">
    <?php echo $data['isi']; ?>
  </div>

  <a href="index.php" class="back-btn">← Kembali ke Beranda</a>

</div>

</body>
</html>