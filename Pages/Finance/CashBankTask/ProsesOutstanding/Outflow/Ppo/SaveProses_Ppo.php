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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //setting
        $KetHd_FormPpo = 'Pembayaran Reimburse Prelim';
        $IdMsCashBank_FormPpo = 4; //dari table ms_cashbank

    //detail
        $IdPrelimReqHd_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormPpo'])); 
        $NmProject_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormPpo'])); 
        $TypeTrans_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormPpo'])); 
        $IdProject_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPpo'])); 

        $GrandTotal_FormPpo_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalDibayar_FormPpo'])); 
        $GrandTotal_FormPpo = preg_replace('/\D/','',$GrandTotal_FormPpo_kotor);

        $SisaTagihan_FormPpo_kotor = mysqli_real_escape_string($koneksi, trim($_POST['SisaPembayaran_FormPpo'])); 
        $SisaTagihan_FormPpo = preg_replace('/\D/','',$SisaTagihan_FormPpo_kotor);

        $JumlahPembayaran_FormPpo_kotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormPpo'])); 
        $JumlahPembayaran_FormPpo = preg_replace('/\D/','',$JumlahPembayaran_FormPpo_kotor);

        $TglBayar_FormPpo = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormPpo']))); 
        $CashBank_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormPpo'])); 
        $IdMasukDana_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormPpo'])); 
        $NoRefCashBank_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormPpo'])); 
        $IdLawanTrans_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormPpo'])); 

        if($IdPrelimReqHd_FormPpo != '' AND $NmProject_FormPpo != '' AND $TypeTrans_FormPpo != '' AND $GrandTotal_FormPpo != '' AND $SisaTagihan_FormPpo != '' AND $JumlahPembayaran_FormPpo != '' AND $TglBayar_FormPpo != '--' AND $CashBank_FormPpo != 'null' AND $IdMasukDana_FormPpo != 'undefined' AND $NoRefCashBank_FormPpo != 'undefined' AND $IdLawanTrans_FormPpo != '' AND $IdMasukDana_FormPpo != 'null' AND $NoRefCashBank_FormPpo != ''){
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
                                                    ('".$IdTrCashBankHd."','".$TglBayar_FormPpo."','".$CashBank_FormPpo."','".$IdMasukDana_FormPpo."','o','".$IdPrelimReqHd_FormPpo."','".$JumlahPembayaran_FormPpo."','".$NoRefCashBank_FormPpo."','a','".$KetHd_FormPpo."','".$IdProject_FormPpo."','".$IdLawanTrans_FormPpo."','".$TypeTrans_FormPpo."','".$UserId."',now())
                                                ");

                if($q2){
                    //insert  tr_cashbank_dt
                        $q3 = mysqli_query($koneksi,"INSERT INTO 
                                                        tr_cashbank_dt
                                                        (IdTrCashBankHd, IdMsCashBank, TotalDt, NoRefDt)
                                                        VALUES
                                                        ('".$IdTrCashBankHd."','".$IdMsCashBank_FormPpo."','".$JumlahPembayaran_FormPpo."','".$IdPrelimReqHd_FormPpo."')
                                                    ");
                        if($q3){
                            //mebnubgh status tr_prelim_request_hd d-->e
                                $q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_prelim_request_hd
                                                            SET
                                                                SisaTagihan = 0
                                                            WHERE
                                                                StatusPrelimReqHd = 'd' AND
                                                                IdPrelimReqHd  = '".$IdPrelimReqHd_FormPpo ."' AND
                                                                IdProject = '".$IdProject_FormPpo ."'
                                                            ");
                                
                                if($q4){
                                    //untuk click disini
                                    $a = ('detail_1='.$IdMasukDana_FormPpo.'&detail_2='.$CashBank_FormPpo);
                                    $Klik = "<a href='media?page=d121&$a' class='text-info'>Click disini</a>";

                                    ob_start();
                                    include "../../../View_CashBank.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();
                                        
                                    $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            '.$IdPrelimReqHd_FormPpo.' berhasil diproses, silahkan '.$Klik.' untuk mengisi detail cashbank ini.',
                                                'html' => $html
                                    );
                                }
                                else {
                                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                    tr_cashbank_hd
                                                                WHERE
                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                    TglCashBank = '".$TglBayar_FormPpo."' AND
                                                                    TypeCashBank = '".$CashBank_FormPpo."' AND
                                                                    KeluarMasuk = 'o' AND
                                                                    IdReferensi = '".$IdPrelimReqHd_FormPpo."' AND
                                                                    TotalCashBank = '".$JumlahPembayaran_FormPpo."' AND
                                                                    NoReferensi = '".$NoRefCashBank_FormPpo."' AND
                                                                    StatusCashBank = 'a' AND
                                                                    IdProject = '".$IdProject_FormPpo."' AND
                                                                    LastUpdateBy = '".$UserId."' AND
                                                                    IdMasukDana = '".$IdMasukDana_FormPpo."' AND
                                                                    IdLawanTransaksi = '".$IdLawanTrans_FormPpo."' AND
                                                                    TypeTransaksi = '".$TypeTrans_FormPpo."'
                                                            ");
                            
                                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                            tr_cashbank_dt
                                                                        where
                                                                            IdTrCashBankHd = '".$IdMsCashBank_FormPpo."' AND
                                                                            IdMsCashBank = '".$IdMsCashBank_FormPpo."' AND
                                                                            TotalDt = '".$JumlahPembayaran_FormPpo."'
                                                                        ");

                                    $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                            tr_prelim_request_hd
                                                                        SET
                                                                            StatusPrelimReqHd = 'd'
                                                                        WHERE
                                                                            StatusPrelimReqHd = 'e' AND
                                                                            IdPrelimReqHd  = '".$IdPrelimReqHd_FormPpo ."' AND
                                                                            IdProject = '".$IdProject_FormPpo ."'
                                                                        ");                             

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 1!',
                                    );
                                }
                        }
                        else {
                            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                    tr_cashbank_hd
                                                                WHERE
                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                    TglCashBank = '".$TglBayar_FormPpo."' AND
                                                                    TypeCashBank = '".$CashBank_FormPpo."' AND
                                                                    KeluarMasuk = 'o' AND
                                                                    IdReferensi = '".$IdPrelimReqHd_FormPpo."' AND
                                                                    TotalCashBank = '".$JumlahPembayaran_FormPpo."' AND
                                                                    NoReferensi = '".$NoRefCashBank_FormPpo."' AND
                                                                    StatusCashBank = 'a' AND
                                                                    IdProject = '".$IdProject_FormPpo."' AND
                                                                    LastUpdateBy = '".$UserId."' AND
                                                                    IdMasukDana = '".$IdMasukDana_FormPpo."' AND
                                                                    IdLawanTransaksi = '".$IdLawanTrans_FormPpo."' AND
                                                                    TypeTransaksi = '".$TypeTrans_FormPpo."'
                                                            ");
                            
                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                    tr_cashbank_dt
                                                                where
                                                                    IdTrCashBankHd = '".$IdMsCashBank_FormPpo."' AND
                                                                    IdMsCashBank = '".$IdMsCashBank_FormPpo."' AND
                                                                    TotalDt = '".$JumlahPembayaran_FormPpo."'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 2!',
                            );
                        }
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                TglCashBank = '".$TglBayar_FormPpo."' AND
                                                                TypeCashBank = '".$CashBank_FormPpo."' AND
                                                                KeluarMasuk = 'o' AND
                                                                IdReferensi = '".$IdPrelimReqHd_FormPpo."' AND
                                                                TotalCashBank = '".$JumlahPembayaran_FormPpo."' AND
                                                                NoReferensi = '".$NoRefCashBank_FormPpo."' AND
                                                                StatusCashBank = 'a' AND
                                                                IdProject = '".$IdProject_FormPpo."' AND
                                                                LastUpdateBy = '".$UserId."' AND
                                                                IdMasukDana = '".$IdMasukDana_FormPpo."' AND
                                                                IdLawanTransaksi = '".$IdLawanTrans_FormPpo."' AND
                                                                TypeTransaksi = '".$TypeTrans_FormPpo."'
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 3!',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> silahkan isi data yang tersedia !',
            );
        }
        
        echo json_encode($response);
    
    ?>
    