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
    $IdMsBank = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank_FormApproveBank'])); 
    $TypeCashBank= mysqli_real_escape_string($koneksi, trim($_POST['TypeCashBank_FormApproveBank'])); 

    $IdTrCashBankHd_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_FormApproveBank'])); 
    $IdReferensi_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['IdReferensi_FormApproveBank'])); 
    $IdProject_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormApproveBank'])); 
    $TypeTransaksi_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransaksi_FormApproveBank'])); 
    $IdLawanTransaksi_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTransaksi_FormApproveBank'])); 
    $KeluarMasuk_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormApproveBank'])); 
    $KdCoaDetail_Header_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_Header_FormApproveBank'])); 
    $TotalCashBank_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['TotalCashBank_FormApproveBank'])); 
    $TglCashBankAsli_FormApproveBank = mysqli_real_escape_string($koneksi, trim($_POST['TglCashBankAsli_FormApproveBank'])); 
    $KetHd_FormApproveBank  = mysqli_real_escape_string($koneksi, trim($_POST['KetHd_FormApproveBank'])); 

    //mengecek stgatus tr_cashbank_hd harus == a
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusCashBank,
                                    TotalCashBank
                                FROM
                                    tr_cashbank_hd
                                WHERE
                                    IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."' AND
                                    IdProject = '".$IdProject_FormApproveBank."' 
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusCashBank = $data_q1['StatusCashBank'];
    $TotalCashBank = $data_q1['TotalCashBank'];

    

     //REJECT
        if(isset($_POST['BtnSave_RejectBank_Approve'])){
            if(isset($_POST['CheckDulu_Reject_Approve']) and !isset($_POST['CheckDulu_Approve'])){
                if($StatusCashBank == 'b'){

                    //DARI TRANSAKSI OTOMATIS
                        if($TypeTransaksi_FormApproveBank != 'MCB'){
                            $q2 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_dt
                                                            WHERE
                                                                IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."'                   
                                                        ");

                            $q3 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_hd
                                                            WHERE
                                                                IdTrCashBankHd  = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                                IdReferensi  = '".$IdReferensi_FormApproveBank."' AND
                                                                IdProject  = '".$IdProject_FormApproveBank."' AND
                                                                StatusCashBank  = 'b'
                                                        ");

                            //mengambil sisa tagihan terakhir
                                //from invoicing tr_finance_invoicing
                                if($TypeTransaksi_FormApproveBank == 'INV'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    IdInv = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' 
                                                                ");
                                }

                                //from material Purchase oprder
                                if($TypeTransaksi_FormApproveBank == 'MPO'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_po_hd
                                                                WHERE
                                                                    IdPoHd = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' AND
                                                                    KdMsCoaProjectHd = 2 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
                                                                ");
                                }

                                //from SPA purchase alat
                                if($TypeTransaksi_FormApproveBank == 'SPA'){
                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                    SisaTagihan AS SisaTagihan_Awal
                                                                FROM
                                                                    tr_spk_alat_hd
                                                                WHERE
                                                                    IdSpkAlatHd  = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' AND
                                                                    KdMsCoaProjectHd = 5 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
                                                                ");
                                }

                            
                            $data_q5 = mysqli_fetch_array($q5);
                            $SisaTagihan_Awal = $data_q5['SisaTagihan_Awal'];
                            $SisaTagihan_Akhir = $SisaTagihan_Awal + $TotalCashBank;

                            //UPDATE SISA TAGIHAN
                                if($TypeTransaksi_FormApproveBank == 'INV'){
                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invoicing
                                                                SET
                                                                    StatusInv = 'c',
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdInv = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' 
                                                                ");
                                }
                                if($TypeTransaksi_FormApproveBank == 'MPO'){
                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_po_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdPoHd = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' AND
                                                                    KdMsCoaProjectHd = 2 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
                                                                ");
                                }

                                if($TypeTransaksi_FormApproveBank == 'SPA'){

                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_spk_alat_hd
                                                                SET
                                                                    SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                WHERE
                                                                    IdSpkAlatHd = '".$IdReferensi_FormApproveBank."' AND
                                                                    IdProject = '".$IdProject_FormApproveBank."' AND
                                                                    KdMsCoaProjectHd = 5 AND
                                                                    IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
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
                                                                Transaksi Bank No '.$IdTrCashBankHd_FormApproveBank.' berhasil ditolak. Saat ini transaksi tersebut sudah kembali ke outstanding transaction',
                                                    'html' => $html
                                                );
                                }

                                else {
                                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_dt
                                                                            WHERE
                                                                                IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."'                   
                                                                        ");

                                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM tr_cashbank_hd
                                                                            WHERE
                                                                                IdTrCashBankHd  = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                                                IdReferensi  = '".$IdReferensi_FormApproveBank."' AND
                                                                                IdProject  = '".$IdProject_FormApproveBank."' AND
                                                                                StatusCashBank  = 'b'
                                                                        ");

                                    if($TypeTransaksi_FormPostBank == 'INV'){
                                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_finance_invoicing
                                                                    SET
                                                                        StatusInv = 'c',
                                                                        SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                    WHERE
                                                                        IdInv = '".$IdReferensi_FormApproveBank."' AND
                                                                        IdProject = '".$IdProject_FormApproveBank."' 
                                                                    ");
                                    }

                                    if($TypeTransaksi_FormPostBank == 'MPO'){
                                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_po_hd
                                                                    SET
                                                                        SisaTagihan = '".$SisaTagihan_Akhir."'
                                                                    WHERE
                                                                        IdPoHd = '".$IdReferensi_FormApproveBank."' AND
                                                                        IdProject = '".$IdProject_FormApproveBank."' AND
                                                                        KdMsCoaProjectHd = 2 AND
                                                                        IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
                                                                    ");
                                    }
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                    );
                                }
                        }

                    //TRANSAKSI MANUAL
                        else if($TypeTransaksi_FormApproveBank == 'MCB'){
                            $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_cashbank_hd
                                                        SET
                                                            StatusCashBank = 'm'
                                                        WHERE
                                                            IdTrCashBankHd  = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                            IdProject  = '".$IdProject_FormApproveBank."' AND
                                                            StatusCashBank  = 'b'
                                                        ");
                            if($q2){
                                ob_start();
                                include "View_Bank.php";
                                
                                $html = ob_get_contents();
                                        ob_end_clean();
                                    
                                $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            Transaksi No '.$IdTrCashBankHd_FormApproveBank.' berhasil ditolak. Saat ini transaksi tersebut sudah kembali ke status New Manual Input',
                                                'html' => $html
                                            );
                            }
                            else{
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_cashbank_hd
                                                                    SET
                                                                        StatusCashBank = 'b'
                                                                    WHERE
                                                                        IdTrCashBankHd  = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                                        IdProject  = '".$IdProject_FormApproveBank."' AND
                                                                        StatusCashBank  = 'm'
                                                                    ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal ditolak, silahkan ulangi kembali !',
                                );
                            }

                        }



                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status transaksi ini sudah berubah. silahkan refresh browser anda !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist term and condition dibawah !',
                );
            }
        }

    //APPROVAL
        if(isset($_POST['BtnSave_ApproveBank'])){
            if(!isset($_POST['CheckDulu_Reject_Approve']) and isset($_POST['CheckDulu_Approve'])){
                if($StatusCashBank == 'b'){
                    $q6 = mysqli_query($koneksi,"UPDATE
                                                    tr_cashbank_hd
                                                SET
                                                    StatusCashBank = 'c',
                                                    ApproveBy = '".$UserId."',
                                                    ApproveDate = now()
                                                WHERE
                                                     StatusCashBank = 'b' AND
                                                     IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                     IdProject = '".$IdProject_FormApproveBank."' AND
                                                     IdLawanTransaksi = '".$IdLawanTransaksi_FormApproveBank."' AND
                                                     TypeTransaksi = '".$TypeTransaksi_FormApproveBank."'
                                            ");
                    //$q6 = true;
                    if($q6){
                        if($TypeTransaksi_FormApproveBank == 'MPO'){
                            //MENGIRIM JOB TASK

                                //menghitung deadline
                                $TahunSekarang = date('Y');
                                $BulanSekarang = date('m');

                                if($BulanSekarang != 12){
                                    $BulanDepan = $BulanSekarang+1;
                                    $TahunDepan = $TahunSekarang;
                                }
                                else {
                                    $BulanDepan = 1;
                                    $TahunDepan = $TahunSekarang+1;
                                }

                                $Deadline = $TahunDepan.'-'.$BulanDepan.'-14 23:59:59';

                                //mengambil siapa yang input po
                                $q7 = mysqli_query($koneksi,"SELECT
                                                                tr_po_hd.LastUpdateBy AS UserYangInputPo,
                                                                ms_user.IdDivision AS IdDivisionYangInputPo,
                                                                tr_po_hd.IdPaymentTerm,
                                                                tr_po_hd.Ppn,
                                                                tr_po_hd.PphId,
                                                                tr_po_hd.NilaiPpn,
                                                                tr_po_hd.NilaiPph,
                                                                ms_supplier.NmSupplier
                                                            FROM
                                                                tr_po_hd,
                                                                ms_user,
                                                                ms_supplier
                                                            WHERE
                                                                tr_po_hd.IdPoHd = '".$IdReferensi_FormApproveBank."' AND
                                                                tr_po_hd.IdProject = '".$IdProject_FormApproveBank."' AND
                                                                tr_po_hd.KdMsCoaProjectHd = 2 AND
                                                                tr_po_hd.IdSupplier = '".$IdLawanTransaksi_FormApproveBank."' AND
                                                                tr_po_hd.StatusPoHd in ('c','f') AND
                                                                tr_po_hd.LastUpdateBy = ms_user.UserId AND
                                                                ms_user.StatusUser = 'y' AND
                                                                tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                            ");

                                $data_q7 = mysqli_fetch_array($q7);
                                $UserYangInputPo = $data_q7['UserYangInputPo'];
                                $IdDivisionYangInputPo = $data_q7['IdDivisionYangInputPo'];

                                $IdPaymentTerm = $data_q7['IdPaymentTerm'];
                                $Ppn = $data_q7['Ppn'];
                                $PphId = $data_q7['PphId'];
                                $NilaiPpn = $data_q7['NilaiPpn'];
                                $NilaiPph = $data_q7['NilaiPph'];
                                $NmSupplier = $data_q7['NmSupplier'];

                                //cash before delivery
                                if($IdPaymentTerm == 2 OR $IdPaymentTerm == 1 OR $IdPaymentTerm == 3){

                                    //ada faktur pajak
                                    if($Ppn == 'y'){
                                        $KetJobTask_ppn = 'Permintaan faktur pajak PPN dari '.$NmSupplier.' sebesar Rp. '.number_format($NilaiPpn,0,',','.');
                                        $q8 = mysqli_query($koneksi,"INSERT INTO
                                                                        tr_job_task
                                                                        (UserId, IdDivison, Deadline, IdTransaksi, IdMsJob, KetJobTask, StatusJobTask)
                                                                        VALUES
                                                                        ('".$UserYangInputPo."','".$IdDivisionYangInputPo."','".$Deadline."','".$IdReferensi_FormApproveBank."',1,'".$KetJobTask_ppn."','y')
                                                                    ");
                                    }
                                    else{
                                        $q8 = true;
                                    }


                                    //ada pph
                                    if($PphId != 0){
                                        $KetJobTask_pph = 'Permintaan bukti potong PPh dari '.$NmSupplier.' sebesar Rp. '.number_format($NilaiPph,0,',','.');
                                        $q9 = mysqli_query($koneksi,"INSERT INTO
                                                                        tr_job_task
                                                                        (UserId, IdDivison, Deadline, IdTransaksi, IdMsJob, KetJobTask, StatusJobTask)
                                                                        VALUES
                                                                        ('".$UserYangInputPo."','".$IdDivisionYangInputPo."','".$Deadline."','".$IdReferensi_FormApproveBank."',2,'".$KetJobTask_pph."','y')
                                                                    ");
                                    }
                                    else{
                                        $q9 = true;
                                    }


                                    if($q8 and $q9){
                                        $Lanjut = 'OKE';
                                    }
                                    else {
                                        $gagal_q8 = mysqli_query($koneksi,"DELETE FROM tr_job_task
                                                                                    WHERE
                                                                                        UserId = '".$UserYangInputPo."' AND
                                                                                        IdDivison = '".$IdDivisionYangInputPo."' AND
                                                                                        Deadline = '".$Deadline."' AND
                                                                                        IdTransaksi = '".$IdReferensi_FormApproveBank."' AND
                                                                                        IdMsJob = 1 AND
                                                                                        KetJobTask = '".$KetJobTask_ppn."' AND
                                                                                        StatusJobTask = 'y' 
                                                                            ");

                                        $gagal_q9 = mysqli_query($koneksi,"DELETE FROM tr_job_task
                                                                                WHERE
                                                                                    UserId = '".$UserYangInputPo."' AND
                                                                                    IdDivison = '".$IdDivisionYangInputPo."' AND
                                                                                    Deadline = '".$Deadline."' AND
                                                                                    IdTransaksi = '".$IdReferensi_FormApproveBank."' AND
                                                                                    IdMsJob = 2 AND
                                                                                    KetJobTask = '".$KetJobTask_pph."' AND
                                                                                    StatusJobTask = 'y' 
                                                                        ");
                                        $Lanjut = 'GAGAL';
                                    }
                                }
                                else {
                                    $Lanjut = 'OKE';
                                }
                        }
                        else if($TypeTransaksi_FormApproveBank == 'PPO'){
                            //mengbubah status  tr_prelim_request_hd d --> e
                            $q11 = mysqli_query($koneksi,"UPDATE
                                                                tr_prelim_request_hd
                                                            SET
                                                                StatusPrelimReqHd = 'e'
                                                            WHERE
                                                                StatusPrelimReqHd = 'd' AND
                                                                IdPrelimReqHd = '".$IdReferensi_FormApproveBank."' AND
                                                                IdProject = '".$IdProject_FormApproveBank."' AND
                                                                KdMsCoaProjectHd = 1 
                                                        ");
                            if($q11){
                                $Lanjut = 'OKE';
                            }
                            else{
                                $gagal_q11 = mysqli_query($koneksi,"UPDATE
                                                                        tr_prelim_request_hd
                                                                    SET
                                                                        StatusPrelimReqHd = 'd'
                                                                    WHERE
                                                                        StatusPrelimReqHd = 'e' AND
                                                                        IdPrelimReqHd = '".$IdReferensi_FormApproveBank."' AND
                                                                        IdProject = '".$IdProject_FormApproveBank."' AND
                                                                        KdMsCoaProjectHd = 1 
                                                                ");
                                $Lanjut == 'GAGAL';
                            }
                        }
                        else if($TypeTransaksi_FormApproveBank == 'SPA'){
                            //masukan ke asset sewa jika sewa dan dibayar diawal
                            $q14 = mysqli_query($koneksi,"SELECT
                                                                Pembayaran,
                                                                TypeSpkAlat
                                                            FROM
                                                                tr_spk_alat_hd
                                                            WHERE
                                                                IdSpkAlatHd = '".$IdReferensi_FormApproveBank."' AND
                                                                IdProject = '".$IdProject_FormApproveBank."' AND
                                                                StatusSpkAlatHd = 'f' AND
                                                                IdSupplier = '".$IdLawanTransaksi_FormApproveBank."'
                                                        ");
                            $data_q14 = mysqli_fetch_array($q14);
                            $Pembayaran = $data_q14['Pembayaran'];
                            $TypeSpkAlat = $data_q14['TypeSpkAlat'];

                            //SEWA
                                if($TypeSpkAlat == 'sewa'){
                                    if($Pembayaran == 'awal'){
                                        $q13 = mysqli_query($koneksi,"SELECT
                                                                            tr_spk_alat_dt.KdAlat
                                                                        FROM
                                                                            tr_spk_alat_dt
                                                                        WHERE
                                                                            tr_spk_alat_dt.IdSpkAlatHd = '".$IdReferensi_FormApproveBank."' AND
                                                                            tr_spk_alat_dt.StatusSpkAlatDt = 'b' 
                                                                    ");

                                        $Jumlah_q13 = mysqli_num_rows($q13);
                                        $JumlahBerhasil_q13 = 0;

                                        while($data_q13 = mysqli_fetch_array($q13)){
                                            $KdAlat = $data_q13['KdAlat'];
                                            
                                            $q12 = mysqli_query($koneksi,"INSERT INTO
                                                                            tr_asset_sewa
                                                                            (IdMsAlat, IdSpkAlatHd, StatusAssetSewa, LastUpdateBy, LastUpdateDate)
                                                                            VALUES
                                                                            ('".$KdAlat."','".$IdReferensi_FormApproveBank."','a','".$UserId."',now())
                                                                    ");
                                            if($q12){
                                                $JumlahBerhasil_q13++;
                                            }
                                            

                                        }

                                        if($Jumlah_q13 == $JumlahBerhasil_q13){
                                            $Lanjut = 'OKE';
                                        }
                                        else {
                                            $gagal_q12 = mysqli_query($koneksi,"DELETE FROM tr_asset_sewa
                                                                                    WHERE
                                                                                        IdSpkAlatHd = '".$IdReferensi_FormApproveBank."' AND
                                                                                        LastUpdateBy = '".$UserId."' and
                                                                                        StatusAssetSewa = 'a'
                                                                                ");

                                        }
                                    }
                                    else if($Pembayaran == 'akhir'){
                                        $Lanjut = 'OKE';
                                    }
                                }
                            //BELI
                                if($TypeSpkAlat == 'beli'){
                                    $Lanjut = 'OKE';
                                }
                        }

                        else{
                            $Lanjut = 'OKE';
                        }


                    //RESUME
                        if($Lanjut == 'OKE'){
                            //goto auto journal
                            //include 'Autojurnal/AJController.php';
                            include 'AutoJurnal_CB.php';
                        }
                        else{
                            $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                                tr_cashbank_hd
                                                            SET
                                                                StatusCashBank = 'b',
                                                                ApproveBy = null,
                                                                ApproveDate = null
                                                            WHERE
                                                                StatusCashBank = 'c' AND
                                                                IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                                IdReferensi = '".$IdReferensi_FormApproveBank."' AND
                                                                IdProject = '".$IdProject_FormApproveBank."' 
                                                        ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal. silahkan ulangi kembali 2!',
                            );
                        }
                    }
                    else {
                        $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                        tr_cashbank_hd
                                                    SET
                                                        StatusCashBank = 'b',
                                                        ApproveBy = null,
                                                        ApproveDate = null
                                                    WHERE
                                                        StatusCashBank = 'c' AND
                                                        IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                        IdReferensi = '".$IdReferensi_FormApproveBank."' AND
                                                        IdProject = '".$IdProject_FormApproveBank."' 
                                                ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal. silahkan ulangi kembali!',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status transaksi ini sudah berubah. silahkan refresh browser anda !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist term and condition dibawah !',
                );
            }
        }




    echo json_encode($response);

?>