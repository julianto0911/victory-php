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
include('../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddItemBeli']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormAddItemBeli']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['Asal_FormAddItemBeli']));
$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddItemBeli']));
$TabWindow = 5;

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddItemBeli']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormAddItemBeli']));

//klasifikasi alat
$IdAssetProject_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormAddItem']));
$IdMsMainAlat_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['IdMsMainAlat_FormAddItem']));

$IdMsItemSat_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormAddItem']));
$Qty_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['Qty_FormAddItem']));
$HargaSatuan_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan_FormAddItem']));
$Subtotal_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['Subtotal_FormAddItem']));

$IdPph_AddForm = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_AddForm']));
$IdPpn_AddForm = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_AddForm']));
$IdBea_AddForm = mysqli_real_escape_string($koneksi, trim($_POST['IdBea_AddForm']));
$Uraian_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['Uraian_FormAddItem']));

$IdTrRapHd_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddItem']));
$KdMsCoaProjectDt_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddItem']));

/*
echo 'IdPph_AddForm = ' . $IdPph_AddForm . '<br>';
echo 'IdPpn_AddForm = ' . $IdPpn_AddForm . '<br>';
echo 'IdBea_AddForm = ' . $IdBea_AddForm . '<br>';
echo 'TelegramNotif = ' . $TelegramNotif . '<br>';
echo 'IdAssetProject_FormAddItem = ' . $IdAssetProject_FormAddItem . '<br>';
echo 'IdMsMainAlat_FormAddItem = ' . $IdMsMainAlat_FormAddItem . '<br>';

echo 'IdMsItemSat_FormAddItem = ' . $IdMsItemSat_FormAddItem . '<br>';
echo 'Qty_FormAddItem = ' . $Qty_FormAddItem . '<br>';
echo 'HargaSatuan_FormAddItem = ' . $HargaSatuan_FormAddItem . '<br>';
echo 'Subtotal_FormAddItem = ' . $Subtotal_FormAddItem . '<br>';

echo 'IdTrRapHd_FormAddItem = ' . $IdTrRapHd_FormAddItem . '<br>';
echo 'KdMsCoaProjectDt_FormAddItem = ' . $KdMsCoaProjectDt_FormAddItem . '<br>';
*/

if ($IdTrRapHd_FormAddItem == 'NoRap') {
    $KdMsCoaProjectDt_FormAddItem = 1;
    $HasilValidasiRap_FormAddItem = 1;
} else {
    $KdMsCoaProjectDt_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddItem']));
    $HasilValidasiRap_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['HasilValidasiRap_FormAddItem']));
}


