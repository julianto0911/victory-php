<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');
include('../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 2;
$KeluarMasuk = 'K';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$CashBank_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_CashBank_Index']));
$IdCashBankDetail_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankDetail']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd'])); //V == vendorbill, C== customer, E==expense

//contetn
$IdNcbPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbPayment']));
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));
$IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsVoucher']));

if (isset($_POST['CheckDulu'])) {
    if ($AlasanVoid) {
        //===========> CEK STATUS tr_ncb_payment
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_ncb_payment.StatusNcbPayment,
                                        tr_ncb_payment.TglBayar
                                    FROM
                                        tr_ncb_payment
                                        JOIN tr_ncb_hd ON tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                    WHERE
                                        tr_ncb_payment.IdNcbPayment = '$IdNcbPayment'
                                ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusNcbPayment = $data_q1['StatusNcbPayment'];
        $TglBayar = $data_q1['TglBayar'];

        if ($StatusNcbPayment == 'b') {
            if ($CashBank_Index == 'bank') {
                $TglPeriode = date("m-Y", strtotime($TglBayar));

                $q100 = mysqli_query($koneksi, "SELECT
                                                        StatusRekonHd
                                                    FROM
                                                        tr_rekon_hd
                                                    WHERE
                                                        Periode = '$TglPeriode' AND
                                                        IdMsBank = '$IdCashBankDetail_Index'
                                                ");
                $data_q100 = mysqli_fetch_assoc($q100);
                $StatusRekonHd = $data_q100['StatusRekonHd'];

                if ($StatusRekonHd == 'c') {
                    $CekRekon = false;
                } else {
                    $CekRekon = true;
                }
            } else {
                $CekRekon = true;
            }

            if ($CekRekon) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    //===========> CREATE NOMOR JURNAL BARU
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
                    $IdGlHd_New = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                    //tgl jurnal asal untuk jurnal void
                    $q000 = mysqli_query($koneksi, "SELECT
                                                        tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                    FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        tr_gl_hd.IdtaskHd = '$IdNcbPayment' AND
                                                        tr_gl_hd.KetGlHd = '$IdNcbHd'
                                                    ");
                    $data_q000 = mysqli_fetch_assoc($q000);
                    $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];


                    //===> header jural void
                    $q3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$TglGlHd_Asal', '$IdMsVoucher', 'y', '$IdNcbHd', 'c', '$UserId', now(), '$UserId', now(), '$IdNcbPayment')
                                                ");

                    //===========> AMBIL JURNAL LAMA
                    $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_hd.IdGlHd AS IdGlHd_Old,
                                                    tr_gl_dt.KdCoaDetail AS KdCoaDetail_Old,
                                                    tr_gl_dt.IdGlDt AS IdGlDt_Old,
                                                    tr_gl_dt.Posisi AS Posisi_Old,
                                                    tr_gl_dt.NilaiDt AS NilaiDt_Old,
                                                    tr_gl_dt.IdProject AS IdProject_Old,
                                                    tr_gl_dt.NoRefDt AS NoRefDt_Old,
                                                    tr_gl_dt.KetGlDt AS KetGlDt_Old
                                                FROM
                                                    tr_gl_hd
                                                    JOIN tr_gl_dt ON tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                                WHERE
                                                    tr_gl_hd.IdtaskHd = '$IdNcbPayment' AND
                                                    tr_gl_hd.KetGlHd = '$IdNcbHd'
                                            ");

                    $Berhasil_q4 = true;
                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $IdGlHd_Old = $data_q2['IdGlHd_Old'];
                        $KdCoaDetail_Old = $data_q2['KdCoaDetail_Old'];
                        $IdGlDt_Old = $data_q2['IdGlDt_Old'];
                        $Posisi_Old = $data_q2['Posisi_Old'];
                        $NilaiDt_Old = $data_q2['NilaiDt_Old'];
                        $IdProject_Old = $data_q2['IdProject_Old'];
                        $NoRefDt_Old = $data_q2['NoRefDt_Old'];
                        $KetGlDt_Old =  $data_q2['KetGlDt_Old'];

                        if ($Posisi_Old == "D") {
                            $Posisi_New = 'C';
                        } else {
                            $Posisi_New = 'D';
                        }

                        $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd_New', '$KdCoaDetail_Old', '$IdProject_Old', '$Posisi_New', '$NilaiDt_Old', '$NoRefDt_Old', '$KetGlDt_Old', '$IdNcbPayment')
                                                    ");

                        if (!$q4) {
                            $Berhasil_q4 = false;
                            break;
                        }
                    }

                    //===========> AMBIL detail transnsaki $TipeTransHd == V
                    $Berhasil_q511 = true;
                    $Berhasil_q511_1 = true;
                    $Berhasil_q511_2 = true;

                    $q5 = mysqli_query($koneksi, "SELECT
                                                    tr_ncb_dt.TipeTrans AS TipeTrans_Dt,
                                                    tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Dt
                                                FROM
                                                    tr_ncb_dt
                                                WHERE
                                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd'
                                            ");

                    while ($data_q5 = mysqli_fetch_assoc($q5)) {
                        $TipeTrans_Dt = $data_q5['TipeTrans_Dt'];
                        $NoDetailTrans_Dt = $data_q5['NoDetailTrans_Dt'];

                        //vendor bills
                        if ($TipeTrans_Dt == 'V') {
                            $q51 = mysqli_query($koneksi, "SELECT
                                                            tr_finance_invtagihan.IdTransaksi AS IdTransaksi_DtTrans,
                                                            tr_finance_invtagihan.TypeTransaksiFinInvTag AS TipeTrans_DtTrans,
                                                            tr_finance_invtagihan.IdTaskHd AS IdPayTask
                                                        FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            tr_finance_invtagihan.IdFinInvTag  = '$NoDetailTrans_Dt'
                                                        ");
                            $data_q51 = mysqli_fetch_assoc($q51);
                            $IdTransaksi_DtTrans = $data_q51['IdTransaksi_DtTrans'];
                            $TipeTrans_DtTrans = $data_q51['TipeTrans_DtTrans'];
                            $IdPayTask = $data_q51['IdPayTask'];

                            //MVB MANUAL BILLS
                            if ($TipeTrans_DtTrans == 'MVB') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_manualbill
                                                            SET
                                                                StatusMvb = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusMvb = 'd' AND
                                                                IdMvb = '$IdTransaksi_DtTrans' 
                                                            ");

                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //5000 SEWA ALAT, BELI ALAT, MAINTAIN ALAT
                            if ($TipeTrans_DtTrans == 'MA1' or $TipeTrans_DtTrans == 'MA2' or $TipeTrans_DtTrans == 'SW1' or $TipeTrans_DtTrans == 'SW2' or $TipeTrans_DtTrans == 'BL1' or $TipeTrans_DtTrans == 'BL2') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_sewaalat_payment
                                                            SET
                                                                StatusSewaPay = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusSewaPay = 'd' AND
                                                                IdSpkSewaHd = '$IdTransaksi_DtTrans' AND
                                                                IdTaskHd = '$IdPayTask'
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //2000 MATERIAL
                            if ($TipeTrans_DtTrans == 'MPO') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_material_payment
                                                            SET
                                                                StatusMaterialPay = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusMaterialPay = 'd' AND
                                                                IdPoHd = '$IdTransaksi_DtTrans' AND
                                                                IdTaskHd = '$IdPayTask'
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //3000 SPS dp retensi
                            if ($TipeTrans_DtTrans == 'SPS') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_subkon_payment
                                                            SET
                                                                StatusSubPay = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusSubPay in ('d','z') AND
                                                                IdSpkSubkonHd = '$IdTransaksi_DtTrans' AND
                                                                IdTaskHd = '$IdPayTask'
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //3000 SOS Opname
                            if ($TipeTrans_DtTrans == 'SOS') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_subkon_payment
                                                            SET
                                                                StatusSubPay = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusSubPay in ('d') AND
                                                                IdSpkSubkonHd = '$IdTransaksi_DtTrans' AND
                                                                IdTaskHd = '$IdPayTask'
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //4000 mandoran U01, U02, U03, U04
                            if ($TipeTrans_DtTrans == 'U01' or $TipeTrans_DtTrans == 'U02' or $TipeTrans_DtTrans == 'U03' or $TipeTrans_DtTrans == 'U04') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_upah_payment
                                                            SET
                                                                StatusUpahPay = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusUpahPay in ('d') AND
                                                                IdSpkUpahHd = '$IdTransaksi_DtTrans' AND
                                                                IdTaskHd = '$IdPayTask'
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //2000 return
                            if ($TipeTrans_DtTrans == 'MPR') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_materialretur_payment
                                                            SET
                                                                StatusMatReturPayment = 'c',
                                                                NoRefBayar = null
                                                            WHERE
                                                                StatusMatReturPayment in ('d') AND
                                                                IdPoReturHd = '$IdTransaksi_DtTrans' 
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //PPH
                            if ($TipeTrans_DtTrans == 'PPH') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_tax_pph_hd
                                                            SET
                                                                StatusTaxPphHd = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusTaxPphHd in ('d') AND
                                                                IdTaxPphHd = '$IdTransaksi_DtTrans' 
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //PPN
                            if ($TipeTrans_DtTrans == 'PPN') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_tax_vat_hd
                                                            SET
                                                                StatusTaxVatHd = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusTaxVatHd in ('d') AND
                                                                IdTaxVatHd = '$IdTransaksi_DtTrans' 
                                                            ");
                                $q511_1 = true;
                                $q511_2 = true;
                            }

                            //PPO
                            if ($TipeTrans_DtTrans == 'PPO') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim_payment
                                                                SET
                                                                    StatusPrelimPay = 'c',
                                                                    NoReffBayar = null
                                                                WHERE
                                                                    StatusPrelimPay = 'd' AND
                                                                    IdPrelimHd = '$IdTransaksi_DtTrans' AND
                                                                    IdTaskHd = '$IdPayTask'
                                                                ");

                                $q511_1 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim_request_hd
                                                                SET
                                                                    StatusPrelimReqHd = 'b'
                                                                WHERE
                                                                    IdPrelimReqHd = '$IdTransaksi_DtTrans' AND
                                                                    StatusPrelimReqHd = 'e'
                                                                ");

                                $q511_2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim
                                                                SET
                                                                    StatusTrPrelim = 'g'
                                                                WHERE
                                                                    StatusTrPrelim = 'h' AND
                                                                    IdPrelimReqHd = '$IdTransaksi_DtTrans'
                                                            ");
                            }

                            //2000 dpo
                            if ($TipeTrans_DtTrans == 'DPO') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_dpo_reim_hd
                                                            SET
                                                                StatusDpoReimHd = 'c',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusDpoReimHd = 'e' AND
                                                                IdDpoReimHd  = '$IdTransaksi_DtTrans' 
                                                            ");

                                $q511_1 = mysqli_query($koneksi, "UPDATE
                                                                    tr_dpo_1
                                                                SET
                                                                    StatusDpo1 = 'g'
                                                                WHERE
                                                                    StatusDpo1 = 'h' AND
                                                                    IdDpoReimHd   = '$IdTransaksi_DtTrans' 
                                                                ");
                                $q511_2 = true;
                            }

                            //6000 KASBON PEL
                            if ($TipeTrans_DtTrans == 'PEL') {
                                $q511 = mysqli_query($koneksi, "UPDATE
                                                                tr_employee_loan_dt
                                                            SET
                                                                StatusLoanDt = 'd',
                                                                NoReffBayar = null
                                                            WHERE
                                                                StatusLoanDt = 'e' AND
                                                                IdLoanHd  = '$IdTransaksi_DtTrans' 
                                                            ");

                                $q511_1 = mysqli_query($koneksi, "DELETE FROM
                                                                    rpt_emploan
                                                                WHERE
                                                                    KeluarMasuk = 'H' AND
                                                                    NoReffHutang = '$IdTransaksi_DtTrans' AND
                                                                    NoReffBayar = '$IdNcbHd'
                                                            ");
                                $q511_2 = true;
                            }
                        }

                        //selain vendor bills
                        else {
                            $q511 = true;
                            $q511_1 = true;
                            $q511_2 = true;
                        }


                        //validasi $Berhasil_q511
                        if (!$q511) {
                            $Berhasil_q511 = false;
                            break;
                        }
                        if (!$q511_1) {
                            $Berhasil_q511_1 = false;
                            break;
                        }
                        if (!$q511_2) {
                            $Berhasil_q511_2 = false;
                            break;
                        }
                    }


                    //===========> tr_ncb_hd ---> V
                    $q6 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = 'c' 
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND
                                                    StatusNcbHd in('d','e')
                                            ");

                    //===========> tr_ncb_payment ---> v
                    $q7 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_payment
                                                SET
                                                    StatusNcbPayment = 'v'
                                                WHERE
                                                    StatusNcbPayment = 'b' AND
                                                    IdNcbPayment = '$IdNcbPayment' AND
                                                    IdNcbHd = '$IdNcbHd'
                                            ");

                    //===========> tr_void
                    $q8 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_void
                                                    (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, NoVoucher, EffectOfDatabase, IdUnik)
                                                    VALUES
                                                    ('$UserId',now(),'$AlasanVoid','NCB','$IdNcbHd','$IdMsVoucher','28', '$IdNcbPayment')
                                            ");

                    if ($q3 && $Berhasil_q4 && $Berhasil_q511 && $Berhasil_q511_1 && $Berhasil_q511_2 && $q6 && $q7 && $q8) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../AddNewOutflow_View.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Transaction has been voided successfully',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction cannot be canceled because the bank has already been reconciled. <br>Please unlock the reconciliation first before continuing',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Alasan void harus diisi',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Checklist pernyataan dulu',
    );
}

echo json_encode($response);
