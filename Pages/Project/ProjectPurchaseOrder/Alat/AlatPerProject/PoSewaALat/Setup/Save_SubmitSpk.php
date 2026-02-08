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

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSubmit']));

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormSubmit']));
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormSubmit']));

//kontent
$KetSpkSewaHd_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['KetSpkSewaHd_FormSubmit']));
$IdSpkSewaAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaAlatHd_FormSubmit']));

$Summarybudget_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['Summarybudget_FormSubmit']));
$Gt_Dpp_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Dpp_FormSubmit']));
$NilaiAkhirPpn_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['NilaiAkhirPpn_FormSubmit']));
$NilaiAkhirPph_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['NilaiAkhirPph_FormSubmit']));
$NilaiAkhirTotal_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['NilaiAkhirTotal_FormSubmit']));
$PakaiRap_FormSubmit = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormSubmit']));

//term cont
$IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));
$JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc']));

//new sabve 
$TglSpKSewaHd_FormAddSetup = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSpKSewaHd_FormAddSetup'])));
$IdMsAlat_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormAddSetup']));
$AwalSewa_FormAddSetup = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['AwalSewa_FormAddSetup'])));
$AkhirSewa_FormAddSetup = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['AkhirSewa_FormAddSetup'])));
$IdSupplier_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddSetup']));
$KetPayTermDba_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['KetPayTermDba_FormAddSetup']));

$IdPaymentTerm_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm_FormAddSetup']));
$KetPayTermDba_FormAddSetup = mysqli_real_escape_string($koneksi, trim($_POST['KetPayTermDba_FormAddSetup']));


$Gt_DppLain_FormSubmitCek = mysqli_real_escape_string($koneksi, trim($_POST['Gt_DppLain_FormSubmit']));
if ($Gt_DppLain_FormSubmitCek > 0) {
    $Gt_DppLain_FormSubmit = $Gt_DppLain_FormSubmitCek;
} else {
    $Gt_DppLain_FormSubmit = 0;
}


