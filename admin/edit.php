<?php
session_start();
include "../config/koneksi.php";

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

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

if (isset($_POST['update'])) {

    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $dosen = mysqli_real_escape_string($conn, $_POST['dosen']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);

    mysqli_query($conn, "
        UPDATE tugas 
        SET judul='$judul', dosen='$dosen', isi='$isi' 
        WHERE id=$id
    ");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/634z5x321j0dcgntfhq9qylvjayruc6rlefh5342lwrxvbqk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
      tinymce.init({
        selector: '#isi',
        height: 400,
        menubar: true,
        plugins: ['lists', 'link', 'table', 'code'],
        toolbar: `
          undo redo |
          formatselect |
          bold italic underline |
          fontsizeselect |
          alignleft aligncenter alignright |
          bullist numlist |
          table |
          code
        `,
        fontsize_formats: "12pt 14pt 16pt 18pt 20pt 24pt 28pt 32pt 36pt"
      });
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        input {
            flex: 1;
            padding: 12px;
            border: 2px solid #000;
        }

        textarea {
            width: 100%;
        }

        button {
            margin-top: 20px;
            padding: 12px 25px;
            background: black;
            color: white;
            border: none;
            cursor: pointer;
        }

        .bottom {
            display: flex;
            justify-content: flex-end;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Tugas ✏️</h2>

    <form method="POST">

        <div class="row">
            <input type="text" name="judul" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
            <input type="text" name="dosen" value="<?php echo htmlspecialchars($data['dosen']); ?>" required>
        </div>

        <textarea id="isi" name="isi"><?php echo htmlspecialchars($data['isi']); ?></textarea>

        <div class="bottom">
            <button type="submit" name="update">Update Tugas</button>
        </div>

    </form>

    <a href="index.php" class="back">⬅ Kembali</a>
</div>

</body>
</html>