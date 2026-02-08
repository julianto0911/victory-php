<?php
    ini_set('session.cookie_lifetime', 0);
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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSelesai'])); 

    //content
    $NmProject_FormSelesai = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSelesai'])); 

    if(isset($_POST['CheckDuluSelesai'])){
        if($IdProjectDefault != ''){
            //engambil detail employuee
            $q1 = mysqli_query($koneksi,"SELECT
                                            IdEmployee
                                        FROM
                                            payroll_ms_employee
                                        WHERE
                                            IdProject = '".$IdProjectDefault."' AND
                                            StatusInputan = 'a'
                                        ");
            while($data_q1 = mysqli_fetch_assoc($q1)){
                $IdEmployee = $data_q1['IdEmployee'];

                $q5 = mysqli_query($koneksi,"UPDATE
                                                    payroll_ms_employee_tax
                                                SET
                                                    StatusInputan = 'b',
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdEmployee = '".$IdEmployee."' AND
                                                    StatusInputan = 'a' 
                                                    
                                            ");
                $q6 = mysqli_query($koneksi,"UPDATE
                                                    payroll_ms_employee_job
                                                SET
                                                    StatusInputan = 'b',
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdEmployee = '".$IdEmployee."' AND
                                                    StatusInputan = 'a'
                                            ");
            }

            $q4 = mysqli_query($koneksi,"UPDATE
                                                payroll_ms_employee
                                            SET
                                                StatusInputan = 'b',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusInputan = 'a'
                                            ");

            $q5 = mysqli_query($koneksi,"UPDATE
                                                payroll_ms_employee_bank
                                            SET
                                                StatusInputan = 'b',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusInputan = 'a'
                                            ");

            if($q4){
                $a = ('detail_1='.$IdProjectDefault.'&detail_2=1'); 
                $clickDisini = 'media?page=a102&'.$a;
                
                ob_start();
                include "View_Draft.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Data Primary, Data Tax & Data Job Desc pada draft import ini berhasil dikirim ke pending data. <a href="media?page=a102&'.$a.'" class="text-bold text-warning">Click disini </a> untuk menuju poending data',
                    'html' => $html
                ); 
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transkasi gagal, Silahkan ulangi kembali !',
                );
            }

        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
        );
    }

    echo json_encode($response);

?>
