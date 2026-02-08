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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormEditContact']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormEditContact']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditContact']));
$TabWindow = 6;

//content
if (isset($_POST['AsDefault_FormEditContact'])) {
    $NmAsDefault_FormEditContact = 'y';
} else {
    $NmAsDefault_FormEditContact = 'n';
}

$IdPayrollContact_FormEditContact = mysqli_real_escape_string($koneksi, trim($_POST['IdPayrollContact_FormEditContact']));
$NmConcactTipe_FormEditContact = mysqli_real_escape_string($koneksi, trim($_POST['NmConcactTipe_FormEditContact']));
$NoContact_FormEditContact = mysqli_real_escape_string($koneksi, trim($_POST['NoContact_FormEditContact']));
$CatContact_FormEditContact = mysqli_real_escape_string($koneksi, trim($_POST['CatContact_FormEditContact']));
$StatusContact_FormEditContact = mysqli_real_escape_string($koneksi, trim($_POST['StatusContact_FormEditContact']));

if ($NmConcactTipe_FormEditContact != 'null' and $NoContact_FormEditContact != '') {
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
        //update data payroll_ms_employee_contact
        $q1 = mysqli_query($koneksi, "UPDATE
                                                payroll_ms_employee_contact
                                            SET
                                                NmConcactTipe = '" . $NmConcactTipe_FormEditContact . "',
                                                NoContact = '" . $NoContact_FormEditContact . "',
                                                CatContact = '" . $CatContact_FormEditContact . "',
                                                AsDefaultContact = '" . $NmAsDefault_FormEditContact . "',
                                                StatusContact = '" . $StatusContact_FormEditContact . "',
                                                LastupdateBy = '" . $UserId . "',
                                                LastupdateDate = now()
                                            WHERE
                                                IdPayrollContact  = '" . $IdPayrollContact_FormEditContact . "' AND
                                                IdEmployee = '" . $IdEmployee . "'
                                        ");

        if ($q1) {
            ob_start();
            include "../View_DetailEmp.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Updata data contact berhasil.',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> update data gagal, silahkan ulangi kembali !',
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
