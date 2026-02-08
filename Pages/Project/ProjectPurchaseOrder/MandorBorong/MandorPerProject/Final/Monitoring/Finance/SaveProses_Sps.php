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
include('../../../../../../../../Function/NotifTelegramTest.php');

date_default_timezone_set('Asia/Jakarta');


//setting
$KetHd_FormSps = 'Pembayaran mandor borong';
$IdMsCashBank_FormSpa = 8; //dari table ms_cashbank
$IdMsCashBank_Biayabank_FormSpu = 10; //biaya bank general

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSps']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormSps']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormSps']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormSps']));




//kontent
$IdOpnameHd_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameHd_FormSps']));
$IdPayment_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormSps']));
$NmProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSps']));
$IdLawanTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSps']));
$NmLawanTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmLawanTrans_FormSps']));
$NilaiValidasi_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSps']));
$TypeTrans_FormSps  = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSps']));

$GrandTotal_FormSps_kotor = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotal_FormSps']));
$GrandTotal_FormSps = preg_replace('/\D/', '', $GrandTotal_FormSps_kotor);

$TglBayar_FormSps = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormSps'])));

$CashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSps']));
$NoRefCashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormSps']));
$IdMasukDana_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormSps']));
$BiayaBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['BiayaBank_FormSps']));

$TelegramNotif_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormSps']));

$TotalBayar = $BiayaBank_FormSps + $GrandTotal_FormSps;


if ($NilaiValidasi_FormSps == 1) {
    if ($IdSpkUpahHd != '' and $NmProject_FormSps != '' and $TypeTrans_FormSps != '' and $IdProjectDefault != '' and $GrandTotal_FormSps != '' and $IdTaskHd != '' and $TglBayar_FormSps != '--' and $CashBank_FormSps != 'null' and $IdMasukDana_FormSps != 'undefined' and $NoRefCashBank_FormSps != 'undefined' and $IdMasukDana_FormSps != 'null' and $NoRefCashBank_FormSps != '' and $BiayaBank_FormSps != '') {
        //cek status tr_upah_payment == C
        $q1 = mysqli_query($koneksi, "SELECT
                                                StatusUpahPay
                                            FROM
                                                tr_upah_payment
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdUpahPayment = '" . $IdPayment_FormSps . "'        
                                            ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusUpahPay = $data_q1['StatusUpahPay'];

        if ($StatusUpahPay == 'c') {
            //cek cashbank_hd double
            $q3 = mysqli_query($koneksi, "SELECT
                                                            IdTrCashBankHd
                                                        FROM
                                                            tr_cashbank_hd
                                                        WHERE
                                                            IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                            TotalCashBank = '" . $TotalBayar . "' AND
                                                            StatusCashBank = 'a' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "'
                                                        ");

            $ada_q3 = mysqli_fetch_array($q3);

            if ($ada_q3 == 0) {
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

                //insert  tr_cashbank_hd
                $q4 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_cashbank_hd
                                                                (IdTrCashBankHd, TglCashBank, TypeCashBank, IdMasukDana, KeluarMasuk, IdReferensi, TotalCashBank, NoReferensi, StatusCashBank, KetHd, IdProject, IdLawanTransaksi, TypeTransaksi, LastUpdateBy, LastUpdateDate)
                                                                VALUES
                                                                ('" . $IdTrCashBankHd . "','" . $TglBayar_FormSps . "','" . $CashBank_FormSps . "','" . $IdMasukDana_FormSps . "','o','" . $IdOpnameHd_FormSps . "','" . $TotalBayar . "','" . $NoRefCashBank_FormSps . "','a','" . $KetHd_FormSps . "','" . $IdProjectDefault . "','" . $IdLawanTrans_FormSps . "','" . $TypeTrans_FormSps . "','" . $UserId . "',now())
                                                            ");

                if ($q4) {
                    //insert tr_cashbank_dt
                    //cek dulu data double pada tr_cashbank_dt
                    $q5 = mysqli_query($koneksi, "SELECT
                                                                    IdTrCashBankDt 
                                                                FROM
                                                                    tr_cashbank_dt
                                                                WHERE
                                                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                    IdMsCashBank = '" . $IdMsCashBank_FormSpa . "' AND
                                                                    TotalDt = '" . $TotalBayar . "' AND
                                                                    KetDt = '" . $KetHd_FormSps . "' AND
                                                                    NoRefDt  = '" . $IdSpkUpahHd . "'
                                                                ");
                    $ada_q5 = mysqli_fetch_array($q5);

                    if ($ada_q5 == 0) {
                        $q6 = mysqli_query($koneksi, "INSERT INTO 
                                                                        tr_cashbank_dt
                                                                        (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                        VALUES
                                                                        ('" . $IdTrCashBankHd . "','" . $IdMsCashBank_FormSpa . "','" . $GrandTotal_FormSps . "','" . $KetHd_FormSps . "','" . $IdSpkUpahHd . "')
                                                                    ");

                        if ($BiayaBank_FormSps > 0) {
                            //ada biaya bank
                            $q6_BB = mysqli_query($koneksi, "INSERT INTO 
                                                                        tr_cashbank_dt
                                                                        (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                        VALUES
                                                                        ('" . $IdTrCashBankHd . "','" . $IdMsCashBank_Biayabank_FormSpu . "','" . $BiayaBank_FormSps . "','" . $KetHd_FormSps . "','" . $IdSpkUpahHd . "')
                                                                    ");
                        }


                        if ($q6) {
                            //mengbubah statu tr_subkon_cn_dt c --> d
                            $q7 = mysqli_query($koneksi, "UPDATE
                                                                            tr_upah_payment
                                                                        SET
                                                                            StatusUpahPay = 'd',
                                                                            ApproveBy = '" . $UserId . "',
                                                                            ApproveDate = now(),
                                                                            NoReffBayar = '" . $NoRefCashBank_FormSps . "'
                                                                        WHERE
                                                                            StatusUpahPay = 'c' AND
                                                                            IdUpahPayment = '" . $IdPayment_FormSps . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                        ");
                            if ($q7) {
                                //merubah status tr_task_hd  b --> c
                                $q8 = mysqli_query($koneksi, "UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'c',
                                                                                DoneBy = '" . $UserId . "',
                                                                                DoneDate = now()
                                                                            WHERE
                                                                                StatusTaskHd = 'b' AND
                                                                                IdTaskHd = '" . $IdTaskHd . "'
                                                                            ");
                                if ($q8) {
                                    if ($TelegramNotif_FormSps == 'y') {
                                        $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProject_FormSps . '] Pembayaran SPK Upah No [' . $IdSpkUpahHd . '] dengan Task ID [' . $IdTaskHd . '] Berhasil. Silahkan Upload/Download bukti transfer pada jendela documentations ';

                                        $data = [
                                            'chat_id' => $chat_id_Vuk,
                                            'text' => $Pesan,
                                        ];
                                        $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                                    }

                                    ob_start();
                                    include "../View_MonitoringUpah.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();

                                    $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                                    Proses Pembayaran untuk Pay ID # ' . $IdPayment_FormSps . ' sebesar ' . $TotalBayar . ' berhasil. Silahkan lanjutkan posting pada Bank/Kas',
                                        'html' => $html
                                    );
                                } else {
                                    $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                                                            tr_task_hd
                                                                                        SET
                                                                                            StatusTaskHd = 'b',
                                                                                            DoneBy = null,
                                                                                            DoneDate = null
                                                                                        WHERE
                                                                                            StatusTaskHd = 'c' AND
                                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                                        ");

                                    $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                                        tr_upah_payment
                                                                                    SET
                                                                                        StatusUpahPay = 'c',
                                                                                        ApproveBy = null,
                                                                                        ApproveDate = null
                                                                                    WHERE
                                                                                        StatusUpahPay = 'd' AND
                                                                                        IdUpahPayment = '" . $IdPayment_FormSps . "' AND
                                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                                                    ");

                                    $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                        tr_cashbank_dt
                                                                                    WHERE
                                                                                        IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                        IdMsCashBank = '" . $IdMsCashBank_FormSpa . "' AND
                                                                                        TotalDt = '" . $TotalBayar . "' AND
                                                                                        KetDt = '" . $KetHd_FormSps . "' AND
                                                                                        NoRefDt = '" . $IdSpkUpahHd . "'
                                                                                    ");

                                    $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                                        tr_cashbank_hd
                                                                                    WHERE
                                                                                        IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                        TglCashBank = '" . $TglBayar_FormSps . "' AND
                                                                                        TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                                                        IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                                                        KeluarMasuk = 'o' AND
                                                                                        IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                                        TotalCashBank = '" . $TotalBayar . "' AND
                                                                                        NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                                                        StatusCashBank = 'a' AND
                                                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                                                        IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "' AND
                                                                                        TypeTransaksi = '" . $TypeTrans_FormSps . "' AND
                                                                                        LastUpdateBy = '" . $UserId . "' 
                                                                                ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                    );
                                }
                            } else {
                                $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                                        tr_upah_payment
                                                                                    SET
                                                                                        StatusUpahPay = 'c',
                                                                                        ApproveBy = null,
                                                                                        ApproveDate = null
                                                                                    WHERE
                                                                                        StatusUpahPay = 'd' AND
                                                                                        IdUpahPayment = '" . $IdPayment_FormSps . "' AND
                                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                                                    ");

                                $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                    tr_cashbank_dt
                                                                                WHERE
                                                                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                    IdMsCashBank = '" . $IdMsCashBank_FormSpa . "' AND
                                                                                    TotalDt = '" . $TotalBayar . "' AND
                                                                                    KetDt = '" . $KetHd_FormSps . "' AND
                                                                                    NoRefDt = '" . $IdSpkUpahHd . "'
                                                                                ");
                                $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                                    tr_cashbank_hd
                                                                                WHERE
                                                                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                    TglCashBank = '" . $TglBayar_FormSps . "' AND
                                                                                    TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                                                    IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                                                    KeluarMasuk = 'o' AND
                                                                                    IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                                    TotalCashBank = '" . $TotalBayar . "' AND
                                                                                    NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                                                    StatusCashBank = 'a' AND
                                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                                    IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "' AND
                                                                                    TypeTransaksi = '" . $TypeTrans_FormSps . "' AND
                                                                                    LastUpdateBy = '" . $UserId . "' 
                                                                            ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                );
                            }
                        } else {
                            //ada biaya bank
                            if ($BiayaBank_FormSps > 0) {
                                //ada biaya bank
                                $gagal_q6_BB = mysqli_query($koneksi, "DELETE FROM
                                                                                            tr_cashbank_dt
                                                                                        WHERE
                                                                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                            IdMsCashBank = '" . $IdMsCashBank_Biayabank_FormSpu . "' AND
                                                                                            TotalDt = '" . $BiayaBank_FormSps . "' AND
                                                                                            KetDt = '" . $KetHd_FormSps . "' AND
                                                                                            NoRefDt = '" . $IdSpkUpahHd . "'
                                                                                        ");
                            }

                            $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                    tr_cashbank_dt
                                                                                WHERE
                                                                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                    IdMsCashBank = '" . $IdMsCashBank_FormSpa . "' AND
                                                                                    TotalDt = '" . $GrandTotal_FormSps . "' AND
                                                                                    KetDt = '" . $KetHd_FormSps . "' AND
                                                                                    NoRefDt = '" . $IdSpkUpahHd . "'
                                                                                ");
                            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_cashbank_hd
                                                                            WHERE
                                                                                IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                TglCashBank = '" . $TglBayar_FormSps . "' AND
                                                                                TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                                                IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                                                KeluarMasuk = 'o' AND
                                                                                IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                                TotalCashBank = '" . $TotalBayar . "' AND
                                                                                NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                                                StatusCashBank = 'a' AND
                                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                                IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "' AND
                                                                                TypeTransaksi = '" . $TypeTrans_FormSps . "' AND
                                                                                LastUpdateBy = '" . $UserId . "' 
                                                                        ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                            );
                        }
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_cashbank_hd
                                                                        WHERE
                                                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                            TglCashBank = '" . $TglBayar_FormSps . "' AND
                                                                            TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                                            IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                                            KeluarMasuk = 'o' AND
                                                                            IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                            TotalCashBank = '" . $TotalBayar . "' AND
                                                                            NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                                            StatusCashBank = 'a' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "' AND
                                                                            TypeTransaksi = '" . $TypeTrans_FormSps . "' AND
                                                                            LastUpdateBy = '" . $UserId . "' 
                                                                    ");
                        $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_cashbank_dt
                                                                            WHERE
                                                                                IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                                IdMsCashBank = '" . $IdMsCashBank_FormSpa . "' AND
                                                                                TotalDt = '" . $TotalBayar . "' AND
                                                                                KetDt = '" . $KetHd_FormSps . "' AND
                                                                                NoRefDt = '" . $IdSpkUpahHd . "'
                                                                            ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali!',
                        );
                    }
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_cashbank_hd
                                                                        WHERE
                                                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                                            TglCashBank = '" . $TglBayar_FormSps . "' AND
                                                                            TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                                            IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                                            KeluarMasuk = 'o' AND
                                                                            IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                            TotalCashBank = '" . $TotalBayar . "' AND
                                                                            NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                                            StatusCashBank = 'a' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            IdLawanTransaksi = '" . $IdLawanTrans_FormSps . "' AND
                                                                            TypeTransaksi = '" . $TypeTrans_FormSps . "' AND
                                                                            LastUpdateBy = '" . $UserId . "' 
                                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi yang sama sudah ada di daftar cash/bank, Silahkan refresh browser dan ulangi kembali !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lihat transaksi detail dulu !',
    );
}

echo json_encode($response);
