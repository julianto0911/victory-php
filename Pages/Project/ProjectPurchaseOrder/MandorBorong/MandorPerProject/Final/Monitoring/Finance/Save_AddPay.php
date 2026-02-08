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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include '../../../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');



//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormAddPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

//konten
$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdOpnameUpahHd_detail = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_detail']));
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAddPay']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));


//echo 'IdOpnameUpahHd_detail = '.$IdOpnameUpahHd_detail;
$TelegramNotif_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddPay']));
$IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

$DppTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppTagihan_FormAddPay'])); //ok
$DppTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppTagihan_FormAddPayKotor), ".,");
$DppTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $DppTagihan_FormAddPayKotor1), ".,");

$TotalTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormAddPay']));
$TotalTagihan_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormAddPayKotor), ".,");
$TotalTagihan_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormAddPayKotor1), ".,");

$TagihanPpn_FormAddPayKotor  = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpn_FormAddPay']));
$TagihanPpn_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TagihanPpn_FormAddPayKotor), ".,");
$TagihanPpn_FormAddPay = trim(preg_replace("/[,]/", ".", $TagihanPpn_FormAddPayKotor1), ".,");

$TagihanPph_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPph_FormAddPay']));
$TagihanPph_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TagihanPph_FormAddPayKotor), ".,");
$TagihanPph_FormAddPay = 0 - (trim(preg_replace("/[,]/", ".", $TagihanPph_FormAddPayKotor1), ".,"));

$TotalPotonganCn_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalPotonganCn_FormAddPay']));
$TotalPotonganCn_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPotonganCn_FormAddPayKotor), ".,");
$TotalPotonganCn_FormAddPay = trim(preg_replace("/[,]/", ".", $TotalPotonganCn_FormAddPayKotor1), ".,");


$DppAdv_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppAdv_FormAddPay']));
$DppAdv_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppAdv_FormAddPayKotor), ".,");
$DppAdv_FormAddPay = trim(preg_replace("/[,]/", ".", $DppAdv_FormAddPayKotor1), ".,");

$DppRetensi_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppRetensi_FormAddPay']));
$DppRetensi_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppRetensi_FormAddPayKotor), ".,");
$DppRetensi_FormAddPay = trim(preg_replace("/[,]/", ".", $DppRetensi_FormAddPayKotor1), ".,");

$BiayaLain_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['BiayaLain_FormAddPay']));
$BiayaLain_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $BiayaLain_FormAddPayKotor), ".,");
$BiayaLain_FormAddPay = trim(preg_replace("/[,]/", ".", $BiayaLain_FormAddPayKotor1), ".,");




//new
$NoInv = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormPay'])));
$InvDate_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate_FormPay'])));
$InvDueDate_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDate_FormPay'])));
$DatePaySchedule_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DatePaySchedule_FormPay'])));


//fp
$NoFp_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFp']));
$TglFp_FormAddPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFp'])));
$IdPpn_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$IdPph_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));


//SETTING
//1=DP; 2=progress; 3=kasbon; 4=retensi

if ($TipePembayaran_FormAddPay == 1) {
    //DP
    $KodeUtkTgh = 'U01';
} else if ($TipePembayaran_FormAddPay == 2) {
    //progress
    $KodeUtkTgh = 'U02';
} else if ($TipePembayaran_FormAddPay == 3) {
    //kasbon
    $KodeUtkTgh = 'U03';
} else if ($TipePembayaran_FormAddPay == 4) {
    //retensi
    $KodeUtkTgh = 'U04';
}


