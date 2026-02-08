<?php
if (!in_array('145_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $LastId = $_GET['detail_3'];

    $q1 = mysqli_query($koneksi, "SELECT 
                                    tr_project.NmProject,
                                    tr_project.AlmtProject,
                                    tr_project_setting.TelegramNotif
                                FROM 
                                    tr_project,
                                    tr_project_setting
                                WHERE 
                                    tr_project.IdProject = tr_project_setting.IdProject AND
                                    tr_project.IdProject = '" . $IdProjectDefault . "'
                                ");

    $data_q1 = mysqli_fetch_array($q1);

    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];

    include('Function/DatePendek.php');
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=$LastId = mysqli_insert_id($koneksi);, initial-scale=1.0">
        <title>Overtime Request ID <?php echo $LastId; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <!-- Overlay loading 
        <div id="loadingOverlay" style="
                                    display: none;
                                    position: fixed;
                                    z-index: 9999;
                                    top: 0; left: 0;
                                    width: 100%; height: 100%;
                                    background-color: rgba(0,0,0,0.5);
                                    text-align: center;
                                    color: white;
                                    font-size: 1.5em;
                                    padding-top: 20%;
                                ">
            <div>Loading... Please Wait</div>
        </div>
        -->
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
                            PAYROLL
                            <small>Transaction</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color: inherit;'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media.php?page=a100">Payroll</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a200&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2'); ?>">Transaction</a></li>
                            <li class=" breadcrumb-item active"><?php echo $LastId; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!--<div id="pesan-sukses" class="callout callout-success"></div>-->

                <form method="POST" action="Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/DetailTransaksi/Save_index.php" autocomplete="off" id="formTransaksi">
                    <input type="text" id="IdProjectDefaultDetail_view" value="<?php echo $IdProjectDefault; ?>" hidden readonly name="IdProjectDefaultDetail_view">
                    <input type="text" id="NmProjectDefaultDetail_view" value="<?php echo $NmProject; ?>" readonly hidden name="NmProjectDefaultDetail_view">
                    <input type="text" id="LastId_view" value="<?php echo $LastId; ?>" readonly hidden name="LastId_view">


                    <div id="">
                        <?php include "ViewDetailTransaksi.php"; ?>
                    </div>
                </form>

                <!--
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const form = document.getElementById("formTransaksi");
                        const overlay = document.getElementById("loadingOverlay");

                        form.addEventListener("submit", function() {
                            overlay.style.display = "block";
                        });
                    });
                </script>
                -->

            </div>

            <script src="Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/DetailTransaksi/Ajax_DetTransaksi.js"></script>

        </section>

    </body>

    </html>

<?php
}
?>