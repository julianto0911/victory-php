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
    

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 
    $KetTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['KetTrRapHd'])); 

    if($IdProject != 'null'){
        //cek apa project sudah ada di database
        $q1 = mysqli_query($koneksi,"SELECT IdTrRapHd FROM tr_project_rap_hd WHERE IdProject = '".$IdProject."'");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 <= 0){
            //create auto numbner document
            $tgl = date('Y');
            $query = mysqli_query($koneksi, "SELECT MAX(IdTrRapHd) as maxid FROM  tr_project_rap_hd WHERE IdTrRapHd LIKE 'VUK/RAP/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -5);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdTrRapHd = "VUK/RAP/" . $tgl . "/" . sprintf("%05s", $new_urut);
            $IdTrRapHd_Link = $IdTrRapHd;

            //insert database
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_project_rap_hd
                                                (IdTrRapHd, IdProject, KetTrRapHd, StatusTrRapHd, lastUpdateBy)
                                                VALUES
                                                ('".$IdTrRapHd."','".$IdProject."','".$KetTrRapHd."','a','".$UserId."')
                                        ");
            
            if($q2){
                ob_start();
                include "View_RapList.php";
                $html = ob_get_contents();
                ob_end_clean();

                $LinkKlikDisini = ('detail_1='.$IdTrRapHd_Link.'&TabWindow=0');
        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdTrRapHd_Link.' berhasil dibuat. <a href="media?page=c111&'.$LinkKlikDisini.'" class="text-warning" >KLIK DISINI</a> untuk mengisi detail RAP atau klik icon <i class="fa-regular fa-eye"></i> pada table Rap List.',
                    'html' => $html
                );
            }
            else {
                //gagal
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_project_rap_hd    
                                                        WHERE
                                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                                            IdProject = '".$IdProject."' AND
                                                            KetTrRapHd = '".$KetTrRapHd."' AND
                                                            StatusTrRapHd = 'a' AND
                                                            lastUpdateBy = '".$UserId."'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali. (06.01)',
                );

            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Project yang anda pilih sudah ada RAPnya.',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
        );
    }

    echo json_encode($response);
?>