<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();

$q1 = mysqli_query( $conn, "SELECT COUNT(*) AS total FROM kegiatan" );
$jumlah_kegiatan = mysqli_fetch_assoc( $q1 )['total'];

$q2 = mysqli_query( $conn, "SELECT COUNT(*) AS total FROM kegiatan WHERE status = 'disetujui'" );
$jumlah_disetujui = mysqli_fetch_assoc( $q2 )['total'];

$q3 = mysqli_query( $conn, "SELECT COUNT(*) AS total FROM kegiatan WHERE status = 'menunggu'" );
$jumlah_menunggu = mysqli_fetch_assoc( $q3 )['total'];

$q4 = mysqli_query( $conn, "SELECT COUNT(*) AS total FROM kegiatan WHERE status = 'ditolak'" );
$jumlah_ditolak = mysqli_fetch_assoc( $q4 )['total'];

$q5 = mysqli_query( $conn, "SELECT COUNT(*) AS total FROM peserta" );
$jumlah_peserta = mysqli_fetch_assoc( $q5 )['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Dashboard </title>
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
        <a href="dashboard.php" class="active"><i class="bi bi-grid-1x2"></i> Dashboard </a>
        <span class="sep">|</span>
        <a href="kegiatan.php"><i class="bi bi-calendar-event"></i> Kegiatan </a>
        <span class="sep">|</span>
        <a href="peserta.php"><i class="bi bi-people"></i> Peserta </a>
        <span class="sep">|</span>
        <a href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan </a>
        <span class="sep">|</span>
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout </a>
    </div>

    <div class="page-container">
        <div class="page-header">
            <div>
                <h2> Dashboard </h2>
                <p> Selamat Datang kembali, <b><?= htmlspecialchars($_SESSION['user']); ?></b>. Berikut ringkasan data kegiatan dan peserta. </p>
            </div>
            <span class="page-header-badge"><i class="bi bi-person-badge"></i>
                <?= $_SESSION['role'] == 'admin' ? 'Administrator' : 'Panitia'; ?>
            </span>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card accent-dark">
                    <div>
                        <div class="stat-label"> Jumlah Kegiatan </div>
                        <div class="stat-value"> <?= $jumlah_kegiatan; ?> </div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-calendar2-week"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card accent-ok">
                    <div>
                        <div class="stat-label"> Kegiatan Disetujui </div>
                        <div class="stat-value"> <?= $jumlah_disetujui ?> </div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-check-circle"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card accent-warn">
                    <div>
                        <div class="stat-label"> Belum Divalidasi </div>
                        <div class="stat-value"> <?= $jumlah_menunggu ?> </div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6">
                <div class="stat-card accent-err">
                    <div>
                        <div class="stat-label"> Kegiatan Ditolak </div>
                        <div class="stat-value"> <?= $jumlah_ditolak ?> </div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-x-circle"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6">
                <div class="stat-card accent-mid">
                    <div>
                        <div class="stat-label"> Jumlah Peserta </div>
                        <div class="stat-value"> <?= $jumlah_peserta; ?> </div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-people-fill"></i></span>
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <div class="quick-actions-info">
                <h3> Akses Cepat </h3>
                <p> Kelola pengajuan kegiatan atau pantau daftar peserta yang telah mendaftar. </p>
            </div>
            <div class="quick-actions-btns">
                <a href="kegiatan_form.php" class="btn-primary-custom"><i class="bi bi-plus-lg"></i>
                    <?= $_SESSION['role'] == 'admin' ? 'Tambah Kegiatan' : 'Ajukan Kegiatan'; ?>
                </a>
                <a href="kegiatan.php" class="btn-outline-custom">
                    <i class="bi bi-calendar-event"></i> Lihat Kegiatan
                </a>
                <a href="peserta.php" class="btn-outline-custom">
                    <i class="bi bi-people"></i> Lihat Peserta
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>