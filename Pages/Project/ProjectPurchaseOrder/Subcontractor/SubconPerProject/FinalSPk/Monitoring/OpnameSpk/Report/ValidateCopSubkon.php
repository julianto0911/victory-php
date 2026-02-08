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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/CompressImage.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    $IdOpnameUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd'])); 

    if($NilaiValidasi == 1){
        
        $DppTagihan = mysqli_real_escape_string($koneksi, trim($_POST['DppTagihan'])); 
        $DppAdv = mysqli_real_escape_string($koneksi, trim($_POST['DppAdv'])); 
        $DppRetensi = mysqli_real_escape_string($koneksi, trim($_POST['DppRetensi'])); 
        $DppCn = mysqli_real_escape_string($koneksi, trim($_POST['DppCn'])); 
        $TotalPpn = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn'])); 
        $TotalPph = mysqli_real_escape_string($koneksi, trim($_POST['TotalPph'])); 
        $TotalUpahCop = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCop'])); 

        $BiayaLain = mysqli_real_escape_string($koneksi, trim($_POST['BiayaLain'])); 


        //insert tr_upah_cop
        $q1 = mysqli_query($koneksi,"INSERT INTO
                                        tr_subkon_cop
                                        (IdOpnameSubkonHd, IdSpkSubkonHd, DppProg, DppAdv, DppRetensi, DppCn, TotalPpn, TotalPph, BiayaLain, TotalCop, StatusSubkonCop, ValidateBy, ValidateDate)
                                        VALUES
                                        ('".$IdOpnameUpahHd."', '".$IdSpkUpahHd."', '".$DppTagihan."', '".$DppAdv."', '".$DppRetensi."', '".$DppCn."', '".$TotalPpn."', '".$TotalPph."', '".$BiayaLain."', '".$TotalUpahCop."', 'a', '".$UserId."', now())
                                    ");
        
        //echo '<div class="text-right"><quote class="text-success">Document Validated Successfully </quote></div><br>';
        echo"<script>window.alert ('Document Validated Successfully !'); window.location.reload()</script>";

    }
    else{
        $del_q1 = mysqli_query($koneksi,"DELETE FROM
                                            tr_subkon_cop
                                        WHERE
                                            IdOpnameSubkonHd = '".$IdOpnameUpahHd."' AND
                                            StatusSubkonCop = 'a'
                                        ");
        
        //echo '<div class="text-right"><quote class="text-danger">Document Not Validated</quote></div><br>';
        echo"<script>window.alert ('Document Invalidated Successfully !'); window.location.reload()</script>";
    }

    

?>