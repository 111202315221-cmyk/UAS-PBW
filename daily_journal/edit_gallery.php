<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM gallery WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $keterangan = $_POST['keterangan'];
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if ($gambar_baru != "") {
        // Jika upload gambar baru, hapus gambar lama dari folder
        unlink("img/" . $row['gambar']);
        move_uploaded_file($tmp_name, "img/" . $gambar_baru);
        $query = "UPDATE gallery SET gambar='$gambar_baru', keterangan='$keterangan' WHERE id=$id";
    } else {
        // Jika tidak upload gambar baru, pakai gambar lama
        $query = "UPDATE gallery SET keterangan='$keterangan' WHERE id=$id";
    }

    mysqli_query($conn, $query);
    header("location: gallery.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3>Edit Data Gallery</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Gambar Saat Ini:</label><br>
                <img src="img/<?= $row['gambar']; ?>" width="150" class="mb-2 img-thumbnail">
                <input type="file" name="gambar" class="form-control">
                <small class="text-muted text-italic">*Kosongkan jika tidak ingin ganti gambar</small>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" required><?php echo $row['keterangan']; ?></textarea>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update Data</button>
            <a href="gallery.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>