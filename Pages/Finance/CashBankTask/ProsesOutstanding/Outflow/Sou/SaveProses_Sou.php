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
    $KetHd_FormSou = 'Pembayaran Mandor';
    $IdMsCashBank_FormSou = 6; //dari table ms_cashbank

    $IdOpnameUpahHd_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormSou'])); 
    $NmProject_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSou'])); 
    $IdProject_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSou'])); 
    $IdLawanTrans_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSou'])); 
    $NmLawanTrans_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NmLawanTrans_FormSou'])); 
    $NilaiValidasi_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSou'])); 
    $TypeTrans_FormSou  = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSou'])); 

    $GrandTotal_FormSou_kotor = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotal_FormSou'])); 
    $GrandTotal_FormSou = preg_replace('/\D/','',$GrandTotal_FormSou_kotor);

    $SisaTagihan_FormSou_kotor = mysqli_real_escape_string($koneksi, trim($_POST['SisaTagihan_FormSou']));
    $SisaTagihan_FormSou = preg_replace('/\D/','',$SisaTagihan_FormSou_kotor);

    $JumlahPembayaran_FormSou_kotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormSou']));
    $JumlahPembayaran_FormSou = preg_replace('/\D/','',$JumlahPembayaran_FormSou_kotor);

    $TglBayar_FormSou = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_FormSou'])));

    $CashBank_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSou']));
    $NoRefCashBank_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormSou']));
    $IdMasukDana_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormSou']));

    //REJCT
    if(isset($_POST['BtnReject_UtamaSou'])){
        if(isset($_POST['CheckDuluReject_FormSou']) AND !isset($_POST['CheckDuluProses_FormSou'])){
            //cek status tr_opname_upah_hd == c
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusOpnameUpahHd
                                            FROM
                                                tr_opname_upah_hd
                                            WHERE
                                                IdOpnameUpahHd = '".$IdOpnameUpahHd_FormSou."'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

                if($StatusOpnameUpahHd == 'c'){
                    //mengembalikan status tr_opname_upah_hd c --> b
                    $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_opname_upah_hd
                                                SET
                                                    StatusOpnameUpahHd = 'b',
                                                    ApproveBy = null,
                                                    ApproveDate = null
                                                WHERE
                                                    StatusOpnameUpahHd = 'c' AND
                                                    IdOpnameUpahHd  = '".$IdOpnameUpahHd_FormSou."' 
                                                ");
                    if($q2){
                        ob_start();
                        include "../../../View_CashBank.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                                
                        $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    '.$IdOpnameUpahHd_FormSou.' berhasil ditolak, saat ini traksaksi sudah kembali ke approval opname.',
                                        'html' => $html
                        );
                    }
                    else {
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_opname_upah_hd
                                                SET
                                                    StatusOpnameUpahHd = 'c',
                                                    ApproveBy = '".$UserId."',
                                                    ApproveDate = now()
                                                WHERE
                                                    StatusOpnameUpahHd = 'b' AND
                                                    IdOpnameUpahHd  = '".$IdOpnameUpahHd_FormSou."' 
                                                ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal ditolak silahkan ulangi kembali !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal ditolak karena status sudah berubah !',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan cek checklist pernyataan !',
            );
        }
    }

    //PROSSES belum selesai
    if(isset($_POST['BtnSave_UtamaSou'])){
        if($NilaiValidasi_FormSou == 1){
            if(!isset($_POST['CheckDuluReject_FormSou']) and isset($_POST['CheckDuluProses_FormSou'])){
                //cek status tr_opname_upah_hd == c
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusOpnameUpahHd
                                            FROM
                                                tr_opname_upah_hd
                                            WHERE
                                                IdOpnameUpahHd = '".$IdOpnameUpahHd_FormSou."'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

                if($StatusOpnameUpahHd == 'c'){
                    if($IdOpnameUpahHd_FormSou != '' AND $NmProject_FormSou != '' AND $TypeTrans_FormSou != '' AND $IdProject_FormSou != '' AND $GrandTotal_FormSou != '' AND $SisaTagihan_FormSou != '' AND $JumlahPembayaran_FormSou != '' AND $TglBayar_FormSou != '--' AND $CashBank_FormSou != 'null' AND $IdMasukDana_FormSou != 'undefined' AND $NoRefCashBank_FormSou != 'undefined' AND $IdMasukDana_FormSou != 'null' AND $NoRefCashBank_FormSou != ''){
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
                                                                ('".$IdTrCashBankHd."','".$TglBayar_FormSou."','".$CashBank_FormSou."','".$IdMasukDana_FormSou."','o','".$IdOpnameUpahHd_FormSou."','".$JumlahPembayaran_FormSou."','".$NoRefCashBank_FormSou."','a','".$KetHd_FormSou."','".$IdProject_FormSou."','".$IdLawanTrans_FormSou."','".$TypeTrans_FormSou."','".$UserId."',now())
                                                            ");

                                if($q2){
                                    $q3 = mysqli_query($koneksi,"INSERT INTO 
                                                                    tr_cashbank_dt
                                                                    (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                                    VALUES
                                                                    ('".$IdTrCashBankHd."','".$IdMsCashBank_FormSou."','".$JumlahPembayaran_FormSou."','".$KetHd_FormSou."','".$IdOpnameUpahHd_FormSou."')
                                                                ");
                                    if($q3){
                                        //mengabubah sisa tagihan pada tr_spk_alat_hd
                                        $SisaTagihanAkhir = $SisaTagihan_FormSou-$JumlahPembayaran_FormSou;

                                        $q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_opname_upah_hd
                                                                    SET
                                                                        SisaTagihan = '".$SisaTagihanAkhir."' 
                                                                    WHERE
                                                                        IdOpnameUpahHd = '".$IdOpnameUpahHd_FormSou."' AND
                                                                        StatusOpnameUpahHd = 'c' 
                                                                    ");
                                        
                                        if($q4){
                                            //untuk click disini
                                            $a = ('detail_1='.$IdMasukDana_FormSou.'&detail_2='.$CashBank_FormSou);
                                            $Klik = "<a href='media?page=d121&$a' class='text-info'>Click disini</a>";

                                            ob_start();
                                            include "../../../View_CashBank.php";
                                            $html = ob_get_contents();
                                            ob_end_clean();
                                            
                                            $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            '.$IdOpnameUpahHd_FormSou.' berhasil disimpan, silahkan '.$Klik.' untuk mengisi detail cashbank ini.',
                                                'html' => $html
                                            );
                                        }
                                        else {
                                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_opname_upah_hd
                                                                                SET
                                                                                    SisaTagihan = '".$SisaTagihanAkhir."' 
                                                                                WHERE
                                                                                    IdOpnameUpahHd = '".$IdOpnameUpahHd_FormSou."' AND
                                                                                    StatusOpnameUpahHd = 'c' 
                                                                                ");

                                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_dt
                                                                            where
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                IdMsCashBank = '".$IdMsCashBank_FormSou."' AND
                                                                                TotalDt = '".$JumlahPembayaran_FormSou."'
                                                                            ");

                                            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                                    tr_cashbank_hd
                                                                                WHERE
                                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                    TglCashBank = '".$TglBayar_FormSou."' AND
                                                                                    TypeCashBank = '".$CashBank_FormSou."' AND
                                                                                    KeluarMasuk = 'o' AND
                                                                                    IdReferensi = '".$IdOpnameUpahHd_FormSou."' AND
                                                                                    TotalCashBank = '".$JumlahPembayaran_FormSou."' AND
                                                                                    NoReferensi = '".$NoRefCashBank_FormSou."' AND
                                                                                    StatusCashBank = 'a' AND
                                                                                    IdProject = '".$IdProject_FormSou."' AND
                                                                                    LastUpdateBy = '".$UserId."' AND
                                                                                    IdMasukDana = '".$IdMasukDana_FormSou."' AND
                                                                                    IdLawanTransaksi = '".$IdLawanTrans_FormSou."' AND
                                                                                    TypeTransaksi = '".$TypeTrans_FormSou."'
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
                                                                                IdMsCashBank = '".$IdMsCashBank_FormSou."' AND
                                                                                TotalDt = '".$JumlahPembayaran_FormSou."'
                                                                            ");

                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                                tr_cashbank_hd
                                                                            WHERE
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                                TglCashBank = '".$TglBayar_FormSou."' AND
                                                                                TypeCashBank = '".$CashBank_FormSou."' AND
                                                                                KeluarMasuk = 'o' AND
                                                                                IdReferensi = '".$IdOpnameUpahHd_FormSou."' AND
                                                                                TotalCashBank = '".$JumlahPembayaran_FormSou."' AND
                                                                                NoReferensi = '".$NoRefCashBank_FormSou."' AND
                                                                                StatusCashBank = 'a' AND
                                                                                IdProject = '".$IdProject_FormSou."' AND
                                                                                LastUpdateBy = '".$UserId."' AND
                                                                                IdMasukDana = '".$IdMasukDana_FormSou."' AND
                                                                                IdLawanTransaksi = '".$IdLawanTrans_FormSou."' AND
                                                                                TypeTransaksi = '".$TypeTrans_FormSou."'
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
                                                                                TglCashBank = '".$TglBayar_FormSou."' AND
                                                                                TypeCashBank = '".$CashBank_FormSou."' AND
                                                                                KeluarMasuk = 'o' AND
                                                                                IdReferensi = '".$IdOpnameUpahHd_FormSou."' AND
                                                                                TotalCashBank = '".$JumlahPembayaran_FormSou."' AND
                                                                                NoReferensi = '".$NoRefCashBank_FormSou."' AND
                                                                                StatusCashBank = 'a' AND
                                                                                IdProject = '".$IdProject_FormSou."' AND
                                                                                LastUpdateBy = '".$UserId."' AND
                                                                                IdMasukDana = '".$IdMasukDana_FormSou."' AND
                                                                                IdLawanTransaksi = '".$IdLawanTrans_FormSou."' AND
                                                                                TypeTransaksi = '".$TypeTrans_FormSou."'
                                                                        ");
                                    $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                    );
                                }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>  Silahkan isi data yang diperlukan !',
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
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lihat transaksi detail dulu !',
            );
        }
    }



    
    echo json_encode($response);

?>