//back
$a =  ('detail_1=' . $IdProjectDefault . '&detail_2=4');
$b = ('detail_1=' . $IdSpkSewaAlatHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=4');


//CEK STATUS
$q1 = mysqli_query($koneksi, "SELECT
                                        StatusSpkSewaHd
                                    FROM
                                        tr_spk_finalsewaalat_hd
                                    WHERE
                                        IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                        IdProject = '$IdProjectDefault' 
                                    ");
$data_q1 = mysqli_fetch_array($q1);
$StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];

//SAVE SPK
if (isset($_POST['Btn_save'])) {
    if ($StatusSpkSewaHd == 'a') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            TglSpKSewaHd = '$TglSpKSewaHd_FormAddSetup',
                                            IdMsAlat = '$IdMsAlat_FormAddSetup',
                                            AwalSewa = '$AwalSewa_FormAddSetup',
                                            AkhirSewa = '$AkhirSewa_FormAddSetup',
                                            KetSpkSewaHd = '$KetSpkSewaHd_FormSubmit',
                                            IdSupplier = '$IdSupplier_FormAddSetup',
                                            InputBy = '$UserId',
                                            InputDate = now(),
                                            IdPaymentTerm = '$IdPaymentTerm_FormAddSetup',
                                            KetPayTerm = '$KetPayTermDba_FormAddSetup'
                                        WHERE
                                            IdSpkSewaHd  = '$IdSpkSewaAlatHd' AND
                                            StatusSpkSewaHd = 'a' AND
                                            IdProject = '$IdProjectDefault'
                                    ");

            if ($q1) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('STransaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('STransaction failed. Please try again.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('SPK gagal disimpan karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}

//SUBMIT BUTTON 
if (isset($_POST['BtnSubmitSetupDraft'])) {
    //cek dulu stauts tr_spk_finalsewaalat_hd == a
    if ($StatusSpkSewaHd == 'a') {
        if ($Summarybudget_FormSubmit >= 0 or $PakaiRap_FormSubmit == 'n') {
            //cek dulu apa sudah ada detail
            $q3 = mysqli_query($koneksi, "SELECT
                                                IdSpkSewaDt 
                                            FROM
                                                tr_spk_finalsewaalat_dt
                                            WHERE
                                                IdSpkSewaHd = '$IdSpkSewaAlatHd'
                                        ");

            $ada_q3 = mysqli_num_rows($q3);

            if ($ada_q3 > 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_finalsewaalat_hd
                                            SET
                                                TglSpKSewaHd = '$TglSpKSewaHd_FormAddSetup',
                                                IdMsAlat = '$IdMsAlat_FormAddSetup',
                                                AwalSewa = '$AwalSewa_FormAddSetup',
                                                AkhirSewa = '$AkhirSewa_FormAddSetup',
                                                KetSpkSewaHd = '$KetSpkSewaHd_FormSubmit',
                                                IdSupplier = '$IdSupplier_FormAddSetup',
                                                TotalDpp = '$Gt_Dpp_FormSubmit',
                                                TotalPpn = '$NilaiAkhirPpn_FormSubmit',
                                                TotalPph = '$NilaiAkhirPph_FormSubmit',
                                                GrandTotal = '$NilaiAkhirTotal_FormSubmit',
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                TotalDppLain = '$Gt_DppLain_FormSubmit',
                                                IdPaymentTerm = '$IdPaymentTerm_FormAddSetup',
                                                KetPayTerm = '$KetPayTermDba_FormAddSetup',
                                                StatusSpkSewaHd = 'h'
                                            WHERE
                                                IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusSpkSewaHd = 'a'
                                            ");
                    if ($q2) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Transaction has been submited successfully'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Submit gagal, Silahkan ulangi kembali1'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Submit gagal, Silahkan ulangi kembali1'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
                }
            } else {
                echo "<script>window.alert ('Submit gagal karena belum ada detail rincian dalam spk ini'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } else {
            echo "<script>window.alert ('Submit gagal karena budget tidak ada'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('SPK gagal disimpan karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}

//UNSUBMIT
if (isset($_POST['Btn_unsubmit'])) {
    if ($StatusSpkSewaHd == 'h') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_finalsewaalat_hd
                                            SET
                                                TotalDpp = null,
                                                TotalPpn = null,
                                                TotalPph = null,
                                                GrandTotal = null,
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                TotalDppLain = null,
                                                StatusSpkSewaHd = 'a'
                                            WHERE
                                                IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusSpkSewaHd = 'h'
                                            ");

            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Unsubmit berhasil'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Unsubmit gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Unsubmit gagal, Silahkan ulangi kembali1'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('SPK gagal disimpan karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}


//POSTING BUTTON
else if (isset($_POST['BtnPostingSetupDraft'])) {
    if ($StatusSpkSewaHd == 'h') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q5 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            StatusSpkSewaHd = 'b',
                                            PostBy = '$UserId',
                                            PostDate = now()
                                        WHERE
                                            IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                            IdProject = '$IdProjectDefault' AND
                                            StatusSpkSewaHd = 'h'
                                        ");

            $q6 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_dt
                                        SET
                                            StatusSpkSewaDt = 'b'
                                        WHERE
                                            StatusSpkSewaDt = 'a' AND
                                            IdSpkSewaHd = '$IdSpkSewaAlatHd'
                                        ");

            if ($q5 && $q6) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Posting Berhasil.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('SPK gagal disimpan karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}

//UNPOST 
else if (isset($_POST['BtnUnpost'])) {
    if ($StatusSpkSewaHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q5 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            StatusSpkSewaHd = 'h',
                                            PostBy = null,
                                            PostDate = null
                                        WHERE
                                            IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                            IdProject = '$IdProjectDefault' AND
                                            StatusSpkSewaHd = 'b'
                                        ");

            $q6 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_dt
                                        SET
                                            StatusSpkSewaDt = 'a'
                                        WHERE
                                            StatusSpkSewaDt = 'b' AND
                                            IdSpkSewaHd = '$IdSpkSewaAlatHd'
                                        ");

            if ($q5 && $q6) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('UnPost Berhasil.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('UnPost gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('UnPost gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('UnPost gagal karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}

//APPROVAL BUTTON
else if (isset($_POST['BtnApproveSetupDraft'])) {
    if ($StatusSpkSewaHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //update tr_spk_finalsewaalat_hd b--> c
            $q7 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            StatusSpkSewaHd = 'c',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now()
                                        WHERE
                                            StatusSpkSewaHd = 'b' AND
                                            IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' 
                                        ");
            if ($q7) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('UnPost Berhasil.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Approval gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Approval gagal, Silahkan ulangi kembali'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
        }
    } else {
        echo "<script>window.alert ('Approval gagal karena status SPK sudah berubah.'); document.location.href='../../../../../../../media?page=c299&$b'; </script>";
    }
}
