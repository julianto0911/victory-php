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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormEditPrimary']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormEditPrimary']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditPrimary']));
$TabWindow = 1;

//content
$IdTypePengenal_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['IdTypePengenal_FormEditEmp']));
$IdNumber_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['IdNumber_FormEditEmp']));
$IdCountry_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['IdCountry_FormEditEmp']));
$NoKk_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['NoKk_FormEditEmp']));
$BirthPlace_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['BirthPlace_FormEditEmp']));
$BirthDate_FormEditEmp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['BirthDate_FormEditEmp'])));
$AlamatKtp_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['AlamatKtp_FormEditEmp']));
$KetEmployee_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['KetEmployee_FormEditEmp']));
$StatusEmployee_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['StatusEmployee_FormEditEmp']));
$Gender_FormEditEmp = mysqli_real_escape_string($koneksi, trim($_POST['Gender_FormEditEmp']));

$StringKtp = strlen($IdNumber_FormEditEmp);
$StringKk = strlen($NoKk_FormEditEmp);

if ($IdEmployee != '' and $NmEmployee != '' and $IdTypePengenal_FormEditEmp != '' and $IdNumber_FormEditEmp != '' and $IdCountry_FormEditEmp != '' and $BirthPlace_FormEditEmp != '' and $BirthDate_FormEditEmp != '--'  and $AlamatKtp_FormEditEmp != '') {

    //cek status inputan == b
    $q3 = mysqli_query($koneksi, "SELECT
                                        StatusInputan
                                    FROM
                                        payroll_ms_employee
                                    WHERE
                                        IdEmployee = '" . $IdEmployee . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $StatusInputan = $data_q3['StatusInputan'];

    //echo 'StatusInputan = ' . $StatusInputan;

    if ($StatusInputan == 'b' or $StatusInputan == 'd') {

        //cek KTP
        if ($IdTypePengenal_FormEditEmp == 1) {
            if ($NoKk_FormEditEmp != '') {
                $CekKk = 'Oke';
            } else {
                $CekKk = 'NotOke';
            }
        } else {
            $CekKk = 'Oke';
        }

        if ($CekKk == 'Oke') {
            //cek string ktp 16 digit
            if ($IdTypePengenal_FormEditEmp == 1) {
                if ($StringKtp == 16) {
                    $CekStringKtp = 'Oke';
                } else {
                    $CekStringKtp = 'NotOke';
                }
            } else {
                $CekStringKtp = 'Oke';
            }


            if ($CekStringKtp == 'Oke') {
                //cek KK
                if ($IdTypePengenal_FormEditEmp == 1) {
                    if ($StringKk == 16) {
                        $CekStringKk = 'Oke';
                    } else {
                        $CekStringKk = 'NotOke';
                    }
                } else {
                    $CekStringKk = 'Oke';
                }

                if ($CekStringKk == 'Oke') {
                    //cek dba id card
                    $q100 = mysqli_query($koneksi, "SELECT
                                                            IdNumber AS NoKtpDba
                                                        FROM
                                                            payroll_ms_employee
                                                        WHERE
                                                            IdEmployee = '" . $IdEmployee . "' 
                                                        ");
                    $dataQ100 = mysqli_fetch_assoc($q100);
                    $NoKtpDba = $dataQ100['NoKtpDba'];

                    //cek double no ktp
                    $q1 = mysqli_query($koneksi, "SELECT
                                                            payroll_ms_employee.IdEmployee AS IdEmployeeCekKtp,
                                                            payroll_ms_employee.IdProject AS IdProjectCekKtp,
                                                            tr_project.NmProject AS NmProjectCekKtp
                                                        FROM
                                                            payroll_ms_employee,
                                                            tr_project
                                                        WHERE
                                                            payroll_ms_employee.IdNumber = '" . $IdNumber_FormEditEmp . "' AND
                                                            payroll_ms_employee.IdProject = tr_project.IdProject
                                                    ");
                    $Ada_NoKtp = mysqli_num_rows($q1);

                    if ($NoKtpDba == $IdNumber_FormEditEmp) {
                        //no ktp tidak dirubbnaj
                        $LanjutKtp = 'Oke';
                    } else {
                        //ktp dirubah
                        if ($Ada_NoKtp == 0) {
                            $LanjutKtp = 'Oke';
                        } else {
                            $LanjutKtp = 'NotOke';
                        }
                    }


                    //echo 'LanjutKtp = ' . $LanjutKtp;
                    //echo 'StatusEmployee_FormEditEmp = ' . $StatusEmployee_FormEditEmp;


                    if ($LanjutKtp == 'Oke') {
                        //update payroll_ms_employee
                        $q2 = mysqli_query($koneksi, "UPDATE
                                                                payroll_ms_employee
                                                            SET
                                                                NmEmployee = '" . $NmEmployee . "',
                                                                IdTypePengenal = '" . $IdTypePengenal_FormEditEmp . "',
                                                                IdNumber = '" . $IdNumber_FormEditEmp . "',
                                                                NoKartuKeluarga = '" . $NoKk_FormEditEmp . "',
                                                                IdCountry = '" . $IdCountry_FormEditEmp . "',
                                                                Gender = '" . $Gender_FormEditEmp . "',
                                                                BirthPlace = '" . $BirthPlace_FormEditEmp . "',
                                                                BirthDate = '" . $BirthDate_FormEditEmp . "',
                                                                AlamatKtp = '" . $AlamatKtp_FormEditEmp . "',
                                                                KetEmployee = '" . $KetEmployee_FormEditEmp . "',
                                                                StatusEmployee = '" . $StatusEmployee_FormEditEmp . "',
                                                                LastUpdateBy = '" . $UserId . "',
                                                                LastUpdateDate = now()
                                                            WHERE
                                                                IdEmployee = '" . $IdEmployee . "' AND
                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                StatusInputan in('b','d')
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
                                                Data Primary #  <quote class="text-warning"> ' . $IdEmployee . ' [' . $NmEmployee . '] </quote> berhasil diupdate',
                                'html' => $html
                            );
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal, silahkan ulangi kembali',
                            );
                        }
                    } else {
                        //no ktp double
                        $data_q1 = mysqli_fetch_assoc($q1);
                        $IdEmployeeCekKtp = $data_q1['IdEmployeeCekKtp'];
                        $IdProjectCekKtp = $data_q1['IdProjectCekKtp'];
                        $NmProjectCekKtp = $data_q1['NmProjectCekKtp'];

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No KTP/Passport sudah dipakai pada employee ID ' . $IdEmployeeCekKtp . ' di proyek [#' . $IdProjectCekKtp . '-' . $NmProjectCekKtp . ']',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No KK harus 16 digit !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor KTP harus 16 digit !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor KK harus diisi !',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
