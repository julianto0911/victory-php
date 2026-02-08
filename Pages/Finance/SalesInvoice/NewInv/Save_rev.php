<?php
session_start();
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
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');
include('../../../../Function/DateTigaDigit.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$TabWindow = 2;
//$StatusInvHd_Index = 'a';


//conternt
$DppNilaiLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_DppNilaiLain']));
$DppNilaiLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppNilaiLainKotor), ".,");
$DppNilaiLain = trim(preg_replace("/[,]/", ".", $DppNilaiLainKotor1), ".,");

$DppFullKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_DppFull']));
$DppFullKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppFullKotor), ".,");
$DppFull = trim(preg_replace("/[,]/", ".", $DppFullKotor1), ".,");

$IdPpnRevMix = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpnRevMix']));
list($IdPpn, $PersenPpn, $KoefDppPpn) = explode(',', $IdPpnRevMix);
$NilaiPpnKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPpn']));
$NilaiPpnKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPpnKotor), ".,");
$NilaiPpn = trim(preg_replace("/[,]/", ".", $NilaiPpnKotor1), ".,");

$IdPphMix = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPphMix']));
list($IdPph, $PersenPph) = explode(',', $IdPphMix);
$NilaiPphKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPph']));
$NilaiPphKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPphKotor), ".,");
$NilaiPph = 0 - (trim(preg_replace("/[,]/", ".", $NilaiPphKotor1), ".,"));


$GrandTotalKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_GrandTotal']));
$GrandTotalKotor1 = trim(preg_replace("/[^0-9,]/", "", $GrandTotalKotor), ".,");
$GrandTotal = trim(preg_replace("/[,]/", ".", $GrandTotalKotor1), ".,");

$TaxInvDateRev = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TaxInvDateRev'])));
$RevKe = mysqli_real_escape_string($koneksi, trim($_POST['a_RevKe']));
$TaxAlloRev = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAlloRev']));
$StatusCode = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusCode']));

$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahData']));
$PpnTerpakai = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnTerpakai']));



if ($JumlahData > 0) {
    if ($IdPpnRevMix != 'undefined' && $IdPpnRevMix != 'null' && $IdPphMix != 'null'  && $TaxInvDateRev != '--'  && $StatusCode > 0  && $TaxAlloRev != '') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_inv_hd_rev
                                                (RevKe, IdInvHd, StatusInvHdRev, LastUpdateBy, LastUpdateDate, TotalDpp, IdPpn, NilaiPpn, IdPph, NilaiPph, TotalInv, StatusCode, TaxAllocate, DppNilaiLain, TglFpRev, PpnTerpakai)
                                                VALUES
                                                ('$RevKe', '$IdInvHd', 'a', '$UserId',now(), '$DppFull', '$IdPpn', '$NilaiPpn', '$IdPph', '$NilaiPph', '$GrandTotal', '$StatusCode', '$TaxAlloRev', '$DppNilaiLain', '$TaxInvDateRev', '$PpnTerpakai')
                                        ");

            $IdInvHdRev = mysqli_insert_id($koneksi);
            //echo 'IdInvHdRev = ' . $IdInvHdRev;

            $allQ2Success = true;
            for ($i = 1; $i <= $JumlahData; $i++) {
                $IdInvDt = mysqli_real_escape_string($koneksi, trim($_POST['IdInvDt' . $i]));
                $KdCoaInvDt = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaInvDt' . $i]));
                $NmInvDt = mysqli_real_escape_string($koneksi, trim($_POST['NmInvDt' . $i]));
                $NoKontrak = mysqli_real_escape_string($koneksi, trim($_POST['NoKontrak' . $i]));
                $IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat' . $i]));

                $QtyInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyInvDt' . $i]));
                $QtyInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyInvDtKotor), ".,");
                $QtyInvDt = trim(preg_replace("/[,]/", ".", $QtyInvDtKotor1), ".,");

                $UnitPriceInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['UnitPriceInvDt' . $i]));
                $UnitPriceInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $UnitPriceInvDtKotor), ".,");
                $UnitPriceInvDt = trim(preg_replace("/[,]/", ".", $UnitPriceInvDtKotor1), ".,");

                $SubtotalInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['SubtotalInvDt' . $i]));
                $SubtotalInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $SubtotalInvDtKotor), ".,");
                $SubtotalInvDt = trim(preg_replace("/[,]/", ".", $SubtotalInvDtKotor1), ".,");

                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_inv_dt_rev
                                                    (IdInvHdRev, KdCoaInvDt, NmInvDt, IdMsItemSat, QtyInvDt, UnitPriceInvDt, SubtotalInvDt, NoKontrak, IdInvDtAsal)
                                                    VALUES
                                                    ('$IdInvHdRev', '$KdCoaInvDt', '$NmInvDt', '$IdMsItemSat', '$QtyInvDt', '$UnitPriceInvDt', '$SubtotalInvDt', '$NoKontrak', '$IdInvDt')
                                            ");
                if (!$q2) {
                    $allQ2Success = false;
                    break;
                }
            }

            if ($q1 && $allQ2Success) {
                mysqli_commit($koneksi);

                ob_start();
                include "NewInvoice_View.php";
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1 . <br> 交易失败。请重试',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all the tax fields',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No Invoice detail',
    );
}




echo json_encode($response);
