<?php
include 'config.php';

// Logika Paginasi
$limit = 3;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

$result_total = mysqli_query($conn, "SELECT * FROM gallery");
$total_data = mysqli_num_rows($result_total);
$total_halaman = ceil($total_data / $limit);

$query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC LIMIT $mulai, $limit");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Manajemen Gallery</h2>
    <a href="tambah_gallery.php" class="btn btn-primary mb-3">+ Tambah Data</a>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = $mulai + 1; while($row = mysqli_fetch_assoc($query)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><img src="img/<?= $row['gambar']; ?>" width="100" class="img-thumbnail"></td>
                <td><?= $row['keterangan']; ?></td>
                <td>
                    <a href="edit_gallery.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="hapus_gallery.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <nav>
        <ul class="pagination">
            <?php for($i=1; $i<=$total_halaman; $i++): ?>
                <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</body>
</html>