<?php
include "config/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tugas ORDER BY created_at DESC");
$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Ibnu Fajar | Academic Archive</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Ibnu Fajar | <span>Academic Archive</span></div>
</div>

<div class="hero">
  <h1>Ruang Dokumentasi Tugas <br><span>Pendidikan Agama Islam</span></h1>
  <p>
    Platform digital untuk mengelola, mengakses, dan mengumpulkan tugas perkuliahan 
    Pendidikan Agama Islam
  </p>

  <div class="stats">
    <div class="stat-box">
      <h2><?php echo $total; ?></h2>
      <p>Artikel Tersedia</p>
    </div>
  </div>
</div>

<div class="section">
  <h2>Daftar Tugas & Materi</h2>
  <p>Jelajahi seluruh dokumentasi tugas yang telah dipublikasikan</p>

  <div class="grid">
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
      <a href="detail.php?id=<?php echo $row['id']; ?>" class="card">
        <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
        <div class="meta">
          <?php echo htmlspecialchars($row['dosen']); ?> • 
          <?php echo date('d M Y', strtotime($row['created_at'])); ?>
        </div>
        <div class="excerpt">
          <?php echo substr(strip_tags($row['isi']), 0, 120) . "..."; ?>
        </div>
        <div class="read-more">Read More →</div>
      </a>
    <?php endwhile; ?>
  </div>
</div>

<div class="footer">
  © 2026 Ibnu Fajar Academic Archive — Pendidikan Agama Islam
</div>

</body>
<script>
let clickCount = 0;
document.querySelector('.logo').addEventListener('click', function() {
    clickCount++;
    if (clickCount === 5) {
        window.location.href = "login.php";
    }
});
</script>
</html>