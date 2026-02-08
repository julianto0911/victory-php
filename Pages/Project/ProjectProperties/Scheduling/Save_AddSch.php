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
    $KetProjectSchHd = mysqli_real_escape_string($koneksi, trim($_POST['KetProjectSchHd'])); 

    if($IdProject != 'null'){
        //cek apak project sudah memiliki Bq
        $q1 = mysqli_query($koneksi,"SELECT
                                            IdSchHd
                                        FROM
                                            tr_project_sch_hd
                                        WHERE
                                            IdProject = '".$IdProject."' AND
                                            StatusProjectSchHd != 'z'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 == 0){
            //mmebuat nomor otomatis
            $tgl = date('Y');
            $query = mysqli_query($koneksi, "SELECT MAX(IdSchHd) as maxid FROM  tr_project_sch_hd WHERE IdSchHd LIKE 'VUK/SCH/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -5);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdSchHd = "VUK/SCH/" . $tgl . "/" . sprintf("%05s", $new_urut);

            //insert tr_project_bq_hd
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            tr_project_sch_hd
                                            (IdSchHd, IdProject, KetProjectSchHd, StatusProjectSchHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdSchHd."','".$IdProject."','".$KetProjectSchHd."','a','".$UserId."',now())
                                        ");
            
            if($q2){
                ob_start();
                include "View_Sch.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$IdSchHd.' berhasil disimpan',
                                'html' => $html
                            );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                            tr_project_sch_hd
                                                        WHERE
                                                            IdSchHd = '".$IdProjectSchHd."' AND
                                                            IdProject = '".$IdProject."' AND
                                                            KetProjectSchHd = '".$KetProjectSchHd."' AND
                                                            StatusProjectSchHd = 'a' AND 
                                                            LastUpdateBy = '".$UserId."'
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penyimpanan Schedule gagal, silahkan ulangi kembali !',
                );
            }       
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penyimpanan gagal karena Project ini masih memiliki Schedule active !',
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