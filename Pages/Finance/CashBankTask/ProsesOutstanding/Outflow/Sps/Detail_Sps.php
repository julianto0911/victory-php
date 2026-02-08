<?php session_start(); ?>
<div id="Detail_Sps_div">  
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
    

    $NilaiValidasi_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSps'])); 
    
    if($NilaiValidasi_FormSps == 1){
        $TypeTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSps'])); 
        $IdProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSps'])); 
        $IdSpkSubkonHd_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormSps'])); 
        $NmProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSps'])); 
        $IdLawanTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSps'])); 

        $TotalDibayar_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TotalDibayar_FormSps'])); 
        $JumlahPembayaran_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormSps'])); 
        $SisaPembayaran_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['SisaPembayaran_FormSps'])); 

        



    }
