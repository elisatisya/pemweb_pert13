<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "praktikum13_login";
$port = 3306;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>