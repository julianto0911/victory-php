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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//content
$IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturHd']));
$InvReturNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturNo']));
$InvReturDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturDate'])));

$DppReturHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_DppReturHd']));
$DppReturHdKotor1 = trim(preg_replace("/[^0-9,-]/", "", $DppReturHdKotor), ".,");
$DppReturHd = trim(preg_replace("/[,]/", ".", $DppReturHdKotor1), ".,");

$PpnReturHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnReturHd']));
$PpnReturHdKotor1 = trim(preg_replace("/[^0-9,-]/", "", $PpnReturHdKotor), ".,");
$PpnReturHd = trim(preg_replace("/[,]/", ".", $PpnReturHdKotor1), ".,");

$PphReturHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_PphReturHd']));
$PphReturHdKotor1 = trim(preg_replace("/[^0-9,-]/", "", $PphReturHdKotor), ".,");
$PphReturHd = trim(preg_replace("/[,]/", ".", $PphReturHdKotor1), ".,");

$MiscReturHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_MiscReturHd']));
$MiscReturHdKotor1 = trim(preg_replace("/[^0-9,-]/", "", $MiscReturHdKotor), ".,");
$MiscReturHd = trim(preg_replace("/[,]/", ".", $MiscReturHdKotor1), ".,");

$GrandTotalReturKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_GrandTotalRetur']));
$GrandTotalReturKotor1 = trim(preg_replace("/[^0-9,-]/", "", $GrandTotalReturKotor), ".,");
$GrandTotalRetur = trim(preg_replace("/[,]/", ".", $GrandTotalReturKotor1), ".,");

$TglSkrg = date('Y-m-d');


//old
$IdSpkAlatbeliHd = $IdSpkSewaHd;

$Solusi = mysqli_real_escape_string($koneksi, trim($_POST['a_Solusi']));
if ($Solusi) {
    $SolusiPakai = 'Refund';
} else {
    $SolusiPakai = 'Potong';
}


if ($InvReturNo != '' && $InvReturDate != '') {
    //cek status
    $q00 = mysqli_query($koneksi, "SELECT 
                                        tr_alat_retur_hd.StatusAlatReturHd,
                                        tr_alat_retur_dt.IdPpnRetur,
                                        tr_alat_retur_dt.IdPphRetur,
                                        ms_tax.KoefDpp
                                    FROM
                                        tr_alat_retur_hd
                                        JOIN tr_alat_retur_dt ON tr_alat_retur_hd.IdAlatReturHd = tr_alat_retur_dt.IdAlatReturHd
                                        JOIN ms_tax ON tr_alat_retur_dt.IdPpnRetur = ms_tax.IdTax
                                    WHERE
                                        tr_alat_retur_hd.IdAlatReturHd  = '$IdAlatReturHd'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusAlatReturHd = $data_q00['StatusAlatReturHd'];
    $IdPpnRetur = $data_q00['IdPpnRetur'];
    $IdPphRetur = $data_q00['IdPphRetur'];
    $KoefDpp = $data_q00['KoefDpp'];

    $DppNilaiLain = round($DppReturHd * $KoefDpp);

    if ($StatusAlatReturHd == 'b') {
        //cek dulu apa ada paymen sebesar yang diretur ? tr_sewaalat_payment
        $q90 = mysqli_query($koneksi, "SELECT
                                            SUM(TotalTagihan) AS TotalSudahDibayar
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSpkSewaHd = '$IdSpkSewaHd' AND
                                            StatusSewaPay = 'd'
                                        ");
        $data_q90 = mysqli_fetch_assoc($q90);
        $TotalSudahDibayar = $data_q90['TotalSudahDibayar'];

        //if ($GrandTotalRetur <= $TotalSudahDibayar) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_alatretur_payment
                                            (IdSpkHd, IdSpkReturHd, TglReturPaymant, InvReturNo, InvReturDate, TotalDpp, TotalPpn, TotalPph, TotalMiscRetur, TotalRetur, StatusAlatReturPayment, LastUpdateBy, LastUpdateDate, Solusi)
                                            VALUES
                                            ('$IdSpkSewaHd','$IdAlatReturHd','$TglSkrg','$InvReturNo','$InvReturDate','$DppReturHd','$PpnReturHd','$PphReturHd','$MiscReturHd','$GrandTotalRetur','a','$UserId',now(), '$SolusiPakai')
                                    ");

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_retur_hd
                                            SET
                                                StatusAlatReturHd = 'c'
                                            WHERE
                                                StatusAlatReturHd = 'b' AND
                                                IdAlatReturHd  = '$IdAlatReturHd'
                                        ");

            if ($PpnReturHd > 0) {
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0', '$InvReturDate', '$IdPpnRetur', 'i', '$InvReturNo', '" . (0 - $PpnReturHd) . "', '0', '$IdSpkSewaHd', 'a', '$UserId', now(), '" . (0 - $DppReturHd) . "', '" . (0 - $DppNilaiLain) . "')
                                                ");
            } else {
                $q3 = true;
            }

            if ($PphReturHd < 0) {
                $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0', '$InvReturDate', '$IdPphRetur', 'i', '$InvReturNo', '" . (0 - $PphReturHd) . "', '0', '$IdSpkSewaHd', 'a', '$UserId', now(), '" . (0 - $DppReturHd) . "', '" . (0 - $DppNilaiLain) . "')
                                                ");
            } else {
                $q4 = true;
            }


            if ($q1 && $q2 && $q4 && $q4) {
                mysqli_commit($koneksi);
                ob_start();
                include "../View_MonitoringMaintain.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Payment matching inputted successfully. 付款匹配输入成功<br> ',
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

        /*    
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Jumlah yang diretur lebih besar jumlah yang sudha pernah dibayar',
            );
        }
        */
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
