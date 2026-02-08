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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_Komparasi_UnChooseVendorForm'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_Komparasi_UnChooseVendorForm'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_UnChooseVendorForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_UnChooseVendorForm']));

    //defaul status
    $StatusSubkonHd = 't';

    $NmSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_UnChooseVendorForm'])); 
    $IdSukonKompHd_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSukonKompHd_UnChooseVendorForm'])); 
    $IdSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_UnChooseVendorForm'])); 

    //tele
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_UnChooseVendorForm'])); 
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_UnChooseVendorForm'])); 


    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $NmSupplier_ChooseVendorForm != '' AND $IdSukonKompHd_ChooseVendorForm != '' AND $IdSupplier_ChooseVendorForm != ''){
        //cek status tr_spk_subkon_hd == t
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = '3'
                                    ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusDraftHd = $data_q1['StatusSubkonHd'];

        if($StatusDraftHd =='t'){
            

                //ISI ID SUPPLIER
                    $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_spk_subkon_hd
                                                SET
                                                    IdSupplier = null,
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    StatusSubkonHd = 't' AND
                                                    KdMsCoaProjectHd = 3
                                                ");
                    if($q2){
                        $q3 = mysqli_query($koneksi,"UPDATE
                                                        tr_subkon_komp_hd
                                                    SET
                                                        StatusSubkonKompHd = 'a'
                                                    WHERE
                                                        StatusSubkonKompHd = 'b' AND
                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                        IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                        IdSubkonKompHd  = '".$IdSukonKompHd_ChooseVendorForm."' 
                                                    ");
                        if($q3){
                            ob_start();
                            include "../KomparasiHarga/index.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                    
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Pembatalan Pemilihan vendor berhasil.',
                                'html' => $html
                            );
                        }
                        else {
                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_spk_subkon_hd
                                                                SET
                                                                    IdSupplier = '".$IdSupplier_ChooseVendorForm."',
                                                                    LastUpdateBy = '".$UserId."',
                                                                    LastUpdateDate = now()
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    StatusSubkonHd = 't' AND
                                                                    KdMsCoaProjectHd = 3
                                                                ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pemilihan vendor gagal, Silahkan ulangi kembali!',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pemilihan vendor gagal, Silahkan ulangi kembali !',
                        );
                    }
           
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah, Silahkan refresh browser dan ulangi kembali !',
            );
        }   
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>