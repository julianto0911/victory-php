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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelCreditNote'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormDelCreditNote'])); 

    //Isi
    $IdUpahCnDt_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormDelCreditNote'])); 
    $IdMandorCreditNote_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdMandorCreditNote_FormDelCreditNote'])); 
    $NmMandorCreditNote_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmMandorCreditNote_FormDelCreditNote'])); 
    $TotalUpahCnDt_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCnDt_FormDelCreditNote'])); 

    $FotoBuktiUpahCnDt_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['FotoBuktiUpahCnDt_FormDelCreditNote'])); 

    //task
    $DivTujuanPm = 6; //lapangan proyek
    $IdJabatanPm = 2; //manager

    
    if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $IdUpahCnDt_FormDelCreditNote != '' AND $IdMandorCreditNote_FormDelCreditNote != '' AND $NmMandorCreditNote_FormDelCreditNote != ''  AND $TotalUpahCnDt_FormDelCreditNote != ''){
        //cek status
        $q1 = mysqli_query($koneksi,"SELECT
                                            StatusUpahCnDt
                                        FROM
                                            tr_upah_cn_dt
                                        WHERE
                                            IdUpahCnDt  = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                            IdSpkUpahHd = '".$IdSpkUpahHd."'       
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusUpahCnDt = $data_q1['StatusUpahCnDt'];

        if($StatusUpahCnDt == 'a'){
            //delete
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_upah_cn_dt
                                        WHERE
                                            IdUpahCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            StatusUpahCnDt = 'a' 
                                        ");
            //delete foto
            $uploadPath = "../../../../../../UploadFile/Project/Upah/$IdProjectDefault/";

            $file_del = $uploadPath.$FotoBuktiUpahCnDt_FormDelCreditNote;
            unlink($file_del);

            if($q2){
                //delete task
                $q3 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_task_hd
                                                WHERE
                                                    NoTransaksi = '".$IdSpkUpahHd."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    StatusTaskHd = 'a' AND
                                                    IdDiv_Tujuan = '".$DivTujuanPm."' AND 
                                                    IdJabatan_Tujuan = '".$IdJabatanPm."'          
                                            ");
                if($q3){
                    ob_start();
                    include "View_OpnameUpah.php";
                    $html = ob_get_contents();
                    ob_end_clean();
    
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Credit Note untuk SPK Upah No '.$IdSpkUpahHd.' dengan nama mandor '.$NmMandorCreditNote_FormDelCreditNote.' berhasil dihapus.',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_upah_cn_dt
                                                    WHERE
                                                        IdUpahCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        StatusUpahCnDt = 'a' 
                                                    ");
                }

            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_upah_cn_dt
                                                    WHERE
                                                        IdUpahCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        StatusUpahCnDt = 'a' 
                                                    ");
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status sudah berubah !',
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