<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "toko_buku_db"
);

if (!$koneksi) {
    die("Koneksi Database Gagal!: " . mysqli_connect_error());
}