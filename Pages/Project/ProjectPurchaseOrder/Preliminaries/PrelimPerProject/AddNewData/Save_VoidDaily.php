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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TglDoc  = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));
$IdTaskHdDetailKalender = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdDetail']));

$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));



//content
$IdVoucherHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdVoucherHd']));
$IdGlHd_Lama = mysqli_real_escape_string($koneksi, trim($_POST['a_IdGlHd']));
$IdTcb = mysqli_real_escape_string($koneksi, trim($_POST['a_Tcb']));

$IdTransaksi = "IdPrelimTgl/$IdPrelimTgl";

//echo 'Tcb = ' . $Tcb . '<br>';
//echo 'IdTransaksi = ' . $IdTransaksi . '<br>';

if ($IdVoucherHd && $IdGlHd_Lama && $IdPrelimTgl) {
    //cek status tr_prelim == f
    $q00 =  mysqli_query($koneksi, "SELECT
                                        tr_prelim.StatusTrPrelim
                                    FROM
                                        tr_prelim
                                    WHERE
                                        tr_prelim.IdPrelimTgl = '$IdPrelimTgl'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusTrPrelim = $data_q00['StatusTrPrelim'];


    if ($StatusTrPrelim == 'f') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b'
                                            WHERE
                                                IdTaskHd  = '$IdTaskHdDetailKalender' AND
                                                StatusTaskHd = 'c'
                                        ");


            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_finance_invtagihan
                                            SET
                                                StatusFinInvTag = 'v'
                                            WHERE
                                                IdVoucherHd = '$IdVoucherHd' AND
                                                StatusFinInvTag = 'd' AND
                                                IdTransaksi = '$IdTransaksi' AND
                                                InvNo = 'PPOPC'
                                        ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_finance_voucher_hd
                                            SET
                                                StatusVoucherHd = 'v'
                                            WHERE
                                                IdVoucherHd = '$IdVoucherHd' AND
                                                StatusVoucherHd = 'b' AND
                                                TypeVoucher = '3' 
                                        ");

            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_cashbank_hd
                                            SET
                                                StatusCashBank = 'v'
                                            WHERE
                                                IdTrCashBankHd = '$IdTcb' AND
                                                StatusCashBank = 'a' AND
                                                NoReferensi = '$IdTransaksi' AND
                                                IdReferensi = '$IdVoucherHd'
                                        ");

            $q5 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim
                                            SET
                                                StatusTrPrelim = 'e'
                                            WHERE
                                                IdPrelimTgl = '$IdPrelimTgl' AND
                                                StatusTrPrelim = 'f' AND
                                                IdProject = '$IdProject'
                                        ");

            $q6 = mysqli_query($koneksi, "UPDATE
                                                sys_voucher
                                            SET
                                                StatusVoucher = 'C'
                                            WHERE
                                                IdMsVoucher = '$IdVoucherHd' AND
                                                StatusVoucher = 'U' 
                                        ");

            //JURNAL Numbering
            $SetNoDoc = 'TGL';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);
            
            

            //HEADER ==> jadi tanggal document awal
            $q7 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglDoc', '$IdVoucherHd', 'y', '$IdTcb', 'c', '$UserId', now(), '$UserId', now(), '$IdTaskHdDetailKalender')
                                            ");

            //MENGAMBIL JURNAL LAMA
            $Berhasil_q8 = true;
            $q80 = mysqli_query($koneksi, "SELECT
                                                KdCoaDetail AS KdCoaDetail_Asal,
                                                IdProject AS IdProject_Asal,
                                                Posisi AS Posisi_Asal,
                                                NilaiDt AS NilaiDt_Asal,
                                                NoRefDt AS NoRefDt_Asal,
                                                KetGlDt AS KetGlDt_Asal,
                                                IdTaskHd AS IdTaskHd_Asal
                                            FROM
                                                tr_gl_dt
                                            WHERE
                                                tr_gl_dt.IdGlHd = '$IdGlHd_Lama'
                                        ");
            while ($data_q80 = mysqli_fetch_assoc($q80)) {
                $KdCoaDetail_Asal = $data_q80['KdCoaDetail_Asal'];
                $IdProject_Asal = $data_q80['IdProject_Asal'];
                $Posisi_Asal = $data_q80['Posisi_Asal'];
                $NilaiDt_Asal = $data_q80['NilaiDt_Asal'];
                $NoRefDt_Asal = $data_q80['NoRefDt_Asal'];
                $KetGlDt_Asal = $data_q80['KetGlDt_Asal'];
                $IdTaskHd_Asal = $data_q80['IdTaskHd_Asal'];

                if ($Posisi_Asal == 'D') {
                    $Posisi_Akhir = 'C';
                } else {
                    $Posisi_Akhir = 'D';
                }


                $q8 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaDetail_Asal', '$IdProject_Asal', '$Posisi_Akhir', '$NilaiDt_Asal', '$NoRefDt_Asal', '$KetGlDt_Asal', '$IdTaskHd_Asal')
                                            ");
                if (!$q8) {
                    $Berhasil_q8 = false;
                    break;
                }
            }

            /*
            if (!$q1) throw new Exception("Query q1 gagal: " . mysqli_error($koneksi));
            if (!$q2) throw new Exception("Query q2 gagal: " . mysqli_error($koneksi));
            if (!$q3) throw new Exception("Query q3 gagal: " . mysqli_error($koneksi));
            if (!$q4) throw new Exception("Query q4 gagal: " . mysqli_error($koneksi));
            if (!$q5) throw new Exception("Query q5 gagal: " . mysqli_error($koneksi));
            if (!$q6) throw new Exception("Query q6 gagal: " . mysqli_error($koneksi));
            if (!$q7) throw new Exception("Query q7 gagal: " . mysqli_error($koneksi));
            if (!$Berhasil_q8) throw new Exception("Query Berhasil_q8 gagal: " . mysqli_error($koneksi));
            */

            if ($q1 && $q2 && $q3 && $q4 && $q5 && $q6 && $q7 && $Berhasil_q8) {
                mysqli_commit($koneksi);

                ob_start();
                include "View_AddHarian.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been void successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again2. <br> 交易失败。请重试 ',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $e->getMessage(),
            ]);
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
