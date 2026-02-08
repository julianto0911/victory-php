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


//defaul
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormKompAlat']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 2;


//kontent
$IdAlatReqDt_FormKompAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormKompAlat']));
$TypeAlatKomp_FormKompAlat = mysqli_real_escape_string($koneksi, trim($_POST['TypeAlatKomp_FormKompAlat']));
$IdSupplier_FormKompAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormKompAlat']));

$DppHargaSatuan_FormKompAlat_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['DppHargaSatuan_FormKompAlat']));
$DppHargaSatuan_FormKompAlat = preg_replace('/\D/', '', $DppHargaSatuan_FormKompAlat_Kotor);

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormKompAlat']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormKompAlat']));

if ($TypeAlatKomp_FormKompAlat == 'B') {
    $TypeAlatKomp_FormKompAlat_Kata = 'BUY';
} else if ($TypeAlatKomp_FormKompAlat == 'S') {
    $TypeAlatKomp_FormKompAlat_Kata = 'RENT';
}

//echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
//echo 'IdAlatReqDt_FormKompAlat = ' . $IdAlatReqDt_FormKompAlat . '<br>';

if ($TypeAlatKomp_FormKompAlat != null and $IdSupplier_FormKompAlat != null and $DppHargaSatuan_FormKompAlat > 0) {
    //cek status tr_alat_req_dt == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusAlatReqDt
                                    FROM
                                        tr_alat_req_dt
                                    WHERE
                                        IdAlatReqDt = '" . $IdAlatReqDt_FormKompAlat . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];

    //echo 'StatusAlatReqDt = ' . $StatusAlatReqDt;

    if ($StatusAlatReqDt == 'b') {
        //cek tr_alat_req_komp apa ada yang  sama dengan type yg sama
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdAlatKomp
                                        FROM
                                            tr_alat_req_komp
                                        WHERE
                                            IdAlatReqDt = '" . $IdAlatReqDt_FormKompAlat . "' AND
                                            IdSupplier = '" . $IdSupplier_FormKompAlat . "' AND
                                            TypeAlatKomp = '" . $TypeAlatKomp_FormKompAlat . "'
                                        ");
        $ada_q2 = mysqli_fetch_array($q2);

        if ($ada_q2 == 0) {
            //insert tr_alat_req_komp
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_alat_req_komp
                                                (IdAlatReqDt, TglAlatKomp, TypeAlatKomp, IdSupplier, DppHargaSatuan, DipilihAlatKomp, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('" . $IdAlatReqDt_FormKompAlat . "','" . date('Y-m-d') . "','" . $TypeAlatKomp_FormKompAlat . "','" . $IdSupplier_FormKompAlat . "','" . $DppHargaSatuan_FormKompAlat . "','n','" . $UserId . "',now()) 
                                            ");

            if ($q3) {
                ob_start();
                include "../../ViewAlatPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Komparasi harga (' . $TypeAlatKomp_FormKompAlat_Kata . ') untuk request ID No ' . $IdAlatReqDt_FormKompAlat . ' berhasil disimpan',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komparasi gagal disimpan, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Supplier yang sama sudah pernah di komparasi dengan type yang sama !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komparasi data tidak dapat ditambahkan karena status request sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
