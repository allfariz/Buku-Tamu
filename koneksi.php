<?php

$server     = "localhost";
$user       = "root";
$password   = "";
$database = "buku_tamu";

$koneksi = mysqli_connect($server, $user, $password, $database);

if (!$koneksi) {
    http_response_code(500);
    exit("Gagal terhubung dengan database: " . mysqli_connect_error());
}