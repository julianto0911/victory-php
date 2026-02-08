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
include('../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormAddPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));
$TabWindow = 2;

//content
$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdOpnameSubkonHd_detail = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameSubkonHd_detail']));

$IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

$DppTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppTagihan_FormAddPay']));
$DppTagihan_FormAddPay = preg_replace('/\D/', '', $DppTagihan_FormAddPayKotor);

$TotalTagihan_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormAddPay']));
$TotalTagihan_FormAddPay = preg_replace('/\D/', '', $TotalTagihan_FormAddPayKotor);

$TagihanPpn_FormAddPayKotor  = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpn_FormAddPay']));
$TagihanPpn_FormAddPay = preg_replace('/\D/', '', $TagihanPpn_FormAddPayKotor);

$TagihanPph_FormAddPayKotor = (mysqli_real_escape_string($koneksi, trim($_POST['TagihanPph_FormAddPay'])));
$TagihanPph_FormAddPay = 0 - (preg_replace('/\D/', '', $TagihanPph_FormAddPayKotor));

$TotalPotonganCn_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalPotonganCn_FormAddPay']));
$TotalPotonganCn_FormAddPay = preg_replace('/\D/', '', $TotalPotonganCn_FormAddPayKotor);

$DppAdv_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppAdv_FormAddPay']));
$DppAdv_FormAddPay = preg_replace('/\D/', '', $DppAdv_FormAddPayKotor);

$DppRetensi_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppRetensi_FormAddPay']));
$DppRetensi_FormAddPay = preg_replace('/\D/', '', $DppRetensi_FormAddPayKotor);

$BiayaLain_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['BiayaLain_FormAddPay']));
$BiayaLain_FormAddPay = preg_replace('/\D/', '', $BiayaLain_FormAddPayKotor);

//DP
//$IdTrUpload_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormAddPay']));
$InvNo_FormPay = strtoupper(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormPay']))));
$InvDate_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate_FormPay'])));
$InvDueDate_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDate_FormPay'])));
$DatePaySchedule_FormPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DatePaySchedule_FormPay'])));

$IdSupplier_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddPay']));

//NPWP thing
$NoFp_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['NoFp_FormAddPay']));
$TglFp_FormAddPay = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglFp_FormAddPay'])));

$DppLain_FormAddPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppLain_FormAddPay']));
$DppLain_FormAddPayKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLain_FormAddPayKotor), ".,");
$DppLain_FormAddPay = trim(preg_replace("/[,]/", ".", $DppLain_FormAddPayKotor1), ".,"); //harga koma


