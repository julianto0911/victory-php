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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault'])); //default
    $StatusSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusSpkUpahHd_FormAdd'])); 
   
    $KdPekerjaan = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan']))); 
    $NmPekerjaan = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaan'])))); 
    $IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat'])); 
    $Volume = mysqli_real_escape_string($koneksi, trim($_POST['Volume'])); 
    
    $HargaSatuan = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan'])); 
    $Subtotal = mysqli_real_escape_string($koneksi, trim($_POST['Subtotal'])); 

    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 
    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt'])); 
    $IdSpkUpahHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd'])); 


    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    $SelisihPemakaian = mysqli_real_escape_string($koneksi, trim($_POST['SelisihPemakaian'])); 
    $TotalBudget = mysqli_real_escape_string($koneksi, trim($_POST['TotalBudget'])); 

    $UrutanDalamGroup_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['UrutanDalamGroup_FormAdd'])); 

    $UraianPekerjaan_asal = mysqli_real_escape_string($koneksi, trim($_POST['UraianPekerjaan'])); 
    if($UraianPekerjaan_asal == '<div><br></div>'){
        $UraianPekerjaan = '';
    }
    else {
        $UraianPekerjaan = $UraianPekerjaan_asal;
    }


    if($UrutanDalamGroup_FormAdd > 0 AND $KdPekerjaan != '' and $NmPekerjaan != '' AND $IdMsItemSat != 'null' AND $Volume != '' AND $HargaSatuan != '' AND $Subtotal != '' AND $IdTrRapHd != '' AND $KdMsCoaProjectDt != 'undefined'  AND $KdMsCoaProjectDt != 'null'){
        if($NilaiValidasi == 1){
            //cek nomor urut sudah dipakai
            $q5 = mysqli_query($koneksi,"SELECT 
                                            IdSpkUpahDt
                                        FROM
                                            tr_spk_upah_dt
                                        WHERE
                                            tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."' AND
                                            tr_spk_upah_dt.UrutanDalamGroup = '".$UrutanDalamGroup_FormAdd."'
                                        ");

            $ada_urutan = mysqli_num_rows($q5);

            if($ada_urutan == 0){
                if($SelisihPemakaian >= 0){
                    //cek kode yang sama tidak boleh ada
                    /*
                    $q1 = mysqli_query($koneksi,"SELECT 
                                                        IdSpkUpahDt
                                                    FROM
                                                        tr_spk_upah_dt,
                                                        tr_spk_upah_hd
                                                    WHERE
                                                        KdPekerjaan = '".$KdPekerjaan."' AND
                                                        IdTrRapHd = '".$IdTrRapHd."' AND
                                                        tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                        tr_spk_upah_hd.IdProject = '".$IdProjectDefault."'              
                                                ");
                    $ada_q1 = mysqli_fetch_row($q1);
                    */
                    $ada_q1 = 0;
                    if($ada_q1 <= 0){
                        //cek lagi budget yang sudah terpakai
                        /*
                        $q2 = mysqli_query($koneksi,"SELECT
                                                        SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakai
                                                    FROM
                                                        tr_spk_upah_dt,
                                                        tr_spk_upah_hd
                                                    WHERE
                                                        tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                        tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                        tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                        tr_spk_upah_hd.IdProject = '".$IdProjectDefault."' AND
                                                        StatusSpkUpahDt = 'b'
                                                    ");

                        $data_q2 = mysqli_fetch_array($q2);
                        $BudgetTerpakai_dba = $data_q2['BudgetTerpakai'];

                        if($BudgetTerpakai_dba ==''){
                            $BudgetTerpakai = 0;
                        }
                        else {
                            $BudgetTerpakai = $BudgetTerpakai_dba;
                        }
                        */
                        
                        //budget yang sudah gerpakai di selain spk ini
                        $q2 = mysqli_query($koneksi,"SELECT
                                                        SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakai
                                                    FROM
                                                        tr_spk_upah_dt
                                                    WHERE
                                                        tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                        tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                        ");
                        $data_q2 = mysqli_fetch_array($q2);
                        $BudgetTerpakai_dba = $data_q2['BudgetTerpakai'];

                        if($BudgetTerpakai_dba ==''){
                            $BudgetTerpakai_All = 0;
                        }
                        else {
                            $BudgetTerpakai_All = $BudgetTerpakai_dba;
                        }
                        
                        //budget yang sudah gerpakai di spk ini
                                    $q3 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakaiDiSpkIni
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'a' AND
                                                                    tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd'
                                                                ");
                        $data_q3 = mysqli_fetch_array($q3);
                        $BudgetTerpakaiDiSpkIni_Dba = $data_q3['BudgetTerpakaiDiSpkIni'];
                        
                        if($BudgetTerpakaiDiSpkIni_Dba ==''){
                            $BudgetTerpakai_SpkIni = 0;
                        }
                        else {
                            $BudgetTerpakai_SpkIni = $BudgetTerpakaiDiSpkIni_Dba;
                        }
                                    
                        $BudgetTerpakai = $BudgetTerpakai_All + $BudgetTerpakai_SpkIni;
                    
                        
                        //Terpakai pada order ini
                        $TotalThisOrder = $Subtotal;
                        $OpenLimit = $TotalBudget-$BudgetTerpakai;
                        $SelisihPemakaianValidasi = ($OpenLimit-$TotalThisOrder);

                        //echo 'SelisihPemakaianValidasi = '.$SelisihPemakaianValidasi.'<br>';
                        //echo 'SelisihPemakaian = '.$SelisihPemakaian.'<br>';
                    
                        if(number_format($SelisihPemakaianValidasi) == number_format($SelisihPemakaian)){
                            //save database
                            $q3 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_spk_upah_dt
                                                            (IdSpkUpahHd, KdPekerjaan, NmPekerjaan, UraianPekerjaan, IdMsItemSat, Volume, HargaSatuan, Subtotal, IdTrRapHd, KdMsCoaProjectDt, StatusSpkUpahDt, UrutanDalamGroup, LastUpdateBy, LastUpdateDate)
                                                            VALUES
                                                            ('".$IdSpkUpahHd."','".$KdPekerjaan."','".$NmPekerjaan."','".$UraianPekerjaan."','".$IdMsItemSat."','".$Volume."','".$HargaSatuan."','".$Subtotal."','".$IdTrRapHd."','".$KdMsCoaProjectDt."','a','".$UrutanDalamGroup_FormAdd."','".$UserId."',now())
                                                        ");

                            if($q3){
                                ob_start();
                                include "View_DetailPekerjaanUpah_0.php";
                                $html = ob_get_contents();
                                ob_end_clean();
                    
                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Kode pekerjaan # '.$NmPekerjaan.' berhasil ditambahkan pada spk ini',
                                    'html' => $html
                                );
                            }
                            else {
                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM tr_spk_upah_dt
                                                                        WHERE
                                                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                            KdPekerjaan = '".$KdPekerjaan."' AND
                                                                            NmPekerjaan = '".$NmPekerjaan."' AND
                                                                            IdMsItemSat = '".$IdMsItemSat."' AND
                                                                            Volume = '".$Volume."' AND
                                                                            HargaSatuan = '".$HargaSatuan."' AND
                                                                            Subtotal = '".$Subtotal."' AND
                                                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                            StatusSpkUpahDt = 'a' AND
                                                                            LastUpdateBy = '".$UserId."'                            
                                                                ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi validasi lagi',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi validasi lagi.1',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Kode pekerjaan di project ini sudah pernah diinput, Silahkan cek kembali',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validation Failed, Over budget !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Urutan sudah ada pada group pekerjaan ini, Silahkan cek kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan validasi dulu !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Isi semua data yang diperlukan',
        );
    }


    echo json_encode($response);
?>