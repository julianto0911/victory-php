<?php
//parameter
$PecahPayee = explode(",", $IdPayee_FormAddPay);
$IdSumberDana = $PecahPayee[0]; //ke kas bank
$IdSumberDanaDetail = $PecahPayee[1]; //ke sumber dana

//PETTY CASH PADA BANK







//setting jurnal
















$a1 = ('detail_1=' . $IdVoucherHd);
$ClickSini = "<a href='Pages/Finance/Report/PrintVoucher.php?$a1' target='_blank' style='text-decoration: none; color:aqua'> Click Here </a>";

ob_start();
include "../view_VbList.php";
$html = ob_get_contents();
ob_end_clean();

$response = array(
    'status' => 'sukses',
    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                Proses Pembayaran untuk Doc No # ' . $InvNo_FormAddPay . ' sebesar Rp. ' . number_format($TotalInv_FormAddPay) . ' berhasil. ' . $ClickSini . ' to print your voucher',
    'html' => $html
);
