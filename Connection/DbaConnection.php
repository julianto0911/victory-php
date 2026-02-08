<?php 
$user_database = getenv('DB_USER');
$password_database = getenv('DB_PASSWORD');
$server_database = getenv('DB_HOST');
$nama_database = getenv('DB_NAME');


$koneksi = mysqli_connect($server_database, $user_database, $password_database, $nama_database);

// Check connection
if (mysqli_connect_errno()) {
	error_log("Koneksi database gagal : " . mysqli_connect_error());
}