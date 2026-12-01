<?php
date_default_timezone_set( "Asia/Jakarta" );

$host = "localhost";
$username = "root";
$password = "";
$db_name = "db_pendaftaran";

$conn = mysqli_connect( $host, $username, $password, $db_name );

if ( !$conn ) {
    die( "Koneksi gagal : " . mysqli_connect_error() );
}

mysqli_set_charset( $conn, "utf8mb4" );
?>