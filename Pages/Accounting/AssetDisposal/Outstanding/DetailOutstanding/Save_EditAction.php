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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');


//default
$IdDisposalHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDisposalHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//contetn
$TglDisposal = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglDisposal'])));
$AccAction = mysqli_real_escape_string($koneksi, trim($_POST['a_AccAction']));
$AccRemark = mysqli_real_escape_string($koneksi, trim($_POST['a_AccRemark']));
$TanggalPenyusutanAkhirGlobal = mysqli_real_escape_string($koneksi, trim($_POST['a_TanggalPenyusutanAkhirGlobal']));

/*
echo 'IdDisposalHd = ' . $IdDisposalHd . '<br>';
echo 'TabWindow = ' . $TabWindow . '<br>';

echo 'TglDisposal = ' . $TglDisposal . '<br>';
echo 'AccAction = ' . $AccAction . '<br>';
echo 'AccRemark = ' . $AccRemark . '<br>';
echo 'TanggalPenyusutanAkhirGlobal = ' . $TanggalPenyusutanAkhirGlobal . '<br>';
*/

if ($IdDisposalHd != '' && $TglDisposal != '--' && $AccAction != '') {
    //status 
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_asset_disposal_hd.StatusDisposalHd
                                    FROM
                                        tr_asset_disposal_hd
                                    WHERE
                                        tr_asset_disposal_hd.IdDisposalHd = '$IdDisposalHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusDisposalHd = $data_q1['StatusDisposalHd'];

    if ($StatusDisposalHd == 'c') {
        if ($TglDisposal > $TanggalPenyusutanAkhirGlobal) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_disposal_hd
                                            SET
                                                TglDisposal = '$TglDisposal',
                                                AccAction = '$AccAction',
                                                AccRemark = '$AccRemark',
                                                AccInputBy = '$UserId',
                                                AccInputDate = now()
                                            WHERE
                                                StatusDisposalHd = 'c' AND
                                                IdDisposalHd  = '$IdDisposalHd'
                                        ");

                if ($q2) {
                    //SUKSES
                    mysqli_commit($koneksi);

                    ob_start();
                    include "Detail_Outstanding.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction has been updated successfully.',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Asset disposal date must be later than the last depreciation journal date (' . $TanggalPenyusutanAkhirGlobal . ')',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Asset disposal date must be later than the last depreciation journal date (' . $TanggalPenyusutanAkhirGlobal . ')',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}


echo json_encode($response);
