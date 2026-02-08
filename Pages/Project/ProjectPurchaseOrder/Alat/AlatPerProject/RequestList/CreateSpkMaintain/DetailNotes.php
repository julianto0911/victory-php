<?php session_start(); ?>
<div id="DetailNotesDiv">
    <?php
    date_default_timezone_set('Asia/Jakarta');
    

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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/NotifTelegramVuk.php');

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == '1') {
        $IdAlatReqDt_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormAddSpkSewa']));
        $IdProjectDefault_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSpkSewa']));

        $q1 = mysqli_query($koneksi, "SELECT
                                            NoteHo 
                                        FROM
                                            tr_alat_req_dt
                                        WHERE
                                            IdProject = '" . $IdProjectDefault_FormAddSpkSewa . "' AND
                                            IdAlatReqDt = '" . $IdAlatReqDt_FormAddSpkSewa . "' 
                                        ");
        $data_q1 = mysqli_fetch_array($q1);
        $NoteHo = $data_q1['NoteHo'];

    ?>
        <div class="card border border-success">
            <div class="card-body">
                <?php echo $NoteHo; ?>
            </div>
        </div>


    <?php









    }






    ?>
</div>