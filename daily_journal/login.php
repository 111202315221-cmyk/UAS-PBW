

<?php
session_start();
include 'config.php';


if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if (mysqli_num_rows($query) > 0) {
        if (password_verify($password, $data['password'])) {
            $_SESSION['admin'] = $data['username'];
            header("location: index.php");
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Inter', -apple-system, sans-serif;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f0f0f0;
            padding: 25px;
        }
        .card-header h3 {
            margin: 0;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #333;
        }
        .btn-primary {
            background-color: #333; /* Warna hitam solid agar formal */
            border: none;
            border-radius: 6px;
            padding: 12px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background-color: #555;
        }
        .form-control {
            border-radius: 6px;
            padding: 12px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #333;
        }
        .label-text {
            font-size: 12px;
            font-weight: 700;
            color: #666;
            margin-bottom: 8px;
            display: block;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card p-2">
        <div class="card-header text-center">
            <h3>Daily Journal</h3>
            <p class="text-muted small mt-2 mb-0">Administrator Authentication</p>
        </div>
        
        <div class="card-body p-4">
            <?php if(isset($error)) : ?>
                <div class="alert alert-danger text-center small py-2">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <span class="label-text">USERNAME</span>
                    <input type="text" name="username" class="form-control" placeholder="Input username" required autofocus>
                </div>
                <div class="mb-4">
                    <span class="label-text">PASSWORD</span>
                    <input type="password" name="password" class="form-control" placeholder="Input password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">SIGN IN</button>
            </form>
        </div>
</div>

</body>
</html>