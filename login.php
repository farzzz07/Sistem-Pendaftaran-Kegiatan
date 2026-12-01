<?php
session_start();
require_once "koneksi.php";
require_once "function.php";

$error = "";
$username = "";

if ( isset($_POST['login']) ) {
    $username = trim( $_POST['username'] );
    $password = $_POST['password'];

    if ( $username == "" || $password == "" ) {
        $error = "Username dan Password Wajib Diisi !!";
    } else  {
        $role = cek_login( $conn, $username, $password );
        
        if ( $role ) {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $role;
            header( "Location: dashboard.php" );
            exit;
        } else {
            $error = "Username atau Password Salah !!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Login </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css'); ?>">
</head>
<body class="page-center">
    <div class="card-form">
        <div class="card-form-header">
            <span class="card-form-icon"><i class="bi bi-shield-lock"></i></span>
            <div>
                <h2> Login </h2>
                <p class="card-form-sub">Masuk sebagai Admin atau Panitia</p>
            </div>
        </div>

        <?php if ( $error != "" ) { ?>
            <div class="alert-error"><i class="bi bi-exclamation-circle"></i> <?= $error; ?> </div>
        <?php } ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label"> Username </label>
                <div class="input-icon-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" value="<?= htmlspecialchars($username); ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label"> Password </label>
                <div class="input-icon-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password">
                </div>
            </div>

            <button type="submit" name="login" class="btn-primary-custom w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <div class="card-form-footer">
            <a href="index.php"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Kegiatan</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>