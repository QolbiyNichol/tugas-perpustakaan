<?php

require_once "koneksi.php";

$id = $_GET["id"] ?? "";

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: data.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit data anggota</h2>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'] ?? ''); ?>">
        
        <label for="">Nomor anggota</label>
        <input type="text" name="no_anggota"
            value="<?= htmlspecialchars($data["no_anggota"] ?? '');?>" required maxlength="15">
        <br><br>
        
        <label for="">Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
            value="<?= htmlspecialchars($data["nama_lengkap"] ?? '');?>" required maxlength="100">
        <br><br>
        
        <label for="">Email</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($data['email'] ?? '');?>" required maxlength="100">
        <br><br>

        <label for="">Nomor HP</label>
        <input type="text" name="no_hp"
            value="<?= htmlspecialchars($data['no_hp'] ?? '');?>" required maxlength="13">
        <br><br>
        
        <label for="">Jenis Anggota</label>
        <select name="jenis_anggota" id="" required>
            <option value="Mahasiswa"
                <?= ($data['jenis_anggota'] ?? '') == "Mahasiswa" ? "selected" : ""; ?>>Mahasiswa</option>
            <option value="Dosen"
                <?= ($data['jenis_anggota'] ?? '') == "Dosen" ? "selected" : ""; ?>>Dosen</option>
            <option value="Tenaga Kependidikan"
                <?= ($data['jenis_anggota'] ?? '') == "Tenaga Kependidikan" ? "selected" : ""; ?>>Tenaga Kependidikan</option>    
        </select>
        <br><br>
        <label for="">Alamat</label>
        <textarea name="alamat" id="" required><?= htmlspecialchars($data['alamat'] ?? '');?></textarea>
        <br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>