<?php
include 'config.php';

// Logika Paginasi
$limit = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

$result_total = mysqli_query($conn, "SELECT * FROM user");
$total_data = mysqli_num_rows($result_total);
$total_halaman = ceil($total_data / $limit);

$query = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC LIMIT $mulai, $limit");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Manajemen User</h2>
    <a href="tambah_user.php" class="btn btn-success mb-3">+ Tambah User</a>
    
    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Username</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($u = mysqli_fetch_assoc($query)) : ?>
            <tr>
                <td><?= $u['username']; ?></td>
                <td><img src="img/<?= $u['foto']; ?>" width="50" height="50" style="object-fit:cover" class="rounded-circle"></td>
                <td>
                    <a href="edit_user.php?id=<?= $u['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="hapus_user.php?id=<?= $u['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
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