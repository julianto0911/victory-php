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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormAddContact']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormAddContact']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddContact']));
$TabWindow = 6;

//content
$NmConcactTipe_FormAddContact = mysqli_real_escape_string($koneksi, trim($_POST['NmConcactTipe_FormAddContact']));
$NoContact_FormAddContact = mysqli_real_escape_string($koneksi, trim($_POST['NoContact_FormAddContact']));
$CatContact_FormAddContact = mysqli_real_escape_string($koneksi, trim($_POST['CatContact_FormAddContact']));


if (isset($_POST['AsDefault_FormAddContact'])) {
    $NmAsDefault_FormAddContact = 'y';
} else {
    $NmAsDefault_FormAddContact = 'n';
}


if ($NmConcactTipe_FormAddContact != 'null' and $NoContact_FormAddContact != '') {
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


        //insert databnase payroll_ms_employee_contact
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            payroll_ms_employee_contact
                                            (IdEmployee, NmConcactTipe, NoContact, CatContact, AsDefaultContact, StatusContact, LastupdateBy, LastupdateDate)
                                            VALUES
                                            ('" . $IdEmployee . "', '" . $NmConcactTipe_FormAddContact . "', '" . $NoContact_FormAddContact . "', '" . $CatContact_FormAddContact . "', '" . $NmAsDefault_FormAddContact . "', 'y', '" . $UserId . "', now())
                                        ");
        if ($q1) {
            ob_start();
            include "../View_DetailEmp.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Bank Account No ' . $NoRekening_FormAddbank . ' berhasil disimpan !',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Contact gagal disimpan, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Contact tidak dapat ditambahkan karena status employee sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
