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


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

//header kontent
$IdPaymentTerm_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm_FormAddPay']));  //tipe pembayaran dp=2; single payument = 1
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$MaxPembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['MaxPembayaran_FormAddPay']));
$NilaiValidasiSatu = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiValidasiSatu']));
$TglSekarang = date('Y-m-d');

//DP to Vendor
$TotalPembayaran_FormAddPay_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalPembayaran_FormAddPay']));
$TotalPembayaran_FormAddPay_kotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPembayaran_FormAddPay_kotor), ".,");
$TotalPembayaran_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalPembayaran_FormAddPay_kotor1), ".,");

$InvNo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo'])));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate'])));  //dipake di sp
$PaySchDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_PaySchDate']))); //dipake di sp
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDueDate']))); //dipake di sp

//singke payument
$NilaiDppInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppInv']));
$NilaiDppInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppInvKotor), ".,");
$NilaiDppInv = trim(preg_replace("/[,]/", ".", $NilaiDppInvKotor1), ".,");

$NilaiDppCostKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppCost']));
$NilaiDppCostKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppCostKotor), ".,");
$NilaiDppCost = trim(preg_replace("/[,]/", ".", $NilaiDppCostKotor1), ".,");

$NilaiPpnInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPpnInv']));
$NilaiPpnInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPpnInvKotor), ".,");
$NilaiPpnInv = trim(preg_replace("/[,]/", ".", $NilaiPpnInvKotor1), ".,");

$NilaiPphInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPphInv']));
$NilaiPphInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPphInvKotor), ".,");
$NilaiPphInv = trim(preg_replace("/[,]/", ".", $NilaiPphInvKotor1), ".,");

$Misc = mysqli_real_escape_string($koneksi, trim($_POST['b_Misc']));

$GtInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_GtInv']));
$GtInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $GtInvKotor), ".,");
$GtInv = trim(preg_replace("/[,]/", ".", $GtInvKotor1), ".,");

//tax
$PilihanFakturPajak1 = mysqli_real_escape_string($koneksi, trim($_POST['b_PilihanFakturPajak1']));

$DppLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_DppLain']));
$DppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLainKotor), ".,");
$DppLainCek = trim(preg_replace("/[,]/", ".", $DppLainKotor1), ".,");

$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['b_NoFp']));
$TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglFp'])));
$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPpn']));
$IdPph = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPph']));

if ($PilihanFakturPajak1 == 'y') {
    $DppLain = $DppLainCek;
} else {
    $DppLain = 0;
}


$LastValidate = mysqli_real_escape_string($koneksi, trim($_POST['b_LastValidate']));

//===> CEK TASK
$q1 = mysqli_query($koneksi, "SELECT
                                    IdTaskHd,
                                    StatusTaskHd
                                FROM
                                    tr_task_hd
                                WHERE
                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                    NoTransaksi = '" . $IdPoHd . "'
                                ");
$data_q1 = mysqli_fetch_array($q1);
$StatusTaskHd = $data_q1['StatusTaskHd'];

//GR
$JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGra']));


//DP OFFSET
$DpOffsetCek = mysqli_real_escape_string($koneksi, trim($_POST['b_DpOffset']));
if ($DpOffsetCek) {
    $DpOffset = 'Y';
} else {
    $DpOffset = 'N';
}

//$DpOffset_AmountKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_DpOffset_Amount']));

$DpOffset_AmountKotor = $_POST['b_DpOffset_Amount'] ?? '0';
$DpOffset_AmountKotor = trim($DpOffset_AmountKotor);
if ($DpOffset_AmountKotor === '' || strtolower($DpOffset_AmountKotor) === 'undefined') {
    $DpOffset_AmountKotor = '0';
}
$DpOffset_AmountKotor = mysqli_real_escape_string($koneksi, $DpOffset_AmountKotor);
$DpOffset_AmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $DpOffset_AmountKotor), ".,");
$DpOffset_Amount = trim(preg_replace("/[,]/", ".", $DpOffset_AmountKotor1), ".,");


if ($StatusTaskHd == 'a') {
    //=========================> DO TPO VENDOR (2)
    if ($IdPaymentTerm_FormAddPay == 2) {

        if ($TotalPembayaran_FormAddPay > 0 and $InvNo != '' and $InvDate != '--' and $PaySchDate != '--' and $InvDueDate != '--') {
            if ($TotalPembayaran_FormAddPay <= $MaxPembayaran_FormAddPay) {
                //dp to vendor == a

                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);
                try {
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_material_payment
                                                (IdPoHd, TglMaterialPay,TotalDpp, TotalPpn, TotalPph, TotalTagihan, StatusMaterialPay, KetMaterialPay, SisaTagihan, IdTaskHd, InputBy, InputDate, TypePayment, DpOffset)
                                                VALUES
                                                ('$IdPoHd','$TglSekarang','0','0','0','$TotalPembayaran_FormAddPay','a','Dp To Vendor','$TotalPembayaran_FormAddPay','$IdTaskHd','$UserId',now(),'$IdPaymentTerm_FormAddPay','$DpOffset')
                                                ");

                    $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('$IdPoHd', '$InvNo', '$InvDate', '$InvDueDate', '$PaySchDate', '$TotalPembayaran_FormAddPay', 'a', '$UserId', now(), '$IdTaskHd', '$IdSupplier', '$IdProjectDefault', 'MPO')
                                            ");

                    $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'b',
                                                    ProsesBy = '$UserId',
                                                    ProsesDate = now()
                                                WHERE
                                                    StatusTaskHd = 'a' AND
                                                    IdTaskHd  = '$IdTaskHd' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    NoTransaksi = '$IdPoHd'
                                            ");

                    if ($q2 && $q6 && $q3) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_MonitoringMaterial.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Payment entered successfully <br> 付款输入成功',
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
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pembayaran tidak boleh melebihi Rp. ' . number_format($MaxPembayaran_FormAddPay, 2, ',', '.') . '.',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
            );
        }
    }

    //=========================> SINGLE PAYMENT (1)
    else if ($IdPaymentTerm_FormAddPay == 1) {
        if ($LastValidate == 1) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);
            try {
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_material_payment
                                                    (IdPoHd, TglMaterialPay, TotalDpp, TotalPpn, TotalPph, TotalTagihan, StatusMaterialPay, KetMaterialPay, SisaTagihan, IdTaskHd, InputBy, InputDate, TypePayment, DppNilaiLain, Misc, DppCost, NilaiDpOffset)
                                                    VALUES
                                                    ('$IdPoHd','$TglSekarang', '$NilaiDppInv', '$NilaiPpnInv', '$NilaiPphInv', '" . ($GtInv - $DpOffset_Amount) . "', 'a', 'Single Payment', '" . ($GtInv - $DpOffset_Amount) . "','$IdTaskHd','$UserId', now(), '$IdPaymentTerm_FormAddPay', '$DppLain', '$Misc', '$NilaiDppCost', '" . (0 - $DpOffset_Amount) . "')
                                            ");

                $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                    VALUES
                                                    ('$IdPoHd', '$InvNo', '$InvDate', '$InvDueDate', '$PaySchDate', '" . ($GtInv - $DpOffset_Amount) . "', 'a', '$UserId', now(), '$IdTaskHd', '$IdSupplier', '$IdProjectDefault', 'MPO')
                                            ");

                $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'b',
                                                    ProsesBy = '$UserId',
                                                    ProsesDate = now()
                                                WHERE
                                                    StatusTaskHd = 'a' AND
                                                    IdTaskHd  = '$IdTaskHd' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    NoTransaksi = '$IdPoHd'
                                            ");

                //PPN
                if ($PilihanFakturPajak1 == 'y' and $IdPpn != 100) {
                    $q7 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('$NoFp','$TglFp','$IdPpn','i','$InvNo','$NilaiPpnInv','$IdTaskHd','$IdPoHd','a','$UserId', now(), '$NilaiDppInv','$DppLain')
                                                ");
                } else {
                    $q7 = true;
                }


                //PPH
                if ($IdPph != 101) {
                    $q8 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0','$PaySchDate','$IdPph','o','$InvNo','$NilaiPphInv','$IdTaskHd','$IdPoHd','a','$UserId', now(), '$NilaiDppInv','$DppLain')
                                                ");
                } else {
                    $q8 = true;
                }

                //GR
                $Berhasil_q102 = true;
                $q103 = mysqli_query($koneksi, "SELECT
                                                    IdMaterialPayment As IdPayment
                                                FROM
                                                    tr_material_payment
                                                WHERE
                                                    IdPoHd = '$IdPoHd' AND
                                                    StatusMaterialPay = 'a' AND
                                                    IdTaskHd = '$IdTaskHd' AND
                                                    TypePayment = '$IdPaymentTerm_FormAddPay' 
                                                ");

                $data_q103 = mysqli_fetch_assoc($q103);
                $IdPayment = $data_q103['IdPayment'];

                for ($k = 1; $k <= $JumlahDataGra; $k++) {
                    $IdGrAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGrAlatHd' . $k]));

                    if ($IdGrAlatHd) {
                        $q102 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_hd
                                                        SET
                                                            StatusGrHd = 'c',
                                                            IdPayment = '$IdPayment'
                                                        WHERE
                                                            IdGrHd = '$IdGrAlatHd' AND
                                                            StatusGrHd = 'b' AND
                                                            IdPoHd = '$IdPoHd'
                                                    ");
                        if (!$q102) {
                            $Berhasil_q102 = false;
                            break;
                        }
                    }
                }

                //DpOffset_Amount
                if ($DpOffset > 0) {
                    $q104 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_dpoffset
                                                    (IdTransaksi, IdPayment, Amount, StatusDpOffset)
                                                    VALUES
                                                    ('$IdPoHd', '$IdPayment', '$DpOffset_Amount', 'a')
                                                ");
                } else {
                    $q104 = true;
                }

                if ($q2 && $q6 && $q3 && $q7 && $q8 && $Berhasil_q102 && $q104) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "../View_MonitoringMaterial.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Payment entered successfully <br> 付款输入成功',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data validation failed. <br> 验证失败',
            );
        }
    }

    //=========================> PAYMENT BELUM DIPILIH
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan pilih payment type dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status Task sudah berubah, Silahkan refresh browser dan ulangi kembali !',
    );
}



echo json_encode($response);
