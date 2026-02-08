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
$TotalSpkAlat = mysqli_real_escape_string($koneksi, trim($_POST['TotalSpkAlat']));

if ($TotalCost_dba == '') {
    $TotalCost = 0;
} else {
    $TotalCost = $TotalCost_dba;
}

$IdSpkAlatbeliHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormAddSetup']));
$IdTrRapHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddSetup']));

//from gheader
$IdCurrency_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency_FormAddSetup']));
$IdSupplier_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddSetup']));
$TgkSpkAlatbeliHd_FormAddSetup = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TgkSpkAlatbeliHd_FormAddSetup'])));
$KetAlatbeliHd_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['KetAlatbeliHd_FormAddSetup']));

$a = ('detail_1=' . $IdProjectDefault . '&detail_2=3');
$b = ('detail_1=' . $IdSpkAlatbeliHd_FormAddSetup . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=3');


//term and cond
$IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));
$JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc']));


$IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm_FormAddSetup']));
$KetPayTerm = mysqli_real_escape_string($koneksi, trim($_POST['KetPayTermDba_FormAddSetup']));



//cek status tr_spk_alatbeli_hd
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusSpkAlatbeliHd,
                                    TotalSpkAlat AS TotalSpkAlat_dba
                                FROM
                                    tr_spk_alatbeli_hd
                                WHERE
                                    IdSpkAlatbeliHd  = '" . $IdSpkAlatbeliHd_FormAddSetup . "' AND
                                    IdProject = '" . $IdProjectDefault . "' AND
                                    IdTrRapHd  = '" . $IdTrRapHd_FormAddSetup . "'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatbeliHd'];
$TotalSpkAlat_dba = $data_q1['TotalSpkAlat_dba'];


