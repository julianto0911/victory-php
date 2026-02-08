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
$IdSpkSewaHd = $IdSpkAlatbeliHd;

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

$PpnDiInv = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnTagihan'])); //ppn
$InvDate = mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate']));
$Dpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));   //GR

$Misc = mysqli_real_escape_string($koneksi, trim($_POST['a_Misc']));
$PphTagihan = mysqli_real_escape_string($koneksi, trim($_POST['a_PphTagihan']));
$PphDiInvPlus = 0 - $PphTagihan;

//catatan : selalu yg diinv duluan baru dikurang yg di po
$KetGlHd = 'Invoice Matching ' . $InvNo_FormApprovePay;

//setting coa
$Coa_DpToVendor = '10008000';
$Coa_HutangPph = '20004001';
$Coa_Gr = '10007999';
$Coa_PpnMasukan = '10009100';
$Coa_HutangUsaha = '20001000';
$Coa_Misc = '60004005';

/*
echo 'IdSpkAlatbeliHd = ' . $IdSpkAlatbeliHd . '<br>';
echo 'IdPayment_FormApprovePay = ' . $IdPayment_FormApprovePay . '<br>';
echo 'Coa_PpnMasukan = ' . $Coa_PpnMasukan . '<br>';


echo 'Dpp_FormApprovePay = ' . $Dpp_FormApprovePay . '<br>';
echo 'PpnDiInv = ' . $PpnDiInv . '<br>';
echo 'PphTagihan = ' . $PphTagihan . '<br>';
*/

//dari matcbhing
if ($TipePembayaran_FormApprovePay == 100) {
    //new auto number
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
        //new auto number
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

        //================================================> CREATE JOUTNAL HEADER
        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '" . date('Y-m-d') . "', '$IdSpkAlatbeliHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                    ");


        //================================================> PPN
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

        //================================================> PPH
        if ($PphTagihan < 0) {
            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangPph', '$IdProjectDefault', 'C', '$PphDiInvPlus', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt2 = true;
        }

        //================================================> MISC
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
                                        tr_gl_dt.KdCoaDetail = '$Coa_Gr' AND
                                        tr_gr_alat_hd.StatusGrAlatHd != 'v'
                                    ");
        $data_q102 = mysqli_fetch_assoc($q102);
        $NilaiDtGr = $data_q102['NilaiDtGr'];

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

        //========================================> GR
        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //========================================> Total Hutang
        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //Mapping hutang ke dp
        $qGlDt8 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_DpToVendor', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                    ");
        $qGlDt9 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'D', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //================================================> tr_sewaalat_payment b --> d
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

        if ($qGlHd && $qGlDt1 && $qGlDt2 && $qGlDt5 && $qGlDt6 && $qGlDt7 && $qGlDt8 && $qGlDt9 && $q8) {
            mysqli_commit($koneksi);
            ob_start();
            include "../View_MonitoringSewa.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Payment matching approved successfully <br> 付款匹配已成功批准',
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
}


//dari single payment ==> ini DONE
else if ($TipePembayaran_FormApprovePay == 2) {
    //new auto number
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
        //================================================> CREATE JOUTNAL HEADER
        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '" . date('Y-m-d') . "', '$IdSpkAlatbeliHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                    ");

        //================================================> PPN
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

        //================================================> PPH
        if ($PphTagihan < 0) {
            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangPph', '$IdProjectDefault', 'C', '$PphDiInvPlus', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt2 = true;
        }


        //================================================> MISC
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

        //========================================> GR
        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //========================================> Total Hutang
        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_HutangUsaha', '$IdProjectDefault', 'C', '$TotalTagihan_FormApprovePay', '$IdSpkAlatbeliHd', '$KetGlHd', 0)
                                        ");

        //================================================> tr_sewaalat_payment b --> d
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

        //================================================> tr_finance_invtagihan a --> b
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
            include "../View_MonitoringSewa.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Payment matching approved successfully <br> 付款匹配已成功批准',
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
}


//DP DAN CICILAN TERMIN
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
                        include "../View_MonitoringSewa.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Payment matching approved successfully. 付款匹配已成功批准<br> ',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status sudah berubah !',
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
