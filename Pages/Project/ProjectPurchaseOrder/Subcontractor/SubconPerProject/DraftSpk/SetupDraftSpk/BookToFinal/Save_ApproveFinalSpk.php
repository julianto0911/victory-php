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
    include('../../../../../../../../Function/NotifTelegramTest.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormFinalSpk'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormFinalSpk'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormFinalSpk'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormFinalSpk'])); 

    //tele
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormFinalSpk'])); 
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormFinalSpk'])); 


    //from tax
    $JumlahItem_FormFinalSpk = mysqli_real_escape_string($koneksi, trim($_POST['JumlahItem_FormFinalSpk'])); 
    $TotalSisaBudgetPass_FormFinalSpk = mysqli_real_escape_string($koneksi, trim($_POST['TotalSisaBudgetPass_FormFinalSpk']));

    //from header
    $TglSpkSubkonHd_FormFinalSpk = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSpkSubkonHd_FormFinalSpk']))); 
    $TglMulaiDraftHd_FormFinalSpk = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiDraftHd_FormFinalSpk']))); 
    $TglSelesaiDraftHd_FormFinalSpk = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiDraftHd_FormFinalSpk']))); 

    $KetDraftHd_FormFinalSpk = mysqli_real_escape_string($koneksi, trim($_POST['KetDraftHd_FormFinalSpk'])); 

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


    if($IdTaskHd != 0){
        $q0 = mysqli_query($koneksi,"SELECT
                                                StatusSubkonHd
                                            FROM
                                                tr_spk_subkon_hd
                                            WHERE
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                KdMsCoaProjectHd = '3'
                                            ");
            $data_q0 = mysqli_fetch_assoc($q0);
            $StatusSubkonHd = $data_q0['StatusSubkonHd'];

            if($StatusSubkonHd == 'w'){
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

                    if($StatusTaskHd == 'a'){
                        //CEK BUDGERT
                        if($JumlahItem_FormFinalSpk == $TotalSisaBudgetPass_FormFinalSpk){
                            if($TglSpkSubkonHd_FormFinalSpk != '--'){   
                                if($TglMulaiDraftHd_FormFinalSpk >= $TglSpkSubkonHd_FormFinalSpk){
                                    if($TglMulaiDraftHd_FormFinalSpk < $TglSelesaiDraftHd_FormFinalSpk){
                                        //MENUTUP TASK LAMA 
                                        $q1 = mysqli_query($koneksi,"UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'c',
                                                                        DoneBy = '".$UserId."',
                                                                        DoneDate = now()
                                                                    WHERE
                                                                        StatusTaskHd = 'a' AND
                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                ");
                                        //$q1 = true;
                                        if($q1){
                                            //tr_legaldoc_hd a --> b
                                            $q2 = mysqli_query($koneksi,"UPDATE
                                                                            tr_legaldoc_hd
                                                                        SET
                                                                            StatusLegalDocHd = 'b'
                                                                        WHERE
                                                                            DocNo = '".$IdDraftHd."' AND
                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                            TypeTransaksi = 'SPS' AND
                                                                            StatusLegalDocHd = 'a'
                                                                        ");  
                                            //$q2 = true;  
                                            if($q2){
                                                //tr_spk_subkon_tc a --> b
                                                $q3 = mysqli_query($koneksi,"UPDATE
                                                                                tr_spk_subkon_tc
                                                                            SET
                                                                                StatusSubkonTc = 'b'
                                                                            WHERE
                                                                                StatusSubkonTc = 'a' AND
                                                                                IdSpkSubkonHd = '".$IdDraftHd."'
                                                                            ");
                                                //$q3 = true;  
                                                if($q3){
                                                    //tr_spk_subkon_dt input data dan status m --> b
                                                        $JumlahBerhasilQ4 = 0;

                                                        $Gt_Dpp = 0;
                                                        $Gt_Pph = 0;
                                                        $Gt_Ppn = 0;

                                                        $q4_1 = mysqli_query($koneksi,"SELECT
                                                                                            tr_subkon_komp_dt.HargaSubkonKompDt AS DppSatuan_DariKomp,
                                                                                            tr_subkon_komp_dt.IdSpkSubkonDt AS IdSpkSubkonDt_DariKomp,
                                                                                            tr_subkon_komp_dt.VolSubkonKompDt AS Vol_DariKomp,
                                                                                            tr_subkon_komp_dt.IdPpn AS IdPpn_DariKomp,
                                                                                            tr_subkon_komp_dt.IdPph AS IdPph_DariKomp,
                                                                                            tr_subkon_komp_hd.PersenGUPph,
                                                                                            tr_subkon_komp_hd.IdSupplier
                                                                                        FROM
                                                                                            tr_subkon_komp_dt,
                                                                                            tr_subkon_komp_hd
                                                                                        WHERE
                                                                                            tr_subkon_komp_dt.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                            tr_subkon_komp_dt.IdSubkonKompHd = tr_subkon_komp_hd.IdSubkonKompHd AND
                                                                                            tr_subkon_komp_hd.StatusSubkonKompHd = 'b'  
                                                                                    ");
                                                        $JumlahData_q4_1 = mysqli_num_rows($q4_1);

                                                        while($data_q4_1 = mysqli_fetch_assoc($q4_1)){
                                                            $TypePekerjaan = $data_q4_1['TypePekerjaan'];

                                                            $DppSatuan_DariKomp_Dba = $data_q4_1['DppSatuan_DariKomp'];
                                                            $IdSpkSubkonDt_DariKomp = $data_q4_1['IdSpkSubkonDt_DariKomp'];
                                                            $Vol_DariKomp  = $data_q4_1['Vol_DariKomp'];
                                                            
                                                            
                                                            $IdSupplier_DariKomp = $data_q4_1['IdSupplier'];
                                                          
                                                            //PPN
                                                            $IdPpn_DariKomp = $data_q4_1['IdPpn_DariKomp'];
                                                                

                                                            //PPH
                                                            $IdPph_DariKomp = $data_q4_1['IdPph_DariKomp'];
                                                                

                                                            //GROSS UP
                                                                $PersenGUPph = $data_q4_1['PersenGUPph'];
                                                                if($IdPph_DariKomp == 101){
                                                                    $DppSatuan_GU = $DppSatuan_DariKomp_Dba;
                                                                }
                                                                else {
                                                                    $DppSatuan_GU = ($DppSatuan_DariKomp_Dba/((100-$PersenGUPph)/100));
                                                                }

                                                                $SubtotalDpp_GU = $Vol_DariKomp * $DppSatuan_GU;

                                                            //PPn
                                                                $qPpn = mysqli_query($koneksi,"SELECT
                                                                                                NilaiTax AS PersenPpn,
                                                                                                PotPut AS PotPutPpn
                                                                                            FROM
                                                                                                ms_tax
                                                                                            WHERE
                                                                                                ms_tax.IdTax = '".$IdPpn_DariKomp."'
                                                                                            ");
                                                                $data_qPpn = mysqli_fetch_assoc($qPpn);
                                                                    $PersenPpn = $data_qPpn['PersenPpn'];
                                                                    $NilaiPpn_dba = floor(($SubtotalDpp_GU * $PersenPpn)/100);

                                                                    $PotPutPpn = $data_qPpn['PotPutPpn'];

                                                                    if($PotPutPpn == 'potong'){
                                                                        $NilaiPpn = 0-$NilaiPpn_dba;
                                                                    }
                                                                    else if($PotPutPpn == 'pungut'){
                                                                        $NilaiPpn = $NilaiPpn_dba;
                                                                    }

                                                            //pph
                                                                $qPph = mysqli_query($koneksi,"SELECT
                                                                                        NilaiTax AS PersenPph,
                                                                                        PotPut AS PotPutPph
                                                                                    FROM
                                                                                        ms_tax
                                                                                    WHERE
                                                                                        ms_tax.IdTax = '".$IdPph_DariKomp."'
                                                                                    ");

                                                                $data_qPph = mysqli_fetch_array($qPph);
                                                                    $PersenPph = $data_qPph['PersenPph'];
                                                                    $NilaiPph_dba = floor(($SubtotalDpp_GU * $PersenPph)/100);

                                                                    $PotPutPph = $data_qPph['PotPutPph'];

                                                                    if($PotPutPph == 'potong'){
                                                                        $NilaiPph = 0-$NilaiPph_dba;
                                                                    }
                                                                    else if($PotPutPph == 'pungut'){
                                                                        $NilaiPph = $NilaiPph_dba;
                                                                    }

                                                            //update tr_spk_subkon_dt
                                                            $q4 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_spk_subkon_dt
                                                                                            SET
                                                                                                DppSatuan = '".$DppSatuan_GU."',
                                                                                                AllTotalSubkonDt = '".$SubtotalDpp_GU."',
                                                                                                StatusSubkonDt = 'b',
                                                                                                LastInputBy = '".$UserId."',
                                                                                                LastInputDate = now(),
                                                                                                IdPpn = '".$IdPpn_DariKomp."',
                                                                                                IdPph = '".$IdPph_DariKomp."',
                                                                                                NilaiPpn = '".$NilaiPpn."',
                                                                                                NilaiPph = '".$NilaiPph."'
                                                                                            WHERE
                                                                                                IdSpkSubkonHd = '".$IdDraftHd."' AND 
                                                                                                IdSpkSubkonDt  = '".$IdSpkSubkonDt_DariKomp."' AND 
                                                                                                StatusSubkonDt = 'm'
                                                                                        ");
                                                            //$q4 = true;

                                                            if($q4){
                                                                $JumlahBerhasilQ4++;
                                                            }   
                                                            
                                                            
                                                            $Gt_Dpp = $Gt_Dpp + $SubtotalDpp_GU;
                                                            $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                                            $Gt_Pph = $Gt_Pph + $NilaiPph;
                                                            $Gt_Spk = $Gt_Dpp + $Gt_Ppn + $Gt_Pph;
                                                                                                                  
                                                        }

                                                        
                                                        if($JumlahBerhasilQ4 == $JumlahData_q4_1){
                                                           
                                                            //MENGAMBIL RETENSI
                                                                    $q5_1 = mysqli_query($koneksi,"SELECT
                                                                                                        MAX(PersenPay) AS LastPersenProgress
                                                                                                    FROM
                                                                                                        tr_subkon_pay_term
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                        TypePay = 'b' 
                                                                                                ");
                                                                    $data_q5_1 = mysqli_fetch_assoc($q5_1);
                                                                    $LastPersenProgress = $data_q5_1['LastPersenProgress'];

                                                                //MENGAMBIL RETENSI
                                                                    $q5_2 = mysqli_query($koneksi,"SELECT
                                                                                                        MAX(PersenPay) AS LastPersenRetensi
                                                                                                    FROM
                                                                                                        tr_subkon_pay_term
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                        TypePay = 'c' 
                                                                                                ");
                                                                    $data_q5_2 = mysqli_fetch_assoc($q5_2);
                                                                    $LastPersenRetensi = $data_q5_2['LastPersenRetensi'];

                                                                //RETENSI
                                                                    if($LastPersenProgress == 100){
                                                                        //no retensi
                                                                        $Retensi = 0;
                                                                    }
                                                                    else {
                                                                        $Retensi = $LastPersenRetensi - $LastPersenProgress;
                                                                    }
                                                                    

                                                            // tr_spk_subkon_hd isi dan status w --> b
                                                                $q5 = mysqli_query($koneksi,"UPDATE
                                                                                                tr_spk_subkon_hd
                                                                                            SET
                                                                                                TglSpkSubkonHd = '".$TglSpkSubkonHd_FormFinalSpk."',
                                                                                                IdSupplier = '".$IdSupplier_DariKomp."',
                                                                                                TglMulaiSubkonHd = '".$TglMulaiDraftHd_FormFinalSpk."',
                                                                                                TglSelesaiSubkonHd = '".$TglSelesaiDraftHd_FormFinalSpk."',
                                                                                                Retensi = '".$Retensi."',
                                                                                                KetSubkonHd = '".$KetDraftHd_FormFinalSpk."',
                                                                                                TotalDpp = '".$Gt_Dpp."',
                                                                                                TotalPpn = '".$Gt_Ppn."',
                                                                                                TotalPph = '".$Gt_Pph."',
                                                                                                TotalSubkonHd = '".$Gt_Spk."',
                                                                                                StatusSubkonHd = 'b',
                                                                                                ApproveBy = '".$UserId."',
                                                                                                ApproveDate = now()
                                                                                            WHERE
                                                                                                IdSpkSubkonHd  = '".$IdDraftHd."' AND
                                                                                                IdProject = '".$IdProjectDefault."' AND
                                                                                                KdMsCoaProjectHd = '3' AND
                                                                                                StatusSubkonHd = 'w'
                                                                                            ");

                                                                if($q5){
                                                                    //FINAL STEPS
                                                                    if($TelegramNotif == 'y'){
                                                                        $Pesan = '🤖 Final SPK draft no ['.$IdDraftHd.'] telah di Approve olah ['.$UserName.']. SPK ini sudah Final dan sudah dapat dijalankan. ';
                                                            
                                                                        $data = [
                                                                        'chat_id' => $ChatId,
                                                                        'text' => $Pesan,
                                                                        ];
                                                                        $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                                                    }
                        
                                                                    ob_start();
                                                                    include "../View_SetupPekerjaan_0.php";
                                                                    $html = ob_get_contents();
                                                                    ob_end_clean();

                                                                    $response = array(
                                                                        'status' => 'sukses',
                                                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                                    Anda telah berhasil approve draft ini menjadi Final SPK. Notifikasi telah dikirim via telegram.',
                                                                        'html' => $html
                                                                    );
                                                                }
                                                                else {
                                                                    //gagal q4
                                                                    $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                                            tr_task_hd
                                                                                                        SET
                                                                                                            StatusTaskHd = 'a',
                                                                                                            DoneBy = null,
                                                                                                            DoneDate = null
                                                                                                        WHERE
                                                                                                            StatusTaskHd = 'c' AND
                                                                                                            IdTaskHd = '".$IdTaskHd."'
                                                                                                    ");
                                                                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                                                    tr_legaldoc_hd
                                                                                                SET
                                                                                                    StatusLegalDocHd = 'a'
                                                                                                WHERE
                                                                                                    DocNo = '".$IdDraftHd."' AND
                                                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                                                    TypeTransaksi = 'SPS' AND
                                                                                                    StatusLegalDocHd = 'b'
                                                                                                ");

                                                                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                                                            tr_spk_subkon_tc
                                                                                                        SET
                                                                                                            StatusSubkonTc = 'a'
                                                                                                        WHERE
                                                                                                            StatusSubkonTc = 'b' AND
                                                                                                            IdSpkSubkonHd = '".$IdDraftHd."'
                                                                                                        ");
                                                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                                                        tr_spk_subkon_dt
                                                                                                    SET
                                                                                                        DppSatuan = null,
                                                                                                        AllTotalSubkonDt = null,
                                                                                                        StatusSubkonDt = 'm',
                                                                                                        LastInputBy = '".$UserId."',
                                                                                                        LastInputDate = now(),
                                                                                                        IdPpn = null,
                                                                                                        IdPph = null,
                                                                                                        NilaiPpn = null,
                                                                                                        NilaiPph = null
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND 
                                                                                                        IdSpkSubkonDt  = '".$IdSpkSubkonDt_DariKomp."' AND 
                                                                                                        StatusSubkonDt = 'b'
                                                                                                ");
                                                                    
                                                                    $response = array(
                                                                        'status' => 'gagal',
                                                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q5) !',
                                                                    ); 
                                                                }
                                                        }
                                                        else {
                                                            //gagal q4
                                                            $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                                    tr_task_hd
                                                                                                SET
                                                                                                    StatusTaskHd = 'a',
                                                                                                    DoneBy = null,
                                                                                                    DoneDate = null
                                                                                                WHERE
                                                                                                    StatusTaskHd = 'c' AND
                                                                                                    IdTaskHd = '".$IdTaskHd."'
                                                                                            ");
                                                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                                            tr_legaldoc_hd
                                                                                        SET
                                                                                            StatusLegalDocHd = 'a'
                                                                                        WHERE
                                                                                            DocNo = '".$IdDraftHd."' AND
                                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                                            TypeTransaksi = 'SPS' AND
                                                                                            StatusLegalDocHd = 'b'
                                                                                        ");

                                                            $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                                                    tr_spk_subkon_tc
                                                                                                SET
                                                                                                    StatusSubkonTc = 'a'
                                                                                                WHERE
                                                                                                    StatusSubkonTc = 'b' AND
                                                                                                    IdSpkSubkonHd = '".$IdDraftHd."'
                                                                                                ");
                                                            
                                                            $response = array(
                                                                'status' => 'gagal',
                                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q4) !',
                                                            ); 

                                                        }
                                                    
                                                }
                                                else {
                                                    //gagal q3
                                                    $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                        tr_task_hd
                                                                                    SET
                                                                                        StatusTaskHd = 'a',
                                                                                        DoneBy = null,
                                                                                        DoneDate = null
                                                                                    WHERE
                                                                                        StatusTaskHd = 'c' AND
                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                ");
                                                                                
                                                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                                            tr_legaldoc_hd
                                                                                        SET
                                                                                            StatusLegalDocHd = 'a'
                                                                                        WHERE
                                                                                            DocNo = '".$IdDraftHd."' AND
                                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                                            TypeTransaksi = 'SPS' AND
                                                                                            StatusLegalDocHd = 'b'
                                                                                        ");
                            
                                                    $response = array(
                                                        'status' => 'gagal',
                                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) !',
                                                    ); 
                                                }
                                            }
                                            else {
                                                //gagal q2
                                                $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                        tr_task_hd
                                                                                    SET
                                                                                        StatusTaskHd = 'a',
                                                                                        DoneBy = null,
                                                                                        DoneDate = null
                                                                                    WHERE
                                                                                        StatusTaskHd = 'c' AND
                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                ");
                        
                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q2) !',
                                                ); 
                                            }
                                        }
                                        else {
                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q1) !',
                                            );
                                        }
                                    }
                                    else {
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tanggal mulai pekerjaan tidak boleh lebih besar dari tanggal selesai !',
                                        );
                                    }
                                }
                                else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tanggal mulai pekerjaan tidak boleh lebih kecil dari tanggal spk !',
                                    );
                                }
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tanggal SPK tidak boleh kosong !',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Budget tidak tersedia untuk menjalankan SPK ini !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Respon untuk task ini gagal karena status task sudah close. Silahkan refesh browser anda !',
                        );
                    }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Respon untuk task ini gagal karena status transaksi sudah berubah. Silahkan refesh browser anda !',
                );
            }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }

    echo json_encode($response);

?>