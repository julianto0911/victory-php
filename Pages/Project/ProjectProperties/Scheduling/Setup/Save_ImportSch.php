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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['CheckDuluImport'])){
        $FileImportSch = $_FILES['FileImportSch']['name'];

        if($FileImportSch != ''){
            //default
            $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormImportSch'])); 
            $IdSchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchHd_FormImportSch'])); 

            //konten
            $NmProject_FormImportSch = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormImportSch'])); 

            //cek dulu tr_project_sch_hd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusProjectSchHd
                                        FROM
                                            tr_project_sch_hd
                                        WHERE
                                            IdSchHd = '".$IdSchHd."' AND
                                            IdProject  = '".$IdProject."'
                                        ");

            $data_q1 = mysqli_fetch_array($q1);
            $StatusProjectSchHd = $data_q1['StatusProjectSchHd'];

            if($StatusProjectSchHd == 'a'){
                //excel library
                    require('../../../../../Library/Spreadsheet/php-excel-reader/excel_reader2.php');
                    require('../../../../../Library/Spreadsheet/SpreadsheetReader.php');

                //cek type file    
                    $mimes = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.oasis.opendocument.spreadsheet'];

                    if(in_array($_FILES["FileImportSch"]["type"],$mimes)){
                        // upload file xls
                            $target = 'uploads/'.basename($_FILES['FileImportSch']['name']);
                            move_uploaded_file($_FILES['FileImportSch']['tmp_name'], $target);

                        // beri permisi agar file xls dapat di baca
                            chmod($_FILES['FileImportSch']['name'],0777);  

                        // mengambil isi file xls
                            $data = new Spreadsheet_Excel_Reader($target,false);
                        
                        // menghitung jumlah baris data yang ada
                            $jumlah_baris = $data->rowcount($sheet_index=0);

                        //Pengecekan isi excel
                            $JumlahDataYangTerisi = 0;
                            $JumlahBarisData = $jumlah_baris - 1;
                            for ($i=2; $i<=$jumlah_baris; $i++){
        
                                $TglSchDt               = trim($data->val($i, 1));
                                $RencanaKumulatif       = trim($data->val($i, 2));
                            
                                if($TglSchDt != "" && $RencanaKumulatif != ""){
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
        
                                    $TglSchDt               = $data->val($i, 1);
                                    $RencanaKumulatif_cek   = $data->val($i, 2);

                                    $RencanaKumulatif = str_replace(",",".",$RencanaKumulatif_cek);

                                    //insert database
                                    $q2 = mysqli_query($koneksi,"INSERT INTO
                                                                    tr_project_sch_dt
                                                                    (IdSchHd, TglSchDt, RencanaKumulatif, LastUpdateBy, LastUpdateDate)
                                                                    VALUES
                                                                    ('".$IdSchHd."','".$TglSchDt."','".$RencanaKumulatif."','".$UserId."',now())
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
                                    include "View_SetupSch.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();
                                                
                                    $response = array(
                                                    'status' => 'sukses',
                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                File Excel '.$FileImportSch.' berhasil diimport pada project '.$NmProject_FormImportSch,
                                                    'html' => $html
                                                );
                                }
                                else{
                                    //GAGAL Q2
                                    for ($i=2; $i<=$jumlah_baris; $i++){
        
                                        $TglSchDt               = $data->val($i, 1);
                                        $RencanaKumulatif_cek     = $data->val($i, 2);

                                        $RencanaKumulatif = str_replace(",",".",$RencanaKumulatif_cek);

                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_project_bq_setup_dt
                                                                            WHERE
                                                                                IdSchHd = '".$IdSchHd."' AND
                                                                                TglSchDt = '".$TglSchDt."' AND
                                                                                RencanaKumulatif = '".$RencanaKumulatif."' AND
                                                                                LastUpdateBy = '".$UserId."' 
                                                                        ");
                                    }

                                    unlink($target);

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Import excel schedule gagal, Silahkan ulangi kembali !',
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
                    else {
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Import tidak dapat dilanjutkan karena status transaksi sudah berubah !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan pilih file dulu !',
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