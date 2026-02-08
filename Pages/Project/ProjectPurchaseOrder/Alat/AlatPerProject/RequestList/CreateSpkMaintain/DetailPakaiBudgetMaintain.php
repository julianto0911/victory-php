<?php session_start(); ?>
<div id="DetailPakaiBudgetMaintainDiv">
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

    $PakaiBudgeting_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['PakaiBudgeting_FormAddSpkBeli']));
    $IdProjectDefault_AddDraftSubcon = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSpkBeli']));

    if ($PakaiBudgeting_FormAdd == 'y') {
    ?>

        <div class="form-group">
            <select class="form-control form-control-sm" id="IdTrRapHd_FormAddSpkMaintain" required>
                <option value="" selected disabled>Pilih Budget/Contract</option>
                <?php
                $q2 = mysqli_query($koneksi, "SELECT 
                                                                                tr_project_rap_hd.IdTrRapHd,
                                                                                tr_project_rap_hd.KetTrRapHd
                                                                            FROM 
                                                                                tr_project_rap_hd
                                                                            WHERE 
                                                                                tr_project_rap_hd.IdProject AND
                                                                                StatusTrRapHd = 'd' AND
                                                                                IdProject = '" . $IdProjectDefault_AddDraftSubcon . "'
                                                                        ");

                while ($data_q2 = mysqli_fetch_array($q2)) {
                    $IdTrRapHd = $data_q2['IdTrRapHd'];
                    $KetTrRapHd = $data_q2['KetTrRapHd'];
                    echo "<option value=" . $IdTrRapHd . ">" . $IdTrRapHd . ' - ' . $KetTrRapHd . "</option>";
                }
                ?>
            </select>
        </div>

    <?php
    } else {
        echo 'You dont have to choose budgeting document';

    ?>
        <input type="text" id="IdTrRapHd_FormAddSpkMaintain" value="NoRap" hidden>
    <?php
    }




    ?>
</div>