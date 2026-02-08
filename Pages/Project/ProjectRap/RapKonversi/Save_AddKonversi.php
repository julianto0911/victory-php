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
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdProject_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd'])); 
    $IdTrRapHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd'])); 

    $KdMsCoaProjectHd_Asal_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_Asal_FormAdd'])); 
    $KdMsCoaProjectHd_Tujuan_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_Tujuan_FormAdd'])); 

    $KdMsCoaProjectDt_Asal_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_Asal_FormAdd'])); 
    $KdMsCoaProjectDt_Tujuan_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_Tujuan_FormAdd'])); 

    $Available_Asal = mysqli_real_escape_string($koneksi, trim($_POST['Available_Asal'])); 
    $Available_Tujuan = mysqli_real_escape_string($koneksi, trim($_POST['Available_Tujuan'])); 

    $NilaiKonversi_Asal_kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiKonversi_Asal'])); 
    $NilaiKonversi_Asal = preg_replace('/\D/','',$NilaiKonversi_Asal_kotor);

    $NilaiKonversi_Tujuan_kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiKonversi_Tujuan'])); 
    $NilaiKonversi_Tujuan = preg_replace('/\D/','',$NilaiKonversi_Tujuan_kotor);

    $KetKonversi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KetKonversi_FormAdd'])); 

    if($IdProject_FormAdd != 'null' and $IdTrRapHd_FormAdd != 'null' and $KdMsCoaProjectHd_Asal_FormAdd != 'null' and 
        $KdMsCoaProjectHd_Tujuan_FormAdd != 'null' and $KdMsCoaProjectDt_Asal_FormAdd != 'null' and 
        $KdMsCoaProjectDt_Tujuan_FormAdd != 'null' and $NilaiKonversi_Asal !='' and $NilaiKonversi_Tujuan !=''){

            if($KdMsCoaProjectDt_Tujuan_FormAdd != $KdMsCoaProjectDt_Asal_FormAdd){
                if($NilaiKonversi_Asal == $NilaiKonversi_Tujuan){
                    if($NilaiKonversi_Asal <= $Available_Asal){
                        //cek lagi budget asal
                            $q2 = mysqli_query($koneksi,"SELECT
                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS BudgetRapAsal
                                                        FROM
                                                            tr_project_rap_dt,
                                                            tr_project_rap_hd
                                                        WHERE
                                                            tr_project_rap_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd_FormAdd."' AND
                                                            tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                            tr_project_rap_hd.IdProject = '".$IdProject_FormAdd."' 
                                                        ");

                            $data_q2 = mysqli_fetch_array($q2);
                            $BudgetRapAsal = $data_q2['BudgetRapAsal'];

                        //USED BUDGET
                        //prelim 1
                            if($KdMsCoaProjectHd_Asal_FormAdd == 1){     
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS UsedBudget
                                                                FROM
                                                                    tr_prelim_request_dt,
                                                                    ms_project_prelim
                                                                WHERE
                                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."' AND
                                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                    ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                    tr_prelim_request_dt.IdProject = '".$IdProject_FormAdd."'
                                                            ");
                                
                            }
                        //material 2
                            else if($KdMsCoaProjectHd_Asal_FormAdd == 2){     
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_po_dt.Subtotal) AS UsedBudget
                                                                FROM
                                                                    tr_po_dt,
                                                                    ms_inventory_barang,
                                                                    tr_po_hd
                                                                WHERE
                                                                    tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                    ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                    tr_po_hd.IdPoHd  = tr_po_dt.IdPoHd AND
                                                                    tr_po_hd.IdProject = '".$IdProject_FormAdd."' AND
                                                                    tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."'
                                                            ");
                                
                            }

                        //subkon 3
                            else if($KdMsCoaProjectHd_Asal_FormAdd == 3){     
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedBudget
                                                                FROM
                                                                    tr_spk_subkon_dt,
                                                                    tr_spk_subkon_hd
                                                                WHERE
                                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                                    tr_spk_subkon_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."' AND
                                                                    tr_spk_subkon_hd.IdProject = '".$IdProject_FormAdd."' 
                                                            ");
                            }
                            
                        //Upah 4
                        else if($KdMsCoaProjectHd_Asal_FormAdd == 4){     
                            $q1 = mysqli_query($koneksi,"SELECT
                                                                SUM(tr_spk_upah_dt.Subtotal) AS UsedBudget
                                                            FROM
                                                                tr_spk_upah_dt,
                                                                tr_spk_upah_hd
                                                            WHERE
                                                                tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                                                tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd_FormAdd."'  AND
                                                                tr_spk_upah_hd.IdProject = '".$IdProject_FormAdd."' AND
                                                                tr_spk_upah_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."' AND
                                                                tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."'
                                                        ");
                        }

                        //ALat 5
                        else if($KdMsCoaProjectHd_Asal_FormAdd == 5){   
                            /*
                            $q1 = mysqli_query($koneksi,"SELECT
                                                                SUM(tr_spk_alat_dt.Subtotal) AS UsedBudget
                                                            FROM
                                                                tr_spk_alat_dt,
                                                                tr_spk_alat_hd
                                                            WHERE
                                                                tr_spk_alat_dt.IdSpkAlatHd = tr_spk_alat_hd.IdSpkAlatHd AND
                                                                tr_spk_alat_dt.IdTrRapHd = '".$IdTrRapHd_FormAdd."' AND
                                                                tr_spk_alat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                tr_spk_alat_hd.IdProject = '".$IdProject_FormAdd."' AND
                                                                tr_spk_alat_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."'
                                                        ");
                            */
                            //beli
                            $q1_beli = mysqli_query($koneksi,"SELECT
                                                                SUM(tr_spk_alatbeli_dt.TotalDpp) AS UsedBudget_beli
                                                            FROM
                                                                tr_spk_alatbeli_dt,
                                                                tr_spk_alatbeli_hd
                                                            WHERE
                                                                tr_spk_alatbeli_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                                                tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd_FormAdd."' AND
                                                                tr_spk_alatbeli_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                tr_spk_alatbeli_hd.IdProject = '".$IdProject_FormAdd."' AND
                                                                tr_spk_alatbeli_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal_FormAdd."'
                                                        ");
                                                        
                            //sewa
                             $q1_sewa = mysqli_query($koneksi,"SELECT
                                                                SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS UsedBudget_sewa
                                                            FROM
                                                                tr_spk_finalsewaalat_dt,
                                                                tr_spk_finalsewaalat_hd
                                                            WHERE
                                                                tr_spk_finalsewaalat_dt.IdSpkSewaHd = tr_spk_finalsewaalat_hd.IdSpkSewaHd AND
                                                                tr_spk_finalsewaalat_hd.IdTrRapHd = '".$IdTrRapHd_FormAdd."' AND
                                                                tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                tr_spk_finalsewaalat_hd.IdProject = '".$IdProject_FormAdd."' 
                                                        "); 
                        }


                        
                        
                        
                        if($KdMsCoaProjectHd_Asal_FormAdd == 5){
                            $data_q1_beli = mysqli_fetch_array($q1_beli);
                            $UsedBudgetBeli_save = $data_q1_beli['UsedBudget_beli'];
                            
                            $data_q1_Sewa = mysqli_fetch_array($q1_sewa);
                            $UsedBudgetSewa_save = $data_q1_Sewa['UsedBudget_sewa'];
                            
                            $UsedBudgetAsalCek = $UsedBudgetBeli_save + $UsedBudgetSewa_save;
                            
                        }
                        else {
                            $data_q1 = mysqli_fetch_array($q1);
                            $UsedBudgetAsalCek = $data_q1['UsedBudget'];
                        }
                        
                        
                        

                        if($UsedBudgetAsalCek == ''){
                            $UsedBudgetAsal = 0;
                        }
                        else{
                            $UsedBudgetAsal = $UsedBudgetAsalCek;
                        }

                        //mengambiil nomor otomatis 
                        $tgl = date('Y');
                        $query = mysqli_query($koneksi, "SELECT MAX(IdKonversi) as maxid FROM  tr_project_rap_konversi WHERE IdKonversi LIKE 'VUK/RAK/$tgl/%'");
                        $result = mysqli_fetch_array($query);
                        $maxid = $result['maxid'];
                        $no_urut = substr($maxid, -5);
                        if ($no_urut == "") {
                            $new_urut = 1;
                        } else {
                            $new_urut = $no_urut + 1;
                        }
                        $IdKonversi = "VUK/RAK/" . $tgl . "/" . sprintf("%05s", $new_urut);

                        //insert dba tr_project_rap_konversi
                        $q3 = mysqli_query($koneksi,"INSERT INTO 
                                                        tr_project_rap_konversi
                                                        (IdKonversi, TglKonversi, IdTrRapHd, IdProject, KdMsCoaProjectDt_Asal, KdMsCoaProjectDt_Tujuan, NilaiKonversi, KetKonversi, StatusKonversi, LastUpdateBy, LastUpdateDate)
                                                        VALUES
                                                        ('".$IdKonversi."','".date('Y-m-d')."','".$IdTrRapHd_FormAdd."','".$IdProject_FormAdd."','".$KdMsCoaProjectDt_Asal_FormAdd."','".$KdMsCoaProjectDt_Tujuan_FormAdd."','".$NilaiKonversi_Asal."','".$KetKonversi_FormAdd."','a','".$UserId."',now())                       
                                                    ");

                        if($q3){
                            ob_start();
                            include "View_RapKonversi.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                    
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$IdKonversi.' berhasil disimpan. ',
                                'html' => $html
                            );
                        }
                        else {
                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_project_rap_konversi
                                                                WHERE
                                                                    IdKonversi = '".$IdKonversi."' AND
                                                                    IdTrRapHd = '".$IdTrRapHd_FormAdd."' AND
                                                                    IdProject = '".$IdProject_FormAdd."' AND
                                                                    KdMsCoaProjectDt_Asal = '".$KdMsCoaProjectDt_Asal_FormAdd."' AND
                                                                    KdMsCoaProjectDt_Tujuan = '".$KdMsCoaProjectDt_Tujuan_FormAdd."' AND
                                                                    NilaiKonversi = '".$NilaiKonversi_Asal."' AND
                                                                    StatusKonversi = 'a' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                            ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ualngi kembali ',
                            );   
                        }                      
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nilai konversi keluar tidak boleh lebih besar dari available asal ',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nilai budget asal harus sama dengan nilai budget tujuan ',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Coa asal dan coa tujuan tidak boleh sama ',
                );
            }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang ',
        );
    }

    echo json_encode($response);

?>