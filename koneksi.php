<?php
$host = "localhost";
$username = "root";
$passwoard = "";
$database = "latihan";

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($host,$username,$passwoard,$database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>