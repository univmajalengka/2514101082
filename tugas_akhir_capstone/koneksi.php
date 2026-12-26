<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'alunalun_mjlk';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die('Koneksi gagal: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>