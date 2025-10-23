<?php
$host = 'localhost';
$users = 'root';
$password = '';
$db_name = 'dbsampah';

$conn = new mysqli($host, $users, $pass, $db);

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
?>

