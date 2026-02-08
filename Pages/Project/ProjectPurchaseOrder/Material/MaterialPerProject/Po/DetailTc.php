<?php session_start(); ?>
<div id="DetailItems_div">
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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi_DetailTc = trim($_POST['NilaiValidasi_DetailTc']);
    if ($NilaiValidasi_DetailTc == 1) {
        $IdPoHd_DetailTc = trim($_POST['IdPoHd_DetailTc']);

        //echo 'IdPoHd_DetailTc = ' . $IdPoHd_DetailTc . '<br>';

        $no = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                            ms_term_condition_dt.NmTermCondDt
                                        from
                                            ms_term_condition_dt,
                                            tr_spk_material_tc
                                        WHERE
                                            ms_term_condition_dt.IdTermCondDt = tr_spk_material_tc.IdTermCondDt and
                                            tr_spk_material_tc.IdPoMaterialHd = '" . $IdPoHd_DetailTc . "'
                                        ");

        while ($data_q1 = mysqli_fetch_array($q1)) {
            $NmTermCondDt = $data_q1['NmTermCondDt'];

    ?>

            <div class="row">
                <div class="col-sm-1">
                    <li><?php echo $no; ?>.
                </div>
                <div class="col-sm">
                    <?php echo $NmTermCondDt; ?></li>
                </div>
            </div>

    <?php
            $no++;
        }
    }





    ?>
    <br>
</div>