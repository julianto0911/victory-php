<?php
    session_start();
    //mengambil session login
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
    

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 
    $KetProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['KetProjectBqHd'])); 

    if($IdProject != 'null'){
        //cek apak project sudah memiliki Bq
        $q1 = mysqli_query($koneksi,"SELECT
                                            IdProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProject = '".$IdProject."' AND
                                            StatusProjectBqHd != 'z'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 == 0){
            //mmebuat nomor otomatis
            $tgl = date('Y');
            $query = mysqli_query($koneksi, "SELECT MAX(IdProjectBqHd) as maxid FROM  tr_project_bq_hd WHERE IdProjectBqHd LIKE 'VUK/BOQ/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -5);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdProjectBqHd = "VUK/BOQ/" . $tgl . "/" . sprintf("%05s", $new_urut);

            //insert tr_project_bq_hd
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            tr_project_bq_hd
                                            (IdProjectBqHd, IdProject, KetProjectBqHd, StatusProjectBqHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdProjectBqHd."','".$IdProject."','".$KetProjectBqHd."','a','".$UserId."',now())
                                        ");
            
            if($q2){
                ob_start();
                include "View_Bq.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$IdProjectBqHd.' berhasil disimpan',
                                'html' => $html
                            );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                            tr_project_bq_hd
                                                        WHERE
                                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                            IdProject = '".$IdProject."' AND
                                                            KetProjectBqHd = '".$KetProjectBqHd."' AND
                                                            StatusProjectBqHd = 'a' AND 
                                                            LastUpdateBy = '".$UserId."'
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penyimpanan Bq gagal karena Project ini masih memiliki BQ active !',
                );
            }       
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penyimpanan Bq gagal karena Project ini masih memiliki BQ active !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan pilih project dulu !',
        );
    }

    echo json_encode($response);

?>