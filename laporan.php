<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();

$laporan = ambil_laporan_kegiatan( $conn );
$rows = [];
$total_kuota = 0;
$total_terdaftar = 0;

if ( $laporan ) {
    while ( $r = mysqli_fetch_assoc($laporan) ) {
        $rows[] = $r;
        $total_kuota += (int) $r['kuota'];
        $total_terdaftar += (int) $r['terdaftar'];
    }
}

$jumlah = count( $rows );
$total_sisa = max( 0, $total_kuota - $total_terdaftar );
$persen_total = $total_kuota > 0 ? round( $total_terdaftar / $total_kuota * 100 ) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Laporan Rekapitulasi </title>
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
        <a href="peserta.php"><i class="bi bi-people"></i> Peserta </a>
        <span class="sep">|</span>
        <a href="laporan.php" class="active"><i class="bi bi-file-earmark-bar-graph"></i> Laporan </a>
        <span class="sep">|</span>
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout </a>
    </div>

    <div class="page-container">
        <div class="print-header">
            <h1>Laporan Rekapitulasi Pendaftaran Kegiatan</h1>
            <p>Dicetak oleh <?= htmlspecialchars($_SESSION['user']); ?> pada <?= date('d-m-Y H:i'); ?></p>
        </div>

        <div class="page-header no-print">
            <div>
                <h2> Laporan Rekapitulasi </h2>
                <p> Ringkasan kuota, jumlah peserta terdaftar, dan persentase keterisian kegiatan yang disetujui. </p>
            </div>
            <?php if ( $jumlah > 0 ) { ?>
                <button onclick="window.print()" class="btn-primary-custom">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
            <?php } ?>
        </div>

        <?php if ( $jumlah > 0 ) { ?>
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="stat-card accent-dark">
                        <div>
                            <div class="stat-label"> Total Kuota </div>
                            <div class="stat-value"> <?= $total_kuota; ?> </div>
                        </div>
                        <span class="stat-icon"><i class="bi bi-layers"></i></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="stat-card accent-ok">
                        <div>
                            <div class="stat-label"> Total Terdaftar </div>
                            <div class="stat-value"> <?= $total_terdaftar; ?> </div>
                        </div>
                        <span class="stat-icon"><i class="bi bi-person-check"></i></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="stat-card accent-mid">
                        <div>
                            <div class="stat-label"> Sisa Kuota (<?= $persen_total; ?>% Terisi) </div>
                            <div class="stat-value"> <?= $total_sisa; ?> </div>
                        </div>
                        <span class="stat-icon"><i class="bi bi-pie-chart"></i></span>
                    </div>
                </div>
            </div>
        <?php } ?>

        <div class="table-card">
            <div class="table-toolbar">
                <div class="table-toolbar-left">
                    <div>
                        <h2> Rekapitulasi Per Kegiatan </h2>
                        <p class="table-toolbar-sub">Hanya menampilkan kegiatan dengan status disetujui</p>
                    </div>
                </div>
                <div class="table-toolbar-right">
                    Kegiatan disetujui: <strong><?= $jumlah; ?></strong>
                </div>
            </div>

            <?php if ( $jumlah == 0 ) { ?>
                <div class="empty-state">
                    <i class="bi bi-clipboard-data"></i>
                    <p class="mb-0">Belum ada kegiatan yang disetujui untuk ditampilkan pada laporan.</p>
                </div>
            <?php } else { ?>
                <div class="table-responsive-custom">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Kegiatan </th>
                                <th> Tanggal </th>
                                <th> Kuota </th>
                                <th> Terdaftar </th>
                                <th> Sisa Kuota </th>
                                <th> Keterisian </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ( $rows as $row ) { ?>
                                <?php
                                $kuota = (int) $row['kuota'];
                                $terdaftar = (int) $row['terdaftar'];
                                $sisa = max( 0, $kuota - $terdaftar );
                                $persen = $kuota > 0 ? min( 100, round($terdaftar / $kuota * 100) ) : 0;
                                $fill_class = "";
                                if ( $persen >= 100 ) {
                                    $fill_class = "is-full";
                                } elseif ( $persen >= 75 ) {
                                    $fill_class = "is-warn";
                                }
                                ?>
                                <tr>
                                    <td><span class="cell-muted"><?= $no++; ?></span></td>
                                    <td><span class="cell-title"><?= htmlspecialchars( $row['nama_kegiatan'] ); ?></span></td>
                                    <td><span class="cell-meta"><i class="bi bi-calendar3"></i> <?= $row['tanggal']; ?></span></td>
                                    <td><span class="badge-kuota"><i class="bi bi-people"></i> <?= $kuota; ?></span></td>
                                    <td><span class="cell-title"><?= $terdaftar; ?></span></td>
                                    <td><span class="cell-muted"><?= $sisa; ?> kursi</span></td>
                                    <td>
                                        <div class="progress-wrap">
                                            <div class="progress-track">
                                                <div class="progress-fill <?= $fill_class; ?>" style="width: <?= $persen; ?>%"></div>
                                            </div>
                                            <span class="progress-pct"><?= $persen; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3"> Total Keseluruhan </td>
                                <td> <?= $total_kuota; ?> </td>
                                <td> <?= $total_terdaftar; ?> </td>
                                <td> <?= $total_sisa; ?> kursi </td>
                                <td>
                                    <div class="progress-wrap">
                                        <div class="progress-track">
                                            <div class="progress-fill <?= $persen_total >= 100 ? 'is-full' : ($persen_total >= 75 ? 'is-warn' : ''); ?>" style="width: <?= min(100, $persen_total); ?>%"></div>
                                        </div>
                                        <span class="progress-pct"><?= $persen_total; ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
