<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $delete = mysqli_query($conn, 
        "DELETE FROM tugas WHERE id = $id"
    );

    header("Location: index.php");
    exit;
}
?>