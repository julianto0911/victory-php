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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

$NilaiValidasi3 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi3']));
if ($NilaiValidasi3 == 1) {
    $AdaDpOffset = mysqli_real_escape_string($koneksi, trim($_POST['AdaDpOffset']));
    $MaxAllocate = mysqli_real_escape_string($koneksi, trim($_POST['MaxAllocate']));

    $DpOffset_AmountKotor = mysqli_real_escape_string($koneksi, trim($_POST['DpOffset_Amount']));
    $DpOffset_AmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $DpOffset_AmountKotor), ".,");
    $DpOffset_Amount = trim(preg_replace("/[,]/", ".", $DpOffset_AmountKotor1), ".,");


    $Gt_AmountGr = mysqli_real_escape_string($koneksi, trim($_POST['Gt_AmountGr']));

    $DppFullInputKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppFullInputKotor']));
    $DppFullInputKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppFullInputKotor), ".,");
    $DppFullInput = trim(preg_replace("/[,]/", ".", $DppFullInputKotor1), ".,");

    $NilaiSelisihMatch = abs($Gt_AmountGr - $DppFullInput);

    /*
    echo 'Gt_AmountGr = ' . $Gt_AmountGr . '<br>';
    echo 'DppFullInput = ' . $DppFullInput . '<br>';
    echo 'NilaiSelisihMatch = ' . $NilaiSelisihMatch . '<br>';
    */

    //SETTING SELISIH
    $qMatchSet = mysqli_query($koneksi, "SELECT
                                            Amount AS BatasSelisihMatching
                                        FROM
                                            sys_matching_setting
                                        WHERE
                                            Module = 'MPO' AND StatusSysSettingMatching = 'y'
                                    ");

    $data_qMatchSet = mysqli_fetch_assoc($qMatchSet);
    $SettingSelisihMatching = $data_qMatchSet['BatasSelisihMatching'];

    //echo 'SettingSelisihMatching = ' . $SettingSelisihMatching . '<br>';

    //ada dp offset
    if ($AdaDpOffset == 'Y') {
        if ($DpOffset_Amount !== null && $DpOffset_Amount !== '') {
            if ($DpOffset_Amount > $MaxAllocate) {
                $lanjutStep4 = 2;
            } else {
                $lanjutStep4 = 1; //berhasil
            }
        } else {
            $lanjutStep4 = 0;
        }
    }

    //tidak ada dp offset
    else {
        $lanjutStep4 = 1; //berhasil
    }




    //echo 'lanjutStep4 = ' . $lanjutStep4 . '<br>';



    //
    if ($lanjutStep4 == 1) {
        if ($NilaiSelisihMatch <= $SettingSelisihMatching) {
            echo '<quote class="">GR Amount = Rp. ' . fmtQty2($Gt_AmountGr) . '</quote><br>';
            echo '<quote class="">DPP Full = Rp. ' . fmtQty2($DppFullInput) . '</quote><br>';
            echo '<quote class="text-success text-lg"><i class="fa-solid fa-square-check"></i> Matched. 编号匹配</quote>';

            echo '<input type="text" value="1" name="LastValidate" id="LastValidate"  readonly hidden>';
        } else {
            echo '<input type="text" value="0" name="LastValidate" id="LastValidate"  readonly hidden>';
            echo '<quote class="">GR Amount = Rp. ' . fmtQty2($Gt_AmountGr) . '</quote><br>';
            echo '<quote class="">DPP Full = Rp. ' . fmtQty2($DppFullInput) . '</quote><br>';
            echo '<quote class="text-danger text-lg"><i class="fa-solid fa-square-xmark"></i> Mismatch. 不匹配</quote>';
        }
    } else if ($lanjutStep4 == 0) {
        echo '<input type="text" value="0" name="LastValidate" id="LastValidate"  readonly hidden>';
        echo 'Silahkan isi data alocate now  ';
    } else if ($lanjutStep4 == 2) {
        echo '<input type="text" value="0" name="LastValidate" id="LastValidate"  readonly hidden>';
        echo 'Jumlah alocate now tidak boleh lebih besar dari max alocate data ';
    }
}