/*
    echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
    echo 'AsalTransaksi = '.$AsalTransaksi.'<br>';
    echo 'IdTaskHd = '.$IdTaskHd.'<br>';

    echo 'DppTagihan_FormAddPay = '.$DppTagihan_FormAddPay.'<br>';
    echo 'TotalTagihan_FormAddPay = '.$TotalTagihan_FormAddPay.'<br>';
    echo 'IdTaskHd_FormAddPay = '.$IdTaskHd_FormAddPay.'<br>';
    echo 'TagihanPpn_FormAddPay = '.$TagihanPpn_FormAddPay.'<br>';
    echo 'TagihanPph_FormAddPay = '.$TagihanPph_FormAddPay.'<br>';
    echo 'TotalPotonganCn_FormAddPay = '.$TotalPotonganCn_FormAddPay.'<br>';

    echo 'TelegramNotif_FormAddPay = '.$TelegramNotif_FormAddPay.'<br>';
    echo 'NmProjectDefault = '.$NmProjectDefault.'<br>';
    echo 'TipePembayaran_FormAddPay = '.$TipePembayaran_FormAddPay.'<br>';
    echo 'IdOpnameUpahHd_detail = '.$IdOpnameUpahHd_detail.'<br>';
    */


if ($DppTagihan_FormAddPay != '' and $TotalTagihan_FormAddPay >= 0  and $TipePembayaran_FormAddPay != '' and $IdOpnameUpahHd_detail != 'undefined' and $IdOpnameUpahHd_detail != 'null'  and $NoInv != '' and $InvDate_FormPay != '--' and $InvDueDate_FormPay != '--' and $DatePaySchedule_FormPay != '--') {
    //cek nomor opname apa suida perha dipakaipada tr_upah_payment

    //cek faktur pajak
    if ($NoFp_FormAddPay != 'undefined') {
        //cek dulu NoFp_FormAddPay harus 19 digit termnasuk titik
        $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp_FormAddPay), ".,");
        $JumlahDigitFp = strlen($NomorSaja);

        if ($JumlahDigitFp == 16) {
            if ($TglFp_FormAddPay != '--' or $TglFp_FormAddPay != '' or  $TglFp_FormAddPay != 'undefined') {
                //cek apa nomor fkatur pajak sudah pernah terpakai
                $q200 = mysqli_query($koneksi, "SELECT
                                                    IdTaxHd
                                                FROM
                                                    tr_tax_hd
                                                WHERE
                                                    NoFaktur = '" . $NoFp_FormAddPay . "' 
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


        //opname
        if ($TipePembayaran_FormAddPay == 2) {
            $q5 = mysqli_query($koneksi, "SELECT
                                            IdUpahPayment
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_detail . "' AND
                                            IdSpkUpahHd =  '" . $IdSpkUpahHd . "'
                                        ");
            $ada_q5 = mysqli_num_rows($q5);
        } else {
            $ada_q5 = 0;
        }



        if ($ada_q5 == 0) {
            //cek uang muka
            $q4 = mysqli_query($koneksi, "SELECT
                                            IdUpahPayment
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            TipePembayaran = '" . $TipePembayaran_FormAddPay . "'
                                        ");
            $Ada_q4 = mysqli_num_rows($q4);

            if ($TipePembayaran_FormAddPay != 1) {
                $Lanjut = 'oke';
            } else {
                if ($Ada_q4 == 0) {
                    $Lanjut = 'oke';
                } else {
                    $Lanjut = 'NotOke';
                }
            }


            if ($Lanjut == 'oke') {
                //cek dulu apa task masih ada
                $q1 = mysqli_query($koneksi, "SELECT
                                                IdTaskHd,
                                                StatusTaskHd
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                NoTransaksi = '" . $IdSpkUpahHd . "'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusTaskHd = $data_q1['StatusTaskHd'];

                if ($StatusTaskHd == 'a') {
                    //insert tr_upah_payment
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_upah_payment
                                                        (IdSpkUpahHd, TglUpahPay, DppTagihan, DppAdvPayment, TagihanPpn, TagihanPph, TotalPotonganCn, DppRetensi, BiayaLain, TotalTagihan, StatusUpahPay, KetUpahPay, SisaTagihan, IdTaskHd, TipePembayaran, IdOpnameUpahHd, InputBy, InputDate)
                                                        VALUES
                                                        ('" . $IdSpkUpahHd . "','" . date('Y-m-d') . "','" . $DppTagihan_FormAddPay . "','" . $DppAdv_FormAddPay . "','" . $TagihanPpn_FormAddPay . "','" . $TagihanPph_FormAddPay . "','" . $TotalPotonganCn_FormAddPay . "' ,'" . $DppRetensi_FormAddPay . "', '" . $BiayaLain_FormAddPay . "', '" . $TotalTagihan_FormAddPay . "','a','Down Payment 4000','" . $TotalTagihan_FormAddPay . "','" . $IdTaskHd . "','" . $TipePembayaran_FormAddPay . "','" . $IdOpnameUpahHd_detail . "','" . $UserId . "',now())
                                                    ");

                    if ($q2) {
                        //update task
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
                                                        NoTransaksi = '" . $IdSpkUpahHd . "'
                                                ");


                        if ($q3) {
                            if ($TipePembayaran_FormAddPay == 2) {
                                //kunci cop
                                $q6 = mysqli_query($koneksi, "UPDATE
                                                                tr_upah_cop
                                                            SET
                                                                StatusUpahCop = 'b'
                                                            WHERE
                                                                StatusUpahCop = 'a' AND
                                                                IdOpnameUpahHd  = '" . $IdOpnameUpahHd_detail . "' AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                            ");
                            } else {
                                $q6 = true;
                            }

                            if ($q6 == true) {
                                //tr_finance_invtagihan == a
                                $q7 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_finance_invtagihan
                                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, KetFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                                VALUES
                                                                ('$IdSpkUpahHd', '$NoInv', '$InvDate_FormPay', '$InvDueDate_FormPay', '$DatePaySchedule_FormPay', '$TotalTagihan_FormAddPay', 'a', '$IdOpnameUpahHd_detail', '$UserId', now(), '$IdTaskHd', '$IdMandor', '$IdProjectDefault', '$KodeUtkTgh')
                                                        ");

                                if ($q7 == true) {
                                    //PPN
                                    if ($TipePembayaran_FormAddPay != 3) {
                                        if ($IdPpn_FormAddPay != 100 AND $IdPpn_FormAddPay != 0) {
                                            $q8 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_tax_hd
                                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp)
                                                                        VALUES
                                                                        ('$NoFp_FormAddPay','$TglFp_FormAddPay','$IdPpn_FormAddPay','i','$NoInv','$TagihanPpn_FormAddPay','$IdTaskHd','$IdSpkUpahHd','a','$UserId', now(), '".($DppTagihan_FormAddPay-$DppRetensi_FormAddPay)."')
                                                                ");
                                        } else {
                                            $q8 = true;
                                        }

                                        //PPN
                                        if ($IdPph_FormAddPay != 101 AND $IdPph_FormAddPay != 0) {
                                            $q9 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_tax_hd
                                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp)
                                                                        VALUES
                                                                        ('0','$InvDate_FormPay','$IdPph_FormAddPay','i','$NoInv','$TagihanPph_FormAddPay','$IdTaskHd','$IdSpkUpahHd','a','$UserId', now(), '".($DppTagihan_FormAddPay-$DppRetensi_FormAddPay)."')
                                                                ");
                                        } else {
                                            $q9 = true;
                                        }
                                    } else {
                                        $q8 = true;
                                        $q9 = true;
                                    }



                                    if ($q8 == true and $q9 == true) {
                                        ob_start();
                                        include "../View_MonitoringUpah.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                        Proses Pembayaran untuk Task ID # ' . $IdTaskHd . ' berhasil dibuat, Saat ini transakai sedang menunggu posting. Notifikasi sudah dikirimkan via telegram channel',
                                            'html' => $html
                                        );
                                    } else {
                                        if ($TipePembayaran_FormAddPay == 2) {
                                            //kunci cop
                                            $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                                                                tr_upah_cop
                                                                                SET
                                                                                    StatusUpahCop = 'a'
                                                                                WHERE
                                                                                    StatusUpahCop = 'b' AND
                                                                                    IdOpnameUpahHd  = '" . $IdOpnameUpahHd_detail . "' AND
                                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                                            ");
                                        }

                                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                                                tr_upah_payment
                                                                            WHERE
                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                                TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                                TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                                TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                                StatusSubPay = 'a' AND
                                                                                SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                InputBy = '" . $UserId . "' AND
                                                                                TipePembayaran = '" . $TipePembayaran_FormAddPay . "' 
                                                                        ");

                                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                                    tr_task_hd
                                                                                SET
                                                                                    StatusTaskHd = 'a',
                                                                                    ProsesBy = null,
                                                                                    ProsesDate = null
                                                                                WHERE
                                                                                    StatusTaskHd = 'b' AND
                                                                                    IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                                    NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                            ");

                                        $gagal_q7 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_finance_invtagihan
                                                                            where
                                                                                IdTransaksi = '$IdSpkUpahHd' AND
                                                                                InvNo = '$NoInv' AND
                                                                                InvDate = '$InvDate_FormPay' AND
                                                                                IdProject = '$IdProjectDefault' AND
                                                                                StatusFinInvTag = 'a'
                                                                        ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                        );
                                    }
                                } else {
                                    if ($TipePembayaran_FormAddPay == 2) {
                                        //kunci cop
                                        $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                                                            tr_upah_cop
                                                                            SET
                                                                                StatusUpahCop = 'a'
                                                                            WHERE
                                                                                StatusUpahCop = 'b' AND
                                                                                IdOpnameUpahHd  = '" . $IdOpnameUpahHd_detail . "' AND
                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                                        ");
                                    }

                                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                                            tr_upah_payment
                                                                        WHERE
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                            TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                            TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                            TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                            StatusSubPay = 'a' AND
                                                                            SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                                                            InputBy = '" . $UserId . "' AND
                                                                            TipePembayaran = '" . $TipePembayaran_FormAddPay . "' 
                                                                    ");

                                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'a',
                                                                                ProsesBy = null,
                                                                                ProsesDate = null
                                                                            WHERE
                                                                                StatusTaskHd = 'b' AND
                                                                                IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                                NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                        ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                    );
                                }
                            } else {
                                if ($TipePembayaran_FormAddPay == 2) {
                                    //kunci cop
                                    $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                                                        tr_upah_cop
                                                                        SET
                                                                            StatusUpahCop = 'a'
                                                                        WHERE
                                                                            StatusUpahCop = 'b' AND
                                                                            IdOpnameUpahHd  = '" . $IdOpnameUpahHd_detail . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                                    ");
                                }

                                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                                        tr_upah_payment
                                                                    WHERE
                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                        DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                        TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                        TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                        TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                        StatusSubPay = 'a' AND
                                                                        SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                        InputBy = '" . $UserId . "' AND
                                                                        TipePembayaran = '" . $TipePembayaran_FormAddPay . "' 
                                                                ");

                                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            ProsesBy = null,
                                                                            ProsesDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'b' AND
                                                                            IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                    ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                );
                            }
                        } else {
                            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                                        tr_upah_payment
                                                                    WHERE
                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                        DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                        TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                        TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                        TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                        StatusSubPay = 'a' AND
                                                                        SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                        InputBy = '" . $UserId . "' AND
                                                                        TipePembayaran = '" . $TipePembayaran_FormAddPay . "' 
                                                                ");

                            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            ProsesBy = null,
                                                                            ProsesDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'b' AND
                                                                            IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                    ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                            );
                        }
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                                    tr_upah_payment
                                                                WHERE
                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                    DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                    TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                    TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                    TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                    StatusSubPay = 'a' AND
                                                                    SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                                                    InputBy = '" . $UserId . "' AND
                                                                    TipePembayaran = '" . $TipePembayaran_FormAddPay . "' 
                                                            ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status Task sudah berubah, Silahkan refresh browser dan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi ini sudah ada alokasi untuk uang muka.!',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor Opname ini sudah pernah dipakai !',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