if (
    $IdProjectDefault != '' and $IdSpkAlatbeliHd != '' and $Asal != '' and $TelegramNotif != '' and $NmProject != '' and $IdAssetProject_FormAddItem != 'null' and $IdMsMainAlat_FormAddItem != 'null'
    and $IdMsItemSat_FormAddItem != 'null' and $Qty_FormAddItem != '' and $HargaSatuan_FormAddItem != '' and $Subtotal_FormAddItem != ''
    and $IdPph_AddForm != 'null' and $IdPpn_AddForm != 'null' and $IdBea_AddForm != 'null' and $IdTrRapHd_FormAddItem != ''
    and $KdMsCoaProjectDt_FormAddItem != 'null' and $HasilValidasiRap_FormAddItem != 'underfined'
) {

    if ($HasilValidasiRap_FormAddItem == 1) {
        //cek apa status po alat masih tr_spk_maintainalat_hd == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSpkAlatMainHd
                                        FROM
                                            tr_spk_maintainalat_hd
                                        WHERE
                                            IdSpkMainAlatHd  = '" . $IdSpkAlatbeliHd . "'
                                        ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatMainHd'];

        if ($StatusSpkAlatbeliHd == 'a') {
            //cek ppn dan pph harus sama
            $q3 = mysqli_query($koneksi, "SELECT
                                                IdPpn AS IdPpnBefore
                                            FROM
                                                tr_spk_maintainalat_dt
                                            WHERE
                                                IdSpkMainAlatHd = '$IdSpkAlatbeliHd'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $IdPpnBefore = $data_q3['IdPpnBefore'];

            if ($IdPpnBefore == $IdPpn_AddForm or $IdPpnBefore == '') {
                //menghitung nilai PPN
                $qPpn = mysqli_query($koneksi, "SELECT
                                                        NilaiTax AS PersenPpn,
                                                        PotPut AS PotPutPpn
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        ms_tax.IdTax = '" . $IdPpn_AddForm . "'
                                                    ");
                $data_qPpn = mysqli_fetch_array($qPpn);
                $PersenPpn = $data_qPpn['PersenPpn'];
                $NilaiPpn_dba = ($Subtotal_FormAddItem * $PersenPpn) / 100;

                $PotPutPpn = $data_qPpn['PotPutPpn'];

                if ($PotPutPpn == 'potong') {
                    $NilaiPpn = 0 - $NilaiPpn_dba;
                } else if ($PotPutPpn == 'pungut') {
                    $NilaiPpn = $NilaiPpn_dba;
                }

                //menghitung nilai PPH
                $qPph = mysqli_query($koneksi, "SELECT
                                                            NilaiTax AS PersenPph,
                                                            PotPut AS PotPutPph
                                                        FROM
                                                            ms_tax
                                                        WHERE
                                                            ms_tax.IdTax = '" . $IdPph_AddForm . "'
                                                        ");
                $data_qPph = mysqli_fetch_array($qPph);
                $PersenPph = $data_qPph['PersenPph'];
                $NilaiPph_dba = ($Subtotal_FormAddItem * $PersenPph) / 100;

                $PotPutPph = $data_qPph['PotPutPph'];

                if ($PotPutPph == 'potong') {
                    $NilaiPph = 0 - $NilaiPph_dba;
                } else if ($PotPutPph == 'pungut') {
                    $NilaiPph = $NilaiPph_dba;
                }

                //menghitung nilai BEA
                $qBea = mysqli_query($koneksi, "SELECT
                                                            NilaiTax AS PersenBea,
                                                            PotPut AS PotPutBea
                                                        FROM
                                                            ms_tax
                                                        WHERE
                                                            ms_tax.IdTax = '" . $IdBea_AddForm . "'
                                                        ");
                $data_qBea = mysqli_fetch_array($qBea);

                $PersenBea = $data_qBea['PersenBea'];
                $NilaiBea_dba = ($Subtotal_FormAddItem * $PersenBea) / 100;

                $PotPutBea = $data_qBea['PotPutBea'];

                if ($PotPutBea == 'potong') {
                    $NilaiBea = 0 - $NilaiBea_dba;
                } else if ($PotPutBea == 'pungut') {
                    $NilaiBea = $NilaiBea_dba;
                }

                //ambil urtan terbasar dari r_spk_alatbeli_dt
                $q4 = mysqli_query($koneksi, "SELECT
                                                    MAX(UrutanDt) AS UrutanDt
                                                FROM
                                                    tr_spk_maintainalat_dt
                                                WHERE   
                                                    IdSpkMainAlatHd = '$IdSpkAlatbeliHd'
                                            ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $UrutanDt = $data_q4['UrutanDt'];
                $NewUrutanDt = $UrutanDt + 1;

                //insert tr_spk_alatbeli_dt
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_spk_maintainalat_dt
                                                    (IdSpkMainAlatHd, IdAssetProject, IdMsMainAlat, StatusMainAlatDt, UraianMainAlatDt, IdMsItemSat, Qty, DppSatuan, TotalDpp, IdPpn, IdPph, IdBea, NilaiPpn, NilaiPph, NilaiBea, KdMsCoaProjectDt, LastUpdateBy, LastUpdateDate, UrutanDt)
                                                        VALUES
                                                        ('" . $IdSpkAlatbeliHd . "','" . $IdAssetProject_FormAddItem . "','" . $IdMsMainAlat_FormAddItem . "','a','" . $Uraian_FormAddItem . "','" . $IdMsItemSat_FormAddItem . "','" . $Qty_FormAddItem . "','" . $HargaSatuan_FormAddItem . "','" . $Subtotal_FormAddItem . "','" . $IdPpn_AddForm . "','" . $IdPph_AddForm . "','" . $IdBea_AddForm . "','" . $NilaiPpn . "','" . $NilaiPph . "','" . $NilaiBea . "','" . $KdMsCoaProjectDt_FormAddItem . "','" . $UserId . "',now(), '$NewUrutanDt')
                                                    ");

                if ($q2) {
                    ob_start();
                    include "View_IsiPoBeli.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Detail Items berhasil ditambahkan pada PO ini',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_spk_maintainalat_dt
                                                                WHERE
                                                                    IdSpkMainAlatHd = '" . $IdSpkAlatbeliHd . "' AND
                                                                    IdAssetProject = '" . $IdAssetProject_FormAddItem . "' AND
                                                                    IdMsMainAlat = '" . $IdMsMainAlat_FormAddItem . "' AND
                                                                    StatusMainAlatDt = 'a' AND
                                                                    UraianMainAlatDt = '" . $Uraian_FormAddItem . "' AND
                                                                    IdMsItemSat = '" . $IdMsItemSat_FormAddItem . "' AND
                                                                    Qty = '" . $Qty_FormAddItem . "' AND
                                                                    DppSatuan = '" . $HargaSatuan_FormAddItem . "' AND
                                                                    TotalDpp = '" . $Subtotal_FormAddItem . "' AND
                                                                    IdPpn = '" . $IdPpn_AddForm . "' AND
                                                                    IdPph = '" . $IdPph_AddForm . "' AND
                                                                    LastUpdateBy = '" . $UserId . "' 
                                                                ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penambahan item gagal. Silahkan refresh browser anda !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PPN Harus sama dalam 1 SPK !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penambahan item gagal karena status PO sudah berubah. Silahkan refresh browser anda !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Budget tidak tersedia untuk item ini !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}


echo json_encode($response);
