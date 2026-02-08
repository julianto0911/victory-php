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

//task
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TglDocKata = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDocKata']));

//setting
$IdMsCashBank = '11';


if ($IdTaskHdDetailKalender == $IdTaskHdInduk) {
    if (isset($_POST['CheckDulu_FormPostValidateResponse'])) {
        //cek status 
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusTrPrelim,
                                            TotalRupiahPengajuan,
                                            InputBy AS PaidBy,
                                            InputDate AS PaidDate
                                        FROM
                                            tr_prelim
                                        WHERE
                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusTrPrelim = $data_q1['StatusTrPrelim'];
        $TotalRupiahPengajuan = $data_q1['TotalRupiahPengajuan'];

        $PaidBy = $data_q1['PaidBy'];
        $PaidDate = $data_q1['PaidDate'];

        if ($StatusTrPrelim == 'e') {
            //tr_prelim e --> f

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim
                                            SET
                                                StatusTrPrelim = 'f',
                                                PostValidateBy = '" . $UserId . "',
                                                PostValidateDate = now()
                                            WHERE
                                                StatusTrPrelim = 'e' AND
                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                IdProject = '" . $IdProject . "'
                                            ");

            //$q2 = true;
            if ($q2) {
                //mengubah tr_task_hd b --> c
                $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'c',
                                                    DoneBy = '" . $UserId . "',
                                                    DoneDate = now()
                                                WHERE
                                                    StatusTaskHd = 'b' AND
                                                    IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                ");

                //$q3 = true;
                if ($q3) {
                    //create Voucher
                    $SetNoDoc = 'VCR';
                    $tgl = date('y/m');
                    $query = mysqli_query($koneksi, "SELECT MAX(IdMsVoucher) as maxid FROM  sys_voucher WHERE IdMsVoucher LIKE 'VUK/$SetNoDoc/$tgl/%'");
                    $result = mysqli_fetch_array($query);
                    $maxid = $result['maxid'];
                    $no_urut = substr($maxid, -4);
                    if ($no_urut == "") {
                        $new_urut = 1;
                    } else {
                        $new_urut = $no_urut + 1;
                    }
                    $IdVoucherHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                    $q100 = mysqli_query($koneksi, "INSERT INTO sys_voucher
                                                        (IdMsVoucher, IssuedBy, IssuedDate, StatusVoucher, IdTransaksi)
                                                        VALUES
                                                        ('$IdVoucherHd', '$UserId',now(),'U','IdPrelimTgl/" . $IdPrelimTgl . "')
                                                    ");

                    //keatas dari create voucejer == baru


                    //mengambil kas di proyek
                    $q11 = mysqli_query($koneksi, "SELECT
                                                        IdMsKas
                                                    FROM
                                                        ms_kas
                                                    WHERE
                                                        PosisiKas = 'branch' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusMsKas = 'y'
                                                    ");
                    $data_q11 = mysqli_fetch_assoc($q11);
                    $IdMsKas = $data_q11['IdMsKas'];

                    $IdSupplier = 'cash,' . $IdMsKas;

                    //insert tr_finance_invtagihan status langsung d

                    $q10 = mysqli_query($koneksi, "INSERT INTO 
                                                        tr_finance_invtagihan
                                                        (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, KetFinInvTag, InputBy, InputDate, ApproveBy, ApproveDate, PaidBy, PaidDate, IdTaskHd, IdSupplier, IdProject, IdVoucherHd)
                                                        VALUES
                                                        ('IdPrelimTgl/" . $IdPrelimTgl . "','PPOPC','" . $TglDoc . "','" . $TglDoc . "','" . $TglDoc . "','" . $TotalRupiahPengajuan . "','d','Posting validasi finance','" . $UserId . "',now(),'" . $UserId . "',now(),'" . $PaidBy . "','" . $PaidDate . "','" . $IdTaskHdDetailKalender . "','" . $IdSupplier . "','" . $IdProject . "','" . $IdVoucherHd . "')
                                                ");

                    //$q10 = true;

                    if ($q10) {
                        //insert tr_finance_voucher_hd status langsung b

                        $q12 = mysqli_query($koneksi, "INSERT INTO 
                                                        tr_finance_voucher_hd
                                                        (IdVoucherHd, IdSupplier, DateVoucherHd, DueDateVoucherHd, TotalVoucherHd, StatusVoucherHd, InputBy, InputDate, DoneBy, DoneDate, TypeVoucher)
                                                        VALUES
                                                        ('" . $IdVoucherHd . "', '" . $IdSupplier . "', '" . $TglDoc . "', '" . $TglDoc . "', '" . $TotalRupiahPengajuan . "', 'b', '" . $UserId . "', now(), '" . $UserId . "', now(), '3')
                                                    ");

                        //$q12 = true;


                        if ($q12) {
                            //MEMBUAT NO KASH BANK
                            $SetNoDoc = 'TCB';

                            $tgl = date('y/m');
                            $query = mysqli_query($koneksi, "SELECT MAX(IdTrCashBankHd) as maxid FROM  tr_cashbank_hd WHERE IdTrCashBankHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                            $result = mysqli_fetch_array($query);
                            $maxid = $result['maxid'];
                            $no_urut = substr($maxid, -4);
                            if ($no_urut == "") {
                                $new_urut = 1;
                            } else {
                                $new_urut = $no_urut + 1;
                            }
                            $IdTrCashBankHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                            //insert tr_cashbank_dt 

                            $q13 = mysqli_query($koneksi, "INSERT INTO 
                                                                tr_cashbank_dt
                                                                (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                VALUES
                                                                ('" . $IdTrCashBankHd . "','" . $IdMsCashBank . "','" . $TotalRupiahPengajuan . "','Pembayaran biaya dari pettycash','" . $IdVoucherHd . "')
                                                            ");

                            //$q13 = true;

                            if ($q13) {
                                //insert tr_cashbank_dt
                                $q14 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_cashbank_hd
                                                                    (IdTrCashBankHd, TglCashBank, TypeCashBank, IdMasukDana, KeluarMasuk, IdReferensi, TotalCashBank, NoReferensi, StatusCashBank, KetHd, IdProject, IdLawanTransaksi, TypeTransaksi, LastUpdateBy, LastUpdateDate)
                                                                    VALUES
                                                                    ('" . $IdTrCashBankHd . "','" . $TglDoc . "','kas','" . $IdMsKas . "','o','" . $IdVoucherHd . "','" . $TotalRupiahPengajuan . "','IdPrelimTgl/" . $IdPrelimTgl . "','a','Pembayaran biaya dari pettycash', '" . $IdProject . "','" . $IdSupplier . "','0','" . $UserId . "',now())
                                                                ");

                                if ($q14) {
                                    //go to jurnal
                                    include 'Autojurnal_Validasi.php';
                                } else {
                                    $gagal_q14 = mysqli_query($koneksi, "DELETE FROM 
                                                                            tr_cashbank_hd
                                                                        WHERE
                                                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                            TglCashBank = '" . $TglDoc . "' AND
                                                                            TypeCashBank = 'kas' AND
                                                                            IdMasukDana = '" . $IdMsKas . "' AND
                                                                            IdReferensi = '" . $IdVoucherHd . "' AND
                                                                            TotalCashBank = '" . $TotalRupiahPengajuan . "' AND
                                                                            IdProject = '" . $IdProject . "' AND
                                                                            StatusCashBank = 'a'
                                                                        ");
                                    $gagal_q13 = mysqli_query($koneksi, "DELETE FROM 
                                                                        tr_cashbank_dt
                                                                    WHERE
                                                                        IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                        IdMsCashBank = '" . $IdMsCashBank . "' AND
                                                                        TotalDt = '" . $TotalRupiahPengajuan . "' AND
                                                                        KetDt = 'Pembayaran biaya dari pettycash' AND
                                                                        NoRefDt = '" . $IdVoucherHd . "'                                 
                                                                ");
                                    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM 
                                                                tr_finance_voucher_hd
                                                            WHERE
                                                                IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                IdSupplier '" . $IdSupplier . "' AND
                                                                DateVoucherHd '" . $TglDoc . "' AND
                                                                StatusVoucherHd 'b' AND
                                                                InputBy '" . $UserId . "' AND
                                                                TypeVoucher '3' 
                                                            ");
                                    $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                                                InvNo = 'PPOPC' AND
                                                                InvDate  = '" . $TglDoc . "' AND
                                                                TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                                                InputBy = '" . $UserId . "' AND
                                                                StatusFinInvTag = 'd' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                                                IdSupplier = '" . $IdSupplier . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdVoucherHd = '" . $IdVoucherHd . "' 
                                                        ");

                                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'b'
                                                            WHERE
                                                                StatusTaskHd = 'c' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                            ");

                                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim
                                                            SET
                                                                StatusTrPrelim = 'e',
                                                                PostValidateBy = null,
                                                                PostValidateDate = null
                                                            WHERE
                                                                StatusTrPrelim = 'f' AND
                                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                IdProject = '" . $IdProject . "'
                                                            ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali6',
                                    );
                                }
                            } else {
                                $gagal_q13 = mysqli_query($koneksi, "DELETE FROM 
                                                                        tr_cashbank_dt
                                                                    WHERE
                                                                        IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                        IdMsCashBank = '" . $IdMsCashBank . "' AND
                                                                        TotalDt = '" . $TotalRupiahPengajuan . "' AND
                                                                        KetDt = 'Pembayaran biaya dari pettycash' AND
                                                                        NoRefDt = '" . $IdVoucherHd . "'                                 
                                                                ");
                                $gagal_q12 = mysqli_query($koneksi, "DELETE FROM 
                                                                tr_finance_voucher_hd
                                                            WHERE
                                                                IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                IdSupplier '" . $IdSupplier . "' AND
                                                                DateVoucherHd '" . $TglDoc . "' AND
                                                                StatusVoucherHd 'b' AND
                                                                InputBy '" . $UserId . "' AND
                                                                TypeVoucher '3' 
                                                            ");
                                $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                                                InvNo = 'PPOPC' AND
                                                                InvDate  = '" . $TglDoc . "' AND
                                                                TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                                                InputBy = '" . $UserId . "' AND
                                                                StatusFinInvTag = 'd' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                                                IdSupplier = '" . $IdSupplier . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdVoucherHd = '" . $IdVoucherHd . "' 
                                                        ");

                                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'b'
                                                            WHERE
                                                                StatusTaskHd = 'c' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                            ");

                                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim
                                                            SET
                                                                StatusTrPrelim = 'e',
                                                                PostValidateBy = null,
                                                                PostValidateDate = null
                                                            WHERE
                                                                StatusTrPrelim = 'f' AND
                                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                IdProject = '" . $IdProject . "'
                                                            ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali2',
                                );
                            }
                        } else {
                            $gagal_q12 = mysqli_query($koneksi, "DELETE FROM 
                                                                    tr_finance_voucher_hd
                                                                WHERE
                                                                    IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                    IdSupplier '" . $IdSupplier . "' AND
                                                                    DateVoucherHd '" . $TglDoc . "' AND
                                                                    StatusVoucherHd 'b' AND
                                                                    InputBy '" . $UserId . "' AND
                                                                    TypeVoucher '3' 
                                                                ");
                            $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                                                    tr_finance_invtagihan
                                                                WHERE
                                                                    IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                                                    InvNo = 'PPOPC' AND
                                                                    InvDate  = '" . $TglDoc . "' AND
                                                                    TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                                                    InputBy = '" . $UserId . "' AND
                                                                    StatusFinInvTag = 'd' AND
                                                                    IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                                                    IdSupplier = '" . $IdSupplier . "' AND
                                                                    IdProject = '" . $IdProject . "' AND
                                                                    IdVoucherHd = '" . $IdVoucherHd . "' 
                                                            ");

                            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'b'
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                                ");

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim
                                                                SET
                                                                    StatusTrPrelim = 'e',
                                                                    PostValidateBy = null,
                                                                    PostValidateDate = null
                                                                WHERE
                                                                    StatusTrPrelim = 'f' AND
                                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    IdProject = '" . $IdProject . "'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali3',
                            );
                        }
                    } else {
                        $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                                                InvNo = 'PPOPC' AND
                                                                InvDate  = '" . $TglDoc . "' AND
                                                                TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                                                InputBy = '" . $UserId . "' AND
                                                                StatusFinInvTag = 'd' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                                                IdSupplier = '" . $IdSupplier . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdVoucherHd = '" . $IdVoucherHd . "' 
                                                        ");

                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'b'
                                                        WHERE
                                                            StatusTaskHd = 'c' AND
                                                            IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'e',
                                                        PostValidateBy = null,
                                                        PostValidateDate = null
                                                    WHERE
                                                        StatusTrPrelim = 'f' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali4',
                        );
                    }
                } else {
                    //gagal q3
                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'b'
                                                        WHERE
                                                            StatusTaskHd = 'c' AND
                                                            IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                        ");

                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'e',
                                                        PostValidateBy = null,
                                                        PostValidateDate = null
                                                    WHERE
                                                        StatusTrPrelim = 'f' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali5',
                    );
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'e',
                                                        PostValidateBy = null,
                                                        PostValidateDate = null
                                                    WHERE
                                                        StatusTrPrelim = 'f' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali2',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal karena status pada tanggal ini sudah berubah',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan check dulu syarat dan ketentuan',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> anda sedang ada dalam task no ' . $IdTaskHdInduk . '. Silahkan kerjakan task yang sesuai ',
    );
}

echo json_encode($response);
