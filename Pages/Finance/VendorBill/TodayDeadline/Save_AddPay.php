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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');



date_default_timezone_set('Asia/Jakarta');


$TypeVb_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TypeVb_FormAddPay']));
$IdPayee_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayee_FormAddPay']));
$NoId_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['NoId_FormAddPay'])); //IdFinInvTag  UNTUK SATUAN == voucher no untuk voucher
$CashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSps']));
$TglBayar_FormAddPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormAddPay'])));

$SchDate_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['SchDate_FormAddPay']));

$TotalInv_FormAddPay_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalInv_FormAddPay']));
$TotalInv_FormAddPay = preg_replace('/\D/', '', $TotalInv_FormAddPay_kotor);

$InvNo_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormAddPay'])); //No Voucher
$NmSupplier_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormAddPay']));

$IdMasukDana_FormSpsGabung = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormSps']));
$NoRefCashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormSps']));

$BiayaBank_FormSps_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['BiayaBank_FormSps']));
$BiayaBank_FormSps = preg_replace('/\D/', '', $BiayaBank_FormSps_Kotor);

//BIAYA BANK
$IdMsCashBank_Biayabank_FormSps = 10;
$BiayaBank_Coa = '60004000';

//IdMasukDana_FormSps
$PecahMasukDana = explode(",", $IdMasukDana_FormSpsGabung);
$IdMasukDana_FormSps = $PecahMasukDana[0];
$CoaMasukDana_FormSps = $PecahMasukDana[1];

$TypeVoucher_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TypeVoucher_FormAddPay']));


if ($IdMasukDana_FormSps != 'undefined' and $IdMasukDana_FormSps != 'null' and $NoRefCashBank_FormSps != 'undefined' and $NoRefCashBank_FormSps != '' and $BiayaBank_FormSps >= 0 and $BiayaBank_FormSps != '' and $TglBayar_FormAddPay != '--' and $CashBank_FormSps != 'null') {

    //MEMBUAT NOMOR GL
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
    $IdGlHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

    //cek tr_finance_invtagihan == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_finance_voucher_hd.StatusVoucherHd 
                                    FROM
                                        tr_finance_voucher_hd
                                    WHERE
                                        tr_finance_voucher_hd.IdVoucherHd  = '" . $NoId_FormAddPay . "' 
                                        ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusVoucherHd = $data_q1['StatusVoucherHd'];

    if ($StatusVoucherHd == 'a') {
        //MENGARAHKAN TRANSAKSI
        $q2F = mysqli_query($koneksi, "SELECT
                                                tr_finance_invtagihan.TypeTransaksiFinInvTag AS TypeTransaksiFilter,
                                                tr_finance_invtagihan.TotalInv AS TotalInvTagihanSatuan,
                                                tr_finance_invtagihan.IdSupplier AS IdSupplierSatuan,
                                                tr_finance_invtagihan.IdTransaksi AS IdTransaksiSatuan
                                            FROM
                                                tr_finance_invtagihan
                                            WHERE
                                                tr_finance_invtagihan.IdVoucherHd = '" . $InvNo_FormAddPay . "' AND
                                                tr_finance_invtagihan.StatusFinInvTag = 'c'
                                            ");

        while ($data_q2F = mysqli_fetch_assoc($q2F)) {
            $TypeTransaksiFilter = $data_q2F['TypeTransaksiFilter'];
            $TotalInvTagihanSatuan = $data_q2F['TotalInvTagihanSatuan'];
            $IdSupplierSatuan = $data_q2F['IdSupplierSatuan'];
            $IdTransaksiSatuan = $data_q2F['IdTransaksiSatuan'];
            
            if ($TypeTransaksiFilter == 'SPS' or $TypeTransaksiFilter == 'SOS' or $TypeTransaksiFilter == 'SP1') {
                //transaksi 3000
                include 'Save_AddPay_SPS.php';
            } else if ($TypeTransaksiFilter == 'PPO') {
                //transaksi 1000
                include 'Save_AddPay_PPO.php';
            } else if ($TypeTransaksiFilter == 'MPO') {
                //transaksi 2000
                include 'Save_AddPay_MPO.php';
            } else if ($TypeTransaksiFilter == 'DPO') {
                //transaksi Ddirect PO
                include 'Save_AddPay_DPO.php';
            }
        }

        //Jurnal header
        $q12 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                            VALUES
                                            ('" . $IdGlHd . "', '" . $TglBayar_FormAddPay . "', '" . $NoId_FormAddPay . "', 'y', 'Vendor bill " . $NmSupplier_FormAddPay . "', 'c', '" . $UserId . "', now(), 0)
                                        ");

        //biaya bank
        if ($BiayaBank_FormSps > 0) {
            $BiayaBank_Debt = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('" . $IdGlHd . "', '" . $BiayaBank_Coa . "', '" . $IdProjectGeneral . "', 'D', '" . $BiayaBank_FormSps . "', '" . $NoId_FormAddPay . "', 'Vendor bill " . $NmSupplier_FormAddPay . "', 0)
                                                        ");
        }

        //Jurnal sekali keluar Credit
        $Credit = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdGlHd . "', '" . $CoaMasukDana_FormSps . "', '" . $IdProjectGeneral . "', 'C', '" . ($TotalInv_FormAddPay + $BiayaBank_FormSps) . "', '" . $NoId_FormAddPay . "', 'Vendor bill " . $NmSupplier_FormAddPay . "', 0)
                                            ");

        if ($LanjutJurnal == 'OKE') {
            $q8 = mysqli_query($koneksi, "UPDATE
                                                tr_finance_voucher_hd
                                            SET
                                                StatusVoucherHd = 'b',
                                                DoneBy = '" . $UserId . "',
                                                DoneDate = now(),
                                                TypeVoucher = '" . $TypeVoucher_FormAddPay . "',
                                                PaidFrom = '" . $CashBank_FormSps . "," . $IdMasukDana_FormSps . "',
                                                PaidDate = '" . $TglBayar_FormAddPay . "'
                                            WHERE
                                                StatusVoucherHd = 'a' AND
                                                IdVoucherHd = '" . $NoId_FormAddPay . "'
                                            ");


            $a1 = ('detail_1=' . $NoId_FormAddPay);
            $ClickSini = "<a href='Pages/Finance/Report/PrintVoucher.php?$a1' target='_blank' style='text-decoration: none; color:aqua'> Click Here </a>";

            ob_start();
            include "../view_VbList.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Proses Pembayaran untuk Doc No # ' . $NoId_FormAddPay . ' sebesar Rp. ' . number_format($TotalInv_FormAddPay) . ' berhasil. ' . $ClickSini . ' to print your voucher',
                'html' => $html
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal karena status sudah berubah, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
