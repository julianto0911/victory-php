<?php session_start(); ?>
<div id="Detail_UtamaPpo_div">    
   <?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormPpo'])); 

    
    if($NilaiValidasi_FormPpo == 1){
        $TypeTrans_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormPpo'])); 
        $IdProject_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPpo'])); 
        $IdPrelimReqHd_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormPpo'])); 
        $NmProject_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormPpo'])); 
        $IdLawanTrans_FormPpo = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormPpo'])); 








        

        echo 'NilaiValidasi_FormPpo = '.$NilaiValidasi_FormPpo.'<br>';
        echo 'TypeTrans_FormPpo = '.$TypeTrans_FormPpo.'<br>';
        echo 'IdProject_FormPpo = '.$IdProject_FormPpo.'<br>';
        echo 'IdPrelimReqHd_FormPpo = '.$IdPrelimReqHd_FormPpo.'<br>';
        echo 'NmProject_FormPpo = '.$NmProject_FormPpo.'<br>';
        echo 'IdLawanTrans_FormPpo = '.$IdLawanTrans_FormPpo.'<br>';



    }
    ?>
</div>