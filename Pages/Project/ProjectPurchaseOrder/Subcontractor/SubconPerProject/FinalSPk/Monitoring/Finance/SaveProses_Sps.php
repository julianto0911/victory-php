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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSps'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormSps'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormSps'])); 
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksiDefault_FormSps'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHdDefault_FormSps'])); 

    //konten
    $IdPayGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormSps'])); 
    $TotalTagihan_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormSps'])); 
    $IdTaskGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormSps'])); //id task dari form
    

    //kontent
    $IdOpnameHd_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameGeneral_FormSps'])); 
    $NmProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSps'])); 
    $IdSupplier_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormSps'])); 
    $NmSupplier_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormSps'])); 
    $NilaiValidasi_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSps'])); 
    $TypeTrans_FormSps  = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSps'])); 

    $TotalTagihan_FormSps_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormSps'])); 
    $TotalTagihan_FormSps = preg_replace('/\D/','',$TotalTagihan_FormSps_kotor);

    $TglBayar_FormSps = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormSps'])));

    $CashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSps']));
    $NoRefCashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormSps']));
    $IdMasukDana_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormSps']));
    $BiayaBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['BiayaBank_FormSps']));

    $TotalBayar = $BiayaBank_FormSps + $TotalTagihan_FormSps; 

    //setting
    $KetHd_FormSps = 'Pembayaran Subkontraktor';
    $IdMsCashBank_FormSps = 7; //dari table ms_cashbank
    $IdMsCashBank_Biayabank_FormSps = 10; //biaya bank general

    //tele
    $Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '".$IdProjectDefault."'
                                    ");
    $DataTele = mysqli_fetch_assoc($Tele);
    $TelegramNotif = $DataTele['TelegramNotif'];
    
    $ApiToken = $DataTele['ApiToken'];
    $ChatId = $DataTele['ChatId'];

    //dp
    $TipePembayaranGeneral_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaranGeneral_FormSps']));
    
    //echo 'TotalTagihan_FormSps = '.$TotalTagihan_FormSps;

    if($NilaiValidasi_FormSps == 1){
        if($IdTaskHd != 0){
            if($IdTaskHd == $IdTaskGeneral_FormApprovePay){
                if($IdDraftHd != '' AND $NmProject_FormSps != '' AND $TypeTrans_FormSps != '' AND $IdProjectDefault != '' AND $TotalTagihan_FormSps != '' AND $IdTaskHd != '' AND $TglBayar_FormSps != '--' AND $CashBank_FormSps != 'null' AND $IdMasukDana_FormSps != 'undefined' AND $NoRefCashBank_FormSps != 'undefined' AND $IdMasukDana_FormSps != 'null' AND $NoRefCashBank_FormSps != '' AND $BiayaBank_FormSps !='' AND $IdOpnameHd_FormSps !=''){
                    //cek status tr_subkon_payment == C
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        StatusSubPay
                                                    FROM
                                                        tr_subkon_payment
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                        IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."'        
                                                    ");
                        $data_q1 = mysqli_fetch_array($q1);
                        $StatusSubPay = $data_q1['StatusSubPay'];

                        if($StatusSubPay == 'c'){
                            //MENGECEK APA TASK MASIH ADA
                            $q00 = mysqli_query($koneksi,"SELECT
                                                                StatusTaskHd
                                                            FROM
                                                                tr_task_hd
                                                            WHERE
                                                                IdTaskHd = '".$IdTaskHd."'
                                                            ");
                            $data_q00 = mysqli_fetch_assoc($q00);
                            $StatusTaskHd = $data_q00['StatusTaskHd'];
                                    
                            if($StatusTaskHd == 'b'){

                                //cek cashbank_hd double
                                $q3 = mysqli_query($koneksi,"SELECT
                                                                    IdTrCashBankHd
                                                                FROM
                                                                    tr_cashbank_hd
                                                                WHERE
                                                                    IdReferensi = '".$IdDraftHd."' AND
                                                                    TotalCashBank = '".$TotalBayar."' AND
                                                                    StatusCashBank = 'a' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    IdLawanTransaksi = '".$IdSupplier_FormSps."'
                                                                ");

                                $ada_q3 = mysqli_fetch_array($q3);

                                if($ada_q3 == 0){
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
                                        $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                        tr_cashbank_hd
                                                                        (IdTrCashBankHd, TglCashBank, TypeCashBank, IdMasukDana, KeluarMasuk, IdReferensi, TotalCashBank, NoReferensi, StatusCashBank, KetHd, IdProject, IdLawanTransaksi, TypeTransaksi, LastUpdateBy, LastUpdateDate)
                                                                        VALUES
                                                                        ('".$IdTrCashBankHd."','".$TglBayar_FormSps."','".$CashBank_FormSps."','".$IdMasukDana_FormSps."','o','".$IdOpnameHd_FormSps."','".$TotalBayar."','".$NoRefCashBank_FormSps."','a','".$KetHd_FormSps."','".$IdProjectDefault."','".$IdSupplier_FormSps."','".$TypeTrans_FormSps."','".$UserId."',now())
                                                                    ");

                                        if($q4){
                                            //insert tr_cashbank_dt
                                            //cek dulu data double pada tr_cashbank_dt
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                            IdTrCashBankDt 
                                                                        FROM
                                                                            tr_cashbank_dt
                                                                        WHERE
                                                                            IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                            IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                            TotalDt = '".$TotalBayar."' AND
                                                                            KetDt = '".$KetHd_FormSps."' AND
                                                                            NoRefDt  = '".$IdDraftHd."'
                                                                        ");
                                            $ada_q5 = mysqli_fetch_array($q5);

                                            if($ada_q5 == 0){
                                                $q6 = mysqli_query($koneksi,"INSERT INTO 
                                                                                tr_cashbank_dt
                                                                                (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                                VALUES
                                                                                ('".$IdTrCashBankHd."','".$IdMsCashBank_FormSps."','".$TotalTagihan_FormSps."','".$KetHd_FormSps."','".$IdDraftHd."')
                                                                            ");
                                                
                                                if($BiayaBank_FormSps > 0){
                                                    //ada biaya bank
                                                    $q6_BB = mysqli_query($koneksi,"INSERT INTO 
                                                                                tr_cashbank_dt
                                                                                (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                                VALUES
                                                                                ('".$IdTrCashBankHd."','".$IdMsCashBank_Biayabank_FormSps."','".$BiayaBank_FormSps."','".$KetHd_FormSps."','".$IdDraftHd."')
                                                                            ");
                                                }


                                                if($q6){
                                                    //mengbubah statu tr_subkon_cn_dt c --> d
                                                    $q7 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_subkon_payment
                                                                                SET
                                                                                    StatusSubPay = 'd',
                                                                                    ApproveBy = '".$UserId."',
                                                                                    ApproveDate = now(),
                                                                                    NoReffBayar = '".$NoRefCashBank_FormSps."'
                                                                                WHERE
                                                                                    StatusSubPay = 'c' AND
                                                                                    IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."' AND
                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                    IdTaskHd = '".$IdTaskHd."'
                                                                                ");
                                                    if($q7){
                                                        //merubah status tr_task_hd  b --> c
                                                        $q8 = mysqli_query($koneksi,"UPDATE
                                                                                        tr_task_hd
                                                                                    SET
                                                                                        StatusTaskHd = 'c',
                                                                                        DoneBy = '".$UserId."',
                                                                                        DoneDate = now()
                                                                                    WHERE
                                                                                        StatusTaskHd = 'b' AND
                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                    ");
                                                        if($q8){
                                                            if($TipePembayaranGeneral_FormSps != 3){
                                                                $q9 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_finance_invtagihan
                                                                                            SET
                                                                                                StatusFinInvTag = 'd',
                                                                                                PaidBy = '".$UserId."',
                                                                                                PaidDate = now()
                                                                                            WHERE
                                                                                                StatusFinInvTag = 'b' AND
                                                                                                IdTransaksi = '".$IdDraftHd."' AND
                                                                                                TotalInv = '".$TotalTagihan_FormSps."'
                                                                                                OR
                                                                                                StatusFinInvTag = 'b' AND
                                                                                                IdTransaksi = '".$IdOpnameHd_FormSps."' AND
                                                                                                TotalInv = '".$TotalTagihan_FormSps."'
                                                                                            ");
                                                                if($q9){
                                                                    $Lanjut = true;
                                                                }
                                                                else {
                                                                    $lanjut = false;
                                                                }
                                                            }
                                                            else {
                                                                //kasbnon
                                                                $lanjut = true;
                                                            }

                                                            if($Lanjut){
                                                                if($TelegramNotif == 'y'){
                                                                    $Pesan = '🤖 Pembayaran SPK Subkon No ['.$IdDraftHd.'] telah dijalankan oleh ['.$UserName.'].';
                                                            
                                                                    $data = [
                                                                        'chat_id' => $ChatId,
                                                                        'text' => $Pesan,
                                                                    ];
                                                                    $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                                                }
        
                                                                ob_start();
                                                                include "../View_MonitoringSubkon.php";
                                                                $html = ob_get_contents();
                                                                ob_end_clean();
                                                        
                                                                $response = array(
                                                                    'status' => 'sukses',
                                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                                Proses Pembayaran untuk Pay ID # '.$IdPayGeneral_FormApprovePay.' sebesar '.$TotalBayar.' berhasil.',
                                                                    'html' => $html
                                                                );
                                                            }
                                                            else {
                                                                $gagal_q9 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_finance_invtagihan
                                                                                            SET
                                                                                                StatusFinInvTag = 'b',
                                                                                                PaidBy = null,
                                                                                                PaidDate = null
                                                                                            WHERE
                                                                                                StatusFinInvTag = 'd' AND
                                                                                                IdTransaksi = '".$IdDraftHd."' AND
                                                                                                TotalInv = '".$TotalTagihan_FormSps."'
                                                                                            ");

                                                                $gagal_q8 = mysqli_query($koneksi,"UPDATE
                                                                                                        tr_task_hd
                                                                                                    SET
                                                                                                        StatusTaskHd = 'b',
                                                                                                        DoneBy = null,
                                                                                                        DoneDate = null
                                                                                                    WHERE
                                                                                                        StatusTaskHd = 'c' AND
                                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                                    ");
        
                                                                $gagal_q7 = mysqli_query($koneksi,"UPDATE
                                                                                                    tr_subkon_payment
                                                                                                SET
                                                                                                    StatusSubPay = 'c',
                                                                                                    ApproveBy = null,
                                                                                                    ApproveDate = null
                                                                                                WHERE
                                                                                                    StatusSubPay = 'd' AND
                                                                                                    IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."' AND
                                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                    IdTaskHd = '".$IdTaskHd."'
                                                                                                ");
        
                                                                $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                                                    tr_cashbank_dt
                                                                                                WHERE
                                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                                    IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                                                    TotalDt = '".$TotalBayar."' AND
                                                                                                    KetDt = '".$KetHd_FormSps."' AND
                                                                                                    NoRefDt = '".$IdDraftHd."'
                                                                                                ");
        
                                                                $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                                    tr_cashbank_hd
                                                                                                WHERE
                                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                                    TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                                    TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                                    IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                                    KeluarMasuk = 'o' AND
                                                                                                    IdReferensi = '".$IdDraftHd."' AND
                                                                                                    TotalCashBank = '".$TotalBayar."' AND
                                                                                                    NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                                    StatusCashBank = 'a' AND
                                                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                                                    IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                                    TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                                    LastUpdateBy = '".$UserId."' 
                                                                                            ");
        
                                                                $response = array(
                                                                    'status' => 'gagal',
                                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali 1!',
                                                                );
                                                            }

                                                        }
                                                        else {
                                                            $gagal_q8 = mysqli_query($koneksi,"UPDATE
                                                                                                    tr_task_hd
                                                                                                SET
                                                                                                    StatusTaskHd = 'b',
                                                                                                    DoneBy = null,
                                                                                                    DoneDate = null
                                                                                                WHERE
                                                                                                    StatusTaskHd = 'c' AND
                                                                                                    IdTaskHd = '".$IdTaskHd."'
                                                                                                ");

                                                            $gagal_q7 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_subkon_payment
                                                                                            SET
                                                                                                StatusSubPay = 'c',
                                                                                                ApproveBy = null,
                                                                                                ApproveDate = null
                                                                                            WHERE
                                                                                                StatusSubPay = 'd' AND
                                                                                                IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."' AND
                                                                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                IdTaskHd = '".$IdTaskHd."'
                                                                                            ");

                                                            $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                                                tr_cashbank_dt
                                                                                            WHERE
                                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                                IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                                                TotalDt = '".$TotalBayar."' AND
                                                                                                KetDt = '".$KetHd_FormSps."' AND
                                                                                                NoRefDt = '".$IdDraftHd."'
                                                                                            ");

                                                            $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                                tr_cashbank_hd
                                                                                            WHERE
                                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                                TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                                TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                                IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                                KeluarMasuk = 'o' AND
                                                                                                IdReferensi = '".$IdDraftHd."' AND
                                                                                                TotalCashBank = '".$TotalBayar."' AND
                                                                                                NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                                StatusCashBank = 'a' AND
                                                                                                IdProject = '".$IdProjectDefault."' AND
                                                                                                IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                                TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                                LastUpdateBy = '".$UserId."' 
                                                                                        ");

                                                            $response = array(
                                                                'status' => 'gagal',
                                                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                                            );
                                                        }

                                                    }
                                                    else {
                                                        $gagal_q7 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_subkon_payment
                                                                                            SET
                                                                                                StatusSubPay = 'c',
                                                                                                ApproveBy = null,
                                                                                                ApproveDate = null
                                                                                            WHERE
                                                                                                StatusSubPay = 'd' AND
                                                                                                IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."' AND
                                                                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                IdTaskHd = '".$IdTaskHd."'
                                                                                            ");

                                                        $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                                            tr_cashbank_dt
                                                                                        WHERE
                                                                                            IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                            IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                                            TotalDt = '".$TotalBayar."' AND
                                                                                            KetDt = '".$KetHd_FormSps."' AND
                                                                                            NoRefDt = '".$IdDraftHd."'
                                                                                        ");
                                                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                            tr_cashbank_hd
                                                                                        WHERE
                                                                                            IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                            TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                            TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                            IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                            KeluarMasuk = 'o' AND
                                                                                            IdReferensi = '".$IdDraftHd."' AND
                                                                                            TotalCashBank = '".$TotalBayar."' AND
                                                                                            NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                            StatusCashBank = 'a' AND
                                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                                            IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                            TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                            LastUpdateBy = '".$UserId."' 
                                                                                    ");

                                                        $response = array(
                                                            'status' => 'gagal',
                                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                                        );
                                                    }
                                                }
                                                else {
                                                    //ada biaya bank
                                                    if($BiayaBank_FormSps > 0){
                                                        //ada biaya bank
                                                        $gagal_q6_BB = mysqli_query($koneksi,"DELETE FROM
                                                                                                    tr_cashbank_dt
                                                                                                WHERE
                                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                                    IdMsCashBank = '".$IdMsCashBank_Biayabank_FormSps."' AND
                                                                                                    TotalDt = '".$BiayaBank_FormSps."' AND
                                                                                                    KetDt = '".$KetHd_FormSps."' AND
                                                                                                    NoRefDt = '".$IdDraftHd."'
                                                                                                ");
                                                    }

                                                    $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                                            tr_cashbank_dt
                                                                                        WHERE
                                                                                            IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                            IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                                            TotalDt = '".$TotalTagihan_FormSps."' AND
                                                                                            KetDt = '".$KetHd_FormSps."' AND
                                                                                            NoRefDt = '".$IdDraftHd."'
                                                                                        ");
                                                    $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                        tr_cashbank_hd
                                                                                    WHERE
                                                                                        IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                        TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                        TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                        IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                        KeluarMasuk = 'o' AND
                                                                                        IdReferensi = '".$IdDraftHd."' AND
                                                                                        TotalCashBank = '".$TotalBayar."' AND
                                                                                        NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                        StatusCashBank = 'a' AND
                                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                                        IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                        TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                        LastUpdateBy = '".$UserId."' 
                                                                                ");

                                                    $response = array(
                                                        'status' => 'gagal',
                                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                                    );
                                                }
                                            }
                                            else {
                                                $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                    tr_cashbank_hd
                                                                                WHERE
                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                    TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                    TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                    IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                    KeluarMasuk = 'o' AND
                                                                                    IdReferensi = '".$IdDraftHd."' AND
                                                                                    TotalCashBank = '".$TotalBayar."' AND
                                                                                    NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                    StatusCashBank = 'a' AND
                                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                                    IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                    TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                    LastUpdateBy = '".$UserId."' 
                                                                            ");
                                                $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                                        tr_cashbank_dt
                                                                                    WHERE
                                                                                        IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                        IdMsCashBank = '".$IdMsCashBank_FormSps."' AND
                                                                                        TotalDt = '".$TotalBayar."' AND
                                                                                        KetDt = '".$KetHd_FormSps."' AND
                                                                                        NoRefDt = '".$IdDraftHd."'
                                                                                    ");

                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali!',
                                                );
                                            }
                                        }
                                        else {
                                            $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                    tr_cashbank_hd
                                                                                WHERE
                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                    TglCashBank = '".$TglBayar_FormSps."' AND
                                                                                    TypeCashBank = '".$CashBank_FormSps."' AND
                                                                                    IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                                                    KeluarMasuk = 'o' AND
                                                                                    IdReferensi = '".$IdDraftHd."' AND
                                                                                    TotalCashBank = '".$TotalBayar."' AND
                                                                                    NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                                                    StatusCashBank = 'a' AND
                                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                                    IdLawanTransaksi = '".$IdSupplier_FormSps."' AND
                                                                                    TypeTransaksi = '".$TypeTrans_FormSps."' AND
                                                                                    LastUpdateBy = '".$UserId."' 
                                                                            ");

                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
                                            );
                                        }
                                }
                                else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi yang sama sudah ada di daftar cash/bank, Silahkan refresh browser dan ulangi kembali !',
                                    );
                                }
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> task sudah tidak tersedia. Silahkan refresh !',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status sudah berubah !',
                            );
                        }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan posting untuk task No '.$IdTaskHd,
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan pembayaran melalui MY TASK !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lihat transaksi detail dulu !',
        );
    }

    echo json_encode($response);
?>
