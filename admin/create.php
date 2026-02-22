<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST['submit'])) {

    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $dosen = mysqli_real_escape_string($conn, $_POST['dosen']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);

    if ($judul == "" || $dosen == "" || $isi == "") {
        $error = "Semua field wajib diisi!";
    } else {
        $insert = mysqli_query($conn, 
            "INSERT INTO tugas (judul, dosen, isi, created_at) 
             VALUES ('$judul', '$dosen', '$isi', NOW())"
        );

        if ($insert) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan tugas.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="../assets/css/admin.css">

    <!-- TinyMCE CDN -->
     <script src="https://cdn.tiny.cloud/1/634z5x321j0dcgntfhq9qylvjayruc6rlefh5342lwrxvbqk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            height: 400,
            menubar: false,
            plugins: 'lists link image table code fullscreen',
            toolbar: 'undo redo | bold italic underline | \
                      alignleft aligncenter alignright | \
                      bullist numlist | link image table | \
                      code fullscreen'
        });
    </script>
</head>
<body>

<div class="sidebar">
    <h2><?php echo $_SESSION['admin']; ?></h2>
    <a href="index.php">Dashboard</a>
    <a href="create.php" class="active">Tambah Tugas</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Tambah Tugas</h1>
    </div>

    <div class="content-box">

        <?php if ($error != ""): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul">
            </div>

            <div class="form-group">
                <label>Dosen</label>
                <input type="text" name="dosen">
            </div>

            <div class="form-group">
                <label>Isi Tugas</label>
                <textarea name="isi"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-create">
                Simpan Tugas
            </button>

        </form>

    </div>

</div>

</body>
</html>