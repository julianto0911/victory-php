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


if (isset($_POST['bttn_SaveAllPoMaterial'])) {
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd']));
    $ShipTo = mysqli_real_escape_string($koneksi, trim($_POST['ShipTo']));
    $Ppn = mysqli_real_escape_string($koneksi, trim($_POST['Ppn']));
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));
    $IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm']));
    $CatPoHd = mysqli_real_escape_string($koneksi, trim($_POST['CatPoHd']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_View']));
    $IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));
    $JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc']));
    $IdCurrency1 = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency1']));
    $IdEmployee1 = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee']));

    //item
    $GrandTotal = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotal']));
    $NilaiPpn = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPpn']));
    $NilaiPph = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPph']));
    $TotalDpp  = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp']));

    //Othder Cost
    $Gt_DppCost  = mysqli_real_escape_string($koneksi, trim($_POST['Gt_DppCost']));
    $Gt_PpnCost  = mysqli_real_escape_string($koneksi, trim($_POST['Gt_PpnCost']));
    $Gt_PphCost  = mysqli_real_escape_string($koneksi, trim($_POST['Gt_PphCost']));
    $TotalCost  = mysqli_real_escape_string($koneksi, trim($_POST['TotalCost']));

    $PoDate2_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['PoDate2_FormAdd'])));

    //telegram notif
    $TelegramNotif_Viewtele  = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_Viewtele']));
    $NmProject_Viewtele  = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_Viewtele']));


    if ($PoDate2_FormAdd == '--') {
        echo "<script>window.alert ('Tanggal Po tidak boleh kosong'); window.history.go(-1)</script>";
    } else {

        //link param enkripsi
        $a = ('detail_1=' . $IdProject . '&detail_2=3');

        //cek statuus harus sama dengan a
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdPoHd
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProject . "'  AND
                                            StatusPoHd = 'a'
                                        ");

        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 1) {
            //hapus dulu term cond yg lama
            $q13 = mysqli_query($koneksi, "DELETE FROM
                                                tr_spk_material_tc
                                            WHERE
                                                IdPoMaterialHd = '" . $IdPoHd . "' AND
                                                StatusMaterialTc = 'a'
                                        ");

            //TERM COND
            $JumlahCheck = 0;
            for ($i = 0; $i < $JumlahDataTc; $i++) {
                $IdTermCondDt = $_POST['IdTermCondDt-' . $i];

                if ($IdTermCondDt) {
                    $JumlahCheck++;
                }
            }

            if ($IdTermCondHd != 1) {
                //no term and cond
                if ($JumlahCheck > 0) {
                    $lanjutTc = true;
                } else {
                    $lanjutTc = false;
                }
            } else {
                $lanjutTc = true;
            }

            if ($lanjutTc == true) {
                $JumlahBerhasilQ3 = 0;
                for ($i = 0; $i < $JumlahDataTc; $i++) {
                    $IdTermCondDt = $_POST['IdTermCondDt-' . $i];

                    if ($IdTermCondDt) {
                        $q3 = mysqli_query($koneksi, "INSERT INTO tr_spk_material_tc
                                                            (IdPoMaterialHd, IdMsDoc, IdTermCondDt, StatusMaterialTc)
                                                            VALUES
                                                            ('" . $IdPoHd . "','" . $IdTermCondHd . "','" . $IdTermCondDt . "','a')
                                                        ");
                        if ($q3) {
                            $JumlahBerhasilQ3++;
                        }
                    }
                }


                if ($JumlahBerhasilQ3 == $JumlahCheck) {
                    //mengubah databasse
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_po_hd
                                                        SET
                                                            IdSupplier = '" . $IdSupplier . "',
                                                            IdPaymentTerm = '" . $IdPaymentTerm . "',
                                                            ShipTo = '" . $ShipTo . "',
                                                            CatatanPoHd = '" . $CatPoHd . "',
                                                            Ppn = '" . $Ppn . "',
                                                            GrandTotalPoHd = '" . $GrandTotal . "',
                                                            LastUpdateBy = '" . $UserId . "',
                                                            NilaiPpn = '" . $NilaiPpn . "',
                                                            NilaiPph = '" . $NilaiPph . "',
                                                            TotalDpp = '" . $TotalDpp . "',
                                                            SisaTagihan = '" . $GrandTotal . "',
                                                            TglPoHd = '" . $PoDate2_FormAdd . "',
                                                            TotalCost = '" . $TotalCost . "',
                                                            IdCurrency = '" . $IdCurrency1 . "',
                                                            TotalDppCost = '$Gt_DppCost',
                                                            TotalPpnCost = '$Gt_PpnCost',
                                                            TotalPphCost = '$Gt_PphCost',
                                                            IdEmployeePic = '$IdEmployee1'
                                                        where
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            StatusPoHd = 'a'
                                                    ");
                    if ($q2) {
                        echo "<script>window.alert ('PO No $IdPoHd Berhasil disimpan.. '); document.location.href='../../../../../../../../media?page=J001&$a';</script>";
                    } else {
                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_spk_material_tc
                                                            WHERE
                                                                IdPoMaterialHd = '" . $IdPoHd . "' AND
                                                                IdMsDoc = '" . $IdTermCondHd . "' AND
                                                                StatusMaterialTc = 'a'
                                                        ");

                        echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 1 !'); window.history.go(-1)</script>";
                    }
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_spk_material_tc
                                                            WHERE
                                                                IdPoMaterialHd = '" . $IdPoHd . "' AND
                                                                IdMsDoc = '" . $IdTermCondHd . "' AND
                                                                StatusMaterialTc = 'a'
                                                        ");

                    echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 2!'); window.history.go(-1)</script>";
                }
            } else {
                echo "<script>window.alert ('Minimal pilih 1 term&Condition !'); window.history.go(-1)</script>";
            }
        } else {
            echo "<script>window.alert ('transaksi gagal. Silahkan refresh dan ulangi kembali(10.05)');</script>";
        }
    }
} else {
    //status sudah berubnah
    echo "<script>window.alert ('Status Po sudah berubah, anda akan diarahkan ke halaman PO list'); document.location.href='../../../../../../../../media?page=c211&$a';</script>";
}
