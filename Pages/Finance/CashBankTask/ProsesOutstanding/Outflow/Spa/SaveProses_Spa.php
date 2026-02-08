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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //setting
    $KetHd_FormSpa = 'Pembayaran PO Alat';
    $IdMsCashBank_FormSpa = 5; //dari table ms_cashbank

    $IdSpkAlatHd_Spa_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatHd_Spa_FormSpa'])); 
    $NmProject_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSpa'])); 
    $IdProject_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSpa'])); 
    $IdLawanTrans_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSpa'])); 
    $NmLawanTrans_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NmLawanTrans_FormSpa'])); 
    $NilaiValidasi_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSpa'])); 
    $TypeTrans_FormSpa  = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSpa'])); 

    $UploadInv_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['UploadInv_FormSpa'])); 

    $GrandTotal_FormSpa_kotor = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotal_FormSpa'])); 
    $GrandTotal_FormSpa = preg_replace('/\D/','',$GrandTotal_FormSpa_kotor);

    $SisaTagihan_FormSpa_kotor = mysqli_real_escape_string($koneksi, trim($_POST['SisaTagihan_FormSpa']));
    $SisaTagihan_FormSpa = preg_replace('/\D/','',$SisaTagihan_FormSpa_kotor);

    $JumlahPembayaran_FormSpa_kotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormSpa']));
    $JumlahPembayaran_FormSpa = preg_replace('/\D/','',$JumlahPembayaran_FormSpa_kotor);

    $TglBayar_FormSpa = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormSpa'])));

    $CashBank_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSpa']));
    $NoRefCashBank_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormSpa']));
    $IdMasukDana_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormSpa']));
    

    if($NilaiValidasi_FormSpa == 1){
        
        //REJCT
        if(isset($_POST['BtnReject_UtamaSpa'])){
            if(isset($_POST['CheckDuluReject']) AND !isset($_POST['CheckDuluProses'])){
                //cek status tr_spk_alat_hd == f
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusSpkAlatHd
                                            FROM
                                                tr_spk_alat_hd
                                            WHERE
                                                IdSpkAlatHd = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                IdProject = '".$IdProject_FormSpa."' 
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusSpkAlatHd = $data_q1['StatusSpkAlatHd'];

               if($StatusSpkAlatHd == 'f'){
                    $q2 = mysqli_query($koneksi,"UPDATE 
                                                    tr_spk_alat_hd
                                                SET
                                                    StatusSpkAlatHd = 'c',
                                                    ReqPaymentBy = '".$UserId."',
                                                    ReqPaymentDate = now()
                                                WHERE
                                                    StatusSpkAlatHd = 'f' AND
                                                    IdSpkAlatHd  = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                    IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                    IdProject = '".$IdProject_FormSpa."' 
                                                ");
                    if($q2){
                        ob_start();
                        include "../../../View_CashBank.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                                
                        $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    '.$IdSpkAlatHd_Spa_FormSpa.' berhasil ditolak, saat ini traksaksi sudah kembali ke PIC Alat.',
                                        'html' => $html
                        );
                    }
                    else {
                        $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                            tr_spk_alat_hd
                                                        SET
                                                            StatusSpkAlatHd = 'f',
                                                            ReqPaymentBy = '".$UserId."',
                                                            ReqPaymentDate = now()
                                                        WHERE
                                                            StatusSpkAlatHd = 'c' AND
                                                            IdSpkAlatHd  = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                            IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                            IdProject = '".$IdProject_FormSpa."' 
                                                        ");

                         $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject transaksi ini gagal Silahkan ulangi kembali !',
                        );                               
                    }
               }
               else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject transaksi ini gagal kerena status sudah berubah !',
                    );
               }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan penolakan dulu !',
                );
            }
        }

        //PROSSES
        if(isset($_POST['BtnSave_UtamaSpa'])){
            if(!isset($_POST['CheckDuluReject']) and isset($_POST['CheckDuluProses'])){

                //cek status tr_spk_alat_hd == f
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusSpkAlatHd
                                            FROM
                                                tr_spk_alat_hd
                                            WHERE
                                                IdSpkAlatHd = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                IdProject = '".$IdProject_FormSpa."' 
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusSpkAlatHd = $data_q1['StatusSpkAlatHd'];

               if($StatusSpkAlatHd == 'f'){
                    if($UploadInv_FormSpa == 'sudah'){
                        if($IdSpkAlatHd_Spa_FormSpa != '' AND $NmProject_FormSpa != '' AND $TypeTrans_FormSpa != '' AND $IdProject_FormSpa != '' AND $GrandTotal_FormSpa != '' AND $SisaTagihan_FormSpa != '' AND $JumlahPembayaran_FormSpa != '' AND $TglBayar_FormSpa != '--' AND $CashBank_FormSpa != 'null' AND $IdMasukDana_FormSpa != 'undefined' AND $NoRefCashBank_FormSpa != 'undefined' AND $IdMasukDana_FormSpa != 'null' AND $NoRefCashBank_FormSpa != ''){
                            //MEMBUAT AUTONUMBER  tr_cashbank_hd
                                $tgl = date('Y');
                                $query = mysqli_query($koneksi, "SELECT MAX(IdTrCashBankHd) as maxid FROM  tr_cashbank_hd WHERE IdTrCashBankHd LIKE 'VUK/TCB/$tgl/%'");
                                $result = mysqli_fetch_array($query);
                                $maxid = $result['maxid'];
                                $no_urut = substr($maxid, -5);
                                if ($no_urut == "") {
                                    $new_urut = 1;
                                } else {
                                    $new_urut = $no_urut + 1;
                                }
                                $IdTrCashBankHd = "VUK/TCB/" . $tgl . "/" . sprintf("%05s", $new_urut);

                            //insert  tr_cashbank_hd
                                $q2 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_cashbank_hd
                                                                (IdTrCashBankHd, TglCashBank, TypeCashBank, IdMasukDana, KeluarMasuk, IdReferensi, TotalCashBank, NoReferensi, StatusCashBank, KetHd, IdProject, IdLawanTransaksi, TypeTransaksi, LastUpdateBy, LastUpdateDate)
                                                                VALUES
                                                                ('".$IdTrCashBankHd."','".$TglBayar_FormSpa."','".$CashBank_FormSpa."','".$IdMasukDana_FormSpa."','o','".$IdSpkAlatHd_Spa_FormSpa."','".$JumlahPembayaran_FormSpa."','".$NoRefCashBank_FormSpa."','a','".$KetHd_FormSpa."','".$IdProject_FormSpa."','".$IdLawanTrans_FormSpa."','".$TypeTrans_FormSpa."','".$UserId."',now())
                                                            ");
                                
                                if($q2){
                                    $q3 = mysqli_query($koneksi,"INSERT INTO 
                                                                    tr_cashbank_dt
                                                                    (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                    VALUES
                                                                    ('".$IdTrCashBankHd."','".$IdMsCashBank_FormSpa."','".$JumlahPembayaran_FormSpa."','".$KetHd_FormSpa."','".$IdSpkAlatHd_Spa_FormSpa."')
                                                                ");
                                    
                                    if($q3){
                                        //mengabubah sisa tagihan pada tr_spk_alat_hd
                                        $SisaTagihanAkhir = $SisaTagihan_FormSpa-$JumlahPembayaran_FormSpa;

                                        $q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_spk_alat_hd
                                                                    SET
                                                                        SisaTagihan = '".$SisaTagihanAkhir."' 
                                                                    WHERE
                                                                        IdSpkAlatHd = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                                        IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                                        IdProject = '".$IdProject_FormSpa."' 
                                                                    ");
                                        
                                        if($q4){
                                            //untuk click disini
                                            $a = ('detail_1='.$IdMasukDana_FormSpa.'&detail_2='.$CashBank_FormSpa);
                                            $Klik = "<a href='media?page=d121&$a' class='text-info'>Click disini</a>";

                                            ob_start();
                                            include "../../../View_CashBank.php";
                                            $html = ob_get_contents();
                                            ob_end_clean();
                                            
                                            $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            '.$IdSpkAlatHd_Spa_FormSpa.' berhasil disimpan, silahkan '.$Klik.' untuk mengisi detail cashbank ini.',
                                                'html' => $html
                                            );

                                        }
                                        else{
                                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_spk_alat_hd
                                                                                SET
                                                                                    SisaTagihan = '".$SisaTagihanAkhir."' 
                                                                                WHERE
                                                                                    IdSpkAlatHd = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                                                    IdSupplier = '".$IdLawanTrans_FormSpa."' AND
                                                                                    IdProject = '".$IdProject_FormSpa."' AND
                                                                                ");


                                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_dt
                                                                            where
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                IdMsCashBank = '".$IdMsCashBank_FormSpa."' AND
                                                                                TotalDt = '".$JumlahPembayaran_FormSpa."'
                                                                            ");
                                        
                                            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                                    tr_cashbank_hd
                                                                                WHERE
                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                    TglCashBank = '".$TglBayar_FormSpa."' AND
                                                                                    TypeCashBank = '".$CashBank_FormSpa."' AND
                                                                                    KeluarMasuk = 'o' AND
                                                                                    IdReferensi = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                                                    TotalCashBank = '".$JumlahPembayaran_FormSpa."' AND
                                                                                    NoReferensi = '".$NoRefCashBank_FormSpa."' AND
                                                                                    StatusCashBank = 'a' AND
                                                                                    IdProject = '".$IdProject_FormSpa."' AND
                                                                                    LastUpdateBy = '".$UserId."' AND
                                                                                    IdMasukDana = '".$IdMasukDana_FormSpa."' AND
                                                                                    IdLawanTransaksi = '".$IdLawanTrans_FormSpa."' AND
                                                                                    TypeTransaksi = '".$TypeTrans_FormSpa."'
                                                                            ");
                                            $response = array(
                                                            'status' => 'gagal',
                                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                            );
                                        }
                                    }
                                    else {
                                        $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_dt
                                                                            where
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                IdMsCashBank = '".$IdMsCashBank_FormSpa."' AND
                                                                                TotalDt = '".$JumlahPembayaran_FormSpa."'
                                                                            ");
                                        
                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_hd
                                                                            WHERE
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                TglCashBank = '".$TglBayar_FormSpa."' AND
                                                                                TypeCashBank = '".$CashBank_FormSpa."' AND
                                                                                KeluarMasuk = 'o' AND
                                                                                IdReferensi = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                                                TotalCashBank = '".$JumlahPembayaran_FormSpa."' AND
                                                                                NoReferensi = '".$NoRefCashBank_FormSpa."' AND
                                                                                StatusCashBank = 'a' AND
                                                                                IdProject = '".$IdProject_FormSpa."' AND
                                                                                LastUpdateBy = '".$UserId."' AND
                                                                                IdMasukDana = '".$IdMasukDana_FormSpa."' AND
                                                                                IdLawanTransaksi = '".$IdLawanTrans_FormSpa."' AND
                                                                                TypeTransaksi = '".$TypeTrans_FormSpa."'
                                                                        ");
                                        $response = array(
                                                        'status' => 'gagal',
                                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                        );
                                    }
                                }
                                else {
                                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_hd
                                                                            WHERE
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                TglCashBank = '".$TglBayar_FormSpa."' AND
                                                                                TypeCashBank = '".$CashBank_FormSpa."' AND
                                                                                KeluarMasuk = 'o' AND
                                                                                IdReferensi = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                                                                TotalCashBank = '".$JumlahPembayaran_FormSpa."' AND
                                                                                NoReferensi = '".$NoRefCashBank_FormSpa."' AND
                                                                                StatusCashBank = 'a' AND
                                                                                IdProject = '".$IdProject_FormSpa."' AND
                                                                                LastUpdateBy = '".$UserId."' AND
                                                                                IdMasukDana = '".$IdMasukDana_FormSpa."' AND
                                                                                IdLawanTransaksi = '".$IdLawanTrans_FormSpa."' AND
                                                                                TypeTransaksi = '".$TypeTrans_FormSpa."'
                                                                        ");
                                    $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                    );
                                }
                        }
                        else{
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>  Transaksi tidak dapat diproses karena belum ada document yang diupload !',
                        );
                    }
               }
               else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>  Transaksi ini tidak dapat diproses kerena status sudah berubah !',
                    );
               }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan Proses dulu !',
                );
            }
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