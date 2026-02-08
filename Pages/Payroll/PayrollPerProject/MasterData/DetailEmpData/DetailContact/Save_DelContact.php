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
    include('../../../../../../Function/CompressImage.php');

    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormDelContact'])); 
    $NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormDelContact'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelContact'])); 
    $TabWindow = 6;

    //content
    $IdPayrollContact_FormDelContact = mysqli_real_escape_string($koneksi, trim($_POST['IdPayrollContact_FormDelContact'])); 
    $NmConcactTipe_FormDelContact = mysqli_real_escape_string($koneksi, trim($_POST['NmConcactTipe_FormDelContact'])); 
    $NoContact_FormDelContact = mysqli_real_escape_string($koneksi, trim($_POST['NoContact_FormDelContact'])); 

    if($IdPayrollContact_FormDelContact != ''){
        //cek dulu StatusInputan payroll_ms_employee masih == b
        $q3 = mysqli_query($koneksi,"SELECT
                                        StatusInputan AS StatusInputan_CekContact
                                    FROM
                                        payroll_ms_employee
                                    where
                                        IdEmployee = '".$IdEmployee."'
                                    ");
        $data_q3= mysqli_fetch_assoc($q3);
        $StatusInputan_CekContact = $data_q3['StatusInputan_CekContact'];
        
        if($StatusInputan_CekContact == 'b'){
            //delete payroll_ms_employee_contact
            $q1 = mysqli_query($koneksi,"DELETE FROM
                                                payroll_ms_employee_contact
                                            WHERE
                                                IdPayrollContact = '".$IdPayrollContact_FormDelContact."' AND
                                                IdEmployee = '".$IdEmployee."'
                                        ");
            if($q1){
                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                        ob_end_clean();
                                        
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Delete Contact data '.$NmConcactTipe_FormDelContact.'('.$NoContact_FormDelContact.') berhasil.',
                                'html' => $html
                ); 
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete data contact gagal !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status employee sudah berubah. Data tidak dapat diupdate !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
          
    echo json_encode($response);

?>