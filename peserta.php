<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();

$pesan = "";
if ( isset($_SESSION['pesan']) ) {
    $pesan = $_SESSION['pesan'];
    unset( $_SESSION['pesan'] );
}

if ( isset($_GET['hapus']) ) {
    cek_role_admin();
    $id = ( int ) $_GET['hapus'];
    hapus_peserta( $conn, $id );
    $_SESSION['pesan'] = "Peserta berhasil dihapus.";
    header( "Location: peserta.php" );
    exit;
}

$kata = "";
$filter = 0;

if ( isset($_GET['kata']) ) {
    $kata = trim( $_GET['kata'] );
}
if ( isset($_GET['kegiatan']) ) {
    $filter = ( int ) $_GET['kegiatan'];
}

$daftar = cari_peserta( $conn, $kata, $filter );
$daftar_kegiatan = ambil_kegiatan_disetujui( $conn );

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Data Peserta </title>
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

    <div class="page-container">
        <?php if ( $pesan != "" ) { ?>
            <div class="alert-success"><i class="bi bi-check-circle"></i> <?= $pesan; ?> </div>
        <?php } ?>

        <div class="table-card">
            <div class="table-toolbar">
                <div class="table-toolbar-left">
                    <div>
                        <h2> Data Peserta </h2>
                        <p class="table-toolbar-sub">Daftar peserta yang terdaftar pada setiap kegiatan</p>
                    </div>
                </div>
                <div class="table-toolbar-right">
                    Total peserta: <strong><?= mysqli_num_rows($daftar); ?></strong>
                </div>
            </div>

            <div class="filter-bar">
                <form action="" method="GET" class="filter-form">
                    <div class="filter-search">
                        <div class="input-icon-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" name="kata" class="form-control" placeholder="Cari nama atau email peserta..." value="<?= htmlspecialchars( $kata ); ?>">
                        </div>
                    </div>
                    <div class="filter-select">
                        <select name="kegiatan" class="form-select">
                            <option value="0"> Semua Kegiatan </option>
                            <?php while ( $k = mysqli_fetch_assoc($daftar_kegiatan) ) { ?>
                                <option value="<?= $k['id_kegiatan']; ?>" <?php if ( $k['id_kegiatan'] == $filter ) { echo "selected"; } ?>>
                                    <?= htmlspecialchars( $k['nama_kegiatan'] ); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-funnel"></i> Cari
                        </button>
                        <a href="peserta.php" class="btn-outline-custom">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
            
            <?php if ( mysqli_num_rows($daftar) == 0 ) { ?>
                <div class="empty-state">
                    <i class="bi bi-person-x"></i>
                    <p class="mb-0">Data peserta tidak ditemukan.</p>
                </div>
            <?php } else { ?>
                <div class="table-responsive-custom">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Nama </th>
                                <th> Email </th>
                                <th> No HP </th>
                                <th> Kegiatan </th>
                                <th> Tanggal Daftar </th>
                                <?php if ( $_SESSION['role'] == 'admin' ) { ?>
                                    <th> Aksi </th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php while ( $row = mysqli_fetch_assoc($daftar) ) { ?>
                            <tr>
                                <td> 
                                    <span class="cell-muted"><?= $no++; ?></span> 
                                </td>
                                <td> 
                                    <span class="cell-title"><?= htmlspecialchars( $row['nama'] ); ?></span> 
                                </td>
                                <td> 
                                    <span class="cell-meta"><i class="bi bi-envelope"></i> <?= htmlspecialchars( $row['email'] ); ?></span> 
                                </td>
                                <td> 
                                    <span class="cell-meta"><i class="bi bi-telephone"></i> <?= htmlspecialchars( $row['no_hp'] ); ?></span> 
                                </td>
                                <td> 
                                    <span class="badge-kegiatan-tag"><?= htmlspecialchars( $row['nama_kegiatan'] ); ?></span> 
                                </td>
                                <td> 
                                    <span class="cell-meta"><i class="bi bi-clock"></i> <?= $row['tanggal_daftar']; ?></span> 
                                </td>
                                <?php if ( $_SESSION['role'] == 'admin' ) { ?>
                                    <td>
                                        <div class="aksi-group">
                                            <a href="peserta_edit.php?id=<?= $row['id_peserta']; ?>" class="link-aksi" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="peserta.php?hapus=<?= $row['id_peserta']; ?>" class="link-aksi link-aksi-danger" title="Hapus" onclick="return confirm('Yakin mau hapus peserta ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>