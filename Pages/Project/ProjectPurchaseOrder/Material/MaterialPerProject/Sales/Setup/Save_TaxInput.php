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
include('../../../../../../../Function/DateTigaDigit.php');

//defaiult
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDraftHd']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));

//content
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCustomer']));


//PPN
$IdPpnMix = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$ppn_array = array_map('trim', explode(',', $IdPpnMix));
$IdPpn =  $ppn_array[0];
$PersenPpn =  $ppn_array[1];
$KoefDpp =  $ppn_array[2];

$IdPphMix = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));
$pph_array = array_map('trim', explode(',', $IdPphMix));
$IdPph =  $pph_array[0];
$PersenPph =  $pph_array[1];
$PotPutPph =  $pph_array[2];


//pembulatan dpp
$TotalDpp = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalDpp']));
$rounded_dpp = round($TotalDpp);
$Misc = $y = round($rounded_dpp - $TotalDpp, 2);

//PPN
$NilaiPpn = round(($rounded_dpp * $PersenPpn) / 100);


//PPH
if ($PotPutPph == 'potong') {
    $NilaiPph = 0 - round(($rounded_dpp * $PersenPph) / 100);
} else {
    $NilaiPph = round(($rounded_dpp * $PersenPph) / 100);
}

//DPP Lain
$NilaiDppLain = round($KoefDpp * $rounded_dpp);

$TotalInv = $rounded_dpp + $NilaiPpn + $NilaiPph;

/*
echo 'TotalDpp = ' . $TotalDpp . '<br>';
echo 'rounded_dpp = ' . $rounded_dpp . '<br>';
echo 'Misc = ' . $Misc . '<br>';

echo '<br>';
echo 'PersenPpn = ' . $PersenPpn . '<br>';
echo 'NilaiPpn = ' . $NilaiPpn . '<br>';

echo '<br>';
echo 'PersenPph = ' . $PersenPph . '<br>';
echo 'PotPutPph = ' . $PotPutPph . '<br>';
echo 'NilaiPph = ' . $NilaiPph . '<br>';

echo '<br>';
echo 'NilaiDppLain = ' . $NilaiDppLain . '<br>';
*/


if ($IdCustomer && $IdDraftHd && $IdPphMix && $IdPpnMix) {
    //cek stastw
    $q2 = mysqli_query($koneksi, "SELECT
                                        StatusSalesHd,
                                        InvDate,
                                        IdSalesHd
                                    FROM
                                        tr_material_sales_hd
                                    WHERE
                                        IdDraftHd = '$IdDraftHd' 
                                    ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusSalesHd = $data_q2['StatusSalesHd'];
    $InvDate = $data_q2['InvDate'];
    $IdSalesHd =  $data_q2['IdSalesHd'];

    $DraftTaxInvNo = 'DRAFT/IVM/' . $IdDraftHd;

    if ($StatusSalesHd == 'd') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_material_sales_hd
                                            SET
                                                StatusSalesHd = 'e',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                IdPpn = '$IdPpn',
                                                NilaiPpn = '$NilaiPpn',
                                                IdPph = '$IdPph',
                                                NilaiPph = '$NilaiPph',
                                                DppLain = '$NilaiDppLain',
                                                TotalInv = '$TotalInv',
                                                misc = '$Misc'
                                            WHERE
                                                IdDraftHd  = '$IdDraftHd' AND
                                                StatusSalesHd = 'd'
                                        ");
            //PPN
            if ($NilaiPpn > 0) {
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_tax_hd
                                                (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                VALUES
                                                ('0','$InvDate','$IdPpn','o','$IdSalesHd','$NilaiPpn','0','$DraftTaxInvNo','a','$UserId', now(), '$rounded_dpp', '$NilaiDppLain')
                                        ");
            } else {
                $q3 = true;
            }

            //PPH
            if ($NilaiPph != 0) {
                $q4 = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                    VALUES
                                                    ('0', '$InvDate', '$IdPph', 'o', '$IdSalesHd', '$NilaiPph', '0', '$DraftTaxInvNo', 'a', '$UserId', now(), '$rounded_dpp', '$NilaiDppLain')
                                                ");
            } else {
                $q4 = true;
            }


            if ($q1 && $q3 && $q4) {
                mysqli_commit($koneksi);
                ob_start();
                include "View_Setup.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Proforma invoice has been issued',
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
