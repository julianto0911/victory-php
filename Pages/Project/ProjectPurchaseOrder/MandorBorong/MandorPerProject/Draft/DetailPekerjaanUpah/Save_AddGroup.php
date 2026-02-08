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
    

    //dedfault
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddGroup'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddGroup'])); 

    //kontent
    $NmGroup_FormAddGroup = mysqli_real_escape_string($koneksi, trim($_POST['NmGroup_FormAddGroup'])); 

    if(!empty($IdProjectDefault) && !empty($IdSpkUpahHd) && !empty($NmGroup_FormAddGroup)){
        //cek status tr_spk_upah_hd = a
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSpkUpahHd
                                    FROM
                                        tr_spk_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                        IdProject= '".$IdProjectDefault."'   
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];

        if($StatusSpkUpahHd == 'a'){
            //mengambil urutan
            $q3 = mysqli_query($koneksi,"SELECT
                                            MAX(Urutan) AS MaxUrutan
                                        FROM
                                            tr_spk_upah_group_dt
                                        where
                                            IdSpkUpahHd = '".$IdSpkUpahHd."'           
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $MaxUrutan = $data_q3['MaxUrutan'];

            if($MaxUrutan == "") {
                $new_urut = 1;
            } else {
                $new_urut = $MaxUrutan + 1;
            }




            //insert tr_spk_upah_group_dt 
            $q2 = mysqli_query($koneksi,"INSERT INTO 
                                            tr_spk_upah_group_dt
                                            (IdSpkUpahHd, NmGroup, Urutan, lastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdSpkUpahHd."','".$NmGroup_FormAddGroup."','".$new_urut."', '".$UserId."', now())            
                                        ");
            
            if($q2){
                ob_start();
                include "View_DetailPekerjaanUpah_0.php";
                $html = ob_get_contents();
                        ob_end_clean();
                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                            Group pekerjaan '.$NmGroup_FormAddGroup.' berhasil ditambahkan',
                            'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                       tr_spk_upah_group_dt
                                                    where
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        NmGroup = '".$NmGroup_FormAddGroup."' AND
                                                        lastUpdateBy = '".$UserId."'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal karena status spk sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>