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
    

    $NmMsAlat_FormAdd = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmMsAlat_FormAdd'])))); 
    $IdMsItemSat_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormAdd'])); 
    $KdMsCoaProjectDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAdd'])); 
    $KdCoaDetail_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_FormAdd'])); 
    $KetAlat_FormAdd = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['KetAlat_FormAdd']))); 

    if($NmMsAlat_FormAdd != '' AND $IdMsItemSat_FormAdd != 'null' AND $KdMsCoaProjectDt_FormAdd != 'null'){
        //Membuat code otomatis alat
        $KodeAwalAlat = substr($NmMsAlat_FormAdd,0,1);
        $query = mysqli_query($koneksi, "SELECT MAX(IdMsAlat) as maxid FROM ms_alat WHERE IdMsAlat LIKE '$KodeAwalAlat-%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -7);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdMsAlat = $KodeAwalAlat."-".sprintf("%07s", $new_urut);

        //cek apa ada double
        $q1 = mysqli_query($koneksi,"SELECT 
                                        IdMsAlat
                                    FROM
                                        ms_alat
                                    WHERE
                                        NmMsAlat = '".$NmMsAlat_FormAdd."' 
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 == 0 ){
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            ms_alat
                                            (IdMsAlat, NmMsAlat, IdMsItemSat, KdMsCoaProjectDt, KdCoaDetail, StatusMsAlat, KetAlat, OpenLockAlat, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdMsAlat."','".$NmMsAlat_FormAdd."','".$IdMsItemSat_FormAdd."','".$KdMsCoaProjectDt_FormAdd."','".$KdCoaDetail_FormAdd."','y','".$KetAlat_FormAdd."','o','".$UserId."',now())
                                        ");
            
            if($q2){
                ob_start();
                include "View_Alat.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdMsAlat.' - '.$NmMsAlat_FormAdd.' berhasil ditambahkan pada master alat',
                                'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        ms_alat
                                                    WHERE
                                                        IdMsAlat = '".$IdMsAlat."' AND
                                                        NmMsAlat = '".$NmMsAlat_FormAdd."' AND
                                                        IdMsItemSat = '".$IdMsItemSat_FormAdd."' AND
                                                        KdMsCoaProjectDt = '".$KdMsCoaProjectDt_FormAdd."' AND
                                                        StatusMsAlat = 'y' AND
                                                        OpenLockAlat = 'o' AND
                                                        LastUpdateBy = '".$UserId."' 
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama alat yang sama sudah ada didatabase, Silahkan periksa kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama alat yang sama sudah ada didatabase, Silahkan periksa kembali !',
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
