<?php session_start(); ?>
<div id='DetailtaskidDiv'>
    <?php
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/CompressImage.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdDivTujuan_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['IdDivTujuan_FormAddTask'])); 
    $IdProjectDefault_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddTask'])); 
    $IdSpkSubkonHd_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormAddTask'])); 

    $q100 = mysqli_query($koneksi,"SELECT
                                        DocToPay
                                    FROM
                                        tr_subkon_komp_hd
                                    WHERE
                                        IdSpkSubkonHd = '".$IdSpkSubkonHd_FormAddTask."' AND
                                        StatusSubkonKompHd  = 'b'
                                ");
    $data_q100 = mysqli_fetch_assoc($q100);
    $DocToPay = $data_q100['DocToPay'];

    //echo 'DocToPay = '.$DocToPay;


    ?>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <quote class="text-warning">
                        NOTE : <br>
                        <li> Pembayaran akan dilakukan setelah <?php echo $DocToPay; ?> hari sejak task ini disubmit jika document telah lengkap dan jelas. </li>
                        <li> Finance dapat menolak task anda, dan perhitungan <?php echo $DocToPay; ?> hari akan dihitung per task baru dibuat. bukan dari task ini. </li>
                        <li> Silahkan upload Document pendukung  pada tab documentation. </li>
                    </quote>
                </div>
            </div>
        </div>




    <?php

    if($IdDivTujuan_FormAddTask == '2'){
        ?>
            <input type = 'number' id="IdJabatanTujuan"  readonly value="100" hidden> <!-- all staff-->
        <?php
    }
?>
</div>