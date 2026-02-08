<?php
if (!in_array('147_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $LastIdShift = $_GET['detail_3'];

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

    /*
echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
echo 'LastIdShift = ' . $LastIdShift . '<br>';
echo 'TabWindow = ' . $TabWindow . '<br>';
*/

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=$LastId = mysqli_insert_id($koneksi);, initial-scale=1.0">
        <title>Shift Assignment <?php echo $LastIdShift; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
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
                            <small>Shift Assignment</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color: inherit;'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media.php?page=a100">Payroll</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow); ?>">Shift Assignment</a></li>
                            <li class=" breadcrumb-item active"><?php echo $LastIdShift; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php
                //selected worker
                require_once "Form_AddSingleSw.php";
                require_once "Form_DelSw.php";
                require_once "Form_AddGroupSw.php";
                ?>


                <form method="POST" action="Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Save_index.php" autocomplete="off">
                    <input type="text" id="IdProjectDefaultDetail_view" value="<?php echo $IdProjectDefault; ?>" readonly name="IdProjectDefaultDetail_view" hidden>
                    <input type="text" id="NmProjectDefaultDetail_view" value="<?php echo $NmProject; ?>" name="NmProjectDefaultDetail_view" hidden>
                    <input type="text" id="LastId_view" value="<?php echo $LastIdShift; ?>" readonly name="LastId_view" hidden>
                    <input type="text" id="TabWindow_view" value="<?php echo $TabWindow; ?>" readonly name="TabWindow_view" hidden>

                    <div id="view">
                        <?php include "view_DetailShiftAssign.php"; ?>
                    </div>
                </form>

            </div>

            <script src="Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Ajax_DetailShiftAssign.js"></script>
        </section>




    </body>

    </html>
<?php
}
