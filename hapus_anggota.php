<?php
require_once "koneksi.php";

$id = $_POST["id"] ?? "";

if ($id !== "") {
    $query = "DELETE FROM anggota WHERE id = ?";
    $stmt  = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($koneksi);
header("Location: data.php");
exit;