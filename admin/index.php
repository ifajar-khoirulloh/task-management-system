<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$search = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = mysqli_query($conn, 
        "SELECT * FROM tugas 
         WHERE judul LIKE '%$search%' 
         ORDER BY id DESC"
    );
} else {
    $query = mysqli_query($conn, 
        "SELECT * FROM tugas 
         ORDER BY id DESC"
    );
}

/* Hitung total */
$totalResult = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="sidebar">
    <h2><?php echo $_SESSION['admin']; ?></h2>
    <a href="index.php" class="active">Dashboard</a>
<a href="create.php">Tambah Tugas</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Dashboard Tugas</h1>
    </div>

    <div class="content-box">

        <div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Cari judul tugas..." 
               value="<?php echo $search; ?>">
    </form>
</div>
        <div class="card-container">
    <div class="card">
        <h3>Total Data</h3>
        <p><?php echo $totalResult; ?></p>
    </div>
</div>
        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Dosen</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php if ($totalResult > 0): ?>
    <?php 
    $no = 1;
    while ($row = mysqli_fetch_assoc($query)) { 
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['judul']; ?></td>
            <td><?php echo $row['dosen']; ?></td>
            <td>
                <span class="badge-date">
                    <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                </span>
            </td>
            <td>
                <a href="preview.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Preview</a>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-delete"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
<?php else: ?>
    <tr>
        <td colspan="5" style="text-align:center; padding:20px;">
            Tidak ada data ditemukan.
        </td>
    </tr>
<?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>