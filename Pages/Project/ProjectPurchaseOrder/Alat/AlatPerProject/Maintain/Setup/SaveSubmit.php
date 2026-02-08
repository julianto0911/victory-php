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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSetup']));

//kontent
$TotalDpp = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp']));
$TotalPpn = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn']));
$TotalPph = mysqli_real_escape_string($koneksi, trim($_POST['TotalPph']));
$TotalBea = mysqli_real_escape_string($koneksi, trim($_POST['TotalBea']));
$TotalCost_dba = mysqli_real_escape_string($koneksi, trim($_POST['TotalCost']));
$TotalSpkMain = mysqli_real_escape_string($koneksi, trim($_POST['TotalSpkAlat']));

if ($TotalCost_dba == '') {
    $TotalCost = 0;
} else {
    $TotalCost = $TotalCost_dba;
}

$IdSpkMainAlatHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkMainAlatHd_FormAddSetup']));
$IdTrRapHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddSetup']));

//from gheader
$IdCurrency_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency_FormAddSetup']));
$IdSupplier_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddSetup']));
$TgkSpkAlatbeliHd_FormAddSetup = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TgkSpkAlatbeliHd_FormAddSetup'])));
$KetAlatbeliHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['KetAlatbeliHd_FormAddSetup']));

$a = ('detail_1=' . $IdProjectDefault . '&detail_2=5');
$b = ('detail_1=' . $IdSpkMainAlatHd_FormAddSetup . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=5');

//term and cond
$IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));
$JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc']));


//cek status tr_spk_maintainalat_hd == a
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusSpkAlatMainHd,
                                    TotalSpkMain AS TotalSpkMain_dba
                                FROM
                                    tr_spk_maintainalat_hd
                                WHERE
                                    IdSpkMainAlatHd  = '" . $IdSpkMainAlatHd_FormAddSetup . "' AND
                                    IdProject = '" . $IdProjectDefault . "' AND
                                    IdTrRapHd  = '" . $IdTrRapHd_FormAddSetup . "'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusSpkAlatMainHd = $data_q1['StatusSpkAlatMainHd'];
$TotalSpkMain_dba = $data_q1['TotalSpkMain_dba'];

//term
$IdPaymentTerm_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm_FormAddSetup']));
$KetPayTermDba_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['KetPayTermDba_FormAddSetup']));

