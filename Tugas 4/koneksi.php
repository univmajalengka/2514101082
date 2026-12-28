<?php
$host = "sql110.infinityfree.com";
$user = "if0_43780463";
$pass = "afs300706";
$db   = "if0_43780463_alunalun_mjlk";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");