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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmp_FormEditJob']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmp_FormEditJob']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditJob']));
$TabWindow = 2;

//kontent
$StartWork_FormEditJob = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['StartWork_FormEditJob'])));
$IdRecruit_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['IdRecruit_FormEditJob']));
$StatusKerja_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['StatusKerja_FormEditJob']));
$IdUserLevel_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['IdUserLevel_FormEditJob']));
$IdJobdeskDiv_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['IdJobdeskDiv_FormEditJob']));
$IdDuty_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['IdDuty_FormEditJob']));
$IdDivision_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['IdDivision_FormEditJob']));
$FingerCode_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['FingerCode_FormEditJob']));
$EquipCode_FormEditJob = mysqli_real_escape_string($koneksi, trim($_POST['EquipCode_FormEditJob']));
$IdMsCuti_FormEditJob  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsCuti_FormEditJob']));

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
    if ($StartWork_FormEditJob != '--') {
        if ($FingerCode_FormEditJob != '') {
            //fingger diisi 
            $q1 = mysqli_query($koneksi, "SELECT
                                                    FingerCode as FingerCodeDba
                                                FROM    
                                                    payroll_ms_employee_job
                                                WHERE
                                                    IdEmployee = '" . $IdEmployee . "'
                                                ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $FingerCodeDba = $data_q1['FingerCodeDba'];

            if ($FingerCodeDba == $FingerCode_FormEditJob) {
                //fingercdode tidak dirubah
                $CekFingger = 'oke';
            } else {
                //cek dulu apa ada double
                $q2 = mysqli_query($koneksi, "SELECT
                                                        payroll_ms_employee.IdEmployee 
                                                    FROM
                                                        payroll_ms_employee_job,
                                                        payroll_ms_employee
                                                    WHERE
                                                        payroll_ms_employee_job.IdEmployee = payroll_ms_employee.IdEmployee AND
                                                        payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                                        payroll_ms_employee_job.FingerCode = '" . $FingerCode_FormEditJob . "'
                                                    ");
                $adaDoubleFinger = mysqli_num_rows($q2);

                if ($adaDoubleFinger == 0) {
                    //tidak ada datadoubel
                    $CekFingger = 'oke';
                } else {
                    $CekFingger = 'NotOke';
                }
            }
        } else {
            //finger diisi kosong
            $CekFingger = 'oke';
        }

        if ($CekFingger == 'oke') {
            //cek equipment code
            if ($EquipCode_FormEditJob != '') {
                //equipment diisi 
                $q3 = mysqli_query($koneksi, "SELECT
                                                        EquipCode as EquipCodeDba
                                                    FROM    
                                                        payroll_ms_employee_job
                                                    WHERE
                                                        IdEmployee = '" . $IdEmployee . "'
                                                    ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $EquipCodeDba = $data_q3['EquipCodeDba'];

                if ($EquipCodeDba == $EquipCode_FormEditJob) {
                    //equipment tidak dirubah
                    $CekEquipt = 'oke';
                } else {
                    //cek dulu apa ada double
                    $q4 = mysqli_query($koneksi, "SELECT
                                                            payroll_ms_employee.IdEmployee 
                                                        FROM
                                                            payroll_ms_employee_job,
                                                            payroll_ms_employee
                                                        WHERE
                                                            payroll_ms_employee_job.IdEmployee = payroll_ms_employee.IdEmployee AND
                                                            payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                                            payroll_ms_employee_job.EquipCode = '" . $EquipCode_FormEditJob . "'
                                                        ");
                    $adaDoubleEquip = mysqli_num_rows($q4);

                    if ($adaDoubleEquip == 0) {
                        //tidak ada datadoubel
                        $CekEquipt = 'oke';
                    } else {
                        $CekEquipt = 'NotOke';
                    }
                }
            } else {
                //equip diisi kosong
                $CekEquipt = 'oke';
            }

            if ($CekEquipt == 'oke') {
                //update
                $q500 = mysqli_query($koneksi, "SELECT
                                                    IdEmployee
                                                FROM
                                                    payroll_ms_employee_job
                                                WHERE
                                                    IdEmployee = '$IdEmployee'
                                                ");
                $ada_q500 = mysqli_num_rows($q500);
                
                //echo '$ada_q500 = '.$ada_q500;
                
                
                if($q500 > 0){
                    $q5 = mysqli_query($koneksi, "UPDATE
                                                            payroll_ms_employee_job
                                                        SET
                                                            StartWork = '" . $StartWork_FormEditJob . "',
                                                            Recruitment = '" . $IdRecruit_FormEditJob . "',
                                                            IdDivision = '" . $IdDivision_FormEditJob . "',
                                                            FingerCode = '" . $FingerCode_FormEditJob . "',
                                                            EquipCode = '" . $EquipCode_FormEditJob . "',
                                                            IdUserLevel = '" . $IdUserLevel_FormEditJob . "',
                                                            IdJobdeskDiv = '" . $IdJobdeskDiv_FormEditJob . "',
                                                            IdDuty = '" . $IdDuty_FormEditJob . "',
                                                            StatusKerja = '" . $StatusKerja_FormEditJob . "',
                                                            LastUpdateBy = '" . $UserId . "',
                                                            LastUpdateDate = now(),
                                                            IdMsCuti  = '" . $IdMsCuti_FormEditJob . "'
                                                        WHERE
                                                            IdEmployee = '" . $IdEmployee . "' AND
                                                            StatusInputan = 'b'
                                                        ");
                }
                else {
                    $q5 = mysqli_query($koneksi, "INSERT INTO
                                                        payroll_ms_employee_job
                                                        (IdEmployee, StartWork, Recruitment, IdDivision, FingerCode, EquipCode, IdUserLevel, IdJobdeskDiv, IdDuty, StatusKerja, LastUpdateBy, LastUpdateDate, StatusInputan, IdMsCuti)
                                                        VALUES
                                                        ('$IdEmployee', '$StartWork_FormEditJob', '$IdRecruit_FormEditJob', '$IdDivision_FormEditJob', '$FingerCode_FormEditJob', '$EquipCode_FormEditJob', '$IdUserLevel_FormEditJob', '$IdJobdeskDiv_FormEditJob', '$IdDuty_FormEditJob', '$StatusKerja_FormEditJob', '$UserId', now(), 'b', '$IdMsCuti_FormEditJob')
                                                ");
                }

                if ($q5) {
                    //pass all
                    ob_start();
                    include "../View_DetailEmp.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Data Job Desc #  <quote class="text-warning"> ' . $IdEmployee . ' [' . $NmEmployee . '] </quote> berhasil diupdate',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Update gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Equiplent code yang anda masukan sudah pernah dipakai pada proyek yang sama !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Finger code yang anda masukan sudah pernah dipakai pada proyek yang sama !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Start work harus diisi !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Employee ini gagal di update karena status sudah berubah !',
    );
}

echo json_encode($response);
