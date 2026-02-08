<?php session_start(); ?>
<div id="LihatBuktiDiv">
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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 

    if($NilaiValidasi == 1){
        $IdProjectDefault_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostCreditNote']));
        $FotoBuktiUpahCnDt_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['FotoBuktiUpahCnDt_FormPostCreditNote'])); 
       
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                        $imageUploadPath_2 = "UploadFile/Project/Upah/$IdProjectDefault_FormPostCreditNote/$FotoBuktiUpahCnDt_FormPostCreditNote";
                        $fileType_2 = pathinfo($imageUploadPath_2, PATHINFO_EXTENSION);
                    
                        if ($fileType_2 == 'pdf') {
                            ?>
                                <embed type="application/pdf" src="UploadFile/Project/Upah/<?php echo $IdProjectDefault_FormPostCreditNote; ?>/<?php echo $FotoBuktiUpahCnDt_FormPostCreditNote; ?>" class="col-sm" height="400px"></embed>
                            <?php
                        } 
                        else {
                            ?>
                                <img src="UploadFile/Project/Upah/<?php echo $IdProjectDefault_FormPostCreditNote; ?>/<?php echo $FotoBuktiUpahCnDt_FormPostCreditNote; ?>" width="100%">
                            <?php
                        }


                    ?>

                </div>
            </div>

            
        <?php
    }
?>
</div>