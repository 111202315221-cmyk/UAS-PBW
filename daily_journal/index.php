<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Journal Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        .card-link {
            text-decoration: none; 
            display: block;
            transition: transform 0.3s ease;
        }
        .card-link:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Daily Journal</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="gallery.php">Manajemen Gallery</a>
                <a class="nav-link" href="user.php">Manajemen User</a>
                <a class="nav-link text-danger" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="jumbotron bg-white p-5 rounded shadow">
            <h1>Selamat Datang Admin!</h1>
            <p class="lead">Silahkan pilih menu di bawah untuk mengelola data Gallery atau User.</p>
            <hr>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <a href="gallery.php" class="card-link">
                        <div class="card bg-primary text-white p-4 shadow">
                            <h3>Gallery</h3>
                            <p>Kelola foto-foto kegiatan harian.</p>
                            <small>Klik untuk masuk</small>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 mb-3">
                    <a href="user.php" class="card-link">
                        <div class="card bg-success text-white p-4 shadow">
                            <h3>User</h3>
                            <p>Kelola akun admin dan profil.</p>
                            <small>Klik untuk masuk</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>