<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateMandiri.php');
include('../../../../Function/DateTigaDigit.php');


//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));
$TabWindow = 1;

//content
$IdRekonRekorDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdRekonRekorDt_CancelRekon']));


//cek tr_rekon_hd == b
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusRekonHd
                                FROM
                                    tr_rekon_hd
                                WHERE
                                    IdTrRekonHd = '$IdTrRekonHd'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusRekonHd = $data_q1['StatusRekonHd'];

if ($StatusRekonHd == 'b') {
    $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_rekon_gldt
                                    WHERE
                                        IdRekonRekorDt = '$IdRekonRekorDt'
                                ");
    if ($q2 == true) {
        ob_start();
        include "AddNewRecon_View.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => 'Delete Success !. Transaksi sudah pindah ke missmatch area',
            'html' => $html
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi tidak bisa direkon karena status sudah berubah !',
    );
}


echo json_encode($response);




/*
echo 'IdTrRekonHd = ' . $IdTrRekonHd . '<br>';
echo 'IdRekonRekorDt = ' . $IdRekonRekorDt . '<br>';
echo 'StatusRekonHd = ' . $StatusRekonHd . '<br>';
*/