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
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormAddbank']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormAddBank']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddBank']));
$TabWindow = 5;

//content
$IdBankUmum_FormAddbank = mysqli_real_escape_string($koneksi, trim($_POST['IdBankUmum_FormAddbank']));
$NoRekening_FormAddbank = mysqli_real_escape_string($koneksi, trim($_POST['NoRekening_FormAddbank']));
$NmRekening_FormAddbank = mysqli_real_escape_string($koneksi, trim($_POST['NmRekening_FormAddbank']));
$NmCabang_FormAddbank = mysqli_real_escape_string($koneksi, trim($_POST['NmCabang_FormAddbank']));
$CatCabang_FormAddbank = mysqli_real_escape_string($koneksi, trim($_POST['CatCabang_FormAddbank']));

if (isset($_POST['AsDefault_FormAddbank'])) {
    $NmAsDefault_FormAddbank = 'y';
} else {
    $NmAsDefault_FormAddbank = 'n';
}




if ($IdBankUmum_FormAddbank != 'null' and $NoRekening_FormAddbank != '' and $NmRekening_FormAddbank != '') {
    //cek dulu StatusInputan payroll_ms_employee masih == b
    $q3 = mysqli_query($koneksi, "SELECT
                                        StatusInputan AS StatusInputan_CekBank
                                    FROM
                                        payroll_ms_employee
                                    where
                                        IdEmployee = '" . $IdEmployee . "'
                                    ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $StatusInputan_CekBank = $data_q3['StatusInputan_CekBank'];

    if ($StatusInputan_CekBank == 'b' or $StatusInputan_CekBank == 'd') {
        //cek apa employee ini sudah ada default account
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdEmployee
                                        FROM
                                            payroll_ms_employee_bank
                                        WHERE
                                            IdEmployee = '" . $IdEmployee . "' AND
                                            AsDefault = 'y'
                                        ");
        $ada_default = mysqli_num_rows($q1);


        if ($ada_default == 0 or $NmAsDefault_FormAddbank == 'n') {
            //cek nomor rekeninig pada bank yang sama sudah dipakai di keseleuruhan employee
            $q2 = mysqli_query($koneksi, "SELECT
                                                IdEmployee
                                            from
                                                payroll_ms_employee_bank
                                            WHERE
                                                NoRekening = '" . $NoRekening_FormAddbank . "' AND
                                                IdBankUmum = '" . $IdBankUmum_FormAddbank . "'
                                            ");
            $adaDoubleRek = mysqli_num_rows($q2);

            if ($adaDoubleRek == 0) {
                //insert data payroll_ms_employee_bank
                $q3 = mysqli_query($koneksi, "INSERT INTO 
                                                        payroll_ms_employee_bank
                                                        (IdEmployee, IdBankUmum, NoRekening, NmRekening, NmCabang, CatCabang, AsDefault, StatusRekening, LastUpdateBy, LastUpdateDate, StatusInputan, IdProject)
                                                        VALUES
                                                        ('" . $IdEmployee . "', '" . $IdBankUmum_FormAddbank . "', '" . $NoRekening_FormAddbank . "', '" . $NmRekening_FormAddbank . "', '" . $NmCabang_FormAddbank . "', '" . $CatCabang_FormAddbank . "', '" . $NmAsDefault_FormAddbank . "', 'y', '" . $UserId . "', now(), 'b', '" . $IdProjectDefault . "')
                                                ");

                if ($q3) {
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data gagal disimpan, Silahkan ulangi kembali',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor rekening pada bank ini sudah pernah dipakai.. Silahkan gunakan nomor rekening yang lain',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Employee ini sudah mempunyai default bank account !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> data tidak dapat diData employee sudah dilock !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
