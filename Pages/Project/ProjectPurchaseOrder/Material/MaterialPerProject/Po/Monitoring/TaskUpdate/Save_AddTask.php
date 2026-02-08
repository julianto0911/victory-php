<?php
session_start();
//mengambil session login
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddTask']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddTask']));
$AsalTransaksi = 'ho';
$MyIdJabatan = mysqli_real_escape_string($koneksi, trim($_POST['MyIdJabatan_FormAddTask']));

//content
$IdDivTujuan_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['IdDivTujuan_FormAddTask']));
$KetTask_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['KetTask_FormAddTask']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormAddTask']));

$TypeTransaksi = substr($IdPoHd, 4, 3);

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddTask']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormAddTask']));

if ($IdDivTujuan_FormAddTask != 'null' and $KetTask_FormAddTask != '') {

    $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_task_hd
                                        (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan ,InputBy, InputDate, KeyWords)
                                        VALUES
                                        ('" . $IdDiv_Pengirim . "','" . $IdDivTujuan_FormAddTask . "','" . $IdProjectDefault . "','" . $TypeTransaksi . "','" . $IdPoHd . "','" . $KetTask_FormAddTask . "','a','" . $MyIdJabatan . "',100,'" . $UserId . "',now(),'MpoDpToVendor')
                                    ");

    if ($q1) {
        ob_start();
        include "../View_MonitoringMaterial.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Task berhasil dikirimkan ke divisi tujuan',
            'html' => $html
        );
    } else {
        $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_task_hd
                                                    WHERE
                                                        IdDiv_Asal = '" . $IdDiv_Pengirim . "' AND
                                                        IdDiv_Tujuan = '" . $IdDivTujuan_FormAddTask . "' AND
                                                        TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                        StatusTaskHd = 'a' AND
                                                        InputBy = '" . $UserId . "'
                                                ");

        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
