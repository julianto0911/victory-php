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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include '../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$TabWindow = 6;
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));


//content
$SpkTipe = mysqli_real_escape_string($koneksi, trim($_POST['a_SpkTipe']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$IdSpk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpk']));
$AlasanRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanRetur']));

$JumlahDataSpkDt = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahDataSpkDt']));

$TglHariIni = date('Y-m-d');

if ($IdProjectDefault && $PakaiRap && $SpkTipe != 'null' && $IdSupplier != 'null' && $IdSpk != 'undefined' && $JumlahDataSpkDt > 0 && $AlasanRetur) {

    $QtyReturTerisi = 0;
    for ($i = 1; $i <= $JumlahDataSpkDt; $i++) {
        $QtyRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyRetur' . $i]));

        if ($QtyRetur > 0) {
            $QtyReturTerisi++;
        }
    }


    if ($QtyReturTerisi > 0) {
        //cek apa ini sudah diretur
        $q00 = mysqli_query($koneksi, "SELECT
                                            tr_alat_retur_hd.IdAlatReturHd
                                        FROM
                                            tr_alat_retur_hd
                                        WHERE
                                            tr_alat_retur_hd.IdSpkAlatHd = '$IdSpk' AND
                                            tr_alat_retur_hd.TipeSpk = '$SpkTipe'
                                        ");
        $Jumlah_q00 = mysqli_num_rows($q00);
        if ($Jumlah_q00 == 0) {
            //=====> Autonumber
            $SetNoDoc = 'SPR';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdAlatReturHd) as maxid FROM  tr_alat_retur_hd WHERE IdAlatReturHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdAlatReturHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //=====> insert tr_alat_retur_dt
                $berhasilq10 = true;
                $DppReturHd = 0;
                $PpnReturHd = 0;
                $PphReturHd = 0;
                $GrandTotalRetur = 0;

                for ($i = 1; $i <= $JumlahDataSpkDt; $i++) {
                    $QtyRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyRetur' . $i]));
                    $IdSpkDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkDt' . $i]));

                    $QtyRetur = $QtyRetur ?? 0;

                    $IdPpnDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpnDt' . $i]));
                    $IdPphDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPphDt' . $i]));

                    $DppSatuanDt = mysqli_real_escape_string($koneksi, trim($_POST['a_DppSatuanDt' . $i]));
                    $SubtotalDppDt = mysqli_real_escape_string($koneksi, trim($_POST['a_SubtotalDpp' . $i]));
                    $NilaiPpnDt = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPpnDt' . $i]));
                    $NilaiPphDt = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPphDt' . $i]));
                    $LineNetRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_LineNetRetur' . $i]));

                    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KdMsCoaProjectDt' . $i]));

                    if ($QtyRetur > 0) {
                        $DppReturHd =  $DppReturHd + $SubtotalDppDt;
                        $PpnReturHd =  $PpnReturHd + $NilaiPpnDt;
                        $PphReturHd =  $PphReturHd + $NilaiPphDt;
                        $GrandTotalRetur =  $GrandTotalRetur + $LineNetRetur;

                        $q10 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_alat_retur_dt
                                                            (IdAlatReturHd, IdSpkDt, IdPpnRetur, IdPphRetur, QtyRetur, DppRetur, SubtotalDpp, TotalPpn, TotalPph, LineNetRetur, StatusReturDt, LastUpdateBy, LastUpdateDate, KdMsCoaProjectDt)
                                                            VALUES
                                                            ('$IdAlatReturHd', '$IdSpkDt', '$IdPpnDt', '$IdPphDt', '$QtyRetur', '$DppSatuanDt', '$SubtotalDppDt', '$NilaiPpnDt', '$NilaiPphDt', '$LineNetRetur', 'a', '$UserId', now(), '$KdMsCoaProjectDt')
                                                    ");
                        if (!$q10) {
                            $berhasilq10 = false;
                        }
                    }
                }

                //=====> insert header
                $q20 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_alat_retur_hd
                                                    (IdAlatReturHd, IdSupplier, TipeSpk, IdProject, TglAlatReturHd, IdSpkAlatHd, DppReturHd, PpnReturHd, PphReturHd, GrandTotalRetur, KetAlatReturHd, StatusAlatReturHd, LastUpdateBy, LastUpdateDate)
                                                    VALUES
                                                    ('$IdAlatReturHd', '$IdSupplier', '$SpkTipe', '$IdProjectDefault', '$TglHariIni', '$IdSpk', '$DppReturHd', '$PpnReturHd', '$PphReturHd', '$GrandTotalRetur', '$AlasanRetur', 'a', '$UserId', now())
                                                ");

                if ($q20 && $berhasilq10) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "../ViewAlatPerProject.php";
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again2. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO/SPK ini sudah pernah diretur',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pilih minimal 1 barang yang diretur',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
