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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DelVendorForm'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_DelVendorForm'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_DelVendorForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_DelVendorForm'])); 

    $NmSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_DelVendorForm'])); 
    $IdSukonKompHd_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSukonKompHd_DelVendorForm'])); 
    $IdSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_DelVendorForm'])); 

    //defaul hanya untuk add harga satuan komparasi
    $StatusSubkonHd = 's';

    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $NmSupplier_ChooseVendorForm != '' AND $IdSukonKompHd_ChooseVendorForm != '' AND $IdSupplier_ChooseVendorForm != ''){
        //cek status StatusDraftHd == s
        $q1 = mysqli_query($koneksi,"SELECT 
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd  = '".$IdDraftHd."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = 3 
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
            $StatusDraftHd = $data_q1['StatusSubkonHd'];


        if($StatusDraftHd == 's'){
            //delete tr_subkon_komp_dt yang status == a
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_subkon_komp_dt
                                        WHERE
                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                            StatusSubkonKompDt = 'a'
                                        ");
            
            if($q2){
                $q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_subkon_komp_hd
                                                WHERE
                                                    IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                    StatusSubkonKompHd = 'a'
                                            "); 
                if($q3){      
                    //delete tr_subkon_pay_term
                    $q4 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_subkon_pay_term
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                    IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' 
                                                ");
                    if($q4){
                        ob_start();
                        include "index.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Vendor '.$NmSupplier_ChooseVendorForm.' berhasil dihapus dari komparasi',
                            'html' => $html
                        );
                    }
                    else {
                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_komp_dt
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                            StatusSubkonKompDt = 'a'
                                                        ");
                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_subkon_komp_hd
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                            IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                            StatusSubkonKompHd = 'a'
                                                    "); 
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan refresh browser dan ulangi kembali 1!',
                        );
                    }
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_komp_dt
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                            StatusSubkonKompDt = 'a'
                                                        ");
                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_subkon_komp_hd
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                            IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                            StatusSubkonKompHd = 'a'
                                                    "); 
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan refresh browser dan ulangi kembali 1!',
                    );
                }
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_subkon_komp_dt
                                                    WHERE
                                                        IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                                        StatusSubkonKompDt = 'a'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan refresh browser dan ulangi kembali !',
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