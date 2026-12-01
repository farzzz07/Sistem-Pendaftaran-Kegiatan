<?php
require_once "koneksi.php";
require_once "function.php";

$daftar = ambil_kegiatan_disetujui( $conn );
$jumlah = mysqli_num_rows( $daftar );

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sistem Pendaftaran Kegiatan </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css'); ?>">
</head>
<body class="page-public">
    <header class="public-topbar">
        <div class="public-brand">
            <span class="public-brand-icon"><i class="bi bi-calendar2-check"></i></span>
            <div>
                <h1 class="public-brand-title">Sistem Pendaftaran Kegiatan</h1>
                <p class="public-brand-sub">Portal resmi informasi dan pendaftaran peserta kegiatan</p>
            </div>
        </div>
        <a href="login.php" class="btn-topbar-login">
            <i class="bi bi-box-arrow-in-right"></i> Login Admin
        </a>
    </header>

    <main class="public-content">
        <div class="table-card">
            <div class="table-toolbar">
                <div class="table-toolbar-left">
                    <div>
                        <h2>Daftar Kegiatan Tersedia</h2>
                        <p class="table-toolbar-sub">Pilih kegiatan yang ingin diikuti, lalu klik Daftar.</p>
                    </div>
                </div>
                <div class="table-toolbar-right">
                    Kegiatan aktif: <strong><?= $jumlah; ?></strong>
                </div>
            </div>

            <?php if ( $jumlah == 0 ) { ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p class="mb-0">Kegiatan belum tersedia saat ini.</p>
                </div>
            <?php } else { ?>
                <div class="table-responsive-custom">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th> Kegiatan </th>
                                <th> Tanggal </th>
                                <th> Tempat </th>
                                <th> Sisa Kuota </th>
                                <th> Aksi </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ( $row = mysqli_fetch_assoc($daftar) ) { ?>
                                <?php $sisa = max(0, $row['kuota'] - jumlah_peserta_kegiatan( $conn, $row['id_kegiatan'] )); ?>
                                <tr>
                                    <td> 
                                        <span class="cell-title"><?= htmlspecialchars( $row['nama_kegiatan'] ); ?></span>
                                    </td>
                                    <td>
                                        <span class="cell-meta"><i class="bi bi-calendar3"></i> <?= $row['tanggal']; ?></span>
                                    </td>
                                    <td>
                                        <span class="cell-meta"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars( $row['tempat'] ); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge-kuota"><i class="bi bi-people"></i> <?= $sisa; ?> kursi</span>
                                    </td>
                                    <td>
                                        <?php if ( $sisa > 0 ) { ?>
                                            <a href="daftar.php?id=<?= $row['id_kegiatan']; ?>" class="btn-primary-custom" style="padding:0.4rem 0.95rem;font-size:0.82rem;">
                                                <i class="bi bi-pencil-square"></i> Daftar
                                            </a>
                                        <?php } else { ?>
                                            <span class="badge-ditolak"> Penuh </span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>