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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/MixFuncAll.php');
include('../../../../../../../../Function/DateTigaDigit.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//content
$IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturHd']));
$IdAlatReturPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturPayment']));
$InvReturNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturNo']));

//setting jurnal
$KdCoa_Prov = '60004008';
$KdCoa_VatIn = '10009100';
$KdCoa_Wht = '20004001';
$KetGlHd = 'PO Return ' . $IdSpkSewaHd;
$KdCoa_Ap = '20001000 ';

$IdSpkAlatbeliHd = $IdSpkSewaHd;

if ($IdAlatReturHd) {
    $q00 = mysqli_query($koneksi, "SELECT 
                                        tr_alatretur_payment.StatusAlatReturPayment,
                                        tr_alatretur_payment.TotalRetur,
                                        tr_spk_alatbeli_hd.IdSupplier,
                                        tr_alatretur_payment.InvReturDate,
                                        tr_alatretur_payment.TotalPpn,
                                        tr_alatretur_payment.TotalPph,
                                        tr_alatretur_payment.TotalRetur,
                                        tr_alatretur_payment.Solusi
                                    FROM
                                        tr_alatretur_payment
                                        JOIN tr_spk_alatbeli_hd ON tr_alatretur_payment.IdSpkHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd
                                    WHERE
                                        tr_alatretur_payment.IdAlatReturPayment   = '$IdAlatReturPayment'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusAlatReturPayment = $data_q00['StatusAlatReturPayment'];
    $TotalRetur = $data_q00['TotalRetur'];
    $IdSupplier = $data_q00['IdSupplier'];
    $InvReturDate  = $data_q00['InvReturDate'];

    $TotalPpn = $data_q00['TotalPpn'];
    $TotalPph = $data_q00['TotalPph'];

    $Solusi = $data_q00['Solusi'];

    $TotalReturMinus = 0 - $TotalRetur;



    if ($StatusAlatReturPayment == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            /* sebelum devi retur masalah ga muncul di pph
            if ($Solusi == 'Refund') {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_invoice_inflow
                                                    (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                    VALUES
                                                    ('$IdAlatReturHd', '$TotalRetur', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$InvReturNo', '$InvReturDate', '$InvReturDate', 'SPR')
                                            ");
            } else  if ($Solusi == 'Potong') {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('$IdAlatReturHd', '$InvReturNo', '$InvReturDate', '$InvReturDate', '$InvReturDate', '$TotalReturMinus', 'b', '$UserId', now(), '$IdTaskHd', '$IdSupplier', '$IdProjectDefault', 'MPR')
                                            ");
            }
            */

            if ($Solusi == 'Refund') {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_invoice_inflow
                                                    (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                    VALUES
                                                    ('$IdSpkSewaHd', '$TotalRetur', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$InvReturNo', '$InvReturDate', '$InvReturDate', 'SPR')
                                            ");
            } else  if ($Solusi == 'Potong') {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('$IdSpkSewaHd', '$InvReturNo', '$InvReturDate', '$InvReturDate', '$InvReturDate', '$TotalReturMinus', 'b', '$UserId', now(), '$IdTaskHd', '$IdSupplier', '$IdProjectDefault', 'MPR')
                                            ");
            }

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_alatretur_payment
                                            SET
                                                StatusAlatReturPayment = 'c',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                StatusAlatReturPayment = 'a' AND
                                                IdAlatReturPayment  = '$IdAlatReturPayment'
                                        ");

            //JURNAL NUMBER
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
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$InvReturDate', '$IdAlatReturHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");

            //COGS
            $Berhasil_qGlDt = true;
            $q3 = mysqli_query($koneksi, "SELECT
                                                tr_alat_retur_dt.IdSpkDt,
                                                tr_gr_alat_dt.KdCoaDetail,
                                                tr_alat_retur_dt.SubtotalDpp
                                            FROM
                                                tr_alat_retur_dt
                                                JOIN tr_gr_alat_dt ON tr_alat_retur_dt.IdSpkDt  = tr_gr_alat_dt.IdTransaksiDt
                                                JOIN tr_gr_alat_hd ON tr_gr_alat_dt.IdGrAlatHd = tr_gr_alat_hd.IdGrAlatHd
                                            WHERE
                                                tr_alat_retur_dt.IdAlatReturHd = '$IdAlatReturHd' AND
                                                tr_gr_alat_hd.IdPoHd = '$IdSpkSewaHd'
                                            GROUP BY
                                                tr_gr_alat_dt.IdTransaksiDt
                                        ");

            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                $IdSpkDt = $data_q3['IdSpkDt'];
                $KdCoaDetail = $data_q3['KdCoaDetail'];
                $SubtotalDpp = $data_q3['SubtotalDpp'];

                $qGlDt = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$KdCoaDetail', '$IdProjectDefault', 'C', '$SubtotalDpp', '$IdAlatReturHd', '$KetGlHd', 0)
                                        ");
                if (!$qGlDt) {
                    $Berhasil_qGlDt = false;
                    break;
                }
            }

            //PPN
            if ($TotalPpn > 0) {
                $qGlDt_Ppn = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_VatIn', '$IdProjectDefault', 'C', '$TotalPpn', '$IdAlatReturHd', '$KetGlHd', 0)
                                            ");
            } else {
                $qGlDt_Ppn = true;
            }

            //PPH
            if ($TotalPph < 0) {
                $qGlDt_Pph = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_Wht', '$IdProjectDefault', 'D', '" . (0 - $TotalPph) . "', '$IdAlatReturHd', '$KetGlHd', 0)
                                            ");
            } else {
                $qGlDt_Pph = true;
            }

            //PROV
            if ($Solusi == 'Refund') {
                $qGlDt_Prov = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_Prov', '$IdProjectDefault', 'D', '$TotalRetur', '$IdAlatReturHd', '$KetGlHd', 0)
                                            ");
            } else  if ($Solusi == 'Potong') {
                $qGlDt_Prov = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_Ap', '$IdProjectDefault', 'D', '$TotalRetur', '$IdAlatReturHd', '$KetGlHd', 0)
                                            ");
            }


            if ($q1 && $q2 && $Berhasil_qGlDt && $qGlHd && $qGlDt_Ppn && $qGlDt_Pph && $qGlDt_Prov) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_MonitoringBeli.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been approved successfully',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
    );
}

echo json_encode($response);
