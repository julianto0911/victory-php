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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelEmp'])); 

    //kontent
    $IdEmp_FormDelEmp = mysqli_real_escape_string($koneksi, trim($_POST['IdEmp_FormDelEmp'])); 
    $NmEmp_FormDelEmp = mysqli_real_escape_string($koneksi, trim($_POST['NmEmp_FormDelEmp'])); 

    if(isset($_POST['CheckDulu'])){
        if($IdProjectDefault != '' AND $IdEmp_FormDelEmp != '' AND $NmEmp_FormDelEmp != ''){
            //cek status 
            $q3 = mysqli_query($koneksi,"SELECT
                                            StatusInputan
                                        FROM
                                            payroll_ms_employee
                                        WHERE
                                            IdEmployee = '".$IdEmp_FormDelEmp."' AND
                                            IdProject = '".$IdProjectDefault."'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $StatusInputan = $data_q3['StatusInputan'];

            if($StatusInputan == 'a'){
                $q4 = mysqli_query($koneksi,"DELETE FROM
                                                    payroll_ms_employee
                                                WHERE
                                                    IdEmployee = '".$IdEmp_FormDelEmp."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    StatusInputan = 'a'
                                            ");

                $q5 = mysqli_query($koneksi,"DELETE FROM
                                                    payroll_ms_employee_tax
                                                WHERE
                                                    IdEmployee = '".$IdEmp_FormDelEmp."' AND
                                                    StatusInputan = 'a'
                                            ");

                $q6 = mysqli_query($koneksi,"DELETE FROM
                                                    payroll_ms_employee_job
                                                WHERE
                                                    IdEmployee = '".$IdEmp_FormDelEmp."' AND
                                                    StatusInputan = 'a'
                                            ");

                if($q4 and $q5 and $q6){
                    //pass all
                    ob_start();
                    include "../View_Draft.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Data Primary, Data Tax & Data Job Desc # <quote class="text-warning"> '.$IdEmp_FormDelEmp.' ['.$NmEmp_FormDelEmp.'] </quote> berhasil dihapus',
                        'html' => $html
                    ); 

                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silahkan ulangi kembali !',
                    );
                }
                
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete employee gagal karena status sudah berubah !',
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
