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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //defaut
    $IdMsBank = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank_FormPostBank'])); 
    $TypeCashBank = mysqli_real_escape_string($koneksi, trim($_POST['TypeCashBank_FormPostBank'])); 

    $IdTrCashBankHd_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_FormPostBank'])); 
    $IdReferensi_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['IdReferensi_FormPostBank'])); 
    $IdProject_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPostBank'])); 
    $TypeTransaksi_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransaksi_FormPostBank'])); 
    $IdLawanTransaksi_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTransaksi_FormPostBank'])); 


    //mengecek stgatus tr_cashbank_hd harus == a
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusCashBank,
                                    TotalCashBank
                                FROM
                                    tr_cashbank_hd
                                WHERE
                                    IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."' AND
                                    IdProject = '".$IdProject_FormPostBank."' 
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusCashBank = $data_q1['StatusCashBank'];
    $TotalCashBank = $data_q1['TotalCashBank'];


    //REJECT
        if(isset($_POST['BtnSave_RejectBank'])){
            if(isset($_POST['CheckDulu_Reject']) and !isset($_POST['CheckDulu_Posting'])){
                if($StatusCashBank == 'a'){

                    //TRANSAKSI OTOMATIS
                        if($TypeTransaksi_FormPostBank != 'MCB'){
                            
                            $q2 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_dt
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."'                   
                                                        ");

                            $q3 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd  = '".$IdTrCashBankHd_FormPostBank."' AND
                                                                IdReferensi  = '".$IdReferensi_FormPostBank."' AND
                                                                IdProject  = '".$IdProject_FormPostBank."' AND
                                                                StatusCashBank  = 'a'
                                                        ");
                            //mengambil sisa tagihan terakhir
                                //from invoicing tr_finance_invoicing
                                if($TypeTransaksi_FormPostBank == 'INV'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    IdInv = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' 
                                                                ");
                                }

                                //from material Purchase oprder
                                if($TypeTransaksi_FormPostBank == 'MPO'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_po_hd
                                                                WHERE
                                                                    IdPoHd = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 2 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormPostBank."'
                                                                ");
                                }

                                //from prelim reimbursment
                                if($TypeTransaksi_FormPostBank == 'PPO'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_prelim_request_hd
                                                                WHERE
                                                                    IdPrelimReqHd  = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 1 
                                                                ");
                                }

                                //from SPA purchase alat
                                if($TypeTransaksi_FormPostBank == 'SPA'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_spk_alat_hd
                                                                WHERE
                                                                    IdSpkAlatHd  = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 5
                                                                ");
                                }

                                //from SOU opname upah
                                if($TypeTransaksi_FormPostBank == 'SOU'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_opname_upah_hd
                                                                WHERE
                                                                    IdOpnameUpahHd  = '".$IdReferensi_FormPostBank."' 
                                                                ");
                                }





                            

                                $data_q5 = mysqli_fetch_array($q5);
                                $SisaTagihan_Awal = $data_q5['SisaTagihan_Awal'];
                                $SisaTagihan_Akhir = $SisaTagihan_Awal + $TotalCashBank;

                            //UPDATE SISA TAGIHAN
                                if($TypeTransaksi_FormPostBank == 'INV'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invoicing
                                                                SET
                                                                    StatusInv = 'c',
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdInv = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' 
                                                                ");
                                }
                                if($TypeTransaksi_FormPostBank == 'MPO'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_po_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdPoHd = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 2 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormPostBank."'
                                                                ");
                                }
                                if($TypeTransaksi_FormPostBank == 'PPO'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_prelim_request_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdPrelimReqHd = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 1 
                                                                ");
                                }

                                if($TypeTransaksi_FormPostBank == 'SPA'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_spk_alat_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdSpkAlatHd = '".$IdReferensi_FormPostBank."' AND
                                                                    IdProject = '".$IdProject_FormPostBank."' AND
                                                                    KdMsCoaProjectHd = 5
                                                                ");
                                }

                                if($TypeTransaksi_FormPostBank == 'SOU'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_opname_upah_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdOpnameUpahHd  = '".$IdReferensi_FormPostBank."' 
                                                                ");
                                }


                                if($q2 and $q3 and $q4){
                                    ob_start();
                                    include "View_Bank.php";
                                    
                                    $html = ob_get_contents();
                                            ob_end_clean();
                                        
                                    $response = array(
                                                    'status' => 'sukses',
                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                Transaksi Bank No '.$IdTrCashBankHd_FormPostBank.' berhasil ditolak. Saat ini transaksi tersebut sudah kembali ke outstanding transaction',
                                                    'html' => $html
                                                );
                                }
                                else {
                                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_dt
                                                                WHERE
                                                                    IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."'                   
                                                            ");
            
                                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_hd
                                                                    WHERE
                                                                        IdTrCashBankHd  = '".$IdTrCashBankHd_FormPostBank."' AND
                                                                        IdReferensi  = '".$IdReferensi_FormPostBank."' AND
                                                                        IdProject  = '".$IdProject_FormPostBank."' AND
                                                                        StatusCashBank  = 'a'
                                                                ");
            
                                    if($TypeTransaksi_FormPostBank == 'INV'){
                                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_finance_invoicing
                                                                    SET
                                                                        StatusInv = 'c',
                                                                        SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                    WHERE
                                                                        IdInv = '".$IdReferensi_FormPostBank."' AND
                                                                        IdProject = '".$IdProject_FormPostBank."' 
                                                                    ");
                                    }
            
                                    if($TypeTransaksi_FormPostBank == 'MPO'){
                                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_po_hd
                                                                    SET
                                                                        SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                    WHERE
                                                                        IdPoHd = '".$IdReferensi_FormPostBank."' AND
                                                                        IdProject = '".$IdProject_FormPostBank."' AND
                                                                        KdMsCoaProjectHd = 2 AND
                                                                        IdSupplier = '".$IdLawanTransaksi_FormPostBank."'
                                                                    ");
                                    }
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                    );
                                }
                        }

                    //TRANSAKSI MANUAL
                        else if($TypeTransaksi_FormPostBank == 'MCB'){
                            $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_cashbank_hd
                                                        SET
                                                            StatusCashBank = 'm'
                                                        WHERE
                                                            IdTrCashBankHd  = '".$IdTrCashBankHd_FormPostBank."' AND
                                                            IdProject  = '".$IdProject_FormPostBank."' AND
                                                            StatusCashBank  = 'a'
                                                        ");
                            if($q2){
                                ob_start();
                                include "View_Bank.php";
                                
                                $html = ob_get_contents();
                                        ob_end_clean();
                                    
                                $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            Transaksi No '.$IdTrCashBankHd_FormPostBank.' berhasil ditolak. Saat ini transaksi tersebut sudah kembali ke status New Manual Input',
                                                'html' => $html
                                            );
                            }
                            else{
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_cashbank_hd
                                                                    SET
                                                                        StatusCashBank = 'a'
                                                                    WHERE
                                                                        IdTrCashBankHd  = '".$IdTrCashBankHd_FormPostBank."' AND
                                                                        IdProject  = '".$IdProject_FormPostBank."' AND
                                                                        StatusCashBank  = 'm'
                                                                    ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal ditolak, silahkan ulangi kembali !',
                                );
                            }

                        }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject gagal karena status transaksi ini sudah berubah. silahkan refresh browser anda !',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist term and condition dibawah !',
                );
            }

        }

    //POSTING
        if(isset($_POST['BtnSave_PostBank'])){
            if(!isset($_POST['CheckDulu_Reject']) and isset($_POST['CheckDulu_Posting'])){
                if($StatusCashBank == 'a'){
                   $q6 = mysqli_query($koneksi,"UPDATE
                                                    tr_cashbank_hd
                                                SET
                                                    StatusCashBank = 'b',
                                                    PostBy = '".$UserId."',
                                                    PostDate = now()
                                                WHERE
                                                     StatusCashBank = 'a' AND
                                                     IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."' AND
                                                     IdProject = '".$IdProject_FormPostBank."' AND
                                                     IdLawanTransaksi = '".$IdLawanTransaksi_FormPostBank."' AND
                                                     TypeTransaksi = '".$TypeTransaksi_FormPostBank."'
                                            ");
                    if($q6){
                        ob_start();
                        include "View_Bank.php";
                        
                        $html = ob_get_contents();
                                ob_end_clean();
                            
                        $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    Transaksi Bank No '.$IdTrCashBankHd_FormPostBank.' berhasil diposting. Saat ini transaksi tersebut akan menunggu approval',
                                        'html' => $html
                                    );
                    }
                    else {
                        $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                        tr_cashbank_hd
                                                    SET
                                                        StatusCashBank = 'a',
                                                        PostBy = null,
                                                        PostDate = null
                                                    WHERE
                                                        StatusCashBank = 'b' AND
                                                        IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."' AND
                                                        IdProject = '".$IdProject_FormPostBank."'  AND
                                                        IdLawanTransaksi = '".$IdLawanTransaksi_FormPostBank."' AND
                                                        TypeTransaksi = '".$TypeTransaksi_FormPostBank."'
                                            ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal. silahkan ulangi kembali !',
                        );
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena status transaksi ini sudah berubah. silahkan refresh browser anda !',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist term and condition dibawah !',
                );
            }
        }
        




        echo json_encode($response);

?>




    

   