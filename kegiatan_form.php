<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();

$error = "";
$id = "";
$nama = "";
$tanggal = "";
$tempat = "";
$kuota = "";

if ( isset($_GET['id']) ) {
    cek_role_admin();
    $id = ( int ) $_GET['id'];
    $data = ambil_kegiatan_by_id( $conn, $id );

    if ( !$data ) {
        header( "Location: kegiatan.php" );
        exit;
    }

    $nama = $data['nama_kegiatan'];
    $tanggal = $data['tanggal'];
    $tempat = $data['tempat'];
    $kuota = $data['kuota'];
}

if ( isset($_POST['simpan']) ) {
    $id = $_POST['id'] !== "" ? ( int ) $_POST['id'] : "";
    if ( $id != "" ) {
        cek_role_admin();
        if ( !ambil_kegiatan_by_id($conn, $id) ) {
            header( "Location: kegiatan.php" );
            exit;
        }
    }
    $nama = trim($_POST['nama']);
    $tanggal = $_POST['tanggal'];
    $tempat = trim($_POST['tempat']);
    $kuota = trim($_POST['kuota']);

    $error = validasi_kegiatan( $nama, $tanggal, $tempat, $kuota );

    if ( $error == "" && $id != "" ) {
        $terdaftar = jumlah_peserta_kegiatan( $conn, $id );
        if ( (int)$kuota < $terdaftar ) {
            $error = "Kuota tidak boleh kurang dari jumlah peserta terdaftar ($terdaftar peserta).";
        }
    }

    if ( $error == "" ) {
        if ( $id == "" ) {
            tambah_kegiatan( $conn, $nama, $tanggal, $tempat, (int)$kuota, status_awal() );
            if ( $_SESSION['role'] == 'admin' ) {
                $_SESSION['pesan'] = "Kegiatan berhasil ditambahkan.";
            } else {
                $_SESSION['pesan'] = "Pengajuan kegiatan terkirim, tunggu disetujui admin.";
            }
        } else {
            ubah_kegiatan( $conn, $id, $nama, $tanggal, $tempat, (int)$kuota );
            $_SESSION['pesan'] = "Kegiatan berhasil diubah.";
        }
        header( "Location: kegiatan.php" );
        exit;
    }
}

if ( $id == "" ) {
    $judul = "Tambah Kegiatan";
} else {
    $judul = "Ubah Kegiatan";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?= $judul; ?> </title>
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
        <a href="kegiatan.php" class="active"><i class="bi bi-calendar-event"></i> Kegiatan </a>
        <span class="sep">|</span>
        <a href="peserta.php"><i class="bi bi-people"></i> Peserta </a>
        <span class="sep">|</span>
        <a href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan </a>
        <span class="sep">|</span>
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout </a>
    </div>

    <div class="page-center">
        <div class="card-form">
            <div class="card-form-header">
                <span class="card-form-icon"><i class="bi bi-calendar-plus"></i></span>
                <div>
                    <h2> <?= $judul; ?> </h2>
                    <p class="card-form-sub">Isi informasi detail kegiatan dengan lengkap</p>
                </div>
            </div>

            <?php if ( $error != "" ) { ?>
                <div class="alert-error"><i class="bi bi-exclamation-circle"></i> <?= $error; ?> </div>
            <?php } ?>

            <form action="" method="POST">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="mb-3">
                    <label for="nama" class="form-label"> Nama Kegiatan </label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama kegiatan" value="<?= htmlspecialchars($nama); ?>">
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label"> Tanggal </label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= htmlspecialchars($tanggal); ?>">
                </div>

                <div class="mb-3">
                    <label for="tempat" class="form-label"> Tempat </label>
                    <input type="text" id="tempat" name="tempat" class="form-control" placeholder="Lokasi pelaksanaan" value="<?= htmlspecialchars($tempat); ?>">
                </div>

                <div class="mb-4">
                    <label for="kuota" class="form-label"> Kuota </label>
                    <input type="number" id="kuota" name="kuota" min="1" class="form-control" placeholder="Jumlah kuota peserta" value="<?= htmlspecialchars((string)$kuota); ?>">
                </div>

                <div class="d-flex gap-2">
                    <?php if ( $_SESSION['role'] != 'admin' ) { ?>
                        <button type="submit" name="simpan" class="btn-primary-custom flex-grow-1"><i class="bi bi-send"></i> Ajukan </button>
                    <?php } else { ?>
                        <button type="submit" name="simpan" class="btn-primary-custom flex-grow-1"><i class="bi bi-check2"></i> Simpan </button>
                    <?php } ?>
                    <a href="kegiatan.php" class="btn-outline-custom"> Batal </a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>