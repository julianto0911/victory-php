<?php
    session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdMenu = $_SESSION['IdMenu'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt'])); 
    $NmRapDetail = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmRapDetail'])))); 
    $IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat'])); 

    $VolRapDetail = mysqli_real_escape_string($koneksi, trim($_POST['VolRapDetail'])); 
    $VolRapDetail_Clean = preg_replace('/\D/','',$VolRapDetail);

    $HargaSatuanRapDetail = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanRapDetail'])); 
    $HargaSatuanRapDetail_Clean = preg_replace('/\D/','',$HargaSatuanRapDetail);

    $SubtotalRapDetail = mysqli_real_escape_string($koneksi, trim($_POST['SubtotalRapDetail'])); 
    $SubtotalRapDetail_Clean = preg_replace('/\D/','',$SubtotalRapDetail);

    $KetRapDetail = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetRapDetail'])))); 

    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 

   

    if($IdTrRapHd != 'null' AND $KdMsCoaProjectDt != 'null' AND $NmRapDetail !='' AND $IdMsItemSat !='null' AND $VolRapDetail_Clean !='' AND $HargaSatuanRapDetail_Clean !='' AND $SubtotalRapDetail_Clean !='' AND $VolRapDetail_Clean >=0 AND $HargaSatuanRapDetail_Clean >=0 AND $SubtotalRapDetail_Clean >=0){
        //filter data double
        $q1 = mysqli_query($koneksi,"SELECT 
                                            IdTrRapDt
                                        FROM
                                            tr_project_rap_dt
                                        WHERE
                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                            KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                            NmRapDetail = '".$NmRapDetail."' AND
                                            IdMsItemSat = '".$IdMsItemSat."' AND
                                            VolRapDetail = '".$VolRapDetail_Clean."' AND
                                            HargaSatuanRapDetail = '".$HargaSatuanRapDetail_Clean."' AND
                                            SubtotalRapDetail = '".$SubtotalRapDetail_Clean."' AND
                                            StatusRapDetail = 'y'
                                    ");

        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 <=0){
            //insert data
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            tr_project_rap_dt
                                            (IdTrRapHd, KdMsCoaProjectDt, NmRapDetail, IdMsItemSat, VolRapDetail, HargaSatuanRapDetail, SubtotalRapDetail, KetRapDetail, StatusRapDetail, LastUpdateBy)
                                            VALUES
                                            ('".$IdTrRapHd."','".$KdMsCoaProjectDt."','".$NmRapDetail."','".$IdMsItemSat."','".$VolRapDetail_Clean."','".$HargaSatuanRapDetail_Clean."','".$SubtotalRapDetail_Clean."','".$KetRapDetail."','y','".$UserId."')
                                        ");

            if($q2){
                //mengambil type TabWindow
                $q3 = mysqli_query($koneksi,"SELECT KdMsCoaProjectHd FROM ms_coa_project_dt WHERE KdMsCoaProjectDt ='".$KdMsCoaProjectDt."'");
                $data_q3 = mysqli_fetch_array($q3);
                $TabWindow = $data_q3['KdMsCoaProjectHd'];

                //berhasil
                ob_start();
                include "View_RapDetail.php";
                $html = ob_get_contents();
                ob_end_clean();
        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$NmRapDetail.' dengan COA '.$KdMsCoaProjectDt.' berhasil ditambahkan pada RAP '.$IdTrRapHd,
                    'html' => $html
                );

            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_project_rap_dt
                                                        WHERE
                                                        IdTrRapHd = '".$IdTrRapHd."' AND
                                                        KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                        NmRapDetail = '".$NmRapDetail."' AND
                                                        IdMsItemSat = '".$IdMsItemSat."' AND
                                                        VolRapDetail = '".$VolRapDetail_Clean."' AND
                                                        HargaSatuanRapDetail = '".$HargaSatuanRapDetail_Clean."' AND
                                                        SubtotalRapDetail = '".$SubtotalRapDetail_Clean."' AND
                                                        KetRapDetail = '".$KetRapDetail."' AND
                                                        StatusRapDetail = 'y' AND
                                                        LastUpdateBy = '".$UserId."' 
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali (06.11)',
                );
            }





            /*
            echo 'IdTrRapHd = '.$IdTrRapHd.'<br>';
            echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';
            echo 'NmRapDetail = '.$NmRapDetail.'<br>';
            echo 'IdMsItemSat = '.$IdMsItemSat.'<br>';
            echo 'VolRapDetail_Clean = '.$VolRapDetail_Clean.'<br>';
            echo 'HargaSatuanRapDetail_Clean = '.$HargaSatuanRapDetail_Clean.'<br>';
            echo 'SubtotalRapDetail_Clean = '.$SubtotalRapDetail_Clean.'<br>';
            echo 'KetRapDetail = '.$KetRapDetail.'<br>';
            */
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data yang sama sudah ada pada RAP ini. Silahkan cek kembali.',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan. <br>Volume dan Harga Satuan harus lebih besar dari Nol.',
        );
    }

    echo json_encode($response);
?>