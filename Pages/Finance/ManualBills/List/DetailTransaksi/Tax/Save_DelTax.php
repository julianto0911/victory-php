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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//content
$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFp']));
$IdTaxHd  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));


if ($IdTaxHd != '' and $IdMvb != '') {
    //cek apa nomor NoFp dan NoDoc ada yg sama
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_tax_hd.StatusTaxHd 
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        tr_tax_hd.IdTaxHd  = '$IdTaxHd'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTaxHd = $data_q1['StatusTaxHd'];

    if ($StatusTaxHd == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_tax_hd
                                        WHERE
                                            IdTaxHd  = '$IdTaxHd' AND
                                            StatusTaxHd = 'a'
                                    ");
        if ($q2 == true) {
            ob_start();
            include "../View_DetailTransaksi.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            faktur no ' . $NoFp . '  berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status faktur pajak sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}
echo json_encode($response);