if ($NoFp_FormAddPay != 'undefined') {
    //cek dulu NoFp_FormAddPay harus 19 digit termnasuk titik
    $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp_FormAddPay), ".,");
    $JumlahDigitFp = strlen($NomorSaja);

    if ($JumlahDigitFp <= 17) {
        if ($TglFp_FormAddPay != '--' or $TglFp_FormAddPay != '' or  $TglFp_FormAddPay != 'undefined' or $DppLain_FormAddPay > 0) {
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


$DppNet = $DppTagihan_FormAddPay - $DppAdv_FormAddPay - $DppRetensi_FormAddPay;

if ($CekDigitFp == true) {
    if ($IdTaskHd != 0) {
        //cek isi task
        $q01 = mysqli_query($koneksi, "SELECT
                                            KetTaskHd
                                        FROM
                                            tr_task_hd
                                        WHERE
                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                            StatusTaskHd = 'a'
                                    ");

        $ada_q01 = mysqli_num_rows($q01);

        //cek keterangan task
        $data_q01 = mysqli_fetch_assoc($q01);
        $KetTaskHdDba = $data_q01['KetTaskHd'];
        $FilterKetTaskHdDba = substr($KetTaskHdDba, 0, 25);

        //cek dulu apa task masih ada
        $q10 = mysqli_query($koneksi, "SELECT
                                            IdTaskHd,
                                            StatusTaskHd
                                        FROM
                                            tr_task_hd
                                        WHERE
                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                            NoTransaksi = '" . $IdDraftHd . "'
                                        ");
        $data_q10 = mysqli_fetch_array($q10);
        $StatusTaskHd = $data_q10['StatusTaskHd'];

        //echo '$TipePembayaran_FormAddPay = '.$TipePembayaran_FormAddPay;

        if ($StatusTaskHd == 'a') {

            //TRANSAKSI KASBON // ==> belum dicek
            if ($TipePembayaran_FormAddPay == 3) {
                if ($FilterKetTaskHdDba == 'Setujui atau tolak Kasbon') {
                    $KeyWords = 'kasbon ' . $DppTagihan_FormAddPay;

                    $NilaiRupiah = preg_replace('/\D/', '', $KetTaskHdDba);

                    //cek status == a
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        IdSubkonCnDt
                                                    FROM
                                                        tr_subkon_cn_dt
                                                    WHERE
                                                            TotalSubkonCnDt  = '" . $NilaiRupiah . "' AND
                                                            IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                            StatusSubkonCnDt = 'b' AND
                                                            OpnamePotong is null
                                                    ");

                    $data_q1 = mysqli_fetch_assoc($q1);
                    $IdSubkonCnDt = $data_q1['IdSubkonCnDt'];

                    $ada_q1 = mysqli_num_rows($q1);

                    if ($ada_q1 == 1) {
                        if ($DppTagihan_FormAddPay != ''  and $TotalTagihan_FormAddPay != '' and $TipePembayaran_FormAddPay != '' and $IdOpnameSubkonHd_detail != 'undefined' and $IdOpnameSubkonHd_detail != 'null') {
                            //cek nomor opname apa suida perha dipakaipada tr_subkon_payment
                            $q5 = mysqli_query($koneksi, "SELECT
                                                                IdSubkonPayment
                                                            FROM
                                                                tr_subkon_payment
                                                            WHERE
                                                                IdOpnameSubkonHd = '" . $IdOpnameSubkonHd_detail . "' AND
                                                                IdSpkSubkonHd =  '" . $IdDraftHd . "'
                                                            ");

                            $ada_q5 = mysqli_num_rows($q5);

                            if ($ada_q5 >= 0) {
                                //cek uang muka
                                $q4 = mysqli_query($koneksi, "SELECT
                                                                    IdSubkonPayment
                                                                FROM
                                                                    tr_subkon_payment
                                                                WHERE
                                                                    tr_subkon_payment.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                    tr_subkon_payment.TipePembayaran = '" . $TipePembayaran_FormAddPay . "'
                                                            ");
                                $Ada_q4 = mysqli_num_rows($q4);

                                if ($TipePembayaran_FormAddPay != 1) {
                                    $Lanjut = 'oke1';
                                } else {
                                    if ($Ada_q4 == 0) {
                                        $Lanjut = 'oke1';
                                    } else {
                                        $Lanjut = 'NotOke1';
                                    }
                                }

                                if ($Lanjut == 'oke1') {
                                    //insert tr_subkon_payment
                                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_subkon_payment
                                                                        (IdSpkSubkonHd, TglSubPay, DppTagihan, DppAdvPayment, TagihanPpn, TagihanPph, TotalPotonganCn, DppRetensi, BiayaLain, TotalTagihan, StatusSubPay, SisaTagihan, IdTaskHd, TipePembayaran, IdOpnameSubkonHd, InputBy, InputDate)
                                                                        VALUES
                                                                        ('" . $IdDraftHd . "','" . date('Y-m-d') . "','" . $DppTagihan_FormAddPayKotor . "','" . $DppAdv_FormAddPayKotor . "','" . $TagihanPpn_FormAddPayKotor . "','" . $TagihanPph_FormAddPayKotor . "','" . $TotalPotonganCn_FormAddPayKotor . "','" . $DppRetensi_FormAddPayKotor . "','" . $BiayaLain_FormAddPayKotor . "','" . $TotalTagihan_FormAddPayKotor . "','a','" . $TotalTagihan_FormAddPayKotor . "','" . $IdTaskHd . "','" . $TipePembayaran_FormAddPay . "','" . $IdOpnameSubkonHd_detail . "','" . $UserId . "',now())
                                                                    ");

                                    if ($q2) {
                                        $q6 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_finance_invtagihan
                                                                            (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                                            VALUES
                                                                            ('" . $IdDraftHd . "', 'CNMANUAL', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', '" . $DppTagihan_FormAddPayKotor . "', 'a', '" . $UserId . "', now(), '" . $IdTaskHd . "', '" . $IdSupplier_FormAddPay . "', '" . $IdProjectDefault . "', 'SPS')                                    
                                                                    ");

                                        if ($q6) {
                                            $Lanjut = 'Oke';
                                        } else {
                                            //gagal q6
                                            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_subkon_payment
                                                                                    WHERE
                                                                                        IdSpkSubkonHd = '" . $IdDraftHd . "',
                                                                                        TglSubPay = '" . date('Y-m-d') . "',
                                                                                        DppTagihan = '" . $DppTagihan_FormAddPayKotor . "',
                                                                                        DppAdvPayment = '" . $DppAdv_FormAddPayKotor . "',
                                                                                        TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "',
                                                                                        TagihanPph = '" . $TagihanPph_FormAddPayKotor . "',
                                                                                        TotalPotonganCn = '" . $TotalPotonganCn_FormAddPayKotor . "',
                                                                                        DppRetensi = '" . $DppRetensi_FormAddPayKotor . "',
                                                                                        BiayaLain = '" . $BiayaLain_FormAddPayKotor . "',
                                                                                        TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "',
                                                                                        StatusSubPay = 'a',
                                                                                        SisaTagihan = '" . $TotalTagihan_FormAddPayKotor . "',
                                                                                        IdTaskHd = '" . $IdTaskHd . "',
                                                                                        TipePembayaran = '" . $TipePembayaran_FormAddPay . "',
                                                                                        InputBy = '" . $UserId . "'
                                                                            ");
                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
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
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor Opname ini sudah pernah dipakai 1!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan 1 !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Reject gagal karena status CN sudah berubah !',
                        );
                    }
                }
            }

            //TRANSAKSI DP ==> disini 
            else if ($TipePembayaran_FormAddPay == 1) {
                $KeyWords = 'dp ' . $DppTagihan_FormAddPay;

                //cek data kosong
                if ($InvNo_FormPay != '' and $InvDate_FormPay != '--' and $InvDueDate_FormPay != '--' and $DatePaySchedule_FormPay != '--' and $TotalTagihan_FormAddPay > 0) {
                    //insert tr_subkon_payment
                    $qDp2 = mysqli_query($koneksi, "SELECT
                                                                IdSubkonPayment
                                                            from
                                                                tr_subkon_payment
                                                            where
                                                                IdTaskHd = '" . $IdTaskHd . "'
                                                        ");
                    $ada_qDp2 = mysqli_num_rows($qDp2);

                    if ($ada_qDp2 == 0) {
                        //cek tr_finance_invtagihan
                        $qDp3 = mysqli_query($koneksi, "SELECT
                                                            IdTransaksi
                                                        FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            IdTransaksi = '" . $IdDraftHd . "' AND
                                                            InvNo = '" . $InvNo_FormPay . "'
                                                    ");
                        $ada_qDp3 = mysqli_num_rows($qDp3);


                        if ($ada_qDp3 == 0) {
                            //cek apa sudah pernah ada transaksi DP
                            $qDp5 = mysqli_query($koneksi, "SELECT
                                                                IdSubkonPayment
                                                            FROM
                                                                tr_subkon_payment
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                TipePembayaran = 1
                                                            ");
                            $JumlahAdaDp = mysqli_num_rows($qDp5);

                            if ($JumlahAdaDp >= 0) { //ini harusnya dp cuma 1x sementara bebasin dulu aja
                                //MULAI INSERT
                                $qDp1 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_subkon_payment
                                                                    (IdSpkSubkonHd, TglSubPay, DppTagihan,  DppAdvPayment, TagihanPpn, TagihanPph, TotalPotonganCn, DppRetensi, BiayaLain, TotalTagihan, StatusSubPay, SisaTagihan, IdTaskHd, TipePembayaran, InputBy, InputDate)
                                                                    VALUES
                                                                    ('" . $IdDraftHd . "','" . date('Y-m-d') . "','" . $DppTagihan_FormAddPay . "', '0','" . $TagihanPpn_FormAddPay . "','" . $TagihanPph_FormAddPay . "','0','0','0','" . $TotalTagihan_FormAddPay . "','a','" . $TotalTagihan_FormAddPay . "','" . $IdTaskHd . "','" . $TipePembayaran_FormAddPay . "','" . $UserId . "',now())
                                                                    ");

                                if ($qDp1) {
                                    //insert tr_finance_invtagihan
                                    $qDp4 = mysqli_query($koneksi, "INSERT INTO
                                                                                tr_finance_invtagihan
                                                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                                                VALUES
                                                                                ('" . $IdDraftHd . "', '" . $InvNo_FormPay . "', '" . $InvDate_FormPay . "', '" . $InvDueDate_FormPay . "', '" . $DatePaySchedule_FormPay . "', '" . $TotalTagihan_FormAddPay . "', 'a', '" . $UserId . "', now(), '" . $IdTaskHd . "', '" . $IdSupplier_FormAddPay . "' , '" . $IdProjectDefault . "', 'SPS')
                                                                            ");
                                    if ($qDp4) {
                                        $Lanjut = 'Oke'; //check oke
                                    } else {
                                        $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                    tr_subkon_payment
                                                                                WHERE
                                                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                    TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                    InputDate = '" . $UserId . "' 
                                                                            ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 01!',
                                        );
                                    }
                                } else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 0202!',
                                    );
                                }
                            } else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> SPK ini sudah pernah melakukan pembayaran DP.!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 211!',
                            );
                        }
                    } else {
                        //gagal qDp1
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan 2!',
                    );
                }
            }

            //TRANSAKSI PROGRESS
            else if ($TipePembayaran_FormAddPay == 2) {
                $KeyWords = 'opname ' . $IdOpnameSubkonHd_detail;
                //cek data kosong
                //echo 'InvNo_FormPay = '.$InvNo_FormPay.'<br>';
                //echo '$InvDate_FormPay = '.$InvDate_FormPay.'<br>';
                //echo '$InvDueDate_FormPay = '.$InvDueDate_FormPay.'<br>';
                //echo '$DatePaySchedule_FormPay = '.$DatePaySchedule_FormPay.'<br>';
                //echo '$TotalTagihan_FormAddPay = '.$TotalTagihan_FormAddPay.'<br>';
                //echo '$TipePembayaran_FormAddPay = '.$TipePembayaran_FormAddPay.'<br>';


                if ($InvNo_FormPay != '' and $InvDate_FormPay != '--' and $InvDueDate_FormPay != '--' and $DatePaySchedule_FormPay != '--' and $TotalTagihan_FormAddPay > 0 and $IdOpnameSubkonHd_detail != 'null') {

                    //insert tr_subkon_payment
                    $qDp2 = mysqli_query($koneksi, "SELECT
                                                            IdSubkonPayment
                                                        from
                                                            tr_subkon_payment    
                                                        where
                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                    ");
                    $ada_qDp2 = mysqli_num_rows($qDp2);
                    //echo '$ada_qDp2 = '.$ada_qDp2.'<br>';

                    if ($ada_qDp2 == 0) {
                        //cek tr_finance_invtagihan
                        $qDp3 = mysqli_query($koneksi, "SELECT
                                                            IdTransaksi
                                                        FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            IdTransaksi = '" . $IdOpnameSubkonHd_detail . "'
                                                        ");
                        $ada_qDp3 = mysqli_num_rows($qDp3);
                        //echo '$ada_qDp3 = '.$ada_qDp3.'<br>';

                        if ($ada_qDp3 == 0) {
                            if ($ada_qDp3 == 0) {
                                $qDp1 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_subkon_payment
                                                                    (IdSpkSubkonHd, TglSubPay, DppTagihan,  DppAdvPayment, TagihanPpn, TagihanPph, TotalPotonganCn, DppRetensi, BiayaLain, TotalTagihan, StatusSubPay, SisaTagihan, IdTaskHd, TipePembayaran, IdOpnameSubkonHd, InputBy, InputDate)
                                                                    VALUES
                                                                    ('$IdDraftHd','" . date('Y-m-d') . "', '$DppTagihan_FormAddPayKotor', '$DppAdv_FormAddPayKotor', '$TagihanPpn_FormAddPayKotor', '$TagihanPph_FormAddPayKotor', '$TotalPotonganCn_FormAddPayKotor', '$DppRetensi_FormAddPayKotor', '$BiayaLain_FormAddPayKotor', '$TotalTagihan_FormAddPayKotor','a','$TotalTagihan_FormAddPayKotor','$IdTaskHd','$TipePembayaran_FormAddPay','$IdOpnameSubkonHd_detail','$UserId', now())
                                                                ");
                            

                                if ($qDp1) {
                                    //insert tr_finance_invtagihan
                                    //disini tadinya $IdOpnameSubkonHd_detail dirubah ke $IdDraftHd untuk tarikan data pajak
                                    $qDp4 = mysqli_query($koneksi, "INSERT INTO
                                                                                tr_finance_invtagihan
                                                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                                                VALUES
                                                                                ('" . $IdDraftHd . "', '" . $InvNo_FormPay . "', '" . $InvDate_FormPay . "', '" . $InvDueDate_FormPay . "', '" . $DatePaySchedule_FormPay . "', '" . $TotalTagihan_FormAddPayKotor . "', 'a', '" . $UserId . "', now(), '" . $IdTaskHd . "', '" . $IdSupplier_FormAddPay . "', '" . $IdProjectDefault . "', 'SOS')                                    
                                                                            ");
                                    if ($qDp4) {
                                        //mengunci document tr_transaksi_upload
                                        $qDp5 = mysqli_query($koneksi, "UPDATE
                                                                                tr_transaksi_upload
                                                                            SET
                                                                                StatusTrUpload = 'b'
                                                                            WHERE
                                                                                IdTrUpload = '" . $IdTrUpload_FormAddPay . "'
                                                                            ");
                                        if ($qDp5) {
                                            //merubah tr_subkon_cop a --> b
                                            $qDp7 = mysqli_query($koneksi, "UPDATE
                                                                                    tr_subkon_cop
                                                                                set
                                                                                    StatusSubkonCop = 'b'
                                                                                WHERE
                                                                                    StatusSubkonCop = 'a' AND
                                                                                    IdOpnameSubkonHd = '" . $IdOpnameSubkonHd_detail . "' AND
                                                                                    IdSpkSubkonHd = '" . $IdDraftHd . "'
                                                                                ");
                                            if ($qDp7) {
                                                
                                                $Lanjut = 'Oke';
                                            } else {
                                                $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                                tr_subkon_payment
                                                                                            WHERE
                                                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                                DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                                                TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                                                TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                                                TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                SisaTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                                TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                                IdTrUpload = '" . $IdTrUpload_FormAddPay . "' AND
                                                                                                InputDate = '" . $UserId . "' AND
                                                                                                IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd_detail . "'
                                                                                        ");
                                                $gagal_qDp4 = mysqli_query($koneksi, "DELETE FROM
                                                                                                    tr_finance_invtagihan
                                                                                                WHERE
                                                                                                    IdTransaksi = '" . $IdDraftHd . "' and
                                                                                                    InvNo = '" . $InvNo_FormPay . "' and
                                                                                                    InvDate = '" . $InvDate_FormPay . "' and
                                                                                                    InvDueDate = '" . $InvDueDate_FormPay . "' and
                                                                                                    PaySchDate = '" . $DatePaySchedule_FormPay . "' and
                                                                                                    TotalInv = '" . $TotalTagihan_FormAddPayKotor . "' and
                                                                                                    StatusFinInvTag = 'a' and
                                                                                                    InputBy = '" . $UserId . "'
                                                                                                ");

                                                $gagal_qDp5 = mysqli_query($koneksi, "UPDATE
                                                                                                tr_transaksi_upload
                                                                                            SET
                                                                                                StatusTrUpload = 'a'
                                                                                            WHERE
                                                                                                IdTrUpload = '" . $IdTrUpload_FormAddPay . "'
                                                                                            ");

                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !(qDp6)',
                                                );
                                            }
                                        } else {
                                            $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                                        tr_subkon_payment
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                                        DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                                                        TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                                                        TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                                                        TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                        SisaTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                                        TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                                        IdTrUpload = '" . $IdTrUpload_FormAddPay . "' AND
                                                                                                        InputDate = '" . $UserId . "' AND
                                                                                                        IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd_detail . "'
                                                                                                ");
                                            $gagal_qDp4 = mysqli_query($koneksi, "DELETE FROM
                                                                                                        tr_finance_invtagihan
                                                                                                    WHERE
                                                                                                        IdTransaksi = '" . $IdDraftHd . "' and
                                                                                                        InvNo = '" . $InvNo_FormPay . "' and
                                                                                                        InvDate = '" . $InvDate_FormPay . "' and
                                                                                                        InvDueDate = '" . $InvDueDate_FormPay . "' and
                                                                                                        PaySchDate = '" . $DatePaySchedule_FormPay . "' and
                                                                                                        TotalInv = '" . $TotalTagihan_FormAddPayKotor . "' and
                                                                                                        StatusFinInvTag = 'a' and
                                                                                                        InputBy = '" . $UserId . "'
                                                                                                    ");

                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !(qDp5)',
                                            );
                                        }
                                    } else {
                                        $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                                        tr_subkon_payment
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                                        DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                                                        TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                                                        TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                                                        TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                        SisaTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                                        TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                                        IdTrUpload = '" . $IdTrUpload_FormAddPay . "' AND
                                                                                                        InputDate = '" . $UserId . "' AND
                                                                                                        IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd_detail . "'
                                                                                                ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 01!',
                                        );
                                    }
                                } else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 021!',
                                    );
                                }
                            } else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 111!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 222 !',
                            );
                        }
                    } else {
                        //gagal qDp1
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan 001!',
                    );
                }
            }

            //LAST PAYMENT
            else if ($TipePembayaran_FormAddPay == 4) {
                $KeyWords = 'Close ' . $IdDraftHd;

                //cek data kosong
                if ($InvNo_FormPay != '' and $InvDate_FormPay != '--' and $InvDueDate_FormPay != '--' and $DatePaySchedule_FormPay != '--' and $TotalTagihan_FormAddPay > 0) {
                    //insert tr_subkon_payment
                    $qDp2 = mysqli_query($koneksi, "SELECT
                                                                IdSubkonPayment
                                                            from
                                                                tr_subkon_payment    
                                                            where
                                                                IdTaskHd = '" . $IdTaskHd . "'
                                                        ");
                    $ada_qDp2 = mysqli_num_rows($qDp2);

                    if ($ada_qDp2 == 0) {
                        //cek tr_finance_invtagihan
                        $qDp3 = mysqli_query($koneksi, "SELECT
                                                            IdTransaksi
                                                        FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            IdTransaksi = '" . $IdDraftHd . "' AND
                                                            InvNo = '" . $InvNo_FormPay . "'
                                                    ");
                        $ada_qDp3 = mysqli_num_rows($qDp3);


                        if ($ada_qDp3 <= 0) {

                            //cek apa sudah pernah ada transaksi DP
                            $qDp5 = mysqli_query($koneksi, "SELECT
                                                                IdSubkonPayment
                                                            FROM
                                                                tr_subkon_payment
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                TipePembayaran = 4
                                                            ");
                            $JumlahAdaDp = mysqli_num_rows($qDp5);

                            if ($JumlahAdaDp == 0) {
                                if ($ada_qDp3 == 0) {
                                    /*
                                    echo 'IdDraftHd = '.$IdDraftHd.'<br>';
                                    echo '$DppTagihan_FormAddPayKotor = '.$DppTagihan_FormAddPayKotor.'<br>';
                                    echo '$DppAdv_FormAddPayKotor = '.$DppAdv_FormAddPayKotor.'<br>';
                                    echo '$TagihanPpn_FormAddPayKotor = '.$TagihanPpn_FormAddPayKotor.'<br>';
                                    echo '$TagihanPph_FormAddPayKotor = '.$TagihanPph_FormAddPayKotor.'<br>';
                                    echo '$TotalPotonganCn_FormAddPayKotor = '.$TotalPotonganCn_FormAddPayKotor.'<br>';
                                    echo '$DppRetensi_FormAddPayKotor = '.$DppRetensi_FormAddPayKotor.'<br>';
                                    echo '$BiayaLain_FormAddPayKotor = '.$BiayaLain_FormAddPayKotor.'<br>';
                                    echo '$TotalTagihan_FormAddPayKotor = '.$TotalTagihan_FormAddPayKotor.'<br>';
                                    
                                     echo 'IdTaskHd = '.$IdTaskHd.'<br>';
                                      echo 'TipePembayaran_FormAddPay = '.$TipePembayaran_FormAddPay.'<br>';
                                       echo 'IdOpnameSubkonHd_detail = '.$IdOpnameSubkonHd_detail.'<br>';
                                        echo 'UserId = '.$UserId.'<br>';
                                        echo 'IdTrUpload_FormAddPay = '.$IdTrUpload_FormAddPay.'<br>';
                                    */

                                    if ($IdOpnameSubkonHd_detail == '') {
                                        $IdOpnameSubkonHd_detail = 0;
                                    }
                                    if ($IdTrUpload_FormAddPay == '') {
                                        $IdTrUpload_FormAddPay = 0;
                                    }

                                    $qDp1 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_subkon_payment
                                                                            (IdSpkSubkonHd, TglSubPay, DppTagihan, DppAdvPayment, TagihanPpn, TagihanPph, TotalPotonganCn, DppRetensi, BiayaLain, TotalTagihan, StatusSubPay, SisaTagihan, IdTaskHd, TipePembayaran, IdOpnameSubkonHd, InputBy, InputDate, IdTrUpload)
                                                                            VALUES
                                                                            ('$IdDraftHd','" . date('Y-m-d') . "','$DppTagihan_FormAddPayKotor', '$DppAdv_FormAddPayKotor','$TagihanPpn_FormAddPayKotor','$TagihanPph_FormAddPayKotor','$TotalPotonganCn_FormAddPayKotor','$DppRetensi_FormAddPayKotor','$BiayaLain_FormAddPayKotor','$TotalTagihan_FormAddPayKotor','a','$TotalTagihan_FormAddPayKotor','$IdTaskHd','$TipePembayaran_FormAddPay','$IdOpnameSubkonHd_detail','$UserId',now(),'$IdTrUpload_FormAddPay')
                                                                        ");


                                    if ($qDp1) {
                                        //insert tr_finance_invtagihan
                                        $qDp4 = mysqli_query($koneksi, "INSERT INTO
                                                                                tr_finance_invtagihan
                                                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                                                VALUES
                                                                                ('" . $IdDraftHd . "', '" . $InvNo_FormPay . "', '" . $InvDate_FormPay . "', '" . $InvDueDate_FormPay . "', '" . $DatePaySchedule_FormPay . "', '" . $TotalTagihan_FormAddPayKotor . "', 'a', '" . $UserId . "', now(), '" . $IdTaskHd . "', '" . $IdSupplier_FormAddPay . "', '" . $IdProjectDefault . "', 'SPS')                                    
                                                                            ");
                                        if ($qDp4) {
                                            //mengunci document tr_transaksi_upload
                                            $qDp5 = mysqli_query($koneksi, "UPDATE
                                                                                                    tr_transaksi_upload
                                                                                                SET
                                                                                                    StatusTrUpload = 'b'
                                                                                                WHERE
                                                                                                    IdTrUpload = '" . $IdTrUpload_FormAddPay . "'
                                                                                                ");
                                            if ($qDp5) {
                                                $Lanjut = 'Oke';
                                            } else {
                                                $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                                            tr_subkon_payment
                                                                                                        WHERE
                                                                                                            IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                                            DppTagihan = '" . $DppTagihan_FormAddPay . "' AND
                                                                                                            TagihanPpn = '" . $TagihanPpn_FormAddPay . "' AND
                                                                                                            TagihanPph = '" . $TagihanPph_FormAddPay . "' AND
                                                                                                            TotalTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                                                            SisaTagihan = '" . $TotalTagihan_FormAddPay . "' AND
                                                                                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                                            TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                                            IdTrUpload = '" . $IdTrUpload_FormAddPay . "' AND
                                                                                                            InputDate = '" . $UserId . "'  
                                                                                                    ");
                                                $gagal_qDp4 = mysqli_query($koneksi, "DELETE FROM
                                                                                                            tr_finance_invtagihan
                                                                                                        WHERE
                                                                                                            IdTransaksi = '" . $IdDraftHd . "' and
                                                                                                            InvNo = '" . $InvNo_FormPay . "' and
                                                                                                            InvDate = '" . $InvDate_FormPay . "' and
                                                                                                            InvDueDate = '" . $InvDueDate_FormPay . "' and
                                                                                                            PaySchDate = '" . $DatePaySchedule_FormPay . "' and
                                                                                                            TotalInv = '" . $TotalTagihan_FormAddPay . "' and
                                                                                                            StatusFinInvTag = 'a' and
                                                                                                            InputBy = '" . $UserId . "'
                                                                                                        ");

                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !(qDp5)',
                                                );
                                            }
                                        } else {
                                            $gagal_qDp1 = mysqli_query($koneksi, "DELETE FROM
                                                                                                            tr_subkon_payment
                                                                                                        WHERE
                                                                                                            IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                                                            DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                                                            TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                                                            TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                                                            TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                            SisaTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                                                                                            TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                                                            IdTrUpload = '" . $IdTrUpload_FormAddPay . "' AND
                                                                                                            InputDate = '" . $UserId . "' 
                                                                                                    ");

                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 01!',
                                            );
                                        }
                                    } else {
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 020101!',
                                        );
                                    }
                                } else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 1!',
                                    );
                                }
                            } else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Closing pembayaran sudah pernah dibuat untuk spk ini!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda 2!',
                            );
                        }
                    } else {
                        //gagal qDp1
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal. Silahkan refresh browser anda !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan 2!',
                    );
                }
            }


            //UPDATE TASK
            if ($Lanjut == 'Oke') {
                //update task
                $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'b',
                                                    ProsesBy = '" . $UserId . "',
                                                    ProsesDate = now(),
                                                    KeyWords = '" . $KeyWords . "'
                                                WHERE
                                                    StatusTaskHd = 'a' AND
                                                    IdTaskHd  = '" . $IdTaskHd . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    NoTransaksi = '" . $IdDraftHd . "'
                                            ");

                if ($q3) {
                    
                    //PAJAK PPN
                    if ($NoFp_FormAddPay != 'undefined') {
                        //mengambil ID PPN dari SPK 
                        $q8 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_dt.IdPpn AS IdTax,
                                                            ms_tax.KoefDpp,
                                                            ms_tax.KetTax AS KetPpn
                                                        FROM
                                                            tr_spk_subkon_dt,
                                                            ms_tax
                                                        WHERE
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND 
                                                            tr_spk_subkon_dt.IdPpn not in (100,0) AND
                                                            tr_spk_subkon_dt.IdPpn = ms_tax.IdTax
                                                        ");

                        $data_q8 = mysqli_fetch_assoc($q8);
                        $IdTax = $data_q8['IdTax']; //ppn
                        $KoefDpp = $data_q8['KoefDpp'];
                        $KetPpn  = $data_q8['KetPpn'];

                        if ($TipePembayaran_FormAddPay == 1) {
                            $TagihanPpn_Pakai = $TagihanPpn_FormAddPay;
                        } else {
                            $TagihanPpn_Pakai = $TagihanPpn_FormAddPayKotor;
                        }

                        //new
                        /*
                        $DppLainCek = $DppNet * $KoefDpp;
                        $PersenPpnNew = (filter_var($KetPpn, FILTER_SANITIZE_NUMBER_INT)) / 100;
                        $NilaiPpnNew = $DppLainCek * $PersenPpnNew;
                        $SelisihPpnNew = $TagihanPpn_Pakai - $NilaiPpnNew;
                        $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                        $DppLain = round($DppLainCek + $PembulatanDppLain);
                        */
                        //$DppLain =  $DppNet * $KoefDpp;
                        //$DppLain = $DppLain_FormAddPay;

                        //sampai sini


                        $q7 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('$NoFp_FormAddPay','$TglFp_FormAddPay','$IdTax','i','$InvNo_FormPay','$TagihanPpn_Pakai','$IdTaskHd','$IdDraftHd','a','$UserId', now(), '$DppNet', '$DppLain_FormAddPay')
                                                ");

                        if ($q7) {
                            $BerhasilQ7 = true;
                        } else {
                            $BerhasilQ7 = false;
                        }
                    } else {
                        $BerhasilQ7 = true;
                    }
                    
                    //echo '$BerhasilQ7 = '.$BerhasilQ7;

                    //Pajak PPH
                    if ($TagihanPph_FormAddPay < 0) {
                        //ada pph
                        //mengambil ID PPH dari SPK 
                        $q9 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_dt.IdPph AS IdPph
                                                        FROM
                                                            tr_spk_subkon_dt
                                                        WHERE
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND 
                                                            tr_spk_subkon_dt.IdPph not in (101,0)
                                                        ");

                        $data_q9 = mysqli_fetch_assoc($q9);
                        $IdPph = $data_q9['IdPph'];

                        if ($TipePembayaran_FormAddPay == 1) {
                            $TagihanPph_Pakai = $TagihanPph_FormAddPay;
                        } else {
                            $TagihanPph_Pakai = $TagihanPph_FormAddPayKotor;
                        }

                        $q10 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0','$InvDate_FormPay','$IdPph','i','$InvNo_FormPay','$TagihanPph_Pakai','$IdTaskHd','$IdDraftHd','a','$UserId', now(), '$DppNet', '$DppNet')
                                                ");
                        if ($q10) {
                            $BerhasilQ10 = true;
                        } else {
                            $BerhasilQ10 = false;
                        }
                       
                    } else {
                        $BerhasilQ10 = true;
                    }
                    
                    /*
                    echo '$BerhasilQ10 = '.$BerhasilQ10.'<br>';
                    echo '$TagihanPph_FormAddPay = '.$TagihanPph_FormAddPay.'<br>';
                    echo '<br>';
                    echo '$InvDate_FormPay = '.$InvDate_FormPay.'<br>';
                    echo '$IdPph = '.$IdPph.'<br>';
                    echo '$InvNo_FormPay = '.$InvNo_FormPay.'<br>';
                    echo '$TagihanPph_Pakai = '.$TagihanPph_Pakai.'<br>';
                    echo '$IdTaskHd = '.$IdTaskHd.'<br>';
                    echo '$IdDraftHd = '.$IdDraftHd.'<br>';
                    echo '$UserId = '.$UserId.'<br>';
                    echo '$DppNet = '.$DppNet.'<br>';
                    echo '$DppLain_FormAddPay = '.$DppLain_FormAddPay.'<br>';
                    */

                    if ($BerhasilQ7 == true and $BerhasilQ10 == true) {
                        ob_start();
                        include "../View_MonitoringSubkon.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Pengajuan Pembayaran untuk Task ID # ' . $IdTaskHd . ' berhasil dibuat, Saat ini transakai sedang menunggu posting',
                            'html' => $html
                        );
                    } else {
                        //PPN
                        $gagal_q7 = mysqli_query($koneksi, "DELETE FROM 
                                                                    tr_tax_hd
                                                                WHERE
                                                                    NoDoc = '" . $InvNo_FormPay . "' AND
                                                                    IdTax = '" . $IdTax . "' AND
                                                                    Amount = '" . $TagihanPpn_Pakai . "' AND
                                                                    KeluarMasuk = 'i' AND
                                                                    InputBy = '" . $UserId . "' AND
                                                                    NoFaktur = '" . $NoFp_FormAddPay . "'
                                                            ");

                        //PPH
                        $gagal_q7 = mysqli_query($koneksi, "DELETE FROM 
                                                                    tr_tax_hd
                                                                WHERE
                                                                    NoDoc = '" . $InvNo_FormPay . "' AND
                                                                    IdTax = '" . $IdPph . "' AND
                                                                    Amount = '" . $TagihanPph_Pakai . "' AND
                                                                    KeluarMasuk = 'i' AND
                                                                    InputBy = '" . $UserId . "' AND
                                                                    NoFaktur = '0'
                                                            ");


                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_subkon_payment
                                                                WHERE
                                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                    TglSubPay = '" . date('Y-m-d') . "' AND
                                                                    DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                    DppAdvPayment = '" . $DppAdv_FormAddPayKotor . "' AND
                                                                    TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                    TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                    TotalPotonganCn = '" . $TotalPotonganCn_FormAddPayKotor . "' AND
                                                                    DppRetensi = '" . $DppRetensi_FormAddPayKotor . "' AND
                                                                    BiayaLain = '" . $BiayaLain_FormAddPayKotor . "' AND
                                                                    TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                    StatusSubPay = 'a' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                                                    TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                    IdOpnameSubkonHd = '" . $IdOpnameSubkonHd_detail . "'
                                                        ");

                        $gagal_task = mysqli_query($koneksi, "Update
                                                                    tr_task_hd
                                                                set
                                                                    StatusTaskHd = 'a'
                                                                where
                                                                    StatusTaskHd = 'b' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    NoTransaksi = '" . $IdDraftHd . "' 
                                                                ");

                        $gagal_qDp3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_finance_invtagihan
                                                                    WHERE
                                                                        IdTransaksi = '" . $IdOpnameSubkonHd_detail . "' AND
                                                                        StatusFinInvTag = 'a' AND
                                                                        InputBy = '" . $UserId . "' AND
                                                                        InvNo = '" . $InvNo_FormPay . "'
                                                                ");

                        $gagal_cop = mysqli_query($koneksi, "UPDATE
                                                                    tr_subkon_cop
                                                                SET
                                                                    StatusSubkonCop = 'a'
                                                                where
                                                                    StatusSubkonCop = 'b' AND
                                                                    IdOpnameSubkonHd = '$IdOpnameSubkonHd_detail' and
                                                                    IdSpkSubkonHd = '$IdDraftHd' 
                                                            ");
                    }
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_subkon_payment
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                TglSubPay = '" . date('Y-m-d') . "' AND
                                                                DppTagihan = '" . $DppTagihan_FormAddPayKotor . "' AND
                                                                DppAdvPayment = '" . $DppAdv_FormAddPayKotor . "' AND
                                                                TagihanPpn = '" . $TagihanPpn_FormAddPayKotor . "' AND
                                                                TagihanPph = '" . $TagihanPph_FormAddPayKotor . "' AND
                                                                TotalPotonganCn = '" . $TotalPotonganCn_FormAddPayKotor . "' AND
                                                                DppRetensi = '" . $DppRetensi_FormAddPayKotor . "' AND
                                                                BiayaLain = '" . $BiayaLain_FormAddPayKotor . "' AND
                                                                TotalTagihan = '" . $TotalTagihan_FormAddPayKotor . "' AND
                                                                StatusSubPay = 'a' AND
                                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                                TipePembayaran = '" . $TipePembayaran_FormAddPay . "' AND
                                                                IdOpnameSubkonHd = '" . $IdOpnameSubkonHd_detail . "'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q3)2 !',
                    );
                }
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task ini sudah tidak tersedia. Silahkan refresh browser anda !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> format faktur pajak tidak sesuai atau nomor faktu pajak sudah pernah dipakai !',
    );
}



echo json_encode($response);
