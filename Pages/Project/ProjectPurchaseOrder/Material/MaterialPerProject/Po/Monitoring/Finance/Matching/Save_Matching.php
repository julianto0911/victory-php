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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//====> DEFAULT
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormMatching']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormMatching']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormMatching']));
$IdSpkSewaHd = $IdPoHd;
$IdSpkAlatbeliHd = $IdPoHd;

//konten
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));

//rupiah
$Dpp_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppInv']));
$Dpp_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Dpp_FormAddPayKotor), ".,");
$Dpp_FormAddPay = trim(preg_replace("/[,]/", ".", $Dpp_FormAddPayKotor1), ".,");

$Ppn_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPpnInv']));
$Ppn_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Ppn_FormAddPayKotor), ".,");
$Ppn_FormAddPay = trim(preg_replace("/[,]/", ".", $Ppn_FormAddPayKotor1), ".,");

$Pph_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPphInv']));
$Pph_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $Pph_FormAddPayKotor), ".,");
$Pph_FormAddPay = trim(preg_replace("/[,]/", ".", $Pph_FormAddPayKotor1), ".,");

$Misc = mysqli_real_escape_string($koneksi, trim($_POST['b_Misc']));

$TotalTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_GtInv']));
$TotalTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormAddPayKotor), ".,");
$TotalTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormAddPayKotor1), ".,");

//invoiceing
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglInv'])));
$DatePaid = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDueDate'])));

//tax
$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['b_NoFp']));
$TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglFp'])));


$DppLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_DppLain']));
$DppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLainKotor), ".,");
$DppLainCek = trim(preg_replace("/[,]/", ".", $DppLainKotor1), ".,");
if ($DppLainCek == '') {
    $DppLain = $Dpp_FormAddPay;
} else {
    $DppLain = $DppLainCek;
}

//Others
$IdPaymentInduk = mysqli_real_escape_string($koneksi, trim($_POST['b_IdMaterialPayment']));
$LastValidate = mysqli_real_escape_string($koneksi, trim($_POST['b_LastValidate']));

//Lock GR
$JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['b_JumlahDataGra']));

//Khusus matching
$KodeUtkTgh = '00';
$TipePembayaran_FormAddPay = 100;

$NilaiDppCostKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppCost']));
$NilaiDppCostKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppCostKotor), ".,");
$NilaiDppCost = trim(preg_replace("/[,]/", ".", $NilaiDppCostKotor1), ".,");

if ($LastValidate == 1) {
    if ($Dpp_FormAddPay > 0 and $Ppn_FormAddPay != '' and $Pph_FormAddPay != '' and $TotalTagihan_FormAddPay > 0 and $InvNo != '' and $InvDate != '--' and $DatePaid != '--' and $LastValidate == 1 and $NilaiDppCost != '') {

        //CEK FAKTUR PAJAK
        if ($NoFp != 'undefined') {
            //cek dulu NoFp_FormAddPay harus 19 digit termnasuk titik
            $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp), ".,");
            $JumlahDigitFp = strlen($NomorSaja);

            if ($JumlahDigitFp <= 17) {
                if ($TglFp != '--' or $TglFp != '' or  $TglFp != 'undefined') {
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

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_material_payment
                                                (IdPoHd, TglMaterialPay, TotalDpp, TotalPpn, TotalPph, TotalTagihan, StatusMaterialPay, KetMaterialPay, SisaTagihan, IdTaskHd, InputBy, InputDate, TypePayment, DppNilaiLain, Misc, DppCost, IdPaymentInduk)
                                                VALUES
                                                ('$IdSpkAlatbeliHd','" . date('Y-m-d') . "', '$Dpp_FormAddPay', '$Ppn_FormAddPay', '$Pph_FormAddPay', '$TotalTagihan_FormAddPay', 'a', 'Invoice Matching', '$TotalTagihan_FormAddPay','$IdTaskHd','$UserId', now(), '$TipePembayaran_FormAddPay', '$DppLain', '$Misc', '$NilaiDppCost','$IdPaymentInduk')
                                        ");

            $q6 = mysqli_query($koneksi, "INSERT INTO
                                                tr_finance_invtagihan
                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                VALUES
                                                ('$IdSpkAlatbeliHd', '$InvNo', '$InvDate', '$DatePaid', '$DatePaid', '$TotalTagihan_FormAddPay', 'y', '$UserId', now(), '$IdTaskHd', '$IdMandor', '$IdProjectDefault', '$KodeUtkTgh')
                                        ");

            //faktur pajak
            if ($NoFp != 'undefined') {
                $q8 = mysqli_query($koneksi, "SELECT
                                                    tr_po_hd.Ppn AS IdTax
                                                FROM
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_hd.IdPoHd  = '" . $IdSpkAlatbeliHd . "' AND 
                                                    tr_po_hd.Ppn not in (100,0)
                                                ");

                $data_q8 = mysqli_fetch_assoc($q8);
                $IdTax = $data_q8['IdTax']; //ppn

                $q7 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('$NoFp','$TglFp','$IdTax','i','$InvNo','$Ppn_FormAddPay','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$Dpp_FormAddPay','$DppLain')
                                                ");
            } else {
                $q7 = true;
            }


            //pph
            if ($Pph_FormAddPay > 0) {
                //mengambil Id pph dari tr_spk_finalsewaalat_dt
                $q101 = mysqli_query($koneksi, "SELECT
                                                        PphId AS IdPphSpk
                                                    FROM
                                                        tr_po_hd
                                                    WHERE
                                                        IdPoHd  = '$IdSpkAlatbeliHd' AND
                                                        PphId not in (101,0)
                                                    GROUP BY 
                                                        PphId
                                                    ");
                $Ada_PphDiSpk = mysqli_num_rows($q101);

                if ($Ada_PphDiSpk > 0) {
                    $data_q101 = mysqli_fetch_assoc($q101);
                    $IdPphSpk = $data_q101['IdPphSpk'];

                    $q10Spk = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_tax_hd
                                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                                    VALUES
                                                                    ('0','$DatePaid','$IdPphSpk','o','$InvNo','$Pph_FormAddPay','$IdTaskHd','$IdSpkAlatbeliHd','a','$UserId', now(), '$Dpp_FormAddPay', '$DppLain')
                                                            ");
                } else {
                    $q10Spk = true;
                }
            } else {
                $q10Spk = true;
            }

            //GR
            $Berhasil_q103 = true;
            $q103 = mysqli_query($koneksi, "SELECT
                                                    IdMaterialPayment As IdPayment
                                                FROM
                                                    tr_material_payment
                                                WHERE
                                                    IdPoHd = '$IdSpkAlatbeliHd' AND
                                                    StatusMaterialPay = 'a' AND
                                                    IdTaskHd = '$IdTaskHd' AND
                                                    TypePayment = '$TipePembayaran_FormAddPay' 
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
                                                        IdPoHd = '$IdSpkAlatbeliHd'
                                                ");
                    if (!$q102) {
                        $Berhasil_q103 = false;
                        break;
                    }
                }
            }



            if ($q2 && $q6 && $q7 && $q10Spk && $Berhasil_q103) {
                mysqli_commit($koneksi);

                ob_start();
                include "../../View_MonitoringMaterial.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Data saved !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> data validatition failed !',
    );
}
echo json_encode($response);
