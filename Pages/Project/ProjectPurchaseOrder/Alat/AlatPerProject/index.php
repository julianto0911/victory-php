<?php
if (!in_array('22_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdProjectDefault = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];

    //echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
    //echo 'TabWindow = ' . $TabWindow . '<br>';

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.PakaiKomparasiHarga,
                                        tr_project_setting.TelegramNotif,
                                        tr_project_setting.PakaiRap
                                    FROM
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_project.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_project.IdProject = tr_project_setting.IdProject
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];

    $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
    $PakaiRap = $data_q1['PakaiRap'];

    //telegram
    $TelegramNotif = $data_q1['TelegramNotif'];




    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>ALAT | <?php echo $NmProject; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        </head>

        <tbody>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                ALAT
                                <small>Dashboard</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a href="media?page=c301" style='text-decoration: none; color:aqua'>Alat Dashboard</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <?php
                    //=========================================================== DO
                    //create do
                    require_once 'Request/Form_AddReqAlat.php';
                    require_once 'Request/Form_ApproveReqAlat.php';
                    require_once 'Request/Form_DelReqAlat.php';
                    //================================================== COMPARASION
                    //Note
                    include 'RequestList/NoteHo/Form_AddNoteHo.php';
                    include 'RequestList/NoteHo/Form_EditNoteHo.php';
                    include 'RequestList/NoteHo/Form_DelNoteHo.php';
                    //reject back to project
                    include 'RequestList/RejectBackToProject/Form_RejectHoAlat.php';
                    //komparasi harga
                    include 'RequestList/KomparasiHarga/Form_KompAlat.php';
                    include 'RequestList/KomparasiHarga/Form_DelKompAlat.php';
                    //crate spk beli
                    include 'RequestList/CreateSpkBeli/Form_AddSpkBeli.php';
                    include 'RequestList/CreateSpkBeli/Form_DelBeli.php';
                    //Create spk sewa
                    include 'RequestList/CreateSpkSewa/Form_AddSpkSewa.php';
                    include 'RequestList/CreateSpkSewa/Form_DelSewa.php';
                    //Create spk maintain
                    include 'RequestList/CreateSpkMaintain/Form_AddSpkMaintain.php';
                    include 'RequestList/CreateSpkMaintain/Form_DelMaintain.php';

                    //================================================== RETUR
                    require_once 'SpkReturn/Form_AddSpkRtr.php';
                    require_once 'SpkReturn/Form_DelRtr.php';
                    require_once 'SpkReturn/Form_ApproveRtr.php';
                    require_once 'SpkReturn/Form_ViewRtr.php';

                    ?>


                    <div id="view"><?php include "ViewAlatPerProject.php"; ?></div>
                </div>

                <input type="number" id="IdProject_Default" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                <input type="text" id="NmProject_Default" value="<?php echo $NmProject; ?>" readonly hidden>
                <input type="text" id="PakaiRapDefault" value="<?php echo $PakaiRap; ?>" readonly hidden>
                <input type="text" id="TelegramNotif_Default" value="<?php echo $TelegramNotif; ?>" readonly hidden>

                <script src="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Ajax_AlatPerProject.js"></script>
            </section>
        </tbody>

        </html>

<?php
    }
}
