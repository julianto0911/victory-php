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

    include('../../../Connection/DbaConnection.php');
    include('../../../Library/inc.session.php');
    include('../../../Function/DateToIndo.php');
    include('../../../Function/TglMysql_Vuk.php');
    include('../../../Function/Enkripsi/function.php');
    include('../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $NmProject = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmProject'])))); 
    $IdMsProjectType = mysqli_real_escape_string($koneksi, trim($_POST['IdMsProjectType'])); 
    $AlmtProject = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['AlmtProject'])))); 

    $TglMulaiProject = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiProject']))); 
    $TglSelesaiProject = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiProject']))); 

    $IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['IdCustomer'])); 

    $DppNilaiKontrak_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['DppNilaiKontrak'])); 
    $DppNilaiKontrak = preg_replace('/\D/','',$DppNilaiKontrak_Kotor);

    if($NmProject != '' AND $IdMsProjectType != 'null' AND $AlmtProject != '' AND $TglMulaiProject != '--' AND $TglSelesaiProject != '--' AND $IdCustomer != '' AND $DppNilaiKontrak != ''){
        if($TglMulaiProject < $TglSelesaiProject){
            //cek project yang masih berjalan
            $q1 = mysqli_query($koneksi,"SELECT
                                                IdProject
                                            FROM
                                                tr_project
                                            WHERE
                                                NmProject = '".$NmProject."' AND
                                                StatusProject = 'a' 
                                            ");        

            $ada_q1 = mysqli_num_rows($q1);

            if($ada_q1 <= 0){
                //insert datanbas
                $q2 = mysqli_query($koneksi,"INSERT INTO 
                                                tr_project
                                                    (NmProject, AlmtProject, IdMsProjectType, TglMulaiProject, TglSelesaiProject, DppNilaiKontrak, IdCustomer, StatusProject, LastUpdateBy)
                                                VALUES
                                                    ('".$NmProject."','".$AlmtProject."','".$IdMsProjectType."','".$TglMulaiProject."','".$TglSelesaiProject."','".$DppNilaiKontrak."','".$IdCustomer."','a','".$UserId."')
                                            ");
                if($q2){
                    ob_start();
                    include "View_Project.php";
                    $html = ob_get_contents();
                    ob_end_clean();
        
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Project '.$NmProject.' berhasil dibuat ',
                        'html' => $html
                    );


                }
                else {
                    //gagal q2
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM 
                                                                tr_project
                                                            WHERE
                                                                NmProject = '".$NmProject."',
                                                                AlmtProject = '".$AlmtProject."',
                                                                IdMsProjectType = '".$IdMsProjectType."',
                                                                TglMulaiProject = '".$TglMulaiProject."',
                                                                TglSelesaiProject = '".$TglSelesaiProject."',
                                                                StatusProject = 'a',
                                                                LastUpdateBy = '".$UserId."'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan ulangi kembali. (03.01)',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama project sudah ada pada database project',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal mulai harus lebih kecil dari tanggal selesai',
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