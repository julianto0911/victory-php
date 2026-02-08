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

date_default_timezone_set('Asia/Jakarta');


//default
$IdPrelimReqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDpoReimHd'])); //IdDpoReimHd
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$TabWindow = 5;
$TabDpo = 2;

$a = ('detail_1=' . $IdProject . '&detail_3=' . $IdPrelimReqHd . '&detail_6=5&detail_7=2');

//cek status tr_dpo_reim_hd == b
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusDpoReimHd,
                                    TotalReim
                                FROM
                                    tr_dpo_reim_hd
                                WHERE
                                    IdDpoReimHd = '$IdPrelimReqHd' AND
                                    IdProject = '$IdProject'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusDpoReimHd = $data_q1['StatusDpoReimHd'];
$TotalReim = $data_q1['TotalReim'];



//Jurnal Setting
$Coa_Ap = '20001000';
$Coa_GrIr = '10007999';
$IdSupplier_FormAddPay = 'cash,1';

if (isset($_POST['Save_ValidateAll'])) {
    if ($StatusDpoReimHd == 'b') {
        //tr_finance_invtagihan == a
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdFinInvTag
                                        FROM
                                            tr_finance_invtagihan
                                        WHERE
                                            tr_finance_invtagihan.IdTransaksi = '$IdPrelimReqHd' AND
                                            tr_finance_invtagihan.InvNo = 'DPO' AND
                                            tr_finance_invtagihan.IdProject = '$IdProject'
                                    ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('" . $IdPrelimReqHd . "', '" . $IdPrelimReqHd . "', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . $TotalReim . "', 'b', '" . $UserId . "', now(), '0', '" . $IdSupplier_FormAddPay . "', '" . $IdProject . "', 'DPO')
                                            ");

            if ($q6) {
                //input gl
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
                $IdTrJurnalHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                //JOURNAL HD
                $q30 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                                    VALUES
                                                        ('" . $IdTrJurnalHd . "','" . date('Y-m-d') . "', '" . $IdPrelimReqHd . "', 'y', 'Invoice Matching', 'c', '" . $UserId . "', now(), 0)
                                            ");

                //GR
                $q31 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdTrJurnalHd . "','" . $Coa_GrIr . "','" . $IdProject . "','D','" . $TotalReim . "','" . $IdPrelimReqHd . "','Invoice Matching',0)
                                            ");

                //PIUTANG
                $q32 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('" . $IdTrJurnalHd . "','" . $Coa_Ap . "','" . $IdProject . "','C','" . $TotalReim . "','" . $IdPrelimReqHd . "','Invoice Matching',0)
                                                ");

                if ($q30 and $q31 and $q32) {
                    $BJurnal = 1;
                } else {
                    //gagal
                    $BJurnal = 0;
                }

                if ($BJurnal == 1) {
                    //tr_dpo_reim_hd b --> c
                    $q7 = mysqli_query($koneksi, "UPDATE
                                                        tr_dpo_reim_hd
                                                    SET
                                                        StatusDpoReimHd = 'c',
                                                        ValidateBy = '$UserId',
                                                        ValidateDate = now()
                                                    WHERE
                                                        StatusDpoReimHd = 'b' AND
                                                        IdDpoReimHd = '$IdPrelimReqHd' AND
                                                        IdProject = '$IdProject'
                                                ");
                    if ($q7) {
                        echo "<script>window.alert ('Validate berhasil'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
                    } else {
                        $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                tr_dpo_reim_hd
                                                            SET
                                                                StatusDpoReimHd = 'b',
                                                                ValidateBy = null,
                                                                ValidateDate = null
                                                            WHERE
                                                                StatusDpoReimHd = 'c' AND
                                                                IdDpoReimHd = '$IdPrelimReqHd' AND
                                                                IdProject = '$IdProject'
                                                        ");

                        $gagal_30 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                                WHERE
                                                                IdGrHd = '$IdTrJurnalHd' AND
                                                                NoRef = '$IdPrelimReqHd' AND
                                                                StatusGlHd = 'c' AND
                                                                KetGlHd = 'Invoice Matching'
                                                                ");

                        $gagal_q32 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                                WHERE
                                                                IdGlHd = '$IdTrJurnalHd' AND
                                                                IdProject = '$IdProject' AND
                                                                NoRefDt = '$IdPrelimReqHd' AND
                                                                KetGlDt = 'Invoice Matching'
                                                                ");

                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                tr_finance_invtagihan.IdTransaksi = '$IdPrelimReqHd' AND
                                                                tr_finance_invtagihan.InvNo = 'DPO' AND
                                                                tr_finance_invtagihan.IdProject = '$IdProject'
                                                        ");
                        echo "<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali 3'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
                    }
                } else {
                    //gagal all jurnal
                    $gagal_30 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGrHd = '$IdTrJurnalHd' AND
                                                            NoRef = '$IdPrelimReqHd' AND
                                                            StatusGlHd = 'c' AND
                                                            KetGlHd = 'Invoice Matching'
                                                        ");

                    $gagal_q32 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_dt
                                                        WHERE
                                                            IdGlHd = '$IdTrJurnalHd' AND
                                                            IdProject = '$IdProject' AND
                                                            NoRefDt = '$IdPrelimReqHd' AND
                                                            KetGlDt = 'Invoice Matching'
                                                        ");

                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            tr_finance_invtagihan.IdTransaksi = '$IdPrelimReqHd' AND
                                                            tr_finance_invtagihan.InvNo = 'DPO' AND
                                                            tr_finance_invtagihan.IdProject = '$IdProject' AND
                                                            tr_finance_invtagihan.StatusFinInvTag = 'b' 
                                                        ");

                    echo "<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali 2'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        tr_finance_invtagihan.IdTransaksi = '$IdPrelimReqHd' AND
                                                        tr_finance_invtagihan.InvNo = 'DPO' AND
                                                        tr_finance_invtagihan.IdProject = '$IdProject' AND
                                                        tr_finance_invtagihan.StatusFinInvTag = 'b' 
                                                ");
                echo "<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali 2'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_finance_invtagihan
                                                WHERE
                                                    tr_finance_invtagihan.IdTransaksi = '$IdPrelimReqHd' AND
                                                    tr_finance_invtagihan.InvNo = 'DPO' AND
                                                    tr_finance_invtagihan.IdProject = '$IdProject'
                                            ");

            echo "<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali 1'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah'); document.location.href='../../../../../../../../media?page=J401&$a'; </script>";
    }
}
