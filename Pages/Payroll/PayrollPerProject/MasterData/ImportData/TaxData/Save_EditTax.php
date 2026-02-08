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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditTax'])); 

    //kontent
    $IdEmp_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['IdEmp_FormEditTax'])); 
    $NmTax_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['NmTax_FormEditTax'])); 
    $IdSubjectPajak_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['IdSubjectPajak_FormEditTax'])); 
    $IdStatusPtkp_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['IdStatusPtkp_FormEditTax'])); 
    $Npwp_FormEditTax = mysqli_real_escape_string($koneksi, trim($_POST['Npwp_FormEditTax'])); 


    if($IdProjectDefault != '' AND $IdEmp_FormEditTax != '' AND $NmTax_FormEditTax != '' AND $IdSubjectPajak_FormEditTax != '' AND $IdStatusPtkp_FormEditTax != ''){
        if($Npwp_FormEditTax != ''){
            $q1 = mysqli_query($koneksi,"SELECT
                                            IdEmployee AS IdEmployeeDbaCekTax
                                        FROM
                                            payroll_ms_employee_tax
                                        WHERE
                                            Npwp = '".$Npwp_FormEditTax."'
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if($ada_q1 <=1){
                $LanjutNpwp = 'Oke';
            }
            else {
                $LanjutNpwp = 'NotOke';
            }
        }
        else {
            $LanjutNpwp = 'Oke';
        }

        if($LanjutNpwp == 'Oke'){
            //update database
            $q2 = mysqli_query($koneksi,"UPDATE
                                                payroll_ms_employee_tax
                                            SET
                                                IdStatusPtkp = '".$IdStatusPtkp_FormEditTax."',
                                                IdSubjectPajak = '".$IdSubjectPajak_FormEditTax."',
                                                Npwp = '".$Npwp_FormEditTax."',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            where
                                                StatusInputan = 'a' AND
                                                IdEmployee  = '".$IdEmp_FormEditTax."' 
                                        ");

            if($q2){
                //pass all
                ob_start();
                include "../View_Draft.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Data Tax #  <quote class="text-warning"> '.$IdEmp_FormEditTax.' ['.$NmTax_FormEditTax.'] </quote> berhasil diupdate',
                    'html' => $html
                ); 
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> NPWP sudah pernah dipakai !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }

    echo json_encode($response);

?>

