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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelDraft'])); 
    $TabWindow = 1;

    if($_POST['CheckDulu_FormDelDraft']){
        //DELETE HANYA UNTUK YANG STATUS MASIH m, n, p, r, s == baru hitung volume lampangan masx

        $IdDraftHd_FormDelDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormDelDraft'])); 
        $NmPekerjaanDraftHd_FormDelDraft = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftHd_FormDelDraft'])); 

        //cek status tr_subkon_draft_hd == m, n, p, r, s
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd  = '".$IdDraftHd_FormDelDraft."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = 3
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusSubkonHd = $data_q1['StatusSubkonHd'];

        if($StatusSubkonHd == 'm' OR $StatusSubkonHd == 'n' OR $StatusSubkonHd == 'p' OR $StatusSubkonHd == 'r' OR $StatusSubkonHd == 's' OR $StatusSubkonHd == 'm'){
            //menghapus document tr_transaksi_upload
            $q1 = mysqli_query($koneksi,"SELECT
                                            NmFile,
                                            FileLokasi
                                        FROM
                                            tr_transaksi_upload
                                        WHERE
                                            DocNumber = '".$IdDraftHd_FormDelDraft."' AND
                                            IdProject = '".$IdProjectDefault."'
                                        ");
            while($data_q1 = mysqli_fetch_array($q1)){
                $NmFile = $data_q1['NmFile'];
                $FileLokasi = $data_q1['FileLokasi'];

                //delete file
                $FileHapus = '../../../../../../'.$FileLokasi.'/'.$NmFile;
                unlink($FileHapus);

            }

            //menghapus tr_transaksi_upload
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_transaksi_upload
                                        WHERE
                                            DocNumber = '".$IdDraftHd_FormDelDraft."' AND
                                            IdProject = '".$IdProjectDefault."'
                                        ");

            //delete tr_subkon_draft_dt status == m
            $q3 = mysqli_query($koneksi,"DELETE FROM 
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonHd = '".$IdDraftHd_FormDelDraft."' AND
                                                StatusSubkonDt = 'm'
                                        ");


            //delete tr_subkon_draft_hd m, n, p, r, s
            $q4 = mysqli_query($koneksi,"DELETE FROM tr_spk_subkon_hd 
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdDraftHd_FormDelDraft."' AND
                                                        IdProject = '".$IdProjectDefault."' AND
                                                        StatusSubkonHd in ('m','n','p','r','s') AND
                                                        KdMsCoaProjectHd = 3
                                                ");

            //delete tr_task_dt
            
            $q5 = mysqli_query($koneksi,"SELECT
                                            IdTaskHd 
                                        FROM
                                            tr_task_hd
                                        WHERE
                                            NoTransaksi = '".$IdDraftHd_FormDelDraft."' and
                                            TypeTransaksi = 'SPS'
                                        ");
            $adatask = mysqli_num_rows($q5);

            if($adatask > 0){

                while($data_q5 = mysqli_fetch_assoc($q5)){
                    $IdTaskHd = $data_q5['IdTaskHd'];


                    echo 'IdTaskHd = '.$IdTaskHd.'<br>';

                    $q6 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_task_dt
                                                    WHERE
                                                        IdTaskHd = '".$IdTaskHd."'
                                                ");
                }
            }
            else {
                $q6 = true;
            }

            //delete all task tr_task_hd 
            
            $q7= mysqli_query($koneksi,"DELETE FROM
                                                tr_task_hd
                                            WHERE
                                                NoTransaksi = '".$IdDraftHd_FormDelDraft."' and
                                                TypeTransaksi = 'SPS'
                                            ");

            

            //SUCCESS ALL
            if($q2 AND $q3 and $q4 and $q6 and $q7){
                ob_start();
                include "../View_SubconPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();
                                        
                $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Draft untuk pemesanan subcontractor no '.$IdDraftHd_FormDelDraft.' berhasil dihapus.',
                            'html' => $html
                        );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Draft gagal dihapus, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Draft gagal dihapus karena status sudah berubah !',
            );
        }

    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist pernyataan dulu !',
        );
    }

    echo json_encode($response);

?>
