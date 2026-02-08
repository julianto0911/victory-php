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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormAddPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));
$IdSpkSewaHd = $IdSpkAlatbeliHd;

//konten
$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAddPay']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));

//ruphah
$TotalTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormAddPay']));
$TotalTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormAddPayKotor), ".,");
$TotalTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormAddPayKotor1), ".,");

//invoiceing
$InvNo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo'])));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate'])));
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDueDate'])));
$DatePaySchedule = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_DatePaySchedule'])));

//from single
$DppTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));
$DppTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppTagihan_FormAddPayKotor), ".,");
$DppTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $DppTagihan_FormAddPayKotor1), ".,");

$Ppn_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Ppn']));
$Ppn_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Ppn_FormAddPayKotor), ".,");
$Ppn_FormAddPay = trim(preg_replace("/[,]/", ".", $Ppn_FormAddPayKotor1), ".,");

$Pph_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Pph']));
$Pph_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Pph_FormAddPayKotor), ".,");
$Pph_FormAddPay = (0 - trim(preg_replace("/[,]/", ".", $Pph_FormAddPayKotor1), ".,"));

//echo 'Pph_FormAddPay = '.$Pph_FormAddPay;

$Fix_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Fix']));
$Fix_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Fix_FormAddPayKotor), ".,");
$Fix_FormAddPay = trim(preg_replace("/[,]/", ".", $Fix_FormAddPayKotor1), ".,");

$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFp']));
$TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFp'])));

//Dpp Nilai Lain //new
$DppLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_DppLain']));
$DppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLainKotor), ".,");
$DppLainCek = trim(preg_replace("/[,]/", ".", $DppLainKotor1), ".,");

if ($DppLainCek > 0) {
    $DppLain = $DppLainCek;
} else {
    $DppLain = 0;
}


$PilihanFakturPajak1 = mysqli_real_escape_string($koneksi, trim($_POST['a_PilihanFakturPajak1']));
$LastValidate = mysqli_real_escape_string($koneksi, trim($_POST['a_LastValidate']));
$NilaiMisc = mysqli_real_escape_string($koneksi, trim($_POST['a_Misc']));

//Lock GRA
$JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGra']));



//DP DAN PEMBAYRAN TRMIN
if ($TipePembayaran_FormAddPay == 1 or $TipePembayaran_FormAddPay == 3) {
    $KodeUtkTgh = 'SW1';
    $CekDigitFp = true;
    $DppLain = 0;
    $NilaiMisc = 0;
    $Fix_FormAddPay = 0;

    $LanjutVali = true;
}

