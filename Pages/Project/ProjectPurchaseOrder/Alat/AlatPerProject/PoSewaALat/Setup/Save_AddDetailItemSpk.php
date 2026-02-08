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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

//default
$IdSpkSewaAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaAlatHd_FormAddIsiDraft']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['Asal_FormAddIsiDraft']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddIsiDraft']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAddIsiDraft']));
$TabWindow = 4;


//content
$NmAlatDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['NmAlatDt_FormAddIsiDraft']));
$IdMsItemSat_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormAddIsiDraft']));

$QtyAlatDt_FormAddIsiDraftKotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyAlatDt_FormAddIsiDraft']));
$QtyAlatDt_FormAddIsiDraftKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyAlatDt_FormAddIsiDraftKotor), ".,");
$QtyAlatDt_FormAddIsiDraft = trim(preg_replace("/[,]/", ".", $QtyAlatDt_FormAddIsiDraftKotor1), ".,");

$DppSatuan_FormAddIsiDraftKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppSatuan_FormAddIsiDraft']));
$DppSatuan_FormAddIsiDraftKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppSatuan_FormAddIsiDraftKotor), ".,");
$DppSatuan_FormAddIsiDraft = trim(preg_replace("/[,]/", ".", $DppSatuan_FormAddIsiDraftKotor1), ".,");

$UraianSewaDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['UraianSewaDt_FormAddIsiDraft']));
$KdMsCoaProjectDt_FormAddIsiDraft  = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddIsiDraft']));
$AvailBudget_05  = mysqli_real_escape_string($koneksi, trim($_POST['AvailBudget_FormAddIsiDraft']));


//PPN
$IdPpn_Mix = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormAddIsiDraft']));
$PecahPpn = explode(",", $IdPpn_Mix);
$IdPpn_FormAddIsiDraft = $PecahPpn[0];
$PersenPpn = $PecahPpn[1];

//PPH
$IdPph_Mix = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormAddIsiDraft']));
$PecahPph = explode(",", $IdPph_Mix);
$IdPph_FormAddIsiDraft = $PecahPph[0];
$PersenPph = $PecahPph[1];

$TotalDpp =  $QtyAlatDt_FormAddIsiDraft * $DppSatuan_FormAddIsiDraft;
$NilaiPpn = round(($TotalDpp * $PersenPpn) / 100, 10);
$NilaiPph = 0 - (round(($TotalDpp * $PersenPph) / 100, 10));

$TotalNetAmount = $TotalDpp + $NilaiPpn + $NilaiPph;

if ($IdProjectDefault != '' and $Asal != '' and $IdSpkSewaAlatHd != '' and $NmAlatDt_FormAddIsiDraft != '' and $QtyAlatDt_FormAddIsiDraft != '' and $IdMsItemSat_FormAddIsiDraft != 'null' and $IdPpn_FormAddIsiDraft != 'null' and $IdPph_FormAddIsiDraft != 'null' and $DppSatuan_FormAddIsiDraft != '') {
    //cek dulu stauts tr_spk_finalsewaalat_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusSpkSewaHd
                                    FROM
                                        tr_spk_finalsewaalat_hd
                                    WHERE
                                        IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "' AND
                                        IdProject = '" . $IdProjectDefault . "' 
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];

    if ($StatusSpkSewaHd == 'a') {
        //cek komponen pajak harus sama
        $q3 = mysqli_query($koneksi, "SELECT
                                            IdPpn AS IdPpnPertama
                                        FROM
                                            tr_spk_finalsewaalat_dt
                                        WHERE
                                            IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $IdPpnPertama = $data_q3['IdPpnPertama'];

        if ($IdPpn_FormAddIsiDraft == $IdPpnPertama or $IdPpnPertama == 0) {
            //ambil urutan
            $q4 = mysqli_query($koneksi, "SELECT
                                                MAX(UrutanDt) AS UrutanTerakhir 
                                            FROM
                                                tr_spk_finalsewaalat_dt
                                            WHERE
                                                IdSpkSewaHd = '$IdSpkSewaAlatHd' 
                                        ");
            $data_q4 = mysqli_fetch_assoc($q4);
            $UrutanTerakhir = $data_q4['UrutanTerakhir'];
            $UrutanTerakhirNew = $UrutanTerakhir + 1;

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q2 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_spk_finalsewaalat_dt
                                            (IdSpkSewaHd, NmAlatSewaDt, IdMsItemSat, QtySewaDt, UraianSewaDt, DppSatuan, TotalDpp, IdPpn, IdPph, StatusSpkSewaDt, KdMsCoaProjectDt, NilaiPpn, NilaiPph, NetAmountDt, UrutanDt)
                                            VALUES
                                            ('" . $IdSpkSewaAlatHd . "','" . $NmAlatDt_FormAddIsiDraft . "','" . $IdMsItemSat_FormAddIsiDraft . "','" . $QtyAlatDt_FormAddIsiDraft . "','" . $UraianSewaDt_FormAddIsiDraft . "','" . $DppSatuan_FormAddIsiDraft . "','" . $TotalDpp . "','" . $IdPpn_FormAddIsiDraft . "','" . $IdPph_FormAddIsiDraft . "','a','" . $KdMsCoaProjectDt_FormAddIsiDraft . "','" . $NilaiPpn . "','" . $NilaiPph . "','" . $TotalNetAmount . "', '$UrutanTerakhirNew')
                                    ");
                if ($q2) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_DetailFinalSpk.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction has been saved successfully.',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komponen PPN harus sama dalam 1 SPK !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
