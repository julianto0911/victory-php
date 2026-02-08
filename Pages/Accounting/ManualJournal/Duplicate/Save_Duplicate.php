<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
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
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdGlHdLama = mysqli_real_escape_string($koneksi, trim($_POST['a_IdGlHdLama']));
$KetGlHdLama = mysqli_real_escape_string($koneksi, trim($_POST['a_KetGlHdLama']));
$NoRefLama = mysqli_real_escape_string($koneksi, trim($_POST['a_NoRefLama']));

//echo '$KetGlHdLama = '.$KetGlHdLama;

if ($TabWindow && $IdGlHdLama) {

    $SetNoDoc = 'TGL';
    $tgl = date('y/m');
    $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
    $result = mysqli_fetch_array($query);
    $maxid = $result['maxid'];
    $no_urut = substr($maxid, -4);
    if ($no_urut == "") {
        $new_urut = 1;
    } else {
        $new_urut = $no_urut + 1;
    }
    $IdGlHd_New = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, AutoJurnal, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd, KetGlHd, NoRef)
                                            VALUES
                                            ('$IdGlHd_New', '" . date('Y-m-d') . "', 'n', 'a', '$UserId', now(), '0', '$KetGlHdLama', '$NoRefLama')
                                        ");
                                        
                                        

        //===> mengambil isi jurnal lama 
        $Berhasil_q3 = true;
        $q2  = mysqli_query($koneksi, "SELECT
                                            *
                                        FROM
                                            tr_gl_dt
                                        WHERE
                                            tr_gl_dt.IdGlHd = '$IdGlHdLama'
                                    ");
                                    
        while ($data_q2 = mysqli_fetch_assoc($q2)) {
            $KdCoaDetail_Lama = $data_q2['KdCoaDetail'];
            $IdProject_Lama = $data_q2['IdProject'];
            $Posisi_Lama = $data_q2['Posisi'];
            $NilaiDt_Lama = $data_q2['NilaiDt'];
            //$NoRefDt_Lama = $data_q2['NoRefDt'];
            //$KetGlDt_Lama = $data_q2['KetGlDt'];
            $NoRefDt_Lama = mysqli_real_escape_string($koneksi, $data_q2['NoRefDt']);
            $KetGlDt_Lama = mysqli_real_escape_string($koneksi, $data_q2['KetGlDt']);
            $IdTaskHd_Lama = $data_q2['IdTaskHd'];
            
            
            
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd_New', '$KdCoaDetail_Lama', '$IdProject_Lama', '$Posisi_Lama', '$NilaiDt_Lama', '$NoRefDt_Lama', '$KetGlDt_Lama', '0')
                                            ");

            if(!$q3) {
                $Berhasil_q3 = false;
                break;
            }
            
        }
        
        if ($q1 && $Berhasil_q3) {
            mysqli_commit($koneksi);
            $a = ('detail_1=1&detail_2=' . $IdGlHd_New);
            $response = array(
                'status' => 'sukses',
                'pesan' => $a
            );
        } else {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 3. <br> 交易失败。请重试。',
    );
}
/*

*/


echo json_encode($response);
