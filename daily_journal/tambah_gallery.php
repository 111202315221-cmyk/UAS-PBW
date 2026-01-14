<?php
include 'config.php';
if (isset($_POST['simpan'])) {
    $keterangan = $_POST['keterangan'];
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Pindahkan file ke folder img
    move_uploaded_file($tmp_name, "img/" . $nama_gambar);
    
    mysqli_query($conn, "INSERT INTO gallery (gambar, keterangan) VALUES ('$nama_gambar', '$keterangan')");
    header("location: gallery.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3>Tambah Gallery</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Pilih Gambar</label>
                <input type="file" name="gambar" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" required></textarea>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="gallery.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>