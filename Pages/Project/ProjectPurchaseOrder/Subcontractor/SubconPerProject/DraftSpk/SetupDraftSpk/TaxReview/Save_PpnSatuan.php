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
    
    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/NotifTelegramTest.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));
    $IdSpkSubkonDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt']));
    $IdSubkonKompDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSubkonKompDt']));

    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd']));
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault']));
    
    //echo '$IdPpn = '.$IdPpn.'<br>';

    if($IdPpn != '' AND $IdSpkSubkonDt != '' AND $IdSubkonKompDt != '' AND $IdTaskHd != '' AND $IdDraftHd != '' AND $IdProjectDefault != ''){
        //MEGECEK STATUS  tr_spk_subkon_hd == u
            $q0 = mysqli_query($koneksi,"SELECT
                                            StatusSubkonHd
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            KdMsCoaProjectHd = '3'
                                        ");
            $data_q0 = mysqli_fetch_assoc($q0);
            $StatusSubkonHd = $data_q0['StatusSubkonHd'];

            if($StatusSubkonHd == 'u'){
                $q1 = mysqli_query($koneksi,"UPDATE
                                                    tr_subkon_komp_dt
                                                SET 
                                                    IdPpn = '".$IdPpn."',
                                                    TaxBy = '".$UserId."',
                                                    TaxDate = now()
                                                WHERE
                                                    IdSubkonKompDt = '".$IdSubkonKompDt."' AND
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdSpkSubkonDt = '".$IdSpkSubkonDt."' AND
                                                    StatusSubkonKompDt = 'a'
                                            ");

                
            }
            else {
                echo '<quote class="text-warning"> Silahkan transaksikan melalui task </quote>';
            }
    }
    else {
        echo '<quote class="text-warning"> error, Please refresh this page</quote>';
    }
?>







    