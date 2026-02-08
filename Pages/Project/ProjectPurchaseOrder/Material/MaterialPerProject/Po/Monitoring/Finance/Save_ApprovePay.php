<?php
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//settting coa
$Coa_Cogs = '50001002';
$Coa_PpnMasukan = '10009100';
$Coa_PpnKeluaran = '20004002';
$Coa_HutangPpn = '20004004';
$Coa_Hutang_Usaha = '20001000';
$Coa_HutangPph = '20004001';
$Coa_DptoVendor = '10008000';
$Coa_Gr = '10007999';
$Coa_Misc = '60004005';
$Coa_RecWht = '10009101';
$Coa_Persediaan = '10007000';


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormApprovePay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));

//konten
$TotalTagihan_Finance_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_Finance_FormApprovePay']));
$TotalTagihan_Finance_FormApprovePay1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_Finance_FormApprovePayKotor), ".,");
$TotalTagihan_Finance_FormApprovePayBersih = trim(preg_replace("/[,]/", ".", $TotalTagihan_Finance_FormApprovePay1), ".,");


$IdMaterialPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMaterialPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormApprovePay']));

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovePay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprovePay']));

$IdTaskHd_Finance_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_Finance_FormApprovePay']));
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormApprovePay']));

$KetGlHd = 'Invoice Matching ' . $InvNo_FormApprovePay;

$TypePayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TypePayment_FormApprovePay']));


$TotalPpn_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn_FormApprovePay']));
$TotalPph_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalPph_FormApprovePay']));
$DppCost_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['DppCost_FormApprovePay']));
$TotalDpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp_FormApprovePay']));
$Misc_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['Misc_FormApprovePay']));


//=============> FROM MATCHING
if ($TypePayment_FormApprovePay == 100) {
    //JOURNAL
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

        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '" . date('Y-m-d') . "', '$IdPoHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                    ");

        //PPN
        if ($TotalPpn_FormApprovePay > 0) {
            $qGlDt1 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_PpnMasukan', '$IdProjectDefault', 'D', '$TotalPpn_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                    ");
        } else {
            $qGlDt1 = true;
        }


        //PPH
        if ($TotalPph_FormApprovePay > 0) {
            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_RecWht', '$IdProjectDefault', 'D', '$TotalPph_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt2 = true;
        }

        //Cost
        if ($DppCost_FormApprovePay > 0) {
            $q101 = mysqli_query($koneksi, "SELECT
                                            tr_po_cost_dt.JumlahKotor,
                                            ms_general_cost.KdCoaDetail AS CoaCost,
                                            tr_po_hd.TotalDppCost
                                        FROM
                                            tr_po_cost_dt,
                                            ms_general_cost,
                                            tr_po_hd
                                        WHERE
                                            tr_po_cost_dt.IdPoHd = '$IdPoHd' AND
                                            tr_po_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost AND
                                            tr_po_hd.IdPoHd = tr_po_cost_dt.IdPoHd
                                        ");
            $JumlahData_q101 = mysqli_num_rows($q101);
            $Berhasil_qGlDt3 = true;

            while ($data_q101 = mysqli_fetch_assoc($q101)) {
                $CoaCost = $data_q101['CoaCost'];
                $JumlahKotor = $data_q101['JumlahKotor'];
                $TotalDppCost  = $data_q101['TotalDppCost'];

                $Rasio = $JumlahKotor / $TotalDppCost;
                $NilaiCostSatuan =  $Rasio * $DppCost_FormApprovePay;

                $qGlDt3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$CoaCost', '$IdProjectDefault', 'D', '$NilaiCostSatuan', '$IdPoHd', '$KetGlHd', 0)
                                                ");
                if (!$qGlDt3) {
                    $Berhasil_qGlDt3 = false;
                    break;
                }
            }
        } else {
            $Berhasil_qGlDt3 = true;
        }


        //misc
        if ($Misc_FormApprovePay > 0) {
            $qGlDt4 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'D', '$Misc_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                        ");
        } else if ($Misc_FormApprovePay < 0) {
            $qGlDt4 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'C', '" . (0 - $Misc_FormApprovePay) . "', '$IdPoHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt4 = true;
        }


        //GR
        $q102 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_gl_dt.NilaiDt) AS NilaiDtGr
                                    FROM
                                        tr_gr_hd,
                                        tr_gl_hd,
                                        tr_gl_dt
                                    WHERE
                                        tr_gr_hd.IdPayment = '$IdMaterialPayment_FormApprovePay' AND
                                        tr_gr_hd.IdGrHd =  tr_gl_hd.NoRef AND
                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                        tr_gl_dt.KdCoaDetail = '$Coa_Gr'
                                ");
        $data_q102 = mysqli_fetch_assoc($q102);
        //$NilaiDtGr = $data_q102['NilaiDtGr'];
        $NilaiDtGr = $data_q102['NilaiDtGr'] ?? 0;

        $SelisihPersediaanCek = $TotalDpp_FormApprovePay - $NilaiDtGr;

        if ($SelisihPersediaanCek < 0) {
            $SelisihPersediaan = 0 - $SelisihPersediaanCek;
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Persediaan', '$IdProjectDefault', 'C', '$SelisihPersediaan', '$IdPoHd', '$KetGlHd', 0)
                                        ");
        } else if ($SelisihPersediaanCek > 0) {
            $SelisihPersediaan = $SelisihPersediaanCek;
            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Persediaan', '$IdProjectDefault', 'D', '$SelisihPersediaan', '$IdPoHd', '$KetGlHd', 0)
                                        ");
        } else {
            $qGlDt5 = true;
        }

        //Journla
        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdPoHd', '$KetGlHd', 0)
                                        ");

        //Total Hutang
        $TotalHutang = $TotalPpn_FormApprovePay + $TotalPph_FormApprovePay + $DppCost_FormApprovePay + $Misc_FormApprovePay + $SelisihPersediaanCek + $NilaiDtGr;
        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Hutang_Usaha', '$IdProjectDefault', 'C', '$TotalHutang', '$IdPoHd', '$KetGlHd', 0)
                                        ");

        //Allocate hutang to dp
        $qGlDt8 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Hutang_Usaha', '$IdProjectDefault', 'D', '$TotalTagihan_Finance_FormApprovePayBersih', '$IdPoHd', '$KetGlHd', 0)
                                        ");

        $qGlDt9 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_DptoVendor', '$IdProjectDefault', 'C', '$TotalTagihan_Finance_FormApprovePayBersih', '$IdPoHd', '$KetGlHd', 0)
                                        ");

        //tr_material_payment   b --> d
        $q103 = mysqli_query($koneksi, "UPDATE
                                            tr_material_payment
                                        SET
                                            StatusMaterialPay = 'd',
                                            ApproveBy = '$UserId',
                                            ApproveDate = now()
                                        WHERE
                                            StatusMaterialPay= 'b' AND
                                            IdMaterialPayment = '$IdMaterialPayment_FormApprovePay'
                                        ");

        if ($qGlHd && $qGlDt1 && $qGlDt2 && $Berhasil_qGlDt3 && $qGlDt4 && $qGlDt5 && $qGlDt6 && $qGlDt7 && $qGlDt8 && $qGlDt9 && $q103) {
            mysqli_commit($koneksi);
            ob_start();
            include "../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Payment approved successfully <br> 付款批准成功',
                'html' => $html
            );
        } else {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试 ',
            );
        }
    } 
    
    catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试 ',
        );
    }
    
    /*
    catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);

        $response = array(
            'status' => 'gagal',
            'pesan' =>
                '<b>Database Error</b><br>' .
                'Message: ' . $e->getMessage() . '<br>' .
                'Code: ' . $e->getCode() . '<br>' .
                'File: ' . $e->getFile() . '<br>' .
                'Line: ' . $e->getLine()
        );
        
    }
    */

}

//selain matching
else {
    if ($IdProjectDefault != '' and  $IdPoHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdMaterialPayment_FormApprovePay != '' and $IdSupplier_FormApprovePay != '') {
        if ($IdTaskHd == $IdTaskHd_Finance_FormApprovePay) {
            //cek status tr_material_payment == b
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_material_payment.StatusMaterialPay,
                                                tr_po_hd.Ppn AS IdPpn,
                                                tr_po_hd.PphId AS IdPph,
                                                tr_material_payment.NilaiDpOffset
                                            FROM
                                                tr_material_payment,
                                                tr_po_hd
                                            WHERE
                                                tr_material_payment.IdPoHd = '" . $IdPoHd . "' AND
                                                tr_material_payment.IdMaterialPayment = '" . $IdMaterialPayment_FormApprovePay . "' AND
                                                tr_material_payment.IdPoHd = tr_po_hd.IdPoHd 
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusMaterialPay = $data_q1['StatusMaterialPay'];
            $IdPpn = $data_q1['IdPpn'];
            $IdPph = $data_q1['IdPph'];

            $NilaiDpOffset = $data_q1['NilaiDpOffset'];

            if ($StatusMaterialPay == 'b') {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);
                try {




                    //update tr_material_payment
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_material_payment
                                            SET
                                                StatusMaterialPay = 'c',
                                                ApproveBy = '" . $UserId . "',
                                                ApproveDate = now()
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdMaterialPayment = '" . $IdMaterialPayment_FormApprovePay . "'  AND
                                                StatusMaterialPay = 'b'
                                            ");

                    //update tr_finance_invtagihan   a --> b
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'b'
                                                WHERE
                                                    StatusFinInvTag = 'a' AND
                                                    IdTransaksi = '" . $IdPoHd . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND 
                                                    IdSupplier = '" . $IdSupplier_FormApprovePay . "' AND
                                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                                    TotalInv = '" . $TotalTagihan_Finance_FormApprovePayBersih . "'
                                            ");

                    //Single payment
                    if ($TypePayment_FormApprovePay == 1) {
                        //JOURNAL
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


                        //Header
                        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_gl_hd
                                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                                    VALUES
                                                                    ('$IdGlHd', '" . date('Y-m-d') . "', '$IdPoHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                                ");

                        //PPN
                        if ($TotalPpn_FormApprovePay > 0) {
                            $qGlDt1 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_PpnMasukan', '$IdProjectDefault', 'D', '$TotalPpn_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                    ");
                        } else {
                            $qGlDt1 = true;
                        }

                        //PPH
                        if ($TotalPph_FormApprovePay > 0) {
                            $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_RecWht', '$IdProjectDefault', 'D', '$TotalPph_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                        ");
                        } else {
                            $qGlDt2 = true;
                        }

                        //Cost
                        if ($DppCost_FormApprovePay > 0) {
                            $q101 = mysqli_query($koneksi, "SELECT
                                                                        tr_po_cost_dt.JumlahKotor,
                                                                        ms_general_cost.KdCoaDetail AS CoaCost,
                                                                        tr_po_hd.TotalDppCost
                                                                    FROM
                                                                        tr_po_cost_dt,
                                                                        ms_general_cost,
                                                                        tr_po_hd
                                                                    WHERE
                                                                        tr_po_cost_dt.IdPoHd = '$IdPoHd' AND
                                                                        tr_po_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost AND
                                                                        tr_po_hd.IdPoHd = tr_po_cost_dt.IdPoHd
                                                                    ");
                            $JumlahData_q101 = mysqli_num_rows($q101);
                            $Berhasil_qGlDt3 = true;

                            while ($data_q101 = mysqli_fetch_assoc($q101)) {
                                $CoaCost = $data_q101['CoaCost'];
                                $JumlahKotor = $data_q101['JumlahKotor'];
                                $TotalDppCost  = $data_q101['TotalDppCost'];

                                $Rasio = $JumlahKotor / $TotalDppCost;
                                $NilaiCostSatuan =  $Rasio * $DppCost_FormApprovePay;

                                $qGlDt3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$CoaCost', '$IdProjectDefault', 'D', '$NilaiCostSatuan', '$IdPoHd', '$KetGlHd', 0)
                                                ");
                                if (!$qGlDt3) {
                                    $Berhasil_qGlDt3 = false;
                                    break;
                                }
                            }
                        } else {
                            $Berhasil_qGlDt3 = true;
                        }

                        //misc
                        if ($Misc_FormApprovePay > 0) {
                            $qGlDt4 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_gl_dt
                                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                            VALUES
                                                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'D', '$Misc_FormApprovePay', '$IdPoHd', '$KetGlHd', 0)
                                                                        ");
                        } else if ($Misc_FormApprovePay < 0) {
                            $qGlDt4 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_gl_dt
                                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                            VALUES
                                                                            ('$IdGlHd', '$Coa_Misc', '$IdProjectDefault', 'C', '" . (0 - $Misc_FormApprovePay) . "', '$IdPoHd', '$KetGlHd', 0)
                                                                        ");
                        } else {
                            $qGlDt4 = true;
                        }

                        //Dp offset
                        if ($NilaiDpOffset < 0) {
                            $qGlDt8 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_gl_dt
                                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                        VALUES
                                                                        ('$IdGlHd', '$Coa_DptoVendor', '$IdProjectDefault', 'C', '" . (0 - $NilaiDpOffset) . "', '$IdPoHd', '$KetGlHd', 0)
                                                                    ");
                        } else {
                            $qGlDt8 = true;
                        }


                        //selisih jurnal GR item vs dpp item inv inputan
                        $q102 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_gl_dt.NilaiDt) AS NilaiDtGr
                                                    FROM
                                                        tr_gr_hd,
                                                        tr_gl_hd,
                                                        tr_gl_dt
                                                    WHERE
                                                        tr_gr_hd.IdPayment = '$IdMaterialPayment_FormApprovePay' AND
                                                        tr_gr_hd.IdGrHd =  tr_gl_hd.NoRef AND
                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                        tr_gl_dt.KdCoaDetail = '$Coa_Gr'
                                                ");
                        $data_q102 = mysqli_fetch_assoc($q102);
                        $NilaiDtGr = $data_q102['NilaiDtGr'];

                        $SelisihPersediaanCek = $TotalDpp_FormApprovePay - $NilaiDtGr;
                        //1100-936.936,94 = -

                        if ($SelisihPersediaanCek < 0) {
                            $SelisihPersediaan = 0 - $SelisihPersediaanCek;
                            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_gl_dt
                                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                            VALUES
                                                                            ('$IdGlHd', '$Coa_Persediaan', '$IdProjectDefault', 'C', '$SelisihPersediaan', '$IdPoHd', '$KetGlHd', 0)
                                                                        ");
                        } else if ($SelisihPersediaanCek > 0) {
                            $SelisihPersediaan = $SelisihPersediaanCek;
                            $qGlDt5 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_gl_dt
                                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                        VALUES
                                                                        ('$IdGlHd', '$Coa_Persediaan', '$IdProjectDefault', 'D', '$SelisihPersediaan', '$IdPoHd', '$KetGlHd', 0)
                                                                    ");
                        } else {
                            $qGlDt5 = true;
                        }

                        $qGlDt6 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_gl_dt
                                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                    VALUES
                                                                    ('$IdGlHd', '$Coa_Gr', '$IdProjectDefault', 'D', '$NilaiDtGr', '$IdPoHd', '$KetGlHd', 0)
                                                                ");


                        //Total Hutang
                        $TotalHutang = $TotalPpn_FormApprovePay + $TotalPph_FormApprovePay + $DppCost_FormApprovePay + $Misc_FormApprovePay + $SelisihPersediaanCek + $NilaiDtGr + $NilaiDpOffset;
                        $qGlDt7 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_gl_dt
                                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                    VALUES
                                                                    ('$IdGlHd', '$Coa_Hutang_Usaha', '$IdProjectDefault', 'C', '$TotalHutang', '$IdPoHd', '$KetGlHd', 0)
                                                                ");
                    }

                    //DP
                    else if ($TypePayment_FormApprovePay == 2) {
                        $qGlHd = true;
                        $qGlDt1 = true;
                        $qGlDt2 = true;
                        $Berhasil_qGlDt3 = true;
                        $qGlDt4 = true;
                        $qGlDt5 = true;
                        $qGlDt6 = true;
                        $qGlDt7 = true;
                        $qGlDt8 = true;
                    }

                    if ($q2 && $q3 &&  $qGlHd &&  $qGlDt1 &&  $qGlDt2 &&  $Berhasil_qGlDt3 &&  $qGlDt4 &&  $qGlDt5 &&  $qGlDt6 &&  $qGlDt7 &&  $qGlDt8) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_MonitoringMaterial.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                Approval Berhasil',
                            'html' => $html
                        );

                        //
                    } else {
                        mysqli_rollback($koneksi);
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 11 . <br> 交易失败。请重试 ',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Task yang ada pilih tidak sesuai dengan task yang anda Approve !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
}

echo json_encode($response);