//save po
if (isset($_POST['bttn_SavePo'])) {
    if ($StatusSpkAlatbeliHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_alatbeli_hd
                                            SET
                                                TgkSpkAlatbeliHd = '$TgkSpkAlatbeliHd_FormAddSetup',
                                                IdSupplier = '$IdSupplier_FormAddSetup',
                                                KetAlatbeliHd = '$KetAlatbeliHd_FormAddSetup',
                                                IdCurrency = '$IdCurrency_FormAddSetup',
                                                IdPaymentTerm = '$IdPaymentTerm',
                                                KetPayTerm = '$KetPayTerm'
                                            WHERE
                                                IdSpkAlatbeliHd  = '$IdSpkAlatbeliHd_FormAddSetup' and
                                                StatusSpkAlatbeliHd = 'a'
                                        ");


            if ($q1) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction Saved successfully.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('gagal disimpan karena status spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}


//submit PO
if (isset($_POST['bttn_SubmitPo'])) {
    if ($StatusSpkAlatbeliHd == 'a') {
        //cek apa sudah ada isi detail pada tr_spk_alatbeli_dt
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdAlatBeliDt 
                                        FROM
                                            tr_spk_alatbeli_dt
                                        WHERE
                                            IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_hd
                                                SET
                                                    StatusSpkAlatbeliHd = 'h',
                                                    TgkSpkAlatbeliHd = '$TgkSpkAlatbeliHd_FormAddSetup',
                                                    KetAlatbeliHd = '$KetAlatbeliHd_FormAddSetup',
                                                    TotalDpp = '$TotalDpp',
                                                    TotalPpn = '$TotalPpn',
                                                    TotalPph = '$TotalPph',
                                                    TotalBea = '$TotalBea',
                                                    TotalCost = '$TotalCost',
                                                    TotalSpkAlat = '$TotalSpkAlat',
                                                    IdSupplier = '$IdSupplier_FormAddSetup'
                                                WHERE
                                                    IdSpkAlatbeliHd  = '$IdSpkAlatbeliHd_FormAddSetup' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    StatusSpkAlatbeliHd = 'a'
                                            ");


                if ($q2) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('SPK Berhasil di sumbit.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } else {
            echo "<script>window.alert ('gagal disubmit karena belum ada detail spk.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('gagal disimpan karena status spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}

//unsubmit
if (isset($_POST['bttn_UnsubmitPo'])) {
    if ($StatusSpkAlatbeliHd == 'h') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_hd
                                                SET
                                                    StatusSpkAlatbeliHd = 'a',
                                                    TotalDpp = 0,
                                                    TotalPpn = 0,
                                                    TotalPph = 0,
                                                    TotalBea = 0,
                                                    TotalCost = 0,
                                                    TotalSpkAlat = 0
                                                WHERE
                                                    IdSpkAlatbeliHd  = '$IdSpkAlatbeliHd_FormAddSetup' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    StatusSpkAlatbeliHd = 'h'
                                            ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('SPK Berhasil di unsubmit.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('gagal disimpan karena status spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}


//posting PO
if (isset($_POST['bttn_PostingPo'])) {
    if ($StatusSpkAlatbeliHd == 'h') {
        //cek apa sudah disubmit
        if ($TotalSpkAlat_dba == $TotalSpkAlat) {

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
                                                IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup'
                                            ");

                //update status tr_spk_alatbeli_dt a --> b
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_dt
                                                SET
                                                    StatusAlatBeliDt = 'b'
                                                WHERE
                                                    StatusAlatBeliDt = 'a' AND
                                                    IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup'
                                                ");

                //update tr_spk_alatbeli_hd h --> b
                $q6 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_hd
                                                SET
                                                    StatusSpkAlatbeliHd = 'b',
                                                    PostBy = '" . $UserId . "',
                                                    PostDate = now()
                                                WHERE
                                                    IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    IdTrRapHd = '$IdTrRapHd_FormAddSetup'  AND
                                                    StatusSpkAlatbeliHd = 'h'
                                                ");

                if ($q4 && $q5 && $q6) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('SPK berhasil diposting.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } else {
            echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Posting gagal karena spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}

//unpost PO
if (isset($_POST['bttn_UnpostPo'])) {
    if ($StatusSpkAlatbeliHd == 'b') {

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
                                                IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup'
                                            ");

            //update status tr_spk_alatbeli_dt a --> b
            $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_dt
                                                SET
                                                    StatusAlatBeliDt = 'a'
                                                WHERE
                                                    StatusAlatBeliDt = 'b' AND
                                                    IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup'
                                                ");

            //update tr_spk_alatbeli_hd h --> b
            $q6 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_hd
                                                SET
                                                    StatusSpkAlatbeliHd = 'h',
                                                    PostBy = null,
                                                    PostDate = null
                                                WHERE
                                                    IdSpkAlatbeliHd = '$IdSpkAlatbeliHd_FormAddSetup' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    IdTrRapHd = '$IdTrRapHd_FormAddSetup'  AND
                                                    StatusSpkAlatbeliHd = 'b'
                                                ");

            if ($q4 && $q5 && $q6) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('SPK berhasil di unpost.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Posting gagal karena spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}


//approve po
if (isset($_POST['bttn_ApprovePo'])) {
    if ($StatusSpkAlatbeliHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //update status tr_spk_alatbeli_hd b --> c
            $q7 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_alatbeli_hd
                                        SET
                                            StatusSpkAlatbeliHd = 'c',
                                            ApproveBy = '$UserId',
                                            ApproveDate = now()
                                        WHERE
                                            StatusSpkAlatbeliHd = 'b' AND
                                            IdSpkAlatbeliHd  = '$IdSpkAlatbeliHd_FormAddSetup' AND
                                            IdProject = '$IdProjectDefault' AND
                                            IdTrRapHd  = '$IdTrRapHd_FormAddSetup'
                                        ");
            if ($q7) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('SPK berhasil di approve.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Terjadi kesalahan, silahkan ulangi kembali.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Approve gagal karena spk sudah berubah.'); document.location.href='../../../../../../../media?page=c291&$b'; </script>";
    }
}
