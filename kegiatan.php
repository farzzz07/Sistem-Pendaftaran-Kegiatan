<?php
session_start();
require_once "koneksi.php";
require_once "function.php";
cek_user();

$pesan = "";
$pesan_tipe = "success";
if ( isset($_SESSION['pesan']) ) {
    $pesan = $_SESSION['pesan'];
    if ( isset($_SESSION['pesan_tipe']) ) {
        $pesan_tipe = $_SESSION['pesan_tipe'];
        unset($_SESSION['pesan_tipe']);
    }
    unset($_SESSION['pesan']);
}

if ( isset($_GET['hapus']) ) {
    cek_role_admin();
    $id = (int) $_GET['hapus'];
    if ( hapus_kegiatan($conn, $id) ) {
        $_SESSION['pesan'] = "Kegiatan berhasil dihapus.";
        $_SESSION['pesan_tipe'] = "success";
    } else {
        $_SESSION['pesan'] = "Kegiatan tidak bisa dihapus karena sudah memiliki peserta.";
        $_SESSION['pesan_tipe'] = "error";
    }
    header( "Location: kegiatan.php" );
    exit;
}

if ( isset($_GET['aksi']) && isset($_GET['id']) ) {
    cek_role_admin();
    $id = ( int ) $_GET['id'];

    if ( $_GET['aksi'] == "setujui" ) {
        setujui_kegiatan( $conn, $id );
        $_SESSION['pesan'] = "Kegiatan disetujui.";
    } elseif ( $_GET['aksi'] == "tolak" ) {
        tolak_kegiatan( $conn, $id );
        $_SESSION['pesan'] = "Pengajuan kegiatan di tolak.";
    }
    header( "Location: kegiatan.php" );
    exit;
}

$kata = "";
$status = "";
$ada_ditolak = false;

if ( isset($_GET['kata']) ) {
    $kata = trim( $_GET['kata'] );
}
if ( isset($_GET['status']) && in_array($_GET['status'], array('menunggu', 'disetujui', 'ditolak')) ) {
    $status = $_GET['status'];
}

$daftar = cari_kegiatan( $conn, $kata, $status );

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Kelola Kegiatan </title>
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

    <div class="page-container">
        <?php if ( $pesan != "" ) { ?>
            <div class="<?= $pesan_tipe == 'error' ? 'alert-error' : 'alert-success'; ?>">
                <i class="bi <?= $pesan_tipe == 'error' ? 'bi-exclamation-circle' : 'bi-check-circle'; ?>"></i>
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <div class="table-card">
            <div class="table-toolbar">
                <div class="table-toolbar-left">
                    <div>
                        <h2> Kelola Kegiatan </h2>
                        <p class="table-toolbar-sub">Daftar pengajuan dan jadwal kegiatan aktif</p>
                    </div>
                    <a href="kegiatan_form.php" class="btn-primary-custom">
                        <i class="bi bi-plus-lg"></i>
                        <?php
                        if ( $_SESSION['role'] == 'admin' ) {
                            echo "Tambah Kegiatan";
                        } else {
                            echo "Ajukan Kegiatan";
                        }
                        ?>
                    </a>
                </div>
                <div class="table-toolbar-right">
                    Total kegiatan: <strong><?= mysqli_num_rows($daftar); ?></strong>
                </div>
            </div>

            <div class="filter-bar">
                <form action="" method="GET" class="filter-form">
                    <div class="filter-search">
                        <div class="input-icon-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" name="kata" class="form-control" placeholder="Cari nama atau tempat kegiatan..." value="<?= htmlspecialchars( $kata ); ?>">
                        </div>
                    </div>
                    <div class="filter-select">
                        <select name="status" class="form-select">
                            <option value=""> Semua Status </option>
                            <option value="menunggu" <?php if ( $status == 'menunggu' ) { echo "selected"; } ?>> Menunggu </option>
                            <option value="disetujui" <?php if ( $status == 'disetujui' ) { echo "selected"; } ?>> Disetujui </option>
                            <option value="ditolak" <?php if ( $status == 'ditolak' ) { echo "selected"; } ?>> Ditolak </option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-funnel"></i> Cari
                        </button>
                        <a href="kegiatan.php" class="btn-outline-custom">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <?php if ( mysqli_num_rows($daftar) == 0 ) { ?>
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <p class="mb-0">Pencarian kegiatan tidak ditemukan.</p>
                </div>
            <?php } else { ?>
                <div class="table-responsive-custom">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Nama Kegiatan </th>
                                <th> Tanggal </th>
                                <th> Tempat </th>
                                <th> Kuota </th>
                                <th> Status </th>
                                <?php if ( $_SESSION['role'] == 'admin' ) { ?>
                                    <th> Aksi </th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php while ( $row = mysqli_fetch_assoc($daftar) ) { ?>
                            <?php if ( $row['status'] == 'ditolak' ) { $ada_ditolak = true; } ?>
                            <tr>
                                <td>
                                    <span class="cell-muted"><?= $no++; ?></span>
                                </td>
                                <td>
                                    <span class="cell-title"><?= htmlspecialchars($row['nama_kegiatan']); ?></span>
                                </td>
                                <td>
                                    <span class="cell-meta"><i class="bi bi-calendar3"></i> <?= $row['tanggal']; ?></span>
                                </td>
                                <td>
                                    <span class="cell-meta"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($row['tempat']); ?></span>
                                </td>
                                <td>
                                    <span class="badge-kuota"><i class="bi bi-people"></i> <?= $row['kuota']; ?></span>
                                </td>
                                <td>
                                    <div class="status-wrap">
                                        <?php if ( $row['status'] == 'disetujui' ) { ?>
                                            <span class="badge-disetujui">Disetujui</span>
                                        <?php } elseif ( $row['status'] == 'menunggu' ) { ?>
                                            <span class="badge-menunggu">Menunggu</span>
                                            <?php if ( $_SESSION['role'] == 'admin' ) { ?>
                                                <a href="kegiatan.php?aksi=setujui&id=<?= $row['id_kegiatan']; ?>" class="btn-status-acc" title="Setujui"><i class="bi bi-check-lg"></i></a>
                                                <a href="kegiatan.php?aksi=tolak&id=<?= $row['id_kegiatan']; ?>" class="btn-status-rej" title="Tolak" onclick="return confirm('Yakin tolak pengajuan ini?')"><i class="bi bi-x-lg"></i></a>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <span class="badge-ditolak">Ditolak</span>
                                        <?php } ?>
                                    </div>
                                </td>
                                <?php if ( $_SESSION['role'] == 'admin' ) { ?>
                                    <td>
                                        <div class="aksi-group">
                                            <a href="kegiatan_form.php?id=<?= $row['id_kegiatan']; ?>" class="link-aksi" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="kegiatan.php?hapus=<?= $row['id_kegiatan']; ?>" class="link-aksi link-aksi-danger" title="Hapus" onclick="return confirm('Yakin hapus kegiatan ini?')">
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

        <?php if ( $ada_ditolak ) { ?>
            <div class="table-note">
                <i class="bi bi-info-circle"></i>
                <span>*Nb. Jika ditolak, maka ruangan tersebut tidak dapat digunakan.</span>
            </div>
        <?php } ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>