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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_AddDraftSubcon'])); 
    $TabWindow = 1;

    //detail
    $NmPekerjaanDraftHd_FormAdd = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftHd_FormAdd'])))); 
    $TglMulaiDraftHd_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiDraftHd_FormAdd']))); 
    $TglSelesaiDraftHd_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiDraftHd_FormAdd']))); 
    $KetDraftHd_FormAdd = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetDraftHd_FormAdd'])))); 

    //budget
    $PakaiBudgeting_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['PakaiBudgeting_FormAdd'])); 
    $IdTrRapHd_FormAdd_cek = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd'])); 

    if($PakaiBudgeting_FormAdd == 'n'){
        $IdTrRapHd_FormAdd = 'NoRap';
    }
    else {
        $IdTrRapHd_FormAdd = $IdTrRapHd_FormAdd_cek;
    }

    //echo 'PakaiBudgeting_FormAdd = '.$PakaiBudgeting_FormAdd;


    if($NmPekerjaanDraftHd_FormAdd != '' AND $TglMulaiDraftHd_FormAdd != '' AND $TglSelesaiDraftHd_FormAdd != '' AND $IdTrRapHd_FormAdd_cek != 'null'){
        //cek dulu pilihan pake budgert bener atau tuda
        $q2 = mysqli_query($koneksi,"SELECT 
                                            PakaiRap
                                        FROM
                                            tr_project_setting
                                        WHERE
                                            IdProject = '".$IdProjectDefault."'
                                    ");
        $data_q2 = mysqli_fetch_array($q2);
        $PakaiRap = $data_q2['PakaiRap'];

        if($PakaiRap == $PakaiBudgeting_FormAdd){
            //membuat nomor otomatis
            $SetNoDoc = 'SPS';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdSpkSubkonHd) as maxid FROM  tr_spk_subkon_hd WHERE IdSpkSubkonHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdSpkSubkonHd_FormAdd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

            //add data          
            $q1 = mysqli_query($koneksi,"INSERT INTO
                                            tr_spk_subkon_hd
                                            (IdSpkSubkonHd, IdProject,  KdMsCoaProjectHd, NmPekerjaanSubkonHd, TglMulaiSubkonHd, TglSelesaiSubkonHd, KetSubkonHd, StatusSubkonHd, LastUpdateBy, LastUpdateDate, IdTrRapHd)
                                            VALUES
                                            ('".$IdSpkSubkonHd_FormAdd."','".$IdProjectDefault."',3,'".$NmPekerjaanDraftHd_FormAdd."','".$TglMulaiDraftHd_FormAdd."','".$TglSelesaiDraftHd_FormAdd."','".$KetDraftHd_FormAdd."','m','".$UserId."',now(),'".$IdTrRapHd_FormAdd."')
                                        ");
        
            if($q1){
                $LinkDetail = ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkSubkonHd_FormAdd);

                ob_start();
                include "../View_SubconPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();
                                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                    Draft untuk SPK subcontractor no '.$IdSpkSubkonHd_FormAdd.' berhasil dibuat <a href="media?page=s201&'.$LinkDetail.'" class="text-warning">Klik disini</a> untuk menambahkan detail pekerjaan atau klik icon pada tab draft dengan status New.',
                    'html' => $html
                );
            }
            else{
                $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_spk_subkon_hd
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd_FormAdd."' AND
                                                        NmPekerjaanSubkonHd = '".$NmPekerjaanDraftHd_FormAdd."' AND
                                                        TglMulaiSubkonHd = '".$TglMulaiDraftHd_FormAdd."' AND
                                                        TglSelesaiSubkonHd = '".$TglSelesaiDraftHd_FormAdd."' AND
                                                        KetSubkonHd = '".$KetDraftHd_FormAdd."' AND
                                                        StatusSubkonHd = 'm' AND
                                                        LastUpdateBy = '".$UserId."' AND
                                                        IdTrRapHd = '".$IdTrRapHd_FormAdd."'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Budgetting yang dipilih tidak sesuai dengan setting project !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan !',
        );
    }


    echo json_encode($response);

?>