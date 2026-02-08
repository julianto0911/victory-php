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
    

    $IdInv_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['IdInv_FormAddInv'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddInv'])); 
    $NoReferensi_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['NoReferensi_FormAddInv'])); 

    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusInv
                                FROM
                                    tr_finance_invoicing
                                WHERE
                                    IdInv  = '".$IdInv_FormAddInv."' AND
                                    NoReferensi = '".$NoReferensi_FormAddInv."' AND
                                    IdProject = '".$IdProjectDefault."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusInv = $data_q1['StatusInv'];

    /*
    echo 'StatusInv = '.$StatusInv.'<br>';
    echo 'IdInv_FormAddInv = '.$IdInv_FormAddInv.'<br>';
    echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    echo 'NoReferensi_FormAddInv = '.$NoReferensi_FormAddInv.'<br>';
    */


    //REJECT Approval
    if(isset($_POST['BtnSave_RejectApprove'])){ 
        if(isset($_POST['CheckReject_FormApproveInv'])){
            //cek dulu status tr_finance_invoicing == a
            if($StatusInv == 'b'){
                //menghapus tr_finance_invoicing
                $q2 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_finance_invoicing
                                                WHERE
                                                    StatusInv = 'b' AND
                                                    IdInv  = '".$IdInv_FormAddInv."' AND
                                                    NoReferensi = '".$NoReferensi_FormAddInv."' AND
                                                    IdProject = '".$IdProjectDefault."'
                                        ");

                $q3 = mysqli_query($koneksi,"UPDATE 
                                                tr_project_realisasi_hd
                                            SET
                                                StatusRealisasiHd = 'd'
                                            WHERE
                                                StatusRealisasiHd = 'e' AND
                                                IdTrRealisasiHd = '".$NoReferensi_FormAddInv."' AND
                                                IdProject = '".$IdProjectDefault."'
                                            ");
                if($q2 and $q3){
                    ob_start();
                    include "View_InvPerProject.php";
                    $html = ob_get_contents();
                    ob_end_clean();
            
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Invoice no '.$IdInv_FormAddInv.' berhasil ditolak, Saat ini invoice tersebut sudah kembali ke request invoice.',
                        'html' => $html
                    );
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject invoice gagal, silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval invoice gagal karena Status Invoice ini sudah berubah. Silahkan refresh browser anda !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
            );
        }
    
        echo json_encode($response);
    }

    //Approve
    if(isset($_POST['BtnSave_ApproveInv'])){
        if(isset($_POST['CheckApprove_FormAddInv'])){
            //cek dulu status tr_finance_invoicing == a
            if($StatusInv == 'b'){
                $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_finance_invoicing
                                                SET
                                                    StatusInv = 'c',
                                                    ApproveBy = '".$UserId."',
                                                    ApproveDate= now()
                                                WHERE
                                                    StatusInv = 'b' AND
                                                    IdInv  = '".$IdInv_FormAddInv."' AND
                                                    NoReferensi = '".$NoReferensi_FormAddInv."' AND
                                                    IdProject = '".$IdProjectDefault."'
                                        ");

                if($q2){
                    ob_start();
                    include "View_InvPerProject.php";
                    $html = ob_get_contents();
                    ob_end_clean();
            
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Invoice no '.$IdInv_FormAddInv.' berhasil diapprove, Saat ini invoice invoice telah terbit.',
                        'html' => $html
                    );
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_finance_invoicing
                                                        SET
                                                            StatusInv = 'b',
                                                            ApproveBy = null,
                                                            ApproveDate= null
                                                        WHERE
                                                            StatusInv = 'c' AND
                                                            IdInv  = '".$IdInv_FormAddInv."' AND
                                                            NoReferensi = '".$NoReferensi_FormAddInv."' AND
                                                            IdProject = '".$IdProjectDefault."'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval invoice gagal, silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval invoice gagal karena Status Invoice ini sudah berubah. Silahkan refresh browser anda !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
            );
        }
    
        echo json_encode($response);
    }


    



?>

    