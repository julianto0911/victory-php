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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormEditBank']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormEditBank']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditBank']));
$TabWindow = 5;

//content
if (isset($_POST['AsDefault_FormEditBank'])) {
    $NmAsDefault_FormEditBank = 'y';
} else {
    $NmAsDefault_FormEditBank = 'n';
}

$IdEmpBank_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['IdEmpBank_FormEditBank']));
$IdBankUmum_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['IdBankUmum_FormEditBank']));
$NoRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NoRekening_FormEditBank']));
$NmRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NmRekening_FormEditBank']));
$NmCabang_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NmCabang_FormEditBank']));
$CatCabang_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['CatCabang_FormEditBank']));
$StatusRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['StatusRekening_FormEditBank']));

if ($NoRekening_FormEditBank != '' and $NmRekening_FormEditBank != '') {
    //cek statusinputan pada payroll_ms_employee == b
    $q2 = mysqli_query($koneksi, "SELECT
                                            StatusInputan as StatusInputanCekBank
                                        FROM
                                            payroll_ms_employee
                                        WHERE
                                            IdEmployee = '" . $IdEmployee . "'
                                        ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusInputanCekBank = $data_q2['StatusInputanCekBank'];

    if ($StatusInputanCekBank == 'b' or $StatusInputanCekBank == 'd') {

        //cek database awal
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdBankUmum AS IdBankUmum_Dba,
                                            NoRekening AS NoRekening_Dba,
                                            AsDefault AS AsDefault_Dba
                                        FROM
                                            payroll_ms_employee_bank
                                        WHERE
                                            IdEmpBank = '" . $IdEmpBank_FormEditBank . "'
                                        ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $IdBankUmum_Dba = $data_q1['IdBankUmum_Dba'];
        $NoRekening_Dba = $data_q1['NoRekening_Dba'];
        $AsDefault_Dba = $data_q1['AsDefault_Dba'];

        //echo 'AsDefault_Dba = '.$AsDefault_Dba.'<br>';
        //echo 'NmAsDefault_FormEditBank = '.$NmAsDefault_FormEditBank.'<br>';


        //cek rekening tidak boleh sama 
        if (($IdBankUmum_Dba == $IdBankUmum_FormEditBank) and ($NoRekening_Dba == $NoRekening_FormEditBank)) {
            //tidak ada yang dirubah
            $lanjut = 'oke';
        } else {
            //cek dului apa ada  yang sama
            $q3 = mysqli_query($koneksi, "SELECT
                                                        IdEmpBank
                                                    FROM
                                                        payroll_ms_employee_bank  
                                                    WHERE
                                                        IdBankUmum = '" . $IdBankUmum_FormEditBank . "' AND
                                                        NoRekening = '" . $NoRekening_FormEditBank . "'
                                                    ");
            $ada_q3 = mysqli_num_rows($q3);
            if ($ada_q3 == 0) {
                $lanjut = 'oke';
            } else {
                $lanjut = 'NotOke';
            }
        }

        if ($lanjut == 'oke') {
            //ubah databanse payroll_ms_employee_bank
            $q4 = mysqli_query($koneksi, "UPDATE
                                                        payroll_ms_employee_bank
                                                    SET
                                                        NoRekening = '" . $NoRekening_FormEditBank . "',
                                                        IdBankUmum = '" . $IdBankUmum_FormEditBank . "',
                                                        NmRekening = '" . $NmRekening_FormEditBank . "',
                                                        NmCabang = '" . $NmCabang_FormEditBank . "',
                                                        CatCabang = '" . $CatCabang_FormEditBank . "',
                                                        AsDefault = '" . $NmAsDefault_FormEditBank . "',
                                                        StatusRekening = '" . $StatusRekening_FormEditBank . "',
                                                        LastUpdateBy = '" . $UserId . "',
                                                        LastUpdateDate = now()
                                                    WHERE
                                                        IdEmpBank = '" . $IdEmpBank_FormEditBank . "' AND
                                                        IdEmployee = '" . $IdEmployee . "' 
                                                    ");

            if ($q4) {
                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Bank Account No ' . $NoRekening_FormEditBank . '  berhasil diedit !',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Update data gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor rekening sudah pernah dipakai. Silahkan cek kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status employee sudah berubah. Data tidak dapat diupdate !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
