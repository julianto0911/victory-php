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
    

    $IdMsAlat_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormEdit'])); 
    $NmMsAlat_FormEdit = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmMsAlat_FormEdit'])))); 
    $IdMsItemSat_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormEdit'])); 
    $KdMsCoaProjectDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormEdit'])); 
    $KdCoaDetail_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_FormEdit'])); 
    $KetAlat_FormEdit = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['KetAlat_FormEdit']))); 
    $StatusMsAlat_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['StatusMsAlat_FormEdit'])); 

    if($IdMsAlat_FormEdit != '' AND $NmMsAlat_FormEdit != '' AND $IdMsItemSat_FormEdit != 'null' AND $KdMsCoaProjectDt_FormEdit != 'null'){
        //cek dulu apa data sudah di lock
        $q1 = mysqli_query($koneksi,"SELECT
                                        OpenLockAlat
                                    FROM
                                        ms_alat
                                    WHERE
                                        IdMsAlat = '".$IdMsAlat_FormEdit."' 
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $OpenLockAlat = $data_q1['OpenLockAlat'];

        if($OpenLockAlat == 'o'){
            //cek nama yang sama
            $q2 = mysqli_query($koneksi,"SELECT
                                            IdMsAlat
                                        FROM
                                            ms_alat
                                        WHERE
                                            NmMsAlat = '".$NmMsAlat_FormEdit."' 
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 < 2){
                $q3 = mysqli_query($koneksi,"UPDATE
                                                    ms_alat
                                                SET
                                                    NmMsAlat = '".$NmMsAlat_FormEdit."',
                                                    IdMsItemSat = '".$IdMsItemSat_FormEdit."',
                                                    KdMsCoaProjectDt = '".$KdMsCoaProjectDt_FormEdit."' ,
                                                    KdCoaDetail = '".$KdCoaDetail_FormEdit."' ,
                                                    StatusMsAlat = '".$StatusMsAlat_FormEdit."' ,
                                                    KetAlat = '".$KetAlat_FormEdit."' ,
                                                    LastUpdateBy = '".$UserId."' ,
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdMsAlat = '".$IdMsAlat_FormEdit."'
                                            ");
                if($q3){
                    ob_start();
                    include "View_Alat.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    '.$IdMsAlat_FormEdit.' - '.$NmMsAlat_FormEdit.' berhasil diedit pada master alat',
                                    'html' => $html
                    );
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data alat gagal, Silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama alat sudah ada didatabase, Silahkan cek kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data ini sudah dilock, tidak dapat dirubah kembali !',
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
