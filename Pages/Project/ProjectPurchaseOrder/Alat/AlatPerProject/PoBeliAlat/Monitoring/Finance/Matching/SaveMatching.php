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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkUpahHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));

$randomNumber = '00' . str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
//$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$IdTaskHd = $randomNumber;

//konten
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProjectDefault']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));

//rupiah
$Dpp_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));
$Dpp_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Dpp_FormAddPayKotor), ".,");
$Dpp_FormAddPay = trim(preg_replace("/[,]/", ".", $Dpp_FormAddPayKotor1), ".,");

$Ppn_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Ppn']));
$Ppn_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Ppn_FormAddPayKotor), ".,");
$Ppn_FormAddPay = trim(preg_replace("/[,]/", ".", $Ppn_FormAddPayKotor1), ".,");

$Pph_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Pph']));
$Pph_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Pph_FormAddPayKotor), ".,");
$Pph_FormAddPay = (0 - trim(preg_replace("/[,]/", ".", $Pph_FormAddPayKotor1), ".,"));

$Fix_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Fix']));
$Fix_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Fix_FormAddPayKotor), ".,");
$Fix_FormAddPay = trim(preg_replace("/[,]/", ".", $Fix_FormAddPayKotor1), ".,");

$TotalTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalTagihan']));
$TotalTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormAddPayKotor), ".,");
$TotalTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormAddPayKotor1), ".,");

//invoiceing
$InvNo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo'])));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate'])));
$PaidDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_PaidDate']))); //schedule


//tax
$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFp']));
$TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFp'])));


$DppLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_DppLain']));
$DppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLainKotor), ".,");
$DppLain = trim(preg_replace("/[,]/", ".", $DppLainKotor1), ".,");

//Khusus matching
$KodeUtkTgh = '00';
$TipePembayaran_FormAddPay = 100;

$IdPaymentInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPayment']));
$Misc = mysqli_real_escape_string($koneksi, trim($_POST['a_Misc']));
$LastValidate = mysqli_real_escape_string($koneksi, trim($_POST['a_LastValidate']));

$JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGra']));

$LastValidate = mysqli_real_escape_string($koneksi, trim($_POST['a_LastValidate'])); //dari singlepayument 


//mengambil id ppn
$q20 = mysqli_query($koneksi, "SELECT
                                    ms_tax.KoefDpp,
                                    ms_tax.KetTax AS KetPpn
                                FROM
                                    tr_spk_alatbeli_dt,
                                    ms_tax
                                WHERE
                                    tr_spk_alatbeli_dt.IdSpkAlatbeliHd = '$IdSpkAlatbeliHd' AND
                                    tr_spk_alatbeli_dt.IdPpn = ms_tax.IdTax
                            ");
$data_q20 = mysqli_fetch_assoc($q20);
$KoefDpp = $data_q20['KoefDpp'];
$KetPpn = $data_q20['KetPpn'];





if ($Dpp_FormAddPay > 0 and $Ppn_FormAddPay >= 0 and $Pph_FormAddPay <= 0 and $TotalTagihan_FormAddPay > 0 and $InvNo != '' and $InvDate != '--') {
    if ($LastValidate == 1) {
        //CEK FAKTUR PAJAK
        if ($NoFp != 'undefined') {
            //cek dulu NoFp_FormAddPay harus 19 digit termnasuk titik
            $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp), ".,");
            $JumlahDigitFp = strlen($NomorSaja);

            if ($JumlahDigitFp <= 17) {
                if ($TglFp != '--' or $TglFp != '' or $TglFp != 'undefined' or $DppLain > 0) {
                    //cek apa nomor fkatur pajak sudah pernah terpakai
                    $q200 = mysqli_query($koneksi, "SELECT
                                                    IdTaxHd
                                                FROM
                                                    tr_tax_hd
                                                WHERE
                                                    NoFaktur = '$NoFp'
                                                ");

                    $JumlahAdaPakaiDocTax = mysqli_num_rows($q200);

                    if ($JumlahAdaPakaiDocTax == 0) {
                        $CekDigitFp = true;
                    } else {
                        $CekDigitFp = false;
                    }
                } else {
                    $CekDigitFp = false;
                }
            } else {
                $CekDigitFp = false;
            }
        } else {
            $CekDigitFp = true;
        }

        if ($CekDigitFp == true) {

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);
            try {
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_sewaalat_payment
                                        (IdSpkSewaHd, TglSewaPay, TotalTagihan, StatusSewaPay, SisaTagihan, IdTaskHd, TipePembayaran, InputBy, InputDate, DppTagihan, PpnTagihan, PphTagihan, FixCost, Misc, IdPaymentInduk)
                                        VALUES
                                        ('$IdSpkAlatbeliHd','" . date('Y-m-d') . "','" . $TotalTagihan_FormAddPay . "','a','" . $TotalTagihan_FormAddPay . "','" . $IdTaskHd . "','" . $TipePembayaran_FormAddPay . "','" . $UserId . "',now(),'" . $Dpp_FormAddPay . "','" . $Ppn_FormAddPay . "','" . $Pph_FormAddPay . "', '$Fix_FormAddPay', '$Misc','$IdPaymentInduk')
                                    ");

                $q6 = mysqli_query($koneksi, "INSERT INTO
                                    tr_finance_invtagihan
                                    (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                    VALUES
                                    ('$IdSpkAlatbeliHd', '$InvNo', '$InvDate', '$PaidDate', '$PaidDate', '$TotalTagihan_FormAddPay', 'y', '$UserId', now(), '$IdTaskHd', '$IdMandor', '$IdProjectDefault', '$KodeUtkTgh')
                                ");

                //faktur pajak
                if ($NoFp != 'undefined') {
                    $q8 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_alatbeli_dt.IdPpn AS IdTax
                                                    FROM
                                                    tr_spk_alatbeli_dt
                                                    WHERE
                                                    tr_spk_alatbeli_dt.IdSpkAlatbeliHd = '" . $IdSpkAlatbeliHd . "' AND
                                                    tr_spk_alatbeli_dt.IdPpn not in (100,0)
                                                    ");

                    $data_q8 = mysqli_fetch_assoc($q8);
                    $IdTax = $data_q8['IdTax']; //ppn

                    $q7 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_tax_hd
                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                    VALUES
                                                    ('$NoFp','$TglFp','$IdTax','i','$InvNo','$Ppn_FormAddPay','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$Dpp_FormAddPay', '$DppLain')
                                                ");
                } else {
                    $q7 = true;
                }

                //PPH
                if ($Pph_FormAddPay < 0) {
                    $Berhasil_q10Spk = true;

                    //mengambil Id pph dari tr_spk_maintainalat_dt
                    $q101 = mysqli_query($koneksi, "SELECT
                                                            IdPph AS IdPphSpk,
                                                            SUM(TotalDpp) AS TotalDppSpk,
                                                            SUM(NilaiPph) AS NilaiPphSpk
                                                        FROM
                                                            tr_spk_alatbeli_dt
                                                        WHERE
                                                            IdSpkAlatbeliHd = '$IdSpkAlatbeliHd' AND
                                                            IdPph not in (101,0)
                                                        GROUP BY 
                                                            IdPph
                                                        ");
                    $Ada_PphDiSpk = mysqli_num_rows($q101);


                    if ($Ada_PphDiSpk > 0) {
                        while ($data_q101 = mysqli_fetch_assoc($q101)) {
                            $IdPphSpk = $data_q101['IdPphSpk'];
                            $TotalDppSpk = round($data_q101['TotalDppSpk']);
                            $NilaiPphSpk = round($data_q101['NilaiPphSpk']);

                            $q10Spk = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_tax_hd
                                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                                    VALUES
                                                                    ('0','$PaidDate','$IdPphSpk','i','$InvNo','$NilaiPphSpk','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$TotalDppSpk', '$TotalDppSpk')
                                                                    ");
                            if (!$q10Spk) {
                                $Berhasil_q10Spk = false;
                                break;
                            }
                        }
                    } else {
                        $Berhasil_q10Spk = true;
                    }
                } else {
                    $Berhasil_q10Spk = true;
                }


                //mengambil Id pph dari tr_alat_cost_dt
                $Berhasil_q10Cost = true;
                $q102 = mysqli_query($koneksi, "SELECT
                                                        IdPph AS IdPphCost,
                                                        SUM(JumlahKotor) AS TotalDppCost,
                                                        SUM(NilaiPph) AS NilaiPphCost
                                                    FROM
                                                        tr_alat_cost_dt
                                                    WHERE
                                                        IdSpkAlatbeliHd = '$IdSpkAlatbeliHd' AND
                                                        IdPph not in (101,0)
                                                    GROUP BY
                                                        IdPph
                                                    ");
                $Ada_PphDiCost = mysqli_num_rows($q102);
                if ($Ada_PphDiCost > 0) {
                    while ($data_q102 = mysqli_fetch_assoc($q102)) {
                        $IdPphCost = $data_q102['IdPphCost'];
                        $TotalDppCost = round($data_q102['TotalDppCost']);
                        $NilaiPphCost = round($data_q102['NilaiPphCost']);

                        $q10Cost = mysqli_query($koneksi, "INSERT INTO
                                                                tr_tax_hd
                                                                (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                                VALUES
                                                                ('0','$TglFp','$IdPphCost','i','$InvNo','$NilaiPphCost','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$TotalDppCost', '$TotalDppCost')
                                                                ");
                        if (!$q10Cost) {
                            $Berhasil_q10Cost = false;
                            break;
                        }
                    }
                } else {
                    $Berhasil_q10Cost = true;
                }

                //GR
                $Berhasil_q102 = true;
                $q103 = mysqli_query($koneksi, "SELECT
                                                    IdSewaPayment As IdPayment
                                                FROM
                                                    tr_sewaalat_payment
                                                WHERE
                                                    IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                    StatusSewaPay = 'a' AND
                                                    IdTaskHd = '$IdTaskHd' AND
                                                    TipePembayaran = '$TipePembayaran_FormAddPay' 
                                            ");

                $data_q103 = mysqli_fetch_assoc($q103);
                $IdPayment = $data_q103['IdPayment'];

                for ($k = 1; $k <= $JumlahDataGra; $k++) {
                    $IdGrAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGrAlatHd' . $k]));

                    if ($IdGrAlatHd) {
                        $q102 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_alat_hd
                                                        SET
                                                            StatusGrAlatHd = 'e',
                                                            IdPayment = '$IdPayment'
                                                        WHERE
                                                            IdGrAlatHd = '$IdGrAlatHd' AND
                                                            StatusGrAlatHd = 'd' AND
                                                            IdPoHd = '$IdSpkAlatbeliHd'
                                                    ");
                        if (!$q102) {
                            $Berhasil_q102 = false;
                            break;
                        }
                    }
                }

                /*
                echo 'q2 = ' . $q2 . '<br>';
                echo 'q6 = ' . $q6 . '<br>';
                echo 'q7 = ' . $q7 . '<br>';
                echo 'Berhasil_q10Spk = ' . $Berhasil_q10Spk . '<br>';
                echo 'Berhasil_q10Cost = ' . $Berhasil_q10Cost . '<br>';
                echo 'Berhasil_q102 = ' . $Berhasil_q102 . '<br>';
                */

                if ($q2 && $q6 && $q7 && $Berhasil_q10Spk && $Berhasil_q10Cost && $Berhasil_q102) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "../../View_MonitoringBeli.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Payment matching inputted successfully. <br>付款匹配输入成功',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> format faktur pajak tidak sesuai atau nomor faktu pajak sudah pernah dipakai !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Data validation failed. <br> 验证失败',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}



echo json_encode($response);