//SAVE PO
if (isset($_POST['bttn_Save'])) {
    if ($StatusSpkAlatMainHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_hd
                                            SET
                                                TglSpkAlatMainHd = '$TgkSpkAlatbeliHd_FormAddSetup',
                                                KetAlatMainHd = '$KetAlatbeliHd_FormAddSetup',
                                                IdSupplier = '$IdSupplier_FormAddSetup',
                                                IdCurrency = '$IdCurrency_FormAddSetup',
                                                LastInputBy = '$UserId',
                                                LastInputDate = now(),
                                                IdPaymentTerm = '$IdPaymentTerm_FormAddSetup',
                                                KetPayTerm = '$KetPayTermDba_FormAddSetup'
                                            WHERE
                                                IdSpkMainAlatHd  = '$IdSpkMainAlatHd_FormAddSetup' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusSpkAlatMainHd = 'a'
                                        ");

            if ($q1) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction Saved successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('gagal disimpan karena status spk sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}

//SUBMIT PO
if (isset($_POST['bttn_SubmitPo'])) {
    if ($StatusSpkAlatMainHd == 'a') {
        $q1 = mysqli_query($koneksi, "SELECT
                                                tr_spk_maintainalat_dt.IdMainAlatDt 
                                            FROM
                                                tr_spk_maintainalat_dt
                                            WHERE
                                                tr_spk_maintainalat_dt.IdSpkMainAlatHd = '$IdSpkMainAlatHd_FormAddSetup'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_hd
                                            SET
                                                TglSpkAlatMainHd = '$TgkSpkAlatbeliHd_FormAddSetup',
                                                KetAlatMainHd = '$KetAlatbeliHd_FormAddSetup',
                                                TotalDpp = '$TotalDpp',
                                                TotalPpn = '$TotalPpn',
                                                TotalPph = '$TotalPph',
                                                TotalBea = '$TotalBea',
                                                TotalMiscCost = '$TotalCost',
                                                TotalSpkMain = '$TotalSpkMain',
                                                IdSupplier = '$IdSupplier_FormAddSetup',
                                                IdCurrency = '$IdCurrency_FormAddSetup',
                                                LastInputBy = '$UserId',
                                                LastInputDate = now(),
                                                IdPaymentTerm = '$IdPaymentTerm_FormAddSetup',
                                                KetPayTerm = '$KetPayTermDba_FormAddSetup',
                                                StatusSpkAlatMainHd = 'h'
                                            WHERE
                                                IdSpkMainAlatHd  = '$IdSpkMainAlatHd_FormAddSetup' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusSpkAlatMainHd = 'a'
                                            ");
                if ($q3) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction submitted successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } else {
            echo "<script>window.alert ('gagal disubmit karena status spk sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaction gagal karena status transsaksi sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}

//UNSUBVMUIT
if (isset($_POST['bttn_UnsubmitPo'])) {
    if ($StatusSpkAlatMainHd == 'h') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_hd
                                            SET
                                                TotalDpp = null,
                                                TotalPpn = null,
                                                TotalPph = null,
                                                TotalBea = null,
                                                TotalMiscCost = null,
                                                TotalSpkMain = null,
                                                LastInputBy = '$UserId',
                                                LastInputDate = now(),
                                                StatusSpkAlatMainHd = 'a'
                                            WHERE
                                                IdSpkMainAlatHd  = '$IdSpkMainAlatHd_FormAddSetup' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusSpkAlatMainHd = 'h'
                                            ");
            if ($q3) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction unsubmitted successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaction gagal karena status transsaksi sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}

//POSTING PO  
if (isset($_POST['bttn_PostingPo'])) {
    if ($StatusSpkAlatMainHd == 'h') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            // update status tr_alat_cost_dt a --> b
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_cost_dt
                                            SET
                                                StatusCostDt = 'b'
                                            WHERE
                                                StatusCostDt = 'a' AND
                                                IdSpkAlatbeliHd = '" . $IdSpkMainAlatHd_FormAddSetup . "'
                                            ");

            //update status tr_spk_alatbeli_dt a --> b
            $q5 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_dt
                                            SET
                                                StatusMainAlatDt = 'b'
                                            WHERE
                                                StatusMainAlatDt = 'a' AND
                                                IdSpkMainAlatHd = '" . $IdSpkMainAlatHd_FormAddSetup . "'
                                            ");

            //update tr_spk_maintainalat_hd a --> b
            $q6 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_hd
                                            SET
                                                StatusSpkAlatMainHd = 'b',
                                                PostBy = '" . $UserId . "',
                                                PostDate = now()
                                            WHERE
                                                IdSpkMainAlatHd = '" . $IdSpkMainAlatHd_FormAddSetup . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                IdTrRapHd = '" . $IdTrRapHd_FormAddSetup . "'  AND
                                                StatusSpkAlatMainHd = 'h'
                                            ");

            if ($q4 && $q5 && $q6) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction posted successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaction gagal karena status transsaksi sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}

//UNPOST PO  
if (isset($_POST['bttn_UnPostPo'])) {
    if ($StatusSpkAlatMainHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            // update status tr_alat_cost_dt a --> b
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_cost_dt
                                            SET
                                                StatusCostDt = 'a'
                                            WHERE
                                                StatusCostDt = 'b' AND
                                                IdSpkAlatbeliHd = '" . $IdSpkMainAlatHd_FormAddSetup . "'
                                            ");

            //update status tr_spk_alatbeli_dt a --> b
            $q5 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_dt
                                            SET
                                                StatusMainAlatDt = 'a'
                                            WHERE
                                                StatusMainAlatDt = 'b' AND
                                                IdSpkMainAlatHd = '" . $IdSpkMainAlatHd_FormAddSetup . "'
                                            ");

            //update tr_spk_maintainalat_hd a --> b
            $q6 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_maintainalat_hd
                                            SET
                                                StatusSpkAlatMainHd = 'h',
                                                PostBy = null,
                                                PostDate = null
                                            WHERE
                                                IdSpkMainAlatHd = '" . $IdSpkMainAlatHd_FormAddSetup . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                IdTrRapHd = '" . $IdTrRapHd_FormAddSetup . "'  AND
                                                StatusSpkAlatMainHd = 'b'
                                            ");

            if ($q4 && $q5 && $q6) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Unposted successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaction gagal karena status transsaksi sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}

//APPROVE PO
if (isset($_POST['bttn_ApprovePo'])) {
    if ($StatusSpkAlatMainHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //update status tr_spk_maintainalat_hd b --> e == tanpa penerimaan alat
            $q7 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_maintainalat_hd
                                        SET
                                            StatusSpkAlatMainHd = 'e',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now()
                                        WHERE
                                            StatusSpkAlatMainHd = 'b' AND
                                            IdSpkMainAlatHd  = '" . $IdSpkMainAlatHd_FormAddSetup . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            IdTrRapHd  = '" . $IdTrRapHd_FormAddSetup . "'
                                        ");
            if ($q7) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('transakction approved successfully.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaction gagal karena status transsaksi sudah berubah.'); document.location.href='../../../../../../../media?page=c292&$b'; </script>";
    }
}
