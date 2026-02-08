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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));
$NoTransaksi  = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormAddPay']));


//content
$TypePayment = mysqli_real_escape_string($koneksi, trim($_POST['TypePayment']));
$JumlahTopup_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahTopup']));
$JumlahTopup = preg_replace('/\D/', '', $JumlahTopup_Kotor);

$IdSumberDana = mysqli_real_escape_string($koneksi, trim($_POST['IdSumberDana']));
$IdSumberDanaDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSumberDanaDetail']));

$IdSupplier_FormAddPay = $IdSumberDana . ',' . $IdSumberDanaDetail;

//echo 'NoTransaksi = ' . $NoTransaksi . '<br>';

//tele
$Tele = mysqli_query($koneksi, "SELECT
                                    TelegramNotif,
                                    ApiToken,
                                    ChatId
                                FROM
                                    tr_project_setting
                                WHERE
                                    IdProject = '" . $IdProject . "'
                                ");

$DataTele = mysqli_fetch_assoc($Tele);
$TelegramNotif = $DataTele['TelegramNotif'];

$ApiToken = $DataTele['ApiToken'];
$ChatId = $DataTele['ChatId'];

if ($TypePayment != 'null' and $JumlahTopup > 0 and $IdSumberDana != 'undefined' and $IdSumberDanaDetail != 'undefined' and $IdSumberDana != 'null' and $IdSumberDanaDetail != '' and $IdSumberDanaDetail != 'null') {
    //cek doubrl tr_prelim_payment
    $q1 = mysqli_query($koneksi, "SELECT
                                    IdPrelimPayment
                                FROM
                                    tr_prelim_payment
                                WHERE
                                    IdPrelimHd = '" . $NoTransaksi . "'
                                ");
    $AdaQ1 = mysqli_num_rows($q1);

    if ($AdaQ1 <= 0) {
        //insert tr_prelim_payment
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_prelim_payment
                                        (IdPrelimHd, TglPrelimPay, DppTagihan, TagihanPpn, TagihanPph, TotalPotonganCn, TotalTagihan, StatusPrelimPay, KetPrelimPay, SisaTagihan, IdTaskHd, TipePembayaran, InputBy, InputDate, IdProject, IdSumberDana, IdSumberDanaDetail)
                                        VALUES
                                        ('" . $NoTransaksi . "', '" . date('Y-m-d') . "', '" . $JumlahTopup . "', 0, 0, 0, '" . $JumlahTopup . "', 'a', 'TopUp', '" . $JumlahTopup . "', '" . $IdTaskHd . "', '" . $TypePayment . "', '" . $UserId . "', now(), '" . $IdProject . "', '" . $IdSumberDana . "', '" . $IdSumberDanaDetail . "')
                                    ");
        if ($q2) {
            //Mengubah tr_task_hd a --> b
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b',
                                                ProsesBy = '" . $UserId . "',
                                                ProsesDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdTaskHd  = '" . $IdTaskHd . "' 
                                        ");
            if ($q3) {
                //insert tr_finance_invtagihan [a]
                $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('" . $NoTransaksi . "', 'PPO', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . $JumlahTopup . "', 'a', '" . $UserId . "', now(), '" . $IdTaskHd . "', '" . $IdSupplier_FormAddPay . "', '" . $IdProject . "', 'PPO')                                    
                                            ");
                if ($q6) {
                    ob_start();
                    include "../View_Prelim.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Pemayaran ' . $NoTransaksi . ' berhasil disimpan',
                        'html' => $html
                    );
                } else {
                    $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            IdTransaksi = '" . $NoTransaksi . "' AND
                                                            InvNo = 'PPO' AND
                                                            InvDate = '" . date('Y-m-d') . "' AND
                                                            TotalInv = '" . $JumlahTopup . "' AND
                                                            StatusFinInvTag = 'a' AND
                                                            InputDate = '" . $UserId . "' AND
                                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                                            IdSupplier = '" . $IdSupplier_FormAddPay . "' AND
                                                            IdProject = '" . $IdProject . "'                     
                                                        ");

                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'a'
                                                        WHERE
                                                            StatusTaskHd = 'b' AND
                                                            IdTaskHd  = '" . $IdTaskHd . "' 
                                                    ");

                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_prelim_payment
                                                    WHERE
                                                        IdPrelimHd = '" . $NoTransaksi . "' AND
                                                        TglPrelimPay = '" . date('Y-m-d') . "' AND
                                                        DppTagihan = '" . $JumlahTopup . "' AND
                                                        TagihanPpn = 0 AND
                                                        TagihanPph = 0 AND
                                                        TotalPotonganCn = 0 AND
                                                        TotalTagihan = '" . $JumlahTopup . "' AND
                                                        StatusPrelimPay = 'a' AND
                                                        KetPrelimPay = 'TopUp' AND
                                                        SisaTagihan = '" . $JumlahTopup . "' AND
                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                        TipePembayaran = '" . $TypePayment . "' AND
                                                        InputBy = '" . $UserId . "' AND
                                                        IdProject = '" . $IdProjectAccess . "' AND
                                                        IdSumberDana = '" . $IdSumberDana . "' AND
                                                        IdSumberDanaDetail = '" . $IdSumberDanaDetail . "' 
                                                ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'a'
                                                        WHERE
                                                            StatusTaskHd = 'b' AND
                                                            IdTaskHd  = '" . $IdTaskHd . "' 
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_prelim_payment
                                                    WHERE
                                                        IdPrelimHd = '" . $NoTransaksi . "' AND
                                                        TglPrelimPay = '" . date('Y-m-d') . "' AND
                                                        DppTagihan = '" . $JumlahTopup . "' AND
                                                        TagihanPpn = 0 AND
                                                        TagihanPph = 0 AND
                                                        TotalPotonganCn = 0 AND
                                                        TotalTagihan = '" . $JumlahTopup . "' AND
                                                        StatusPrelimPay = 'a' AND
                                                        KetPrelimPay = 'TopUp' AND
                                                        SisaTagihan = '" . $JumlahTopup . "' AND
                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                        TipePembayaran = '" . $TypePayment . "' AND
                                                        InputBy = '" . $UserId . "' AND
                                                        IdProject = '" . $IdProjectAccess . "' AND
                                                        IdSumberDana = '" . $IdSumberDana . "' AND
                                                        IdSumberDanaDetail = '" . $IdSumberDanaDetail . "' 
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_prelim_payment
                                                    WHERE
                                                        IdPrelimHd = '" . $NoTransaksi . "' AND
                                                        TglPrelimPay = '" . date('Y-m-d') . "' AND
                                                        DppTagihan = '" . $JumlahTopup . "' AND
                                                        TagihanPpn = 0 AND
                                                        TagihanPph = 0 AND
                                                        TotalPotonganCn = 0 AND
                                                        TotalTagihan = '" . $JumlahTopup . "' AND
                                                        StatusPrelimPay = 'a' AND
                                                        KetPrelimPay = 'TopUp' AND
                                                        SisaTagihan = '" . $JumlahTopup . "' AND
                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                        TipePembayaran = '" . $TypePayment . "' AND
                                                        InputBy = '" . $UserId . "' AND
                                                        IdProject = '" . $IdProjectAccess . "' 
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi ini sudah ada, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
