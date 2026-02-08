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
include('../../../../../../../Function/DateTigaDigit.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkUpahHdDefault']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindowDefault']));

//content
$JumlahTukang = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahTukang']));
$TglOp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglOp'])));
$StartOp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_StartOp'])));
$EndOp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_EndOp'])));
$CatOpnameHd = mysqli_real_escape_string($koneksi, trim($_POST['a_CatOpnameHd']));

if ($IdProjectDefault && $IdSpkUpahHd && $JumlahTukang > 0 && $StartOp != '--' && $EndOp != '--' && $TglOp != '--') {
    if ($StartOp <= $EndOp) {
        //cek sudah tidak ada opneme yang terbuka == c
        $q0 = mysqli_query($koneksi, "SELECT
                                            IdOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdSpkUpahHd = '$IdSpkUpahHd' AND 
                                            StatusOpnameUpahHd != 'c'
                                    ");
        $adaOpNyangkut = mysqli_num_rows($q0);

        if ($adaOpNyangkut == 0) {
            //cek tanggal periode
            $q1 = mysqli_query($koneksi, "SELECT 
                                            MAX(TglSelesaiOpname) AS TglTerakhirOpname
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $TglTerakhirOpname = $data_q1['TglTerakhirOpname'];

            if ($TglTerakhirOpname != '') {
                $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
            } else {
                $TglAwalPeriodeBaru = $TglMulaiOpname;
            }

            if ($StartOp == $TglAwalPeriodeBaru) {
                //MEMBUAT NOMOR OTOMATIS
                $SetNoDoc = 'SOU';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdOpnameUpahHd) as maxid FROM tr_opname_upah_hd WHERE IdOpnameUpahHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdOpnameUpahHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q20 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_opname_upah_hd
                                                        (IdOpnameUpahHd, TglDoc, IdSpkUpahHd, TglMulaiOpname, TglSelesaiOpname, JumlahTukang, CatatanHd, StatusOpnameUpahHd, InputBy, InputDate)
                                                        VALUES
                                                        ('$IdOpnameUpahHd', '$TglOp', '$IdSpkUpahHd', '$StartOp', '$EndOp', '$JumlahTukang', '$CatOpnameHd', 'a', '$UserId', now())
                                                ");

                    if ($q20) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "view_NewOpname.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
                            'html' => $html
                        );
                    } else {
                        mysqli_rollback($koneksi);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Periode akhir opname tercatat tanggal ' . datetoindo($TglTerakhirOpname) . '. Silahkan pilih periode mulai untuk opname ini tgl ' . datetoindo($TglAwalPeriodeBaru) . ' !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => 'Masih ada opname yang belum selesai.<br> Silahkan selesaikan dulu',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal mulai opname tidak boleh lebih besar dari tanggal selesai opname',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
