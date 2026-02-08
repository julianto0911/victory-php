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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGlHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow']));

//content
$KetGlHd = mysqli_real_escape_string($koneksi, trim($_POST['KetGlHd']));
$TglGlHd_Form = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglGlHd_Form'])));
$NoRef = mysqli_real_escape_string($koneksi, trim($_POST['NoRef']));

$a = ('detail_1=' . $TabWindow . '&detail_2=' . $IdGlHd);
$b = ('detail_1=' . $TabWindow);

//cek no gl
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusGlHd
                                FROM
                                    tr_gl_hd
                                WHERE
                                    tr_gl_hd.IdGlHd = '$IdGlHd'
                            ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusGlHd = $data_q1['StatusGlHd'];

if (isset($_POST['SaveOnly'])) {
    if ($KetGlHd != '' and $TglGlHd_Form != '--') {
        if ($StatusGlHd == 'a') {
            //tr_gl_hd a --> b
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_gl_hd
                                            SET
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                StatusGlHd = 'b',
                                                KetGlHd = '$KetGlHd',
                                                TglGlHd = '$TglGlHd_Form',
                                                NoRef = '$NoRef'
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                StatusGlHd = 'a'
                                            ");
        } else if ($StatusGlHd == 'b') {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_gl_hd
                                            SET
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                KetGlHd = '$KetGlHd',
                                                TglGlHd = '$TglGlHd_Form',
                                                NoRef = '$NoRef'
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                StatusGlHd = 'b'
                                            ");
        } else {
            echo "<script>window.alert ('Save data gagal karena status GL sudah berubah !'); document.location.href='../../../media?page=k102&$a'; </script>";
        }

        if ($q1 == true) {
            echo "<script>window.alert ('Data saved successfully !'); document.location.href='../../../media?page=k102&$a'; </script>";
        } else {
            echo "<script>window.alert ('Save data failed, Pls try again !'); document.location.href='../../../media?page=k102&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Silahkan isi data yang diperlukan !'); document.location.href='../../../media?page=k102&$a'; </script>";
    }
}

if (isset($_POST['SaveAndPost'])) {
    if ($KetGlHd != '' and $TglGlHd_Form != '--') {
        if ($StatusGlHd == 'a') {
            //tr_gl_hd a --> b
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_gl_hd
                                            SET
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                StatusGlHd = 'c',
                                                KetGlHd = '$KetGlHd',
                                                TglGlHd = '$TglGlHd_Form',
                                                NoRef = '$NoRef',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                StatusGlHd = 'a' AND
                                                AutoJurnal = 'n'
                                            ");
        } else if ($StatusGlHd == 'b') {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_gl_hd
                                            SET
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                KetGlHd = '$KetGlHd',
                                                TglGlHd = '$TglGlHd_Form',
                                                NoRef = '$NoRef',
                                                StatusGlHd = 'c',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                StatusGlHd = 'b' AND
                                                AutoJurnal = 'n'
                                            ");
        } else {
            echo "<script>window.alert ('Save&Post data gagal karena status GL sudah berubah !'); document.location.href='../../../media?page=k102&$a'; </script>";
        }

        if ($q1 == true) {
            echo "<script>window.alert ('Data Posted successfully !'); document.location.href='../../../media?page=k102&$a'; </script>";
        } else {
            echo "<script>window.alert ('Posted data failed, Pls try again !'); document.location.href='../../../media?page=k102&$a'; </script>";
        }
    }
}

if (isset($_POST['SaveDelMj'])) {
    if ($StatusGlHd == 'a' or $StatusGlHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_dt
                                            WHERE
                                                IdGlHd = '$IdGlHd'
                                        ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_hd
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                StatusGlHd IN ('a','b')
                                        ");

            if ($q1 && $q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Data deleted successfully !'); document.location.href='../../../media?page=k100&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../media?page=k102&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../media?page=k102&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../media?page=k102&$a'; </script>";
    }
}

if (isset($_POST['SaveResetMj'])) {
    if ($StatusGlHd == 'a' or $StatusGlHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_dt
                                            WHERE
                                                IdGlHd = '$IdGlHd'
                                        ");

            if ($q1) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Data reset successfully !'); document.location.href='../../../media?page=k102&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../media?page=k102&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../media?page=k102&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../media?page=k102&$a'; </script>";
    }
}
