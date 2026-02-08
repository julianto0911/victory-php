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
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_Komparasi_AddHargaSatuanInstallForm'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_Komp_AddHargaSatuanInstallForm'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_AddHargaSatuanInstallForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_AddHargaSatuanInstallForm'])); 

    //defaul hanya untuk add harga satuan komparasi
    $StatusSubkonHd = 's';

    //detail
    $IdSubkonKompDt_AddHargaSatuanInstallForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSubkonKompDt_AddHargaSatuanInstallForm'])); 

    $NmSupplier_Komp_AddHargaSatuanInstallForm = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_Komp_AddHargaSatuanInstallForm'])); 


    //cek harga
    $Harga_Komp_AddHargaSatuanInstallForm_kotor = mysqli_real_escape_string($koneksi, trim($_POST['Harga_Komp_AddHargaSatuanInstallForm'])); 
    $Harga_Komp_AddHargaSatuanInstallForm_Koma = trim(preg_replace("/[^0-9,]/", "", $Harga_Komp_AddHargaSatuanInstallForm_kotor), ".,");
    $Harga_Komp_AddHargaSatuanInstallForm = trim(preg_replace("/[,]/", ".", $Harga_Komp_AddHargaSatuanInstallForm_Koma), ".,");

   


    if($TaxType_AddHargaSatuanInstallForm != 'null' AND $IdSubkonKompDt_AddHargaSatuanInstallForm != '' AND $IdProjectDefault != '' AND $IdDraftHd != ''  AND $Harga_Komp_AddHargaSatuanInstallForm != '' AND $NmSupplier_Komp_AddHargaSatuanInstallForm != ''){
        
        //insert
            $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_subkon_komp_dt      
                                        SET
                                            HargaSubkonKompDt = '".$Harga_Komp_AddHargaSatuanInstallForm."',
                                            LastUpdateBy = '".$UserId."',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdSubkonKompDt = '".$IdSubkonKompDt_AddHargaSatuanInstallForm."'
                                        ");

            if($q2){
                ob_start();
                include "index.php";
                $html = ob_get_contents();
                ob_end_clean();
            
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Penambahan harga untuk supplier '.$NmSupplier_Komp_AddHargaSatuanInstallForm.' berhasil !',
                    'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_subkon_komp_dt      
                                                    SET
                                                        HargaInstallSubkonKompDt = '".$Harga_Komp_AddHargaSatuanInstallForm."',
                                                        LastUpdateBy = '".$UserId."',
                                                        LastUpdateDate = now()
                                                    WHERE
                                                        IdSubkonKompDt = '".$IdSubkonKompDt_AddHargaSatuanInstallForm."'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangikembali !',
                );
            }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi harga satuan install dulu !',
        );
    }

    echo json_encode($response);
    
    





?>