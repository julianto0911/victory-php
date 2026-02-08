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
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormApprovePay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprovePay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));  //fotm
$IdTaskHdAsal_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdAsal_FormApprovePay']));  //task asal

//konten
$TotalTagihan_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay']));
$TotalTagihan_FormApprovePayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormApprovePayKotor), ".,");
$TotalTagihan_FormApprovePay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormApprovePayKotor1), ".,");


$IdPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_FormApprovePay']));

$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApprovePay']));
$TelegramNotif_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovePay']));

$TipePembayaran_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormApprovePay']));
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormApprovePay']));

$PpnDiInv = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnTagihan']));

$InvDate = mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate']));
$Dpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));

$PphDiInv = mysqli_real_escape_string($koneksi, trim($_POST['a_PphTagihan']));
$PphDiInvPlus = 0 - $PphDiInv;

$Misc = mysqli_real_escape_string($koneksi, trim($_POST['a_Misc']));


//catatan : selalu yg diinv duluan baru dikurang yg di po

//setting coa
$Coa_DpToVendor = '10008000';
$Coa_HutangPph = '20004001';
$Coa_Gr = '10007999';
$Coa_PpnMasukan = '10009100';
$Coa_HutangUsaha = '20001000';
$Coa_Misc = '60004005';

$KetGlHd = 'Invoice Matching ' . $InvNo_FormApprovePay;

//=============> FROM MATCHING
if ($TipePembayaran_FormApprovePay == 100) {
    //============> AUTO NUMBER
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

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);
    try {
        //============> CREATE JOUTNAL HEADER
        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', '$IdSpkAlatbeliHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

        //============> JURNAL PPN
        if ($PpnDiInv > 0) {
            $qGlDt1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_PpnMasukan', '$IdProjectDefault', 'D', '$PpnDiInv', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt1 = true;
        }

        //============> JURNAL PPH
        if ($PphDiInv < 0) {
            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_HutangPph', '$IdProjectDefault', 'C', '$PphDiInvPlus', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");
        } else {
            $qGlDt2 = true;
        }

        //===========> JURNAL MISC
        $q102 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_gl_dt.NilaiDt) AS NilaiDtGr
                                        FROM
                                            tr_gr_alat_hd,
                                            tr_gl_hd,
                                            tr_gl_dt
                                        WHERE
                                            tr_gr_alat_hd.IdPayment = '$IdPayment_FormApprovePay' AND
                                            tr_gr_alat_hd.IdGrAlatHd  =  tr_gl_hd.NoRef AND
                                            tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                            tr_gl_dt.KdCoaDetail = '$Coa_Gr'
                                        ");
        $data_q102 = mysqli_fetch_assoc($q102);
        //$NilaiDtGr = $data_q102['NilaiDtGr'];
        $NilaiDtGr = $data_q102['NilaiDtGr'] ?? 0;

        $SelisihPersediaanCek = $Dpp_FormApprovePay - $NilaiDtGr + $Misc;

        if ($SelisihPersediaanCek < 0) {
            $SelisihPersediaan = 0 - $SelisihPersediaanCek;
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'C', '$SelisihPersediaan', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");
        } else if ($SelisihPersediaanCek > 0) {
            $SelisihPersediaan = $SelisihPersediaanCek;
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'D', '$SelisihPersediaan', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt5 = true;
        }

        //===========> GR
        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");

        //===========> Total Hutang
        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //===========>Mapping hutang ke dp
        $qGlDt9 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'D', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");

        $qGlDt8 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_DpToVendor', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");

        $q8 = mysqli_query($koneksi, "UPDATE
                                            tr_sewaalat_payment
                                        SET
                                            StatusSewaPay = 'd',
                                            ApproveBy = '$UserId',
                                            PostBy = '$UserId',
                                            PostDate = now(),
                                            ApproveDate = now()
                                        WHERE
                                            StatusSewaPay = 'b' AND
                                            IdSewaPayment = '$IdPayment_FormApprovePay'
                                    ");

        /*
        echo 'qGlHd = ' . $qGlHd . '<br>';
        echo 'qGlDt1 = ' . $qGlDt1 . '<br>';
        echo 'qGlDt2 = ' . $qGlDt2 . '<br>';
        echo 'qGlDt5 = ' . $qGlDt5 . '<br>';
        echo 'qGlDt6 = ' . $qGlDt6 . '<br>';
        echo 'qGlDt7 = ' . $qGlDt7 . '<br>';
        echo 'qGlDt9 = ' . $qGlDt9 . '<br>';
        echo 'qGlDt8 = ' . $qGlDt8 . '<br>';
        echo 'q8 = ' . $q8 . '<br>';
        */

        if ($qGlHd && $qGlDt1 && $qGlDt2 && $qGlDt5 && $qGlDt6 && $qGlDt7 && $qGlDt9 && $qGlDt8 && $q8) {
            mysqli_commit($koneksi);

            ob_start();
            include "../View_MonitoringBeli.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Payment matching approved successfully. <br> 付款匹配已成功批准',
                'html' => $html
            );
        } else {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
            );
        }
    } 
    
    
    catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 0. <br> 交易失败。请重试',
        );
    }
    
}


//dari single payment //try done
else if ($TipePembayaran_FormApprovePay == 2) {
    //============> AUTO NUMBER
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

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);
    try {
        //============> CREATE JOUTNAL HEADER
        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', '$IdSpkAlatbeliHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

        //============> JURNAL PPN
        if ($PpnDiInv > 0) {
            $qGlDt1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_PpnMasukan', '$IdProjectDefault', 'D', '$PpnDiInv', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt1 = true;
        }


        //============> JURNAL PPH
        if ($PphDiInv < 0) {
            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_HutangPph', '$IdProjectDefault', 'C', '$PphDiInvPlus', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");
        } else {
            $qGlDt2 = true;
        }

        //===========> JURNAL MISC
        $q102 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_gl_dt.NilaiDt) AS NilaiDtGr
                                        FROM
                                            tr_gr_alat_hd,
                                            tr_gl_hd,
                                            tr_gl_dt
                                        WHERE
                                            tr_gr_alat_hd.IdPayment = '$IdPayment_FormApprovePay' AND
                                            tr_gr_alat_hd.IdGrAlatHd  =  tr_gl_hd.NoRef AND
                                            tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                            tr_gl_dt.KdCoaDetail = '$Coa_Gr'
                                        ");
        $data_q102 = mysqli_fetch_assoc($q102);
        $NilaiDtGr = $data_q102['NilaiDtGr'];

        $SelisihPersediaanCek = $Dpp_FormApprovePay - $NilaiDtGr + $Misc;

        if ($SelisihPersediaanCek < 0) {
            $SelisihPersediaan = abs($SelisihPersediaanCek);
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'C', '$SelisihPersediaan', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");
        } else if ($SelisihPersediaanCek > 0) {
            $SelisihPersediaan = $SelisihPersediaanCek;
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'D', '$SelisihPersediaan', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt5 = true;
        }

        //===========> GR
        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                            ");

        //===========> Total Hutang
        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //===========> tr_sewaalat_payment b --> d
        $q8 = mysqli_query($koneksi, "UPDATE
                                            tr_sewaalat_payment
                                        SET
                                            StatusSewaPay = 'c',
                                            ApproveBy = '$UserId',
                                            PostBy = '$UserId',
                                            PostDate = now(),
                                            ApproveDate = now()
                                        WHERE
                                            StatusSewaPay = 'b' AND
                                            IdSewaPayment = '$IdPayment_FormApprovePay'
                                        ");

        //===========> tr_finance_invtagihan a --> b
        $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'b',
                                            ApproveBy = '$UserId',
                                            ApproveDate = now()
                                        WHERE
                                            StatusFinInvTag = 'a' AND
                                            IdTransaksi = '$IdSpkAlatbeliHd' AND
                                            IdTaskHd = '$IdTaskHd' AND
                                            IdSupplier = '$IdSupplier_FormApprovePay' AND
                                            IdProject = '$IdProjectDefault'
                                        ");

        if ($qGlHd && $qGlDt1 && $qGlDt2 && $qGlDt5 && $qGlDt6 && $qGlDt7 && $q8 && $q3) {
            mysqli_commit($koneksi);

            ob_start();
            include "../View_MonitoringBeli.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Matching berhasil diapprove',
                'html' => $html
            );
        } else {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
            );
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
        );
    }
}


//down payment
else {
    if ($IdTaskHd == $IdTaskHdAsal_FormApprovePay) {
        if ($IdProjectDefault != '' and  $IdSpkAlatbeliHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayment_FormApprovePay != '' and $IdSupplier_FormApprovePay != '') {
            //cek status tr_sewaalat_payment == b
            $q1 = mysqli_query($koneksi, "SELECT
                                                StatusSewaPay
                                            FROM
                                                tr_sewaalat_payment
                                            WHERE
                                                IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                IdSewaPayment = '" . $IdPayment_FormApprovePay . "'
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusUpahPay = $data_q1['StatusSewaPay'];

            if ($StatusUpahPay == 'b') {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);
                try {
                    //update tr_sewaalat_payment
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_sewaalat_payment
                                                SET
                                                    StatusSewaPay = 'c'
                                                WHERE
                                                    IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                    IdSewaPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                    StatusSewaPay = 'b'
                                                ");

                    $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_finance_invtagihan
                                                    SET
                                                        StatusFinInvTag = 'b',
                                                        ApproveBy = '$UserId',
                                                        ApproveDate = now()
                                                    WHERE
                                                        StatusFinInvTag = 'a' AND
                                                        IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                        IdTaskHd = '$IdTaskHd' AND
                                                        IdSupplier = '$IdSupplier_FormApprovePay' AND
                                                        IdProject = '$IdProjectDefault'
                                                    ");

                    if ($q2 && $q3) {
                        mysqli_commit($koneksi);
                        ob_start();
                        include "../View_MonitoringBeli.php";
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
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Task is not match !',
        );
    }
}

echo json_encode($response);
