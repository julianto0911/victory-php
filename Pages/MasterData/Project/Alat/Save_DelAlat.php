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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdMsAlat_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormDel'])); 
    $NmMsAlat_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['NmMsAlat_FormDel'])); 
    $IdMsItemSat_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormDel'])); 

    if($IdMsAlat_FormDel != '' AND $NmMsAlat_FormDel != '' AND $IdMsItemSat_FormDel != ''){
        //cek apa data sudah dilock
        $q1 = mysqli_query($koneksi,"SELECT
                                        OpenLockAlat
                                    FROM
                                        ms_alat
                                    WHERE
                                        IdMsAlat = '".$IdMsAlat_FormDel."' 
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $OpenLockAlat = $data_q1['OpenLockAlat'];

        if($OpenLockAlat == 'o'){
            //delete
            $q2 = mysqli_query($koneksi,"DELETE FROM 
                                            ms_alat
                                        WHERE
                                            IdMsAlat = '".$IdMsAlat_FormDel."' AND
                                            IdMsItemSat = '".$IdMsItemSat_FormDel."' AND
                                            OpenLockAlat = 'o'
                                    ");
            if($q2){
                ob_start();
                include "View_Alat.php";
                $html = ob_get_contents();
                ob_end_clean();
                                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdMsAlat_FormDel.' - '.$NmMsAlat_FormDel.' berhasil dihapus pada master alat',
                                'html' => $html
                );

            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Hapus data alat gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data tidak dapat dihapus kerana sudah dilock !',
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
