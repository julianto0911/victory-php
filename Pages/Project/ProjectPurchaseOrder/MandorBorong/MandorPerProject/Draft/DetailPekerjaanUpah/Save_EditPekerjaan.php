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
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault'])); 
    $StatusSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusSpkUpahHd_FormAdd'])); 
    $IdSpkUpahHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd']));
   
    //kontent
    $KdPekerjaan = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan']))); 
    $NmPekerjaan = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaan'])))); 
    $IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat'])); 
    $Volume = mysqli_real_escape_string($koneksi, trim($_POST['Volume'])); 
    
    $HargaSatuan = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan'])); 
    $Subtotal = mysqli_real_escape_string($koneksi, trim($_POST['Subtotal'])); 

    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 
    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt'])); 

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    $SelisihPemakaian = mysqli_real_escape_string($koneksi, trim($_POST['SelisihPemakaian'])); 
    $TotalBudget = mysqli_real_escape_string($koneksi, trim($_POST['TotalBudget'])); 

    $UrutanDalamGroup_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['UrutanRealDalamGroup_FormEdit'])); 
    $IdSpkUpahDtDetail_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDtDetail_FormEdit'])); 

    $UraianPekerjaan_asal = mysqli_real_escape_string($koneksi, trim($_POST['UraianPekerjaan'])); 
    if($UraianPekerjaan_asal == '<div><br></div>'){
        $UraianPekerjaan = '';
    }
    else {
        $UraianPekerjaan = $UraianPekerjaan_asal;
    }

    if($UrutanDalamGroup_FormAdd > 0 AND $KdPekerjaan != '' and $NmPekerjaan != '' AND $IdMsItemSat != 'null' AND $Volume != '' AND $HargaSatuan != '' AND $Subtotal != '' AND $IdTrRapHd != '' AND $KdMsCoaProjectDt != 'undefined'  AND $KdMsCoaProjectDt != 'null'  AND $KdMsCoaProjectDt >=0){
        //cek urutan
        if($NilaiValidasi == 1){
            //cek no urut di databsse
            $q5 = mysqli_query($koneksi,"SELECT 
                                            UrutanDalamGroup AS UrutanDalamGroupDba
                                        FROM
                                            tr_spk_upah_dt
                                        WHERE
                                            tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."' AND
                                            tr_spk_upah_dt.IdSpkUpahDt = '".$IdSpkUpahDtDetail_FormEdit."'
                                        ");
            $data_q5 = mysqli_fetch_assoc($q5);
            $UrutanDalamGroupDba = $data_q5['UrutanDalamGroupDba'];

            if($UrutanDalamGroupDba == $UrutanDalamGroup_FormAdd){
                //urutan tidak dirubah
                $cekUrutan = true;
            }
            else {
                //urutan dirubnaj
                $q5_1 = mysqli_query($koneksi,"SELECT 
                                                IdSpkUpahDt
                                            FROM
                                                tr_spk_upah_dt
                                            WHERE
                                                tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."' AND
                                                tr_spk_upah_dt.UrutanDalamGroup = '".$UrutanDalamGroup_FormAdd."'
                                            ");
                $ada_urutan = mysqli_num_rows($q5_1);

                if($ada_urutan == 0){
                    $cekUrutan = true;
                }
                else {
                    $cekUrutan = false;
                }
            }

            if($cekUrutan == true){
                if($SelisihPemakaian >= 0){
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
                                                        tr_spk_upah_hd.IdProject = '".$IdProjectDefault."' 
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
                                    

                                     //mengambil budget id ini
                                     $q4 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakaiSpkDtId
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'a' AND
                                                                    tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                                    tr_spk_upah_dt.IdSpkUpahDt = '$IdSpkUpahDtDetail_FormEdit'
                                                                ");
                                    $data_q4 = mysqli_fetch_array($q4);
                                    $BudgetTerpakaiSpkDtId = $data_q4['BudgetTerpakaiSpkDtId'];
                                    
                                    if($BudgetTerpakaiSpkDtId ==''){
                                        $BudgetTerpakaiSpkDt = 0;
                                    }
                                    else {
                                        $BudgetTerpakaiSpkDt = $BudgetTerpakaiSpkDtId;
                                    }
                                     
                                     
                                     $BudgetTerpakai = $BudgetTerpakai_All + $BudgetTerpakai_SpkIni - $BudgetTerpakaiSpkDt;
                        
                        
                        //echo '$TotalBudget = '.$TotalBudget.'<br>';
                        //echo '$BudgetTerpakai = '.$BudgetTerpakai.'<br>';
                        
                        

                        //Terpakai pada order ini
                        $TotalThisOrder = $Subtotal;
                        $OpenLimit = $TotalBudget-$BudgetTerpakai;
                        $SelisihPemakaianValidasi = ($OpenLimit-$TotalThisOrder);
                        
                        //echo '$OpenLimit = '.$OpenLimit.'<br>';


                        if(number_format($SelisihPemakaianValidasi) == number_format($SelisihPemakaian)){

                            $q3 = mysqli_query($koneksi,"UPDATE
                                                                tr_spk_upah_dt
                                                            SET
                                                                NmPekerjaan = '".$NmPekerjaan."',
                                                                UraianPekerjaan = '".$UraianPekerjaan."',
                                                                IdMsItemSat = '".$IdMsItemSat."',
                                                                Volume = '".$Volume."',
                                                                HargaSatuan = '".$HargaSatuan."',
                                                                Subtotal = '".$Subtotal."',
                                                                IdTrRapHd = '".$IdTrRapHd."',
                                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDt."',
                                                                UrutanDalamGroup = '".$UrutanDalamGroup_FormAdd."',
                                                                LastUpdateBy = '".$UserId."',
                                                                LastUpdateDate = now() 
                                                            WHERE
                                                                IdSpkUpahDt  = '".$IdSpkUpahDtDetail_FormEdit."' AND
                                                                IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                StatusSpkUpahDt = 'a' 
                                                        ");
                            if($q3){
                                ob_start();
                                include "View_DetailPekerjaanUpah_0.php";
                                $html = ob_get_contents();
                                ob_end_clean();
                    
                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Pekerjaan # '.$NmPekerjaan.' berhasil diedit',
                                    'html' => $html
                                );
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Edit data gagal, Silahkan ulangi kembali.',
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
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validation Failed, Over budget !',
                    );
                }
            }   
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Nomor urutan sudah pernah dipakai !',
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

