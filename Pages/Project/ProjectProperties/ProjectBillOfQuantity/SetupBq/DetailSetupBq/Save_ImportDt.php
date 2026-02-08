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
    

    if(isset($_POST['CheckDuluImport'])){
        //default
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormImportDt'])); 
        $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormImportDt'])); 

        //Tab
        $IdSetupHd_FormImportDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormImportDt'])); 

        //kontent
        $NmSetupHd_FormImportDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormImportDt'])); 
        $FileImportDt = $_FILES['FileImportDt']['name'];

        if($FileImportDt != ''){
            //cek bq
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                            IdProject = '".$IdProject."'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

            if($StatusProjectBqHd == 'a'){
                //excel library
                    require('../../../../../../Library/Spreadsheet/php-excel-reader/excel_reader2.php');
                    require('../../../../../../Library/Spreadsheet/SpreadsheetReader.php');

                //cek type file    
                    $mimes = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.oasis.opendocument.spreadsheet'];
                    
                    if(in_array($_FILES["FileImportDt"]["type"],$mimes)){

                        // upload file xls
                            $target = 'uploads/'.basename($_FILES['FileImportDt']['name']);
                            move_uploaded_file($_FILES['FileImportDt']['tmp_name'], $target);

                        // beri permisi agar file xls dapat di baca
                            chmod($_FILES['FileImportDt']['name'],0777);  

                        // mengambil isi file xls
                            $data = new Spreadsheet_Excel_Reader($target,false);
                        
                        // menghitung jumlah baris data yang ada
                            $jumlah_baris = $data->rowcount($sheet_index=0);

                        //Pengecekan isi excel
                            $JumlahDataYangTerisi = 0;
                            $JumlahBarisData = $jumlah_baris - 1;

                            $Gt_Harga = 0;
                            for ($i=2; $i<=$jumlah_baris; $i++){
        
                                $NmSetupDt      = trim($data->val($i, 1));
                                $KetSetupDt     = trim($data->val($i, 2));
                                $IdMsItemSat    = trim($data->val($i, 3));
                                $QtySetupDt     = trim($data->val($i, 4));
                                $HargaSatuanDt   = trim($data->val($i, 5));

                                $SubtotalHarga = $HargaSatuanDt*$QtySetupDt;
                                $Gt_Harga = $Gt_Harga + $SubtotalHarga;
                            
                                if($NmSetupDt != "" && $KetSetupDt != "" && $IdMsItemSat != "" && $QtySetupDt != "" && $HargaSatuanDt != ""){
                                    // input data ke database (table data_pegawai)
                                    $JumlahDataYangTerisi++;
                                }
                                else {
                                    $JumlahDataYangTerisi--;
                                }
                            }

                            if($JumlahBarisData == $JumlahDataYangTerisi){
                                //insert database

                                $JumlahBerhasilQ2 = 0;
                                
                                for ($i=2; $i<=$jumlah_baris; $i++){
        
                                    
                                    $KetSetupDt     = $data->val($i, 2);
                                    $IdMsItemSat    = $data->val($i, 3);
                                    $QtySetupDt_cek     = $data->val($i, 4);
                                    $HargaSatuanDt_cek   = $data->val($i, 5); //harga satuan

                                    //allow symbol
                                    $NmSetupDt_cek      = $data->val($i, 1);
                                    $NmSetupDt = mysqli_real_escape_string($koneksi,$NmSetupDt_cek);

                                    $KetSetupDt_cek     = $data->val($i, 2);
                                    $KetSetupDt = mysqli_real_escape_string($koneksi,$KetSetupDt_cek);

                                    $QtySetupDt = str_replace(",",".",$QtySetupDt_cek);
                                    $HargaSatuanDt = str_replace(",",".",$HargaSatuanDt_cek);

                                    $SubtotalHargaBawah = $HargaSatuanDt*$QtySetupDt;
                                    $BobotSetupDt = $SubtotalHargaBawah/$Gt_Harga;

                                    //insert database
                                    $q2 = mysqli_query($koneksi,"INSERT INTO
                                                                    tr_project_bq_setup_dt
                                                                    (IdSetupHd, NmSetupDt, KetSetupDt, IdMsItemSat, QtySetupDt, HargaSatuanDt, LastUpdateBy, LastUpdateDate)
                                                                    VALUES
                                                                    ('".$IdSetupHd_FormImportDt."','".$NmSetupDt."','".$KetSetupDt."','".$IdMsItemSat."','".$QtySetupDt."','".$HargaSatuanDt."','".$UserId."',now())
                                                                ");
                                    if($q2){
                                        $JumlahBerhasilQ2++;
                                    }
                                    else {
                                        $JumlahBerhasilQ2++;
                                    }
                                }

                                if($JumlahBarisData == $JumlahBerhasilQ2){
                                    unlink($target);
                                   
                                    $TabWindow = $IdSetupHd_FormImportDt;
                                    ob_start();
                                    include "../View_SetupBq.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();
                                                
                                    $response = array(
                                                    'status' => 'sukses',
                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                File Excel '.$FileImportDt.' berhasil diimport pada summary pekerjaan '.$NmSetupHd_FormImportDt,
                                                    'html' => $html
                                                );
                                   
                                }
                                else{
                                    //GAGAL Q2
                                    for ($i=2; $i<=$jumlah_baris; $i++){
        
                                        $NmSetupDt      = $data->val($i, 1);
                                        $KetSetupDt     = $data->val($i, 2);
                                        $IdMsItemSat    = $data->val($i, 3);
                                        $QtySetupDt_cek     = $data->val($i, 4);
                                        $BobotSetupDt_cek   = $data->val($i, 5); //harga satuan

                                        $QtySetupDt = str_replace(",",".",$QtySetupDt_cek);
                                        $BobotSetupDt = str_replace(",",".",$BobotSetupDt_cek);

                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_project_bq_setup_dt
                                                                            WHERE
                                                                                IdSetupHd = '".$IdSetupHd_FormImportDt."' AND
                                                                                NmSetupDt = '".$NmSetupDt."' AND
                                                                                KetSetupDt = '".$KetSetupDt."' AND
                                                                                IdMsItemSat = '".$IdMsItemSat."' AND
                                                                                QtySetupDt = '".$QtySetupDt."' AND
                                                                                BobotSetupDt = '".$BobotSetupDt."' AND
                                                                                LastUpdateBy = '".$UserId."'
                                                                        ");
                                    }

                                    unlink($target);

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Import detail pekerjaan gagal, Silahkan ulangi kembali !',
                                    );
                                }
                            }
                            else {
                                // hapus kembali file .xls yang di upload tadi
                                    unlink($target);
                                
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data pada file excel ada yang kosong. Silahkan cek kembali !',
                                    );
                            }
                    }
                    else{
                        //file tidak diterima
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> File excel hanya dalam bentuk .xls !',
                        );
                    }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Import data pekerjaan detail gagal karena status BQ sudah berubah !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi file excel dulu !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui srayat dan ketentuan dulu !',
        );
    }

    echo json_encode($response);

?>