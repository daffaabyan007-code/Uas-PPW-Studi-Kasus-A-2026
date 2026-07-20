<?php
$host       = "localhost";
$user       = "root"; // Sesuaikan dengan user database Anda
$password   = "";     // Sesuaikan dengan password database Anda
$database   = "db_inventaris_stti";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
