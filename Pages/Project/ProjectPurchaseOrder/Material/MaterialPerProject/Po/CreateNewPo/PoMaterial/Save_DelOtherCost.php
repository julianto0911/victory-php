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

date_default_timezone_set('Asia/Jakarta');


//default
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormDelOtherCost']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelOtherCost']));


$Ppn_dba  = mysqli_real_escape_string($koneksi, trim($_POST['Ppn_Default_FormDelOtherCost']));  //default
$PphId  = mysqli_real_escape_string($koneksi, trim($_POST['PphId_FormDelOtherCost']));  //default
$KoefDpp = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_FormDelOtherCost']));

//kontent
$IdPoCostDt_FormDelOtherCost = mysqli_real_escape_string($koneksi, trim($_POST['IdPoCostDt_FormDelOtherCost']));
$NmGeneralCost_FormDelOtherCost = mysqli_real_escape_string($koneksi, trim($_POST['NmGeneralCost_FormDelOtherCost']));

if ($IdPoHd != '' and $IdProject != '' and $IdPoCostDt_FormDelOtherCost != '' and $NmGeneralCost_FormDelOtherCost != '') {
    //cek status PO
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoHd
                                    FROM
                                        tr_po_hd
                                    WHERE
                                        IdPoHd = '" . $IdPoHd . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusPoHd = $data_q1['StatusPoHd'];

    if ($StatusPoHd == 'a') {
        //delete from tr_po_cost_dt
        $q2 = mysqli_query($koneksi, "DELETE FROM tr_po_cost_dt
                                            WHERE
                                                IdPoCostDt = '" . $IdPoCostDt_FormDelOtherCost . "' AND
                                                IdPoHd  = '" . $IdPoHd . "' AND
                                                StatusCostDt = 'a'
                                        ");
        if ($q2) {
            ob_start();
            include "View_PoMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : 
                                            ' . $NmGeneralCost_FormDelOtherCost . ' berhasil dihapus. ',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Biaya gagal dihapus, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete biaya gagal karena status PO sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Biaya gagal dihapus, Silahkan ulangi kembali !',
    );
}

echo json_encode($response);
