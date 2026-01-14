<?php
include 'config.php';
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp_name, "img/" . $foto);
    mysqli_query($conn, "INSERT INTO user (username, password, foto) VALUES ('$username', '$password', '$foto')");
    header("location: user.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow-sm border-success">
        <h3>Tambah User</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Foto Profil</label>
                <input type="file" name="foto" class="form-control" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan User</button>
            <a href="user.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>