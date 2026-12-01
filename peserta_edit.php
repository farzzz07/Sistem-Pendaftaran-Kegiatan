<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();
cek_role_admin();

$error = "";
$id = "";
$id_kegiatan = "";
$nama = "";
$email = "";
$no_hp = "";

if ( isset($_GET['id']) ) {
    $id = ( int ) $_GET['id'];
    $data = ambil_peserta_by_id( $conn, $id );

    if ( !$data ) {
        header( "Location: peserta.php" );
        exit;
    }

    $id_kegiatan = $data['id_kegiatan'];
    $nama = $data['nama'];
    $email = $data['email'];
    $no_hp = $data['no_hp'];
}

if ( isset($_POST['simpan']) ) {
    $id = ( int ) $_POST['id'];
    if ( !ambil_peserta_by_id($conn, $id) ) {
        header( "Location: peserta.php" );
        exit;
    }
    $id_kegiatan = $_POST['id_kegiatan'];
    $nama = trim( $_POST['nama'] );
    $email = trim( $_POST['email'] );
    $no_hp = trim( $_POST['no_hp'] );

    $error = validasi_peserta( $conn, $id_kegiatan, $nama, $email, $no_hp, $id );

    if ( $error == "" ) {
        ubah_peserta( $conn, $id, $id_kegiatan, $nama, $email, $no_hp );
        $_SESSION['pesan'] = "Data peserta berhasil diubah.";
        header( "Location: peserta.php" );
        exit;
    }
}

if ( $id == "" ) {
    header( "Location: peserta.php" );
    exit;
}

$daftar = ambil_kegiatan_disetujui( $conn );

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Edit Peserta </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css'); ?>">
</head>
<body>
    <div class="nav-bar">
        <div class="nav-brand">
            <div class="nav-brand-top">
                <span class="nav-brand-logo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="4" width="18" height="17" rx="3.5" stroke="#F5F7FA" stroke-width="2"/>
                        <path d="M8 2.5V5.5M16 2.5V5.5M3 9.5H21" stroke="#CBD2D9" stroke-width="2" stroke-linecap="round"/>
                        <path d="M8.5 14.5L11 17L15.5 12" stroke="#F5F7FA" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="nav-brand-role"> SISTEM PENDAFTARAN KEGIATAN </span>
            </div>
            <span class="nav-brand-sub"><i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION['user']); ?> (<?= $_SESSION['role'] == 'admin' ? 'Admin' : 'Panitia'; ?>)
            </span>
        </div>
        <span class="nav-section-label">Menu</span>
        <a href="dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard </a>
        <span class="sep">|</span>
        <a href="kegiatan.php"><i class="bi bi-calendar-event"></i> Kegiatan </a>
        <span class="sep">|</span>
        <a href="peserta.php" class="active"><i class="bi bi-people"></i> Peserta </a>
        <span class="sep">|</span>
        <a href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan </a>
        <span class="sep">|</span>
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout </a>
    </div>

    <div class="page-center">
        <div class="card-form">
            <div class="card-form-header">
                <span class="card-form-icon"><i class="bi bi-person-gear"></i></span>
                <div>
                    <h2> Edit Data Peserta </h2>
                    <p class="card-form-sub">Perbarui informasi peserta terdaftar</p>
                </div>
            </div>

            <?php if ( $error != "" ) { ?>
                <div class="alert-error"><i class="bi bi-exclamation-circle"></i> <?= $error; ?> </div>
            <?php } ?>

            <form action="" method="POST">
                <input type="hidden" name="id" value="<?= $id; ?>">

                <div class="mb-3">
                    <label for="id_kegiatan" class="form-label"> Kegiatan </label>
                    <select id="id_kegiatan" name="id_kegiatan" class="form-select">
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
                        <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($nama); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label"> Email </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="text" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email); ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="no_hp" class="form-label"> No HP </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-telephone"></i>
                        <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($no_hp); ?>">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="simpan" class="btn-primary-custom flex-grow-1"><i class="bi bi-check2"></i> Simpan </button>
                    <a href="peserta.php" class="btn-outline-custom"> Batal </a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>