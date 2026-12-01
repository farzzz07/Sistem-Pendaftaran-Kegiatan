<?php
// Pertemuan 13
function cek_login( $conn, $username, $password ) {
    $stmt = mysqli_prepare( $conn, "SELECT password, role FROM user WHERE username = ?" );
    mysqli_stmt_bind_param( $stmt, "s", $username );
    mysqli_stmt_execute( $stmt );
    $hasil = mysqli_stmt_get_result( $stmt );
    $data = mysqli_fetch_assoc( $hasil );

    if ( $data && password_verify($password, $data['password']) ) {
        return $data['role'];
    }
    return false;
}

function cek_user() {
    if ( !isset($_SESSION['user']) ) {
        header( "Location: login.php" );
        exit;
    }
}

function cek_role_admin() {
    if ( $_SESSION['role'] != 'admin' ) {
        header( "Location: dashboard.php" );
        exit;
    }
}

function ambil_kegiatan( $conn ) {
    return mysqli_query( $conn, "SELECT * FROM kegiatan ORDER BY status DESC, tanggal" );
}

function ambil_kegiatan_by_id( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "SELECT * FROM kegiatan WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
    $hasil = mysqli_stmt_get_result( $stmt );
    return mysqli_fetch_assoc( $hasil );
}

function validasi_kegiatan( $nama, $tanggal, $tempat, $kuota ) {
    if ( $nama == "" || $tanggal == "" || $tempat == "" || $kuota == "" ) {
        return "Semua Field Wajib Diisi !!";
    }
    if ( !is_numeric($kuota) || $kuota < 1 ) {
        return "Kuota harus menggunakan angka minimal 1.";
    }
    return "";
}

function tambah_kegiatan( $conn, $nama, $tanggal, $tempat, $kuota, $status ) {
    $stmt = mysqli_prepare( $conn, "INSERT INTO kegiatan (nama_kegiatan, tanggal, tempat, kuota, status) VALUES (?, ?, ?, ?, ?)" );
    mysqli_stmt_bind_param( $stmt, "sssis", $nama, $tanggal, $tempat, $kuota, $status );
    mysqli_stmt_execute( $stmt );
}

function status_awal() {
    if ( $_SESSION['role'] == 'admin' ) {
        return 'disetujui';
    }
    return 'menunggu';
}

function ambil_kegiatan_disetujui( $conn ) {
    return mysqli_query( $conn, "SELECT * FROM kegiatan WHERE status = 'disetujui' ORDER BY tanggal" );
}

function setujui_kegiatan( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "UPDATE kegiatan SET status = 'disetujui' WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
}

function tolak_kegiatan( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "UPDATE kegiatan SET status = 'ditolak' WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
}

function ubah_kegiatan( $conn, $id, $nama, $tanggal, $tempat, $kuota ) {
    $stmt = mysqli_prepare( $conn, "UPDATE kegiatan SET nama_kegiatan = ?, tanggal = ?, tempat = ?, kuota = ? WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "sssii", $nama, $tanggal, $tempat, $kuota, $id  );
    mysqli_stmt_execute( $stmt );
}

function jumlah_peserta_kegiatan( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "SELECT COUNT(*) AS total FROM peserta WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
    $hasil = mysqli_stmt_get_result( $stmt );
    $data = mysqli_fetch_assoc( $hasil );
    return $data['total'];
}

function hapus_kegiatan( $conn, $id ) {
    if ( jumlah_peserta_kegiatan($conn, $id) > 0 ) {
        return false;
    }
    $stmt = mysqli_prepare( $conn, "DELETE FROM kegiatan WHERE id_kegiatan = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
    return true;
}

function validasi_peserta( $conn, $id_kegiatan, $nama, $email, $no_hp, $id_peserta = 0 ) {
    if ( $id_kegiatan == "" || $nama == "" || $email == "" ||$no_hp == "" ) {
        return "Semua field wajib diisi !!";
    }
    $kegiatan = ambil_kegiatan_by_id( $conn, $id_kegiatan );
    if ( !$kegiatan || $kegiatan['status'] != 'disetujui' ) {
        return "Kegiatan tidak valid.";
    }
    if ( !filter_var($email, FILTER_VALIDATE_EMAIL) ) {
        return "Format email tidak valid.";
    }
    if ( !ctype_digit($no_hp) || strlen($no_hp) < 10 || strlen($no_hp) > 13 ) {
        return "No Handphone harus berupa angka 10-13 digit.";
    }
    if ( email_sudah_terdaftar($conn, $id_kegiatan, $email, $id_peserta) ) {
        return "Email sudah terdaftar dikegiatan ini.";
    }
    if ( kuota_penuh($conn, $id_kegiatan, $id_peserta) ) {
        return "Kuota sudah penuh.";
    }
    return "";
}

function tambah_peserta( $conn, $id_kegiatan, $nama, $email, $no_hp ) {
    $stmt = mysqli_prepare( $conn, "INSERT INTO peserta (id_kegiatan, nama, email, no_hp) VALUES (?, ?, ?, ?)" );
    mysqli_stmt_bind_param( $stmt, "isss", $id_kegiatan, $nama, $email, $no_hp );
    mysqli_stmt_execute( $stmt );
}

function ambil_peserta( $conn ) {
    return mysqli_query( $conn, "SELECT peserta.*, kegiatan.nama_kegiatan FROM peserta JOIN kegiatan ON peserta.id_kegiatan = kegiatan.id_kegiatan
                                ORDER BY peserta.tanggal_daftar DESC" );
}

function ambil_peserta_by_id( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "SELECT * FROM peserta WHERE id_peserta = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
    $hasil = mysqli_stmt_get_result( $stmt );
    return mysqli_fetch_assoc( $hasil );
}

function ubah_peserta( $conn, $id, $id_kegiatan, $nama, $email, $no_hp ) {
    $stmt = mysqli_prepare( $conn, "UPDATE peserta SET id_kegiatan = ?, nama = ?, email = ?, no_hp = ? WHERE id_peserta = ?" );
    mysqli_stmt_bind_param( $stmt, "isssi", $id_kegiatan, $nama, $email, $no_hp, $id );
    mysqli_stmt_execute( $stmt );
}

function hapus_peserta( $conn, $id ) {
    $stmt = mysqli_prepare( $conn, "DELETE FROM peserta WHERE id_peserta = ?" );
    mysqli_stmt_bind_param( $stmt, "i", $id );
    mysqli_stmt_execute( $stmt );
}

// Pertemuan 14
function sisa_kuota( $conn, $id_kegiatan ) {
    $kegiatan = ambil_kegiatan_by_id( $conn, $id_kegiatan );
    if ( !$kegiatan ) {
        return 0;
    }
    return $kegiatan['kuota'] - jumlah_peserta_kegiatan( $conn, $id_kegiatan );
}

function email_sudah_terdaftar( $conn, $id_kegiatan, $email, $id_peserta ) {
    $stmt = mysqli_prepare( $conn, "SELECT COUNT(*) AS total FROM peserta WHERE id_kegiatan = ? AND email = ? AND id_peserta != ?" );
    mysqli_stmt_bind_param( $stmt, "isi", $id_kegiatan, $email, $id_peserta );
    mysqli_stmt_execute( $stmt );
    $hasil = mysqli_stmt_get_result( $stmt );
    $data = mysqli_fetch_assoc( $hasil );
    return $data['total'] > 0;
}

function kuota_penuh( $conn, $id_kegiatan, $id_peserta ) {
    if ( $id_peserta != 0 ) {
        $peserta = ambil_peserta_by_id( $conn, $id_peserta );
        if ( $peserta && $peserta['id_kegiatan'] == $id_kegiatan ) {
            return false;
        }
    }
    return sisa_kuota( $conn, $id_kegiatan ) <= 0;
}

function cari_peserta( $conn, $kata, $id_kegiatan ) {
    $like = "%" . $kata . "%";
    $stmt = mysqli_prepare( $conn, "SELECT peserta.*, kegiatan.nama_kegiatan FROM peserta JOIN kegiatan ON peserta.id_kegiatan = kegiatan.id_kegiatan
                            WHERE (peserta.nama LIKE ? OR peserta.email LIKE ?) AND (? = 0 OR peserta.id_kegiatan = ?) ORDER BY peserta.tanggal_daftar DESC" );
    mysqli_stmt_bind_param( $stmt, "ssii", $like, $like, $id_kegiatan, $id_kegiatan );
    mysqli_stmt_execute( $stmt );
    return mysqli_stmt_get_result( $stmt );
}

function cari_kegiatan( $conn, $kata, $status ) {
    $like = "%" . $kata . "%";
    $stmt = mysqli_prepare( $conn, "SELECT * FROM kegiatan WHERE (nama_kegiatan LIKE ? OR tempat LIKE ?) AND (? = '' OR status = ?) ORDER BY status DESC, tanggal" );
    mysqli_stmt_bind_param( $stmt, "ssss", $like, $like, $status, $status );
    mysqli_stmt_execute( $stmt );
    return mysqli_stmt_get_result( $stmt );
}

function ambil_laporan_kegiatan( $conn ) {
    return mysqli_query( $conn, "SELECT kegiatan.id_kegiatan, kegiatan.nama_kegiatan, kegiatan.tanggal, kegiatan.kuota, COUNT(peserta.id_peserta) AS terdaftar
                        FROM kegiatan LEFT JOIN peserta ON peserta.id_kegiatan = kegiatan.id_kegiatan WHERE kegiatan.status = 'disetujui'
                        GROUP BY kegiatan.id_kegiatan, kegiatan.nama_kegiatan, kegiatan.tanggal, kegiatan.kuota ORDER BY kegiatan.tanggal" );
}
?>