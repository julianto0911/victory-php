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

$DppFull = mysqli_real_escape_string($koneksi, trim($_POST['a_DppFull']));
$DppFull = str_replace('.', '', $DppFull);   // hilangkan ribuan
$DppFull = str_replace(',', '.', $DppFull); // ganti koma jadi titik

$NilaiPpn = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPpn']));
$NilaiPpn = str_replace('.', '', $NilaiPpn);   // hilangkan ribuan
$NilaiPpn = str_replace(',', '.', $NilaiPpn); // ganti koma jadi titik

$DppLain = mysqli_real_escape_string($koneksi, trim($_POST['a_DppLain']));
$DppLain = str_replace('.', '', $DppLain);   // hilangkan ribuan
$DppLain = str_replace(',', '.', $DppLain); // ganti koma jadi titik

$NetAmount = mysqli_real_escape_string($koneksi, trim($_POST['a_NetAmount']));
$NetAmount = str_replace('.', '', $NetAmount);   // hilangkan ribuan
$NetAmount = str_replace(',', '.', $NetAmount); // ganti koma jadi titik

$IdPpnMix = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$PecahPpn = explode(",", $IdPpnMix);
$IdPpn = $PecahPpn[0];

/*
echo 'DppFull = ' . $DppFull . '<br>';
echo 'IdPpn = ' . $IdPpn . '<br>';
echo 'NilaiPpn = ' . $NilaiPpn . '<br>';
echo 'DppLain = ' . $DppLain . '<br>';
echo 'NetAmount = ' . $NetAmount . '<br>';
*/

if ($IdDisposalHd != '' && $TglDisposal != '--' && $AccAction != '' && $DppFull != '' && $DppLain != '' && $NilaiPpn != '' && $NetAmount != '') {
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

    if ($StatusDisposalHd == 'b') {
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
                                                AccInputDate = now(),
                                                StatusDisposalHd = 'c',
                                                DppFull = '$DppFull',
                                                IdPpn = '$IdPpn',
                                                NilaiPpn = '$NilaiPpn',
                                                DppLain = '$DppLain',
                                                NetAmount = '$NetAmount'
                                            WHERE
                                                StatusDisposalHd = 'b' AND
                                                IdDisposalHd  = '$IdDisposalHd'
                                        ");

                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b',
                                                ProsesBy = '$UserId',
                                                ProsesDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                NoTransaksi  = '$IdDisposalHd' AND
                                                TypeTransaksi = 'ASD'
                                            ");

                if ($q2 && $q3) {
                    //SUKSES
                    mysqli_commit($koneksi);

                    ob_start();
                    include "Detail_Outstanding.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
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
