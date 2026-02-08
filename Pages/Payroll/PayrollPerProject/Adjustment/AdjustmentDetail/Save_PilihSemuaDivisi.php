<?php
session_start();

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


// Ambil data dari POST
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault']));
$IdHd             = mysqli_real_escape_string($koneksi, trim($_POST['IdHd']));
$AsalBack         = mysqli_real_escape_string($koneksi, trim($_POST['AsalBack']));

$NilaiValidasiPilihSemua = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiPilihSemua']));
$IdJobdeskDiv            = mysqli_real_escape_string($koneksi, trim($_POST['IdJobdeskDiv']));

// Ambil status adjustment
$q0 = mysqli_query($koneksi, "SELECT StatuslPayrollAdj FROM tr_payroll_adjustment WHERE IdHd = '$IdHd'");
$data_q0 = mysqli_fetch_assoc($q0);
$StatuslPayrollAdj = $data_q0['StatuslPayrollAdj'];

// Hanya bisa update jika status masih "b" (belum final)
if ($StatuslPayrollAdj == 'a') {

    //validate on
    if ($NilaiValidasiPilihSemua == 1) {
        // INSERT jika belum ada
        /*
        $check = mysqli_query($koneksi, "SELECT 1 FROM tr_payroll_adjustment_detail 
                                            WHERE IdHd = '$IdHd' AND IdJobdeskDiv = '$IdJobdeskDiv'");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($koneksi, "INSERT INTO tr_payroll_adjustment_detail (IdHd, IdJobdeskDiv, CreateDate) 
                                    VALUES ('$IdHd', '$IdJobdeskDiv', NOW())");
        }
        */

        $res = [
            'status' => 'sukses',
            'pesan' => "✔️ Data berhasil disimpan untuk divisi ID: <b>$IdJobdeskDiv</b>",
            'html' => ''
        ];
    }

    //validate off
    else {
        /*
        // DELETE jika ada
        mysqli_query($koneksi, "DELETE FROM tr_payroll_adjustment_detail 
                                WHERE IdHd = '$IdHd' AND IdJobdeskDiv = '$IdJobdeskDiv'");
        */

        $res = [
            'status' => 'sukses',
            'pesan' => "❌ Data untuk divisi ID: <b>$IdJobdeskDiv</b> berhasil dibatalkan",
            'html' => ''
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($res);
    exit;
}

//status berubah
else {
    // Status sudah bukan "b" (sudah final/lock)
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'gagal',
        'pesan' => 'The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
    ]);
    exit;
}
