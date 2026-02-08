<?php
// Pastikan parameter ?file= sudah dikirim
if (!isset($_GET['file']) || empty($_GET['file'])) {
    die('File tidak ditentukan.');
}


// Amankan nama file dari user
$FileAsli_Hd = basename($_GET['file']); // Hindari path traversal
$file = '../../../../../../UploadFile/Payroll/Penggajian/' . $FileAsli_Hd;


// Cek apakah file benar-benar ada
if (!file_exists($file)) {
    die('File tidak ditemukan.');
} else {
    echo $_GET['file'];
}


// Kirim header dan file untuk diunduh
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
flush(); // opsional untuk memastikan semua buffer dikirim
readfile($file);
exit;