//SINGLE PAYMENT
else if ($TipePembayaran_FormAddPay == 2) {
    $KodeUtkTgh = 'SW2';
    if ($LastValidate == 1) {
        if ($PilihanFakturPajak1 == 'y') {
            if ($NoFp != 'undefined') {
                //TAX
                //cek dulu NoFp_FormAddPay harus 19 digit termnasuk titik
                $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp), ".,");
                $JumlahDigitFp = strlen($NomorSaja);

                if ($JumlahDigitFp <= 17) {
                    if ($TglFp != '--' or $TglFp != '' or  $TglFp != 'undefined' or $DppLain > 0) {
                        //cek apa nomor fkatur pajak sudah pernah terpakai
                        $q200 = mysqli_query($koneksi, "SELECT
                                                            IdTaxHd
                                                        FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoFaktur = '$NoFp' AND
                                                            StatusTaxHd != 'v'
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
        } else {
            $CekDigitFp = true;
        }
        $LanjutVali = true;
    } else {
        $LanjutVali = false;
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> silahkan validasi sampai next2 !',
        );
    }
}


if ($LanjutVali) {
    if ($CekDigitFp == true) {
        if ($TotalTagihan_FormAddPay > 0 and $TipePembayaran_FormAddPay != 'null' and $InvNo != '' and $InvDate != '--' and $InvDueDate != '--' and $DatePaySchedule != '--') {
            //cek uang muka
            $q4 = mysqli_query($koneksi, "SELECT
                                                IdSewaPayment
                                            FROM
                                                tr_sewaalat_payment
                                            WHERE
                                                IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                TipePembayaran = '1'
                                            ");
            if ($TipePembayaran_FormAddPay == 1) {
                $AdaDp = mysqli_num_rows($q4);
            } else {
                $AdaDp = 0;
            }

            if ($AdaDp >= 0) {
                //cek dulu apa task masih ada
                $q1 = mysqli_query($koneksi, "SELECT
                                                IdTaskHd,
                                                StatusTaskHd
                                                FROM
                                                tr_task_hd
                                                WHERE
                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                NoTransaksi = '" . $IdSpkAlatbeliHd . "'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusTaskHd = $data_q1['StatusTaskHd'];

                if ($StatusTaskHd == 'a') {
                    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                    mysqli_begin_transaction($koneksi);
                    try {




                        //insert tr_upah_payment
                        $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_sewaalat_payment
                                                        (IdSpkSewaHd, TglSewaPay, TotalTagihan, StatusSewaPay, SisaTagihan, IdTaskHd, TipePembayaran, InputBy, InputDate, DppTagihan, PpnTagihan, PphTagihan, FixCost, DppNilaiLain, Misc)
                                                        VALUES
                                                        ('$IdSpkAlatbeliHd','" . date('Y-m-d') . "','" . $TotalTagihan_FormAddPay . "','a','" . $TotalTagihan_FormAddPay . "','" . $IdTaskHd . "','" . $TipePembayaran_FormAddPay . "','" . $UserId . "',now(),'" . $DppTagihan_FormAddPay . "','" . $Ppn_FormAddPay . "','" . $Pph_FormAddPay . "','" . $Fix_FormAddPay . "','" . $DppLain . "','" . $NilaiMisc . "')
                                                    ");

                        $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_task_hd
                                                    SET
                                                        StatusTaskHd = 'b',
                                                        ProsesBy = '" . $UserId . "',
                                                        ProsesDate = now()
                                                    WHERE
                                                        StatusTaskHd = 'a' AND
                                                        IdTaskHd  = '" . $IdTaskHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        NoTransaksi = '" . $IdSpkAlatbeliHd . "'
                                                ");

                        $q7 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_finance_invtagihan
                                                        (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, KetFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                        VALUES
                                                            ('$IdSpkAlatbeliHd', '$InvNo', '$InvDate', '$InvDueDate', '$DatePaySchedule', '$TotalTagihan_FormAddPay', 'a', '$IdSpkAlatbeliHd', '$UserId', now(), '$IdTaskHd', '$IdMandor', '$IdProjectDefault', '$KodeUtkTgh')
                                                        ");

                        //PPN
                        if ($NoFp != 'undefined') {
                            $q8 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_finalsewaalat_dt.IdPpn AS IdTax
                                                        FROM
                                                            tr_spk_finalsewaalat_dt
                                                        WHERE
                                                            tr_spk_finalsewaalat_dt.IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND 
                                                            tr_spk_finalsewaalat_dt.IdPpn not in (100,0)
                                                        ");

                            $data_q8 = mysqli_fetch_assoc($q8);
                            $IdTax = $data_q8['IdTax']; //ppn

                            $q77 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_tax_hd
                                                                (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                                VALUES
                                                                ('$NoFp','$TglFp','$IdTax','i','$InvNo','$Ppn_FormAddPay','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$DppTagihan_FormAddPay', '$DppLain')
                                                            ");
                        } else {
                            $q77 = true;
                        }

                        //PPH
                        if ($Pph_FormAddPay < 0) {
                            //mengambil Id pph dari tr_spk_maintainalat_dt
                            $q101 = mysqli_query($koneksi, "SELECT
                                                                IdPph AS IdPphSpk,
                                                                SUM(TotalDpp) AS TotalDppSpk,
                                                                SUM(NilaiPph) AS NilaiPphSpk
                                                            FROM
                                                                tr_spk_finalsewaalat_dt
                                                            WHERE
                                                                IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                                IdPph not in (101,0)
                                                            GROUP BY 
                                                                IdPph
                                                            ");
                            $Ada_PphDiSpk = mysqli_num_rows($q101);

                            $Berhasil_q10Spk = true;
                            if ($Ada_PphDiSpk > 0) {
                                while ($data_q101 = mysqli_fetch_assoc($q101)) {
                                    $IdPphSpk = $data_q101['IdPphSpk'];
                                    $TotalDppSpk = round($data_q101['TotalDppSpk']);
                                    $NilaiPphSpk = round($data_q101['NilaiPphSpk']);

                                    $q10Spk = mysqli_query($koneksi, "INSERT INTO
                                                                                tr_tax_hd
                                                                                (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                                                VALUES
                                                                                ('0','$InvDate','$IdPphSpk','i','$InvNo','$Pph_FormAddPay','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$DppTagihan_FormAddPay', '$DppLain')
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

                        //GR
                        if ($TipePembayaran_FormAddPay == 2) {
                            //mengambil id payment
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
                            $Berhasil_q102 = true;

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
                        } else {
                            $Berhasil_q102 = true;
                        }

                        if ($q2 && $q3 && $q7 && $q77 && $Berhasil_q10Spk && $Berhasil_q102) {
                            mysqli_commit($koneksi);

                            ob_start();
                            include "../View_MonitoringSewa.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => 'Payment matching inputted successfully. 付款匹配输入成功<br> ',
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pembayaran ini sudah ada DP. DP hanya bisa 1kali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data validation failed. <br> 验证失败',
    );
}


echo json_encode($response);
