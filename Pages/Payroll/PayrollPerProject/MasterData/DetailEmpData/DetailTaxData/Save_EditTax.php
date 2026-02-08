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

date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmp_FormEditTax']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmTax_FormEditTax']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditTax']));
$TabWindow = 3;
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));


//kontent
$IdSubjectPajak_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['IdSubjectPajak_FormEditTax']));
$IdStatusPtkp_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['IdStatusPtkp_FormEditTax']));
$Npwp_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['Npwp_FormEditTax']));


if ($IdProjectDefault != '' and $IdEmployee != '' and $NmEmployee != '' and $IdSubjectPajak_FormEditTax != '' and $IdStatusPtkp_FormEditTax != '') {
    //cek status inputan == b
    $q300 = mysqli_query($koneksi, "SELECT
                                        StatusInputan
                                    FROM
                                        payroll_ms_employee
                                    WHERE
                                        IdEmployee = '" . $IdEmployee . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");
    $data_q300 = mysqli_fetch_assoc($q300);
    $StatusInputan = $data_q300['StatusInputan'];

    if ($StatusInputan == 'b' or $StatusInputan == 'd') {
        if ($Npwp_FormEditTax == '') {
            $LanjutNpwp = 'Oke';
        } else {
            //cek npwp defauilty
            $q200 = mysqli_query($koneksi, "SELECT
                                                    Npwp AS NpwpDba
                                                FROM
                                                    payroll_ms_employee_tax
                                                WHERE
                                                    IdEmployee = '" . $IdEmployee . "'
                                            ");

            $data_q200 = mysqli_fetch_assoc($q200);
            $NpwpDba = $data_q200['NpwpDba'];

            if ($Npwp_FormEditTax == $NpwpDba) {
                $LanjutNpwp = 'Oke';
            } else {
                //cek npwp sudah dipakai
                $q100 = mysqli_query($koneksi, "SELECT
                                                    IdEmployee AS IdEmployeeDbaCekTax
                                                FROM
                                                    payroll_ms_employee_tax
                                                WHERE
                                                    Npwp = '" . $Npwp_FormEditTax . "'
                                                ");
                $ada_q100 = mysqli_num_rows($q100);

                if ($ada_q100 == 0) {
                    $LanjutNpwp = 'Oke';
                } else {
                    $LanjutNpwp = 'NotOke';
                }
            }
        }

        if ($LanjutNpwp == 'Oke') {
            //update database
            $q2 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_tax
                                                SET
                                                    IdStatusPtkp = '" . $IdStatusPtkp_FormEditTax . "',
                                                    IdSubjectPajak = '" . $IdSubjectPajak_FormEditTax . "',
                                                    Npwp = '" . $Npwp_FormEditTax . "',
                                                    LastUpdateBy = '" . $UserId . "',
                                                    LastUpdateDate = now()
                                                where
                                                    StatusInputan = 'b' AND
                                                    IdEmployee  = '" . $IdEmployee . "' 
                                            ");

            if ($q2) {
                //pass all
                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Data Tax #  <quote class="text-warning"> ' . $IdEmployee . ' [' . $NmEmployee . '] </quote> berhasil diupdate',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> NPWP sudah pernah dipakai !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Employee ini gagal di update karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
