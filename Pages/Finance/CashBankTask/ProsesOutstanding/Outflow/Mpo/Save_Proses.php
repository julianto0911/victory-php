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
    

    $NilaiValidasi_Form = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_Form'])); 

    if($NilaiValidasi_Form == 1){

        $KetHd_Form = 'Pembayaran PO Material';
        $IdMsCashBank = 2; //dari table ms_cashbank
        
        $IdTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdTrans_Form'])); 
        $NmProject_Form = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_Form'])); 
        $TypeTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_Form'])); 
        $IdProject_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Form'])); 

        $GrandTotal_Form_kotor = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotal_Form'])); 
        $GrandTotal_Form = preg_replace('/\D/','',$GrandTotal_Form_kotor);

        $SisaTagihan_Form_kotor = mysqli_real_escape_string($koneksi, trim($_POST['SisaTagihan_Form'])); 
        $SisaTagihan_Form = preg_replace('/\D/','',$SisaTagihan_Form_kotor);

        $JumlahPembayaran_Form_kotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_Form'])); 
        $JumlahPembayaran_Form = preg_replace('/\D/','',$JumlahPembayaran_Form_kotor);

        $TglBayar_Form = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglBayar_Form']))); 
        $UploadInv_Form = mysqli_real_escape_string($koneksi, trim($_POST['UploadInv_Form'])); 
        $CashBank = mysqli_real_escape_string($koneksi, trim($_POST['CashBank'])); 
        $IdMasukDana_FormOT = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormOT'])); 
        $NoRefCashBank_FormOT = mysqli_real_escape_string($koneksi, trim($_POST['NoRefCashBank_FormOT'])); 
        $IdLawanTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_Form'])); 


        if($UploadInv_Form == 'sudah'){
            if($IdTrans_Form != '' AND $NmProject_Form != '' AND $TypeTrans_Form != '' AND $IdProject_Form != '' AND $GrandTotal_Form != '' AND $SisaTagihan_Form != '' AND $JumlahPembayaran_Form != '' AND $TglBayar_Form != '--' AND $CashBank != 'null' AND $IdMasukDana_FormOT != 'undefined' AND $NoRefCashBank_FormOT != 'undefined' AND $IdMasukDana_FormOT != 'null' AND $NoRefCashBank_FormOT != ''){
                if($JumlahPembayaran_Form <= $SisaTagihan_Form){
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
                                                    ('".$IdTrCashBankHd."','".$TglBayar_Form."','".$CashBank."','".$IdMasukDana_FormOT."','o','".$IdTrans_Form."','".$JumlahPembayaran_Form."','".$NoRefCashBank_FormOT."','a','".$KetHd_Form."','".$IdProject_Form."','".$IdLawanTrans_Form."','".$TypeTrans_Form."','".$UserId."',now())
                                                ");

                    if($q2){
                        //insert  tr_cashbank_dt
                        $q3 = mysqli_query($koneksi,"INSERT INTO 
                                                        tr_cashbank_dt
                                                        (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                        VALUES
                                                        ('".$IdTrCashBankHd."','".$IdMsCashBank."','".$JumlahPembayaran_Form."','".$KetHd_Form."','".$IdTrans_Form."')
                                                    ");

                        if($q3){
                            //mengaubah sisa tagihan pada  tr_po_hd
                            $SisaTagihan = $SisaTagihan_Form-$JumlahPembayaran_Form;

                            $q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_po_hd
                                                            SET
                                                                SisaTagihan = '".$SisaTagihan."'
                                                            WHERE
                                                                IdPoHd  = '".$IdTrans_Form."' AND
                                                                IdProject = '".$IdProject_Form."' AND
                                                                KdMsCoaProjectHd = 2 AND
                                                                IdSupplier = '".$IdLawanTrans_Form."'
                                                        ");
                            if($q4){
                                ob_start();
                                include "../../../View_CashBank.php";
                                $html = ob_get_contents();
                                ob_end_clean();
                                
                                $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                        '.$IdTrans_Form.' berhasil diproses.',
                                            'html' => $html
                                );
                            }
                            else{
                                $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_po_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Form."'
                                                                WHERE
                                                                    IdPoHd  = '".$IdTrans_Form."' AND
                                                                    IdProject = '".$IdProject_Form."' AND
                                                                    KdMsCoaProjectHd = 2 AND
                                                                    IdSupplier = '".$IdLawanTrans_Form."'
                                                            ");

                                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                TglCashBank = '".$TglBayar_Form."' AND
                                                                TypeCashBank = '".$CashBank."' AND
                                                                KeluarMasuk = 'o' AND
                                                                IdReferensi = '".$IdTrans_Form."' AND
                                                                TotalCashBank = '".$JumlahPembayaran_Form."' AND
                                                                NoReferensi = '".$NoRefCashBank_FormOT."' AND
                                                                StatusCashBank = 'a' AND
                                                                IdProject = '".$IdProject_Form."' AND
                                                                LastUpdateBy = '".$UserId."' AND
                                                                IdMasukDana = '".$IdMasukDana_FormOT."' AND
                                                                IdLawanTransaksi = '".$IdLawanTransaksi."' AND
                                                                TypeTransaksi = '".$TypeTransaksi."'
                                                        ");

                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                        tr_cashbank_dt
                                                                    where
                                                                        IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                        IdMsCashBank = '".$IdMsCashBank."' AND
                                                                        TotalDt = '".$JumlahPembayaran_Form."'
                                                                    ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                                );
                            }
                        }
                        else{
                            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                TglCashBank = '".$TglBayar_Form."' AND
                                                                TypeCashBank = '".$CashBank."' AND
                                                                KeluarMasuk = 'o' AND
                                                                IdReferensi = '".$IdTrans_Form."' AND
                                                                TotalCashBank = '".$JumlahPembayaran_Form."' AND
                                                                NoReferensi = '".$NoRefCashBank_FormOT."' AND
                                                                StatusCashBank = 'a' AND
                                                                IdProject = '".$IdProject_Form."' AND
                                                                LastUpdateBy = '".$UserId."' AND
                                                                IdMasukDana = '".$IdMasukDana_FormOT."' AND
                                                                IdLawanTransaksi = '".$IdLawanTransaksi."' AND
                                                                TypeTransaksi = '".$TypeTransaksi."'
                                                        ");

                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                                    tr_cashbank_dt
                                                                where
                                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                    IdMsCashBank = '".$IdMsCashBank."' AND
                                                                    TotalDt = '".$JumlahPembayaran_Form."'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                            );
                        }
                    }
                    else{
                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                                TglCashBank = '".$TglBayar_Form."' AND
                                                                TypeCashBank = '".$CashBank."' AND
                                                                KeluarMasuk = 'o' AND
                                                                IdReferensi = '".$IdTrans_Form."' AND
                                                                TotalCashBank = '".$JumlahPembayaran_Form."' AND
                                                                NoReferensi = '".$NoRefCashBank_FormOT."' AND
                                                                StatusCashBank = 'a' AND
                                                                IdProject = '".$IdProject_Form."' AND
                                                                LastUpdateBy = '".$UserId."' AND
                                                                IdMasukDana = '".$IdMasukDana_FormOT."' AND
                                                                IdLawanTransaksi = '".$IdLawanTransaksi."' AND
                                                                TypeTransaksi = '".$TypeTransaksi."'
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                        );
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Jumlah pembayaran tidak boleh lebih besar dari sisa tagihan !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Belum ada invoice yang diupload, transaksi tidak dapat dilanjutkan !',
            );
        }

    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check view transaction detail dulu !',
        );
    }
    
    echo json_encode($response);

?>