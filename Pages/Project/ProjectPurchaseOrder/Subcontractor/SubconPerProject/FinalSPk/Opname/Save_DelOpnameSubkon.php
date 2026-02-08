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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormDel'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_DefaultFormDel'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormPost'])); 

    //header
    $IdOpnameSubkonHd_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameSubkonHd_FormDel'])); 

    if($IdProjectDefault != '' AND $IdProjectDefault != '' AND $IdProjectDefault != '' AND $IdProjectDefault != ''){
        //cek tr_opname_subkon_hd status == a
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusOpnameSubkonHd
                                    FROM
                                        tr_opname_subkon_hd
                                    WHERE
                                        IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."' AND
                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusOpnameSubkonHd = $data_q1['StatusOpnameSubkonHd'];

        if($StatusOpnameSubkonHd == 'a'){
            //ubah status tr_subkon_cn_dt c --> b
            $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_subkon_cn_dt
                                        SET
                                            StatusSubkonCnDt = 'b',
                                            OpnamePotong = null
                                        WHERE
                                            StatusSubkonCnDt = 'c' AND
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                            OpnamePotong = '".$IdOpnameSubkonHd_FormDel."'
                                        ");
            if($q2){
                //delete  tr_subkon_opname_dt
                $q3 = mysqli_query($koneksi,"DELETE FROM 
                                                tr_opname_subkon_dt
                                            WHERE
                                                IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."'
                                            ");
                if($q3){
                    //del tr_subkon_opname_hd status == a
                    $q4 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_opname_subkon_hd
                                                WHERE
                                                    IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."' AND
                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                    StatusOpnameSubkonHd = 'a'
                                                ");

                    if($q4){
                        ob_start();
                        include "View_OpnameSubkon.php";
                        $html = ob_get_contents();
                        ob_end_clean();
            
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Opname Subkon No '.$IdOpnameSubkonHd_FormDel.' Untuk SPK No '.$IdSpkSubkonHd.' berhasil dihapus.',
                            'html' => $html
                        );
                    }
                    else {
                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_opname_subkon_hd
                                                            WHERE
                                                                IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                StatusOpnameSubkonHd = 'a'
                                                            ");
                        $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                            tr_opname_subkon_dt
                                                        WHERE
                                                            IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."'
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_subkon_cn_dt
                                                        SET
                                                            StatusSubkonCnDt = 'b',
                                                            OpnamePotong = null
                                                        WHERE
                                                            StatusSubkonCnDt = 'c' AND
                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                            OpnamePotong = '".$IdOpnameSubkonHd_FormDel."'
                                                        ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silhakan ulangi kembali !',
                        );
                    }
                }
                else {
                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM 
                                                            tr_opname_subkon_dt
                                                        WHERE
                                                            IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormDel."'
                                                        ");

                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_subkon_cn_dt
                                                    SET
                                                        StatusSubkonCnDt = 'b',
                                                        OpnamePotong = null
                                                    WHERE
                                                        StatusSubkonCnDt = 'c' AND
                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                        OpnamePotong = '".$IdOpnameSubkonHd_FormDel."'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silhakan ulangi kembali !',
                    );
                }
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_subkon_cn_dt
                                                    SET
                                                        StatusSubkonCnDt = 'b',
                                                        OpnamePotong = null
                                                    WHERE
                                                        StatusSubkonCnDt = 'c' AND
                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                        OpnamePotong = '".$IdOpnameSubkonHd_FormDel."'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silhakan ulangi kembali !',
                );                                     
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status opname ini sudah berubah !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>