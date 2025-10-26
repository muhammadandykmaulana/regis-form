<?php
// db.php
// Konfigurasi koneksi database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'ur_user');
define('DB_PASSWORD', 'ur_password'); // Sesuaikan dengan password database Anda
define('DB_NAME', 'regisform');

// Membuat koneksi ke database
$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if ($db === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
