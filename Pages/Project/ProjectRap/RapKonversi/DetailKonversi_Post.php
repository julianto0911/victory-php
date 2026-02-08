<?php session_start(); ?>
<div id="DetailKonversiPost_div">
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    
    if($NilaiValidasi ==1){
        $IdTrRapHd_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormPost'])); 
        $IdProject_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPost']));
        $IdKonversi_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdKonversi_FormPost']));

        $NmMsCoaProjectHd_Asal_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['NmMsCoaProjectHd_Asal_FormPost']));
        $NmMsCoaProjectHd_Tujuan_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['NmMsCoaProjectHd_Tujuan_FormPost']));

        //mengambil data
        $q1 = mysqli_query($koneksi,"SELECT
                                            KdMsCoaProjectDt_Asal,
                                            KdMsCoaProjectDt_Tujuan,
                                            NilaiKonversi
                                        FROM
                                            tr_project_rap_konversi
                                        WHERE
                                            IdKonversi = '".$IdKonversi_FormPost."' AND
                                            IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                            IdProject = '".$IdProject_FormPost."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $KdMsCoaProjectDt_Asal = $data_q1['KdMsCoaProjectDt_Asal'];
        $KdMsCoaProjectDt_Tujuan = $data_q1['KdMsCoaProjectDt_Tujuan'];
        $NilaiKonversi = $data_q1['NilaiKonversi'];

        ?>
            <input type="text" value="<?php echo $KdMsCoaProjectDt_Asal; ?>" id="KdMsCoaProjectDt_Asal_FormPost" hidden>
            <input type="text" value="<?php echo $KdMsCoaProjectDt_Tujuan; ?>" id="KdMsCoaProjectDt_Tujuan_FormPost"  hidden>

        <?php
       include 'DetailKonversi_Post_Asal.php';
       include 'DetailKonversi_Post_Tujuan.php';
    }

?>
</div>