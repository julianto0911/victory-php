<?php   
if (false) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
     
    

    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $TabDpo = $_GET['detail_3'];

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
                                    tr_project.IdProject = '" . $IdProject . "' AND
                                    tr_project.IdProject = tr_project_setting.IdProject
                            ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];

    $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
    $PakaiRap = $data_q1['PakaiRap'];

    //telegram
    $TelegramNotif = $data_q1['TelegramNotif'];


    //ambil data 1 bulan kebelakang yang masih
    $TglTerakhir = date('Y-m-d', strtotime("-360 day", strtotime(date("Y-m-d"))));

    //echo 'TglTerakhir = '.$TglTerakhir.'<br>';




    if (!in_array($IdProject, $IdProjectAccess)) {
    ?>
        <div class="error-content">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You have no project to view.</h3>

            <p>
                If you are team member of any project, Please contact your team leader immediately.
            </p>
        </div>
    <?php
    } else {
    ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>PO | <?php echo $NmProject; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                MATERIAL
                                <small>Dashboard</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:aqua'>Project</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J000" style='text-decoration: none; color:aqua'>PO Monitoring</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <?php
                    //DO
                    require_once 'Do/Form_AddNewRequest.php';
                    require_once 'Do/Form_SubmitReqPo.php';
                    require_once 'Do/Form_UnsubmitReqPo.php';
                    require_once 'Do/Form_ApprReqPo.php';
                    require_once 'Do/Form_DeleteReqPo.php';
                    require_once 'Do/Form_EditReqPo.php';

                    //komparasi harga
                    require_once 'Komparasi/Form_KomparasiHarga.php';
                    require_once 'Komparasi/Form_DelKomHarga.php';
                    require_once 'Komparasi/Form_RejectOrder.php';

                    //purchase Order
                    require_once 'Po/Form_AddPo.php';
                    require_once 'Po/Form_DeletePo.php';
                    require_once 'Po/Form_PostPo.php';
                    require_once 'Po/Form_ApprovePo.php';

                    //PO RETUR
                    require_once 'PoReturn/Form_AddRtr.php';

                    //DIRECT PO
                    require_once 'DirectPo/Form_AddTanggal.php';
                    require_once 'DirectPo/Kalender/Form_DelKalender.php';
                    require_once 'DirectPo/Kalender/Reimburse/Form_AddReim.php';
                    require_once 'DirectPo/Kalender/Reimburse/Form_SubmitReim.php';
                    require_once 'DirectPo/Kalender/Reimburse/Form_DelReim.php';

                    //SALES
                    require_once 'Sales/Form_AddSales.php';


                    ?>

                    <div id="view"><?php include "View_HoPoDet.php"; ?></div>

                    <input type="number" id="IdProject_Default" value="<?php echo $IdProject; ?>" readonly hidden>
                    <input type="text" id="NmProject_Default" value="<?php echo $NmProject; ?>" readonly hidden>
                    <input type="text" id="PakaiRapDefault" value="<?php echo $PakaiRap; ?>" readonly hidden>
                </div>

                <script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Ajax_HoPoDet.js"></script>
            </section>
        </body>

        </html>
<?php
    }
}
?>