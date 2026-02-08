<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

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

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));

//content
$IdReturBillHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdReturBillHd']));
$LanjutFp = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutFp']));
$IdTaxHd  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));

$IdPpn  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$IdPph  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));
$InvNo  = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));

$LanjutPph  = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutPph']));
$IdPphHd  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPphHd'])); //idTaxHd yang pph

$IdSupplier  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//setting
$KetGlHd = $InvNo . '/RETURN';
$KdCoa_VatIn = '10009100';
$KdCoa_Wht = '20004001';


//$KdCoa_Prov = '60004008';
$KdCoa_Prov = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaDetailRetur']));

if ($IdMvb && $IdReturBillHd && $LanjutFp && $KdCoa_Prov) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_returbill_hd.StatusReturBill,
                                        tr_returbill_hd.RtrDate,
                                        tr_returbill_hd.TotalPpn,
                                        tr_returbill_hd.TotalDpp,
                                        tr_returbill_hd.TotalDppNilaiLain,
                                        tr_returbill_hd.TotalPph,
                                        tr_returbill_hd.TotalInv
                                    FROM
                                        tr_returbill_hd
                                    WHERE
                                        tr_returbill_hd.IdMvb = '$IdMvb' AND
                                        tr_returbill_hd.IdReturBillHd  = '$IdReturBillHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusReturBill = $data_q1['StatusReturBill'];
    $RtrDate = $data_q1['RtrDate'];
    $TotalPpn = $data_q1['TotalPpn'];
    $TotalDpp  = $data_q1['TotalDpp'];
    $TotalDppNilaiLain = $data_q1['TotalDppNilaiLain'];
    $TotalPph = $data_q1['TotalPph'];
    $TotalInv = $data_q1['TotalInv'];

    if ($StatusReturBill == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //========> FAKTUR PAJAK
            //faktur pakjak sudah dilaporkan ==> retur faktur pajak
            if ($LanjutFp == 'A') {
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                            VALUES
                                                            ('0', '$RtrDate', '$IdPpn', 'i', '$InvNo/R', '" . (0 - $TotalPpn) . "', '0', '$IdMvb', 'a', '$UserId', now(), '" . (0 - $TotalDpp) . "', '" . (0 - $TotalDppNilaiLain) . "')
                                                    ");
            }

            //faktur pajak belum dilaporkan ==> void yang lama
            else if ($LanjutFp == 'B') {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'v'
                                                WHERE
                                                    StatusTaxHd = 'b' AND
                                                    IdTaxHd = '$IdTaxHd'
                                            ");
            }

            //faktur pajak belum diposting ==> hapus yang lama
            else if ($LanjutFp == 'C') {
                $q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_tax_hd
                                                WHERE
                                                    StatusTaxHd = 'a' AND
                                                    IdTaxHd = '$IdTaxHd'
                                            ");
            }

            //ada ppn tapi faktu pajak belum diinput
            else if ($LanjutFp == 'D') {
                $q2 = true;
            }

            //tidak ada faktur poakak == no PPN 
            else if ($LanjutFp == 'E') {
                $q2 = true;
            }


            //=========> PPH
            //pph belum dilaporkan ==> void
            if ($LanjutPph == 'M') {
                $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'v'
                                                WHERE
                                                    StatusTaxHd = 'a' AND
                                                    IdTaxHd = '$IdPphHd'
                                            ");
            }

            //pph sudah dilaporkan ==> retur pph
            else if ($LanjutPph == 'N') {
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0', '$RtrDate', '$IdPph', 'i', '$InvNo/R', '" . (0 - $TotalPph) . "', '0', '$IdMvb', 'a', '$UserId', now(), '" . (0 - $TotalDpp) . "', '" . (0 - $TotalDppNilaiLain) . "')
                                                ");
            }
            else {
                $q3 = true;
            }

            /*
            //pph belum diinput
            else if ($LanjutPph == 'N') {
                $q3 = true;
            }

            //transasi non pph
            else if ($LanjutPph == 'N') {
                $q3 = true;
            }
            */

            //JJOURNAL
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

            //JOURNAL HEADER
            $q4 = mysqli_query($koneksi, "INSERT INTO
                                    tr_gl_hd
                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                    VALUES
                                    ('$IdGlHd', '$RtrDate', '$IdMvb', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                ");

            //JOURNAL DETAIL
            $Berhasil_q6 = true;
            $q5 = mysqli_query($koneksi, "SELECT
                                                tr_returbill_dt.IdReturBillDt,
                                                tr_returbill_dt.KdCoaDetail,
                                                tr_returbill_dt.NilaiDpp,
                                                tr_returbill_dt.NilaiPpn,
                                                tr_returbill_dt.NilaiPph
                                            FROM
                                                tr_returbill_dt
                                            WHERE
                                                tr_returbill_dt.IdReturBillHd = '$IdReturBillHd' 
                                        ");
            while ($data_q5 = mysqli_fetch_assoc($q5)) {
                $IdReturBillDt = $data_q5['IdReturBillDt'];
                $KdCoaDetail = $data_q5['KdCoaDetail'];
                $NilaiDpp = $data_q5['NilaiDpp'];

                $NilaiPpn = $data_q5['NilaiPpn'];
                $NilaiPph = $data_q5['NilaiPph'];


                $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaDetail', '$IdProjectDefault', 'C', '$NilaiDpp', '$IdMvb', '$KetGlHd', 0)
                                                ");

                if (!$q6) {
                    $Berhasil_q6 = false;
                    break;
                }
            }

            //PPN
            if ($TotalPpn > 0) {
                $q7 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoa_VatIn', '$IdProjectDefault', 'C', '$TotalPpn', '$IdMvb', '$KetGlHd', 0)
                                                ");
            } else {
                $q7 = true;
            }

            //PPH
            if ($NilaiPph < 0) {
                $q8 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoa_Wht', '$IdProjectDefault', 'D', '" . (0 - $TotalPph) . "', '$IdMvb', '$KetGlHd', 0)
                                                ");
            } else {
                $q8 = true;
            }

            //Prov
            $q8 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoa_Prov', '$IdProjectDefault', 'D', '$TotalInv', '$IdMvb', '$KetGlHd', 0)
                                                ");

            //==========> Retur bill
            $q9 = mysqli_query($koneksi, "UPDATE 
                                                tr_returbill_hd
                                            SET
                                                StatusReturBill = 'b',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                StatusReturBill = 'a' AND
                                                IdReturBillHd  = '$IdReturBillHd' AND
                                                IdMvb = '$IdMvb'
                                        ");

            //==========> INFLOW
            $q10 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_invoice_inflow
                                                    (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                    VALUES
                                                    ('$IdMvb', '$TotalInv', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$InvNo/R', '$RtrDate', '$RtrDate', 'RMB')
                                            ");

            //Last
            if ($q2 && $q3 && $q4 && $Berhasil_q6 && $q7 && $q8 && $q9 && $q10) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_DetailTransaksi.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been posted successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
                );

                echo '$q2 = ' . $q2 . '<br>';
                echo '$q3 = ' . $q3 . '<br>';
                echo '$q4 = ' . $q4 . '<br>';
                echo '$Berhasil_q6 = ' . $Berhasil_q6 . '<br>';
                echo '$q7 = ' . $q7 . '<br>';
                echo '$q8 = ' . $q8 . '<br>';
                echo '$q9 = ' . $q9 . '<br>';
                echo '$q10 = ' . $q10 . '<br>';
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. ' . $e->getMessage(),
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
