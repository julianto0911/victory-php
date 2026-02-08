<?php session_start(); ?>
<div id='DetailControllerDiv'>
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    if($NilaiValidasi =='1'){
        $InvoiceTo_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['InvoiceTo_FormAddInv']));
        $TypeTransaksi_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransaksi_FormAddInv']));
        $IdProject_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddInv']));
        $IdInv_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['IdInv_FormAddInv']));
        $NoReferensi_FormAddInv = mysqli_real_escape_string($koneksi, trim($_POST['NoReferensi_FormAddInv']));


        if($TypeTransaksi_FormAddInv == 'WIR'){
            //claim progress
            include('DetailFrom_WIR.php');
        }



        /*
        echo 'InvoiceTo_FormAddInv = '.$InvoiceTo_FormAddInv.'<br>';
        echo 'TypeTransaksi_FormAddInv = '.$TypeTransaksi_FormAddInv.'<br>';
        echo 'IdProject_FormAddInv = '.$IdProject_FormAddInv.'<br>';
        echo 'IdInv_FormAddInv = '.$IdInv_FormAddInv.'<br>';
        echo 'NilaiValidasi = '.$NilaiValidasi.'<br>';
        */
    }
    

    
    
?>
</div>

