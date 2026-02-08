<?php
if (!in_array('149_y', $ValidasiAccess)) {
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
    $LastIdPay = $_GET['detail_3'];

    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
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
        include('Function/TglBulanTahun.php');
        include('Function/TglFinger.php');
        include('Function/hitungPeriodeGaji.php');


?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Payroll ID <?php echo $LastIdPay; ?></title>
        </head>

        <body>
            <!-- HEADER -->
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
                                <small>Payroll Proccessing</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color: inherit;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow); ?>">Payroll Management</a></li>
                                <li class=" breadcrumb-item active"><?php echo $LastIdPay; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CONTENT -->
            <section class="content">
                <div class="container-fluid">
                    <?php
                    //selected worker
                    require_once "Form_AddImport.php";
                    require_once "Form_DelImport.php";
                    require_once "Form_DelResult.php";

                    require_once "Form_AddQr.php";

                    //special date
                    require_once "Form_AddSpeDate.php";
                    require_once "Form_EditSpeDate.php";
                    require_once "Form_DelSpeDate.php";

                    //Loan
                    require_once "Form_AddLoan.php";
                    require_once "Form_DelAllLoan.php";
                    require_once "Form_DelLoanSat.php";
                    ?>

                    <form method="POST" action="Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_AllDetail.php" autocomplete="off">
                        <input type="text" id="IdProjectDefaultDetail_view" value="<?php echo $IdProjectDefault; ?>" readonly name="IdProjectDefaultDetail_view" hidden>
                        <input type="text" id="NmProjectDefaultDetail_view" value="<?php echo $NmProject; ?>" name="NmProjectDefaultDetail_view" hidden>
                        <input type="text" id="LastIdPay_view" value="<?php echo $LastIdPay; ?>" readonly name="LastIdPay_view" hidden>
                        <input type="text" id="TabWindow_view" value="<?php echo $TabWindow; ?>" readonly name="TabWindow_view" hidden>

                        <div id="view">
                            <?php include "view_DetailPayroll.php"; ?>
                        </div>
                    </form>

                </div>

                <script src="Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Ajax_DetailPayroll.js"></script>
            </section>


        </body>

        </html>

<?php

    }
}
