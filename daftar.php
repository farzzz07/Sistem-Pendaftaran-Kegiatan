<?php
require_once "koneksi.php";
require_once "function.php";

$pesan = "";
$error = "";
$id_kegiatan = "";
$nama = "";
$email = "";
$no_hp = "";

if ( isset($_GET['id']) ) {
    $id_kegiatan = ( int ) $_GET['id'];
    $kegiatan = ambil_kegiatan_by_id( $conn, $id_kegiatan );

    if ( !$kegiatan || $kegiatan['status'] != 'disetujui' ) {
        header( "Location: index.php" );
        exit;
    }
}

if ( isset($_POST['daftar']) ) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);

    $error = validasi_peserta( $conn, $id_kegiatan, $nama, $email, $no_hp );

    if ( $error == "" ) {
        tambah_peserta( $conn, $id_kegiatan, $nama, $email, $no_hp );
        $pesan = "Pendaftaran Berhasil. Terima Kasih, " . htmlspecialchars( $nama ) . ".";
        $nama = "";
        $email = "";
        $no_hp = "";
    }
}

$daftar = ambil_kegiatan_disetujui( $conn );

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css'); ?>">
</head>
<body class="page-center">
    <div class="card-form">
        <div class="card-form-header">
            <span class="card-form-icon"><i class="bi bi-clipboard2-check"></i></span>
            <div>
                <h2> Form Pendaftaran Kegiatan </h2>
                <p class="card-form-sub">Lengkapi data diri Anda untuk mendaftar</p>
            </div>
        </div>

        <?php if ( $error != "" ) { ?>
            <div class="alert-error"><i class="bi bi-exclamation-circle"></i>
                <?= $error; ?>
            </div>
        <?php } ?>

        <?php if ( $pesan != "" ) { ?>
            <div class="alert-success"><i class="bi bi-check-circle"></i>
            <?= $pesan; ?>
        </div>
        <?php } ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="id_kegiatan" class="form-label"> Pilih Kegiatan </label>
                <select id="id_kegiatan" name="id_kegiatan" class="form-select">
                    <option value=""> -- Pilih Kegiatan -- </option>
                    <?php while ( $k = mysqli_fetch_assoc($daftar) ) { ?>
                        <option value="<?= $k['id_kegiatan']; ?>" <?php if ( $k['id_kegiatan'] == $id_kegiatan ) { echo "selected"; } ?>>
                            <?= htmlspecialchars( $k['nama_kegiatan'] ); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label"> Nama </label>
                <div class="input-icon-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama lengkap" value="<?= htmlspecialchars($nama); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label"> Email </label>
                <div class="input-icon-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="text" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="<?= htmlspecialchars($email); ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="no_hp" class="form-label"> No HP </label>
                <div class="input-icon-wrap">
                    <i class="bi bi-telephone"></i>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($no_hp); ?>">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="daftar" class="btn-primary-custom flex-grow-1">
                    <i class="bi bi-check2-circle"></i> Daftar
                </button>
                <a href="index.php" class="btn-outline-custom">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>