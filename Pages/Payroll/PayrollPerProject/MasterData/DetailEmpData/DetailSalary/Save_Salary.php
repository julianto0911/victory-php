<?php
ini_set('session.cookie_lifetime', 0);
session_start();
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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormSalary']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormSalary']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSalary']));
$TabWindow = 8;

//content
$GpProrate_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['GpProrate_FormSalary']));
$GajiPokok_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['GajiPokok_FormSalary']));
$GajiPokok = preg_replace('/\D/', '', $GajiPokok_FormSalary);

$ThrCond_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['ThrCond_FormSalary']));
$ThrPeriode_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['ThrPeriode_FormSalary']));

$UangLembur_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['UangLembur_FormSalary']));
$UangLembur = preg_replace('/\D/', '', $UangLembur_FormSalary);

$UangMakan_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['UangMakan_FormSalary']));
$UangMakan = preg_replace('/\D/', '', $UangMakan_FormSalary);

$TunjAbsen_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['TunjAbsen_FormSalary']));
$TunjAbsen = preg_replace('/\D/', '', $TunjAbsen_FormSalary);

$Other_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['Other_FormSalary']));
$Other = preg_replace('/\D/', '', $Other_FormSalary);

$CatSalary_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['CatSalary_FormSalary']));

$BesarThr_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['BesarThr_FormSalary']));
$BesarThr = preg_replace('/\D/', '', $BesarThr_FormSalary);

$LemburCond_FormSalary = mysqli_real_escape_string($koneksi, trim($_POST['LemburCond_FormSalary']));

$ConfData_FormSalary_cek = mysqli_real_escape_string($koneksi, trim($_POST['ConfData_FormSalary']));

if ($ConfData_FormSalary_cek == 1) {
    $ConfData_FormSalary = 'Y';
} else {
    $ConfData_FormSalary = 'N';
}


if ($GpProrate_FormSalary != 'null' and $GajiPokok != '' and $ThrPeriode_FormSalary != 'null' and $ThrCond_FormSalary != 'null' and  $UangLembur != '' and  $UangMakan != ''  and  $TunjAbsen != ''  and  $Other != ''  and  $BesarThr != '' and  $LemburCond_FormSalary != '') {
    //cek status employee
    //cek dulu StatusInputan payroll_ms_employee masih == b
    $q3 = mysqli_query($koneksi, "SELECT
                                        StatusInputan AS StatusInputan_CekContact
                                    FROM
                                        payroll_ms_employee
                                    where
                                        IdEmployee = '" . $IdEmployee . "'
                                    ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $StatusInputan_CekContact = $data_q3['StatusInputan_CekContact'];

    if ($StatusInputan_CekContact == 'b' or $StatusInputan_CekContact == 'd') {
        //cek sudah ada data belum
        $q1 = mysqli_query($koneksi, "SELECT
                                            GajiPokok 
                                        from
                                            payroll_ms_employee_salary
                                        WHERE
                                            IdEmployee = '" . $IdEmployee . "' 
                                        ");
        $adaQ1 = mysqli_num_rows($q1);

        if ($adaQ1 == 0) {
            //add new data
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                payroll_ms_employee_salary
                                                (IdEmployee, GpProrate, GajiPokok, ThrCond, ThrPeriode, UangLembur, UangMakan, TunjAbsen, Other, CatSalary,  LastUpdateBy, LastUpdateDate, ThrAmount, LemburCond, Confidential)
                                                VALUES
                                                ('" . $IdEmployee . "', '" . $GpProrate_FormSalary . "', '" . $GajiPokok . "',  '" . $ThrCond_FormSalary . "', '" . $ThrPeriode_FormSalary . "', '" . $UangLembur . "', '" . $UangMakan . "', '" . $TunjAbsen . "', '" . $Other . "', '" . $CatSalary_FormSalary . "', '" . $UserId . "',now(), '" . $BesarThr . "' , '" . $LemburCond_FormSalary . "', '" . $ConfData_FormSalary . "')
                                            ");

            if ($q2) {
                $Berhasil_q2 = 'Oke';
            } else {
                $Berhasil_q2 = 'NotOke';
            }
        } else {
            //update data
            $q2 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_salary
                                                SET
                                                    GpProrate = '" . $GpProrate_FormSalary . "',
                                                    GajiPokok  = '" . $GajiPokok . "',
                                                    ThrCond  = '" . $ThrCond_FormSalary . "',
                                                    ThrPeriode  = '" . $ThrPeriode_FormSalary . "',
                                                    UangLembur  = '" . $UangLembur . "',
                                                    UangMakan  = '" . $UangMakan . "',
                                                    TunjAbsen  = '" . $TunjAbsen . "',
                                                    Other  = '" . $Other . "',
                                                    CatSalary  = '" . $CatSalary_FormSalary . "',
                                                    LastUpdateBy  = '" . $UserId . "',
                                                    LastUpdateDate  = now(),
                                                    ThrAmount = '" . $BesarThr . "',
                                                    LemburCond = '" . $LemburCond_FormSalary . "',
                                                    Confidential = '" . $ConfData_FormSalary . "'
                                                WHERE
                                                    IdEmployee = '" . $IdEmployee . "'
                                        ");
            if ($q2) {
                $Berhasil_q2 = 'Oke';
            } else {
                $Berhasil_q2 = 'NotOke';
            }
        }


        if ($Berhasil_q2 == 'Oke') {
            ob_start();
            include "../View_DetailEmp.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Salary detail berhasil disimpan !',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>Update salary gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>Update salary gagal karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>Silahkan isi semua data pada form, jika tidak ada nilai dapat diisi 0',
    );
}


echo json_encode($response);
