<?php
ini_set('session.cookie_lifetime', 0);
session_start();
?>
<div id="AddDetail2Div">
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormAdd']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd']));
    $TypeTransfer = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransfer_FormAdd']));

    if ($IdEmployee == 'null' or $IdEmployee == '' or $IdEmployee == 'NULL') {
    ?>
        <div class="form-group row">
            <label for="Detail" class="col-sm col-form-label text-muted"></label>
            <div class="col-sm-9">
                <?php echo '<quote class = "text-warning"><i class="fa-solid fa-circle-info"></i> Please select employee first</quote>'; ?>
            </div>
        </div>
        <?php

    } else {
        //PINDAH CABANG
        if ($TypeTransfer == 1) {
        ?>
            <div class="form-group row">
                <label for="IdProjectTujuan_FormAdd" class="col-sm col-form-label text-muted"></label>
                <div class="col-sm-9">
                    <select class="form-control select2" id="IdProjectTujuan_FormAdd" required>
                        <option value="" hidden selected disabled>Pindah Ke Cabang</option>
                        <?php
                        //mengambil proyek yang tersedia
                        $q21 = mysqli_query($koneksi, "SELECT
                                                IdProject AS IdProjectTujuan,
                                                NmProject AS NmProjectTujuan
                                            FROM
                                                tr_project
                                            WHERE
                                                tr_project.StatusProject = 'a' AND
                                                IdProject != '" . $IdProjectDefault . "'
                                        ");

                        while ($data_q21 = mysqli_fetch_array($q21)) {
                            $IdProjectTujuan = $data_q21['IdProjectTujuan'];
                            $NmProjectTujuan = $data_q21['NmProjectTujuan'];
                            echo "<option value=" . $IdProjectTujuan . ">" . $IdProjectTujuan . ' - ' . $NmProjectTujuan . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <!-- select2 -->
            <script>
                $(function() {
                    $('.select2').select2({})
                })
            </script>
    <?php
        }
    }
    ?>
</div>