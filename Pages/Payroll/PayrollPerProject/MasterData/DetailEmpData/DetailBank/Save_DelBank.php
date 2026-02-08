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
    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormDelBank'])); 
    $NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormDelBank'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelBank'])); 
    $TabWindow = 5;

    $IdEmpBank_FormDelBank = mysqli_real_escape_string($koneksi, trim($_POST['IdEmpBank_FormDelBank'])); 
    $NoRekening_FormDelBank = mysqli_real_escape_string($koneksi, trim($_POST['NoRekening_FormDelBank'])); 
    $NmRekening_FormDelBank = mysqli_real_escape_string($koneksi, trim($_POST['NmRekening_FormDelBank'])); 

    if($IdEmployee != '' AND $IdEmpBank_FormDelBank != ''){
        //cek statusinputan pada payroll_ms_employee == b
        $q2 = mysqli_query($koneksi,"SELECT
                                            StatusInputan as StatusInputanCekBank
                                        FROM
                                            payroll_ms_employee
                                        WHERE
                                            IdEmployee = '".$IdEmployee."'
                                        ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $StatusInputanCekBank = $data_q2['StatusInputanCekBank'];

        if($StatusInputanCekBank == 'b'){
            //delete payroll_ms_employee_bank 
            $q3 = mysqli_query($koneksi,"DELETE FROM
                                            payroll_ms_employee_bank
                                        WHERE
                                            IdEmpBank = '".$IdEmpBank_FormDelBank."' AND
                                            IdEmployee  = '".$IdEmployee."'
                                        ");
            if($q3){
                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                ob_end_clean();
                                        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Bank Account No '.$NoRekening_FormDelBank.'  berhasil dihapus !',
                     'html' => $html
                ); 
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