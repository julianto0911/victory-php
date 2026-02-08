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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditBank'])); 

    //content
    $IdEmp_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['IdEmp_FormEditBank'])); 
    $NmEmp_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NmEmp_FormEditBank'])); 
    $IdBankUmum_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['IdBankUmum_FormEditBank'])); 
    $NoRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NoRekening_FormEditBank'])); 
    $NmRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NmRekening_FormEditBank'])); 
    $NmCabang_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['NmCabang_FormEditBank'])); 
    $CatRekening_FormEditBank = mysqli_real_escape_string($koneksi, trim($_POST['CatRekening_FormEditBank'])); 

    $IdEmpBank = mysqli_real_escape_string($koneksi, trim($_POST['IdEmpBank1_FormEditBank'])); 

    //cek sttaais input payroll_ms_employee_bank == a
    $q1 = mysqli_query($koneksi,"SELECT
                                        StatusInputan AS StatusInputanBank
                                    FROM
                                        payroll_ms_employee_bank
                                    WHERE
                                        IdEmployee = '".$IdEmp_FormEditBank."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        IdEmpBank = '".$IdEmpBank."'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusInputanBank = $data_q1['StatusInputanBank'];

    /*
    echo 'IdEmp_FormEditBank = '.$IdEmp_FormEditBank.'<br>';
    echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    echo 'IdEmpBank = '.$IdEmpBank.'<br>';
    echo 'StatusInputanBank = '.$StatusInputanBank.'<br>';
    */

    if($StatusInputanBank == 'a'){
        //update payroll_ms_employee_bank
        $q2 = mysqli_query($koneksi,"UPDATE
                                        payroll_ms_employee_bank
                                    SET
                                        IdBankUmum = '".$IdBankUmum_FormEditBank."',
                                        NoRekening = '".$NoRekening_FormEditBank."',
                                        NmRekening = '".$NmRekening_FormEditBank."',
                                        NmCabang = '".$NmCabang_FormEditBank."',
                                        CatCabang = '".$CatRekening_FormEditBank."',
                                        LastUpdateBy = '".$UserId."',
                                        LastUpdateDate = now()
                                    WHERE
                                        IdEmpBank = '".$IdEmpBank."' AND
                                        IdProject  = '".$IdProjectDefault."' AND
                                        StatusInputan  = 'a' 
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
                            Data Bank #  <quote class="text-warning"> '.$IdEmp_FormEditBank.' ['.$NmEmp_FormEditBank.'] </quote> berhasil diupdate',
                'html' => $html
            );  
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Update data gagal silahkan ulangi kembali !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Update data gagal karena status sudah berubah !',
        );
    }

    echo json_encode($response);

?>