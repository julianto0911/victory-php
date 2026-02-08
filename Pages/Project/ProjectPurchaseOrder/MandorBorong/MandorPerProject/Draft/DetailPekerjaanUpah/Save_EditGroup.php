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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
        $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEditGroup'])); 
        $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormEditGroup'])); 
        $StatusSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusSpkUpahHd_FormEditGroup'])); 

    //kontent
        $KdPekerjaan_FormEditGroup = mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan_FormEditGroup'])); 
        $NmGroupDetail_FormEditGroup = mysqli_real_escape_string($koneksi, trim($_POST['NmGroupDetail_FormEditGroup'])); 
        $UrutanGroup_FormEditGroup = mysqli_real_escape_string($koneksi, trim($_POST['UrutanGroup_FormEditGroup'])); 


        if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $StatusSpkUpahHd != '' AND $KdPekerjaan_FormEditGroup != '' AND $NmGroupDetail_FormEditGroup != ''  AND $NmGroupDetail_FormEditGroup > '0'){

            //cel status tr_spk_upah_hd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                                StatusSpkUpahHd
                                            FROM
                                                tr_spk_upah_hd
                                            where
                                                IdSpkUpahHd  = '".$IdSpkUpahHd."' AND
                                                IdProject  = '".$IdProjectDefault."'           
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];

            if($StatusSpkUpahHd == 'a'){
                //cek apa urutan group 
                    //urutan sesuai databse
                    $q3 = mysqli_query($koneksi,"SELECT
                                                        Urutan AS UrutanDba
                                                    from
                                                        tr_spk_upah_group_dt
                                                    where
                                                        KdPekerjaan = '".$KdPekerjaan_FormEditGroup."' AND
                                                        IdSpkUpahHd  = '".$IdSpkUpahHd."'
                                                ");       
                    $data_q3 = mysqli_fetch_assoc($q3);
                    $UrutanDba = $data_q3['UrutanDba'];

                    if($UrutanDba == $UrutanGroup_FormEditGroup){
                        //urutan tidak dirubah
                        $LanjutUrutan = true;
                    }
                    else {
                        //jika urutan irubah
                        $q4 = mysqli_query($koneksi,"SELECT
                                                        KdPekerjaan AS KdPekerjaanCekUrutan
                                                    from
                                                        tr_spk_upah_group_dt
                                                    where
                                                        IdSpkUpahHd  = '".$IdSpkUpahHd."' AND
                                                        Urutan = '".$UrutanGroup_FormEditGroup."'
                                                ");       
                        $ada_q4 = mysqli_num_rows($q4);

                        if($ada_q4 <= 0){
                            $LanjutUrutan = true;
                        }
                        else {
                            $LanjutUrutan = false;
                        }
                    }

                    if($LanjutUrutan == true){
                        //edit  tr_spk_upah_group_dt
                        $q2 = mysqli_query($koneksi,"UPDATE 
                                                            tr_spk_upah_group_dt
                                                        SET
                                                            NmGroup = '".$NmGroupDetail_FormEditGroup."',
                                                            Urutan  = '".$UrutanGroup_FormEditGroup."'
                                                        WHERE
                                                            KdPekerjaan = '".$KdPekerjaan_FormEditGroup."' and
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."'
                                                    ");
                        if($q2){
                            ob_start();
                            include "View_DetailPekerjaanUpah_0.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Group <quote class="text-warning">'.$NmGroupDetail_FormEditGroup.' </quote> berhasil diedit ',
                                'html' => $html
                            );
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Group gagal diupadate, silahkan ulangi kembali',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Nomor urutan group sudah pernah terpakai, Silahkan cek kembali',
                        );
                    }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Group gagal diupadate karena status Draft sudah berubah',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Isi semua data yang diperlukan',
            );
        }
   

        echo json_encode($response);
?>