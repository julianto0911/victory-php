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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelAllPendData']));
$TabWindow = 2;

if (isset($_POST['CheckDulu_FormDelAll'])) {
  //Mengalbil promari data
  $q1 = mysqli_query($koneksi, "SELECT
                                    payroll_ms_employee.IdEmployee
                                FROM
                                    payroll_ms_employee
                                WHERE
                                    payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                    payroll_ms_employee.StatusInputan = 'b'
                              ");

  $JumlahData = mysqli_num_rows($q1);
  $JumlahBerhasilHapus = 0;

  //echo 'JumlahData = ' . $JumlahData . '<br>';

  while ($data_q1 = mysqli_fetch_assoc($q1)) {
    $IdEmployee1 = $data_q1['IdEmployee'];

    //cek apa emp ini sudah ada di dalam  payroll_tr_record
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdPayrollRecord 
                                  FROM
                                    payroll_tr_record
                                  WHERE
                                    IdEmployee = '" . $IdEmployee . "' 
                                ");

    $Ada_q2 = mysqli_num_rows($q2);

    if ($Ada_q2 > 0) {
      $Del_Salary = true;
      $Del_Contact = true;
      $Del_Bank = true;
      $Del_Doc = true;
      $Del_Tax = true;
      $Del_JobDesk = true;
    } else {
      //Legal

      //Salary
      $Del_Salary = mysqli_query($koneksi, "DELETE FROM 
                                              payroll_ms_employee_salary
                                            WHERE
                                              IdEmployee = '" . $IdEmployee . "'
                                            ");

      //medical

      //contact
      $Del_Contact = mysqli_query($koneksi, "DELETE FROM 
                                                payroll_ms_employee_contact
                                              WHERE
                                                IdEmployee = '" . $IdEmployee . "'
                                              ");

      //bank
      $Del_Bank = mysqli_query($koneksi, "DELETE FROM 
                                            payroll_ms_employee_bank
                                          WHERE
                                            IdEmployee = '" . $IdEmployee . "' AND
                                            StatusInputan = 'b'
                                          ");

      //Documentatoon == tr_transaksi_upload
      $Del_Doc = mysqli_query($koneksi, "DELETE FROM 
                                            tr_transaksi_upload
                                          WHERE
                                            DocNumber = '" . $IdEmployee . "' AND
                                            TypeTransaksi = 'EMP' AND 
                                            StatusTrUpload = 'a'
                                          ");

      //tax data
      $Del_Tax = mysqli_query($koneksi, "DELETE FROM 
                                            payroll_ms_employee_tax
                                          WHERE
                                            IdEmployee = '" . $IdEmployee . "' AND
                                            StatusInputan = 'b'
                                          ");
      //job desk
      $Del_JobDesk = mysqli_query($koneksi, "DELETE FROM 
                                              payroll_ms_employee_job
                                            WHERE
                                              IdEmployee = '" . $IdEmployee . "' AND
                                              StatusInputan = 'b'
                                            ");

      if ($Del_Bank and $Del_Contact and $Del_Doc and $Del_JobDesk and $Del_Salary and $Del_Tax) {
        $JumlahBerhasilHapus++;
      }
    }
  }

  //echo 'JumlahData = ' . $JumlahData . '<br>';
  //echo 'JumlahBerhasilHapus = ' . $JumlahBerhasilHapus . '<br>';


  if ($JumlahBerhasilHapus == $JumlahData) {
    //hapus primary

    $Del_Primary = mysqli_query($koneksi, "DELETE FROM 
                                            payroll_ms_employee
                                          WHERE
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            StatusInputan = 'b'
                                          ");

    if ($Del_Primary) {
      ob_start();
      include "View_MasterData.php";
      $html = ob_get_contents();
      ob_end_clean();

      $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                     Pending data berhasil dihapus',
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
      'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
    );
  }


  echo '';
} else {
  $response = array(
    'status' => 'gagal',
    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan baca dan setujui syarat dan ketentuan dulu !',
  );
}


echo json_encode($response);
