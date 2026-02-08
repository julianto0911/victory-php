<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkAlatbeliHd']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['a_Asal']));
$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRapHd']));
$TabWindow = 5;

//content
$IdAlatBeliDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatBeliDt']));
$UrutanDt = mysqli_real_escape_string($koneksi, trim($_POST['a_UrutanDt']));


if ($UrutanDt > 0) {
   //cek apa status po alat masih tr_spk_alatbeli_hd == a
   $q1 = mysqli_query($koneksi, "SELECT
                                    StatusSpkAlatMainHd
                                 FROM
                                    tr_spk_maintainalat_hd
                                 WHERE
                                    IdSpkMainAlatHd  = '$IdSpkAlatbeliHd' AND
                                    IdProject = '$IdProjectDefault'
                                 ");

   $data_q1 = mysqli_fetch_assoc($q1);
   $StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatMainHd'];

   if ($StatusSpkAlatbeliHd == 'a') {
      $q2 = mysqli_query($koneksi, "SELECT
                                       IdMainAlatDt
                                    FROM
                                       tr_spk_maintainalat_dt
                                    WHERE
                                       IdSpkMainAlatHd = '$IdSpkAlatbeliHd' and
                                       UrutanDt = '$UrutanDt'
                                 ");
      $ada_q2 = mysqli_num_rows($q2);

      if ($ada_q2 == 0) {
         mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
         mysqli_begin_transaction($koneksi);

         try {
            $q3 = mysqli_query($koneksi, "UPDATE
                                             tr_spk_maintainalat_dt
                                          SET
                                             UrutanDt = '$UrutanDt',
                                             LastUpdateBy = '$UserId',
                                             LastUpdateDate = now()
                                          WHERE
                                             StatusMainAlatDt = 'a' AND
                                             IdMainAlatDt  = '$IdAlatBeliDt' AND
                                             IdSpkMainAlatHd = '$IdSpkAlatbeliHd'
                                       ");
            if ($q3) {
               mysqli_commit($koneksi);

               ob_start();
               include "View_IsiPoBeli.php";
               $html = ob_get_contents();
               ob_end_clean();

               $response = array(
                  'status' => 'sukses',
                  'pesan' => 'Transaction has been saved successfully',
                  'html' => $html
               );
            } else {
               mysqli_rollback($koneksi);

               $response = array(
                  'status' => 'gagal',
                  'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1 . <br> 交易失败。请重试',
               );
            }
         } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
               'status' => 'gagal',
               'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
            );
         }
      } else {
         $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor urut sudah terpakai di spk ini.',
         );
      }
   } else {
      $response = array(
         'status' => 'gagal',
         'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
      );
   }
} else {
   $response = array(
      'status' => 'gagal',
      'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
   );
}


echo json_encode($response);
