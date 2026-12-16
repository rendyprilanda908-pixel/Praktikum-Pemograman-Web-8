<?php
$host = mysqli_connect("localhost", "root", "", "unipma");
if (!$host) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>