<!DOCTYPE html>
<?php

if (!in_array('136_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProjectDefault = $_GET['detail_1'];

    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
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


    //$Link = "http://192.168.1.9:8080/VictoryUtamaKarya/Pages/Payroll/PayrollPerProject/SelfRegistration/index?7639815cfdc9dc3c9a6ecf4504871fdb";
    //$Link = "http://192.168.5.234:8080/VictoryUtamaKarya/Pages/Payroll/PayrollPerProject/SelfRegistration/index?7639815cfdc9dc3c9a6ecf4504871fdb";
    $Link = "https://victorygroup.my.id/VictoryUtamaKarya/Pages/Payroll/PayrollPerProject/SelfRegistration/index?" . ('detail_1=' . $IdProjectDefault);

?>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Self Registration</title>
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
                            <small>Employee Master Data</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none;'>Payroll</a></li>
                            <li class="breadcrumb-item"><a href='?page=a100' style='text-decoration: none;'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>' style='text-decoration: none;'><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active">Self Registration</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row text-center">
                    <div class="col-sm">
                        <img src="Library/Barcode/barcode.php?s=qrl&d=<?php echo $Link; ?>" style="width: 300px;">
                    </div>
                </div>

                <br><br>

                <div class="row text-center">
                    <div class="col-sm">
                        <a href="Pages/Payroll/PayrollPerProject/SelfRegistration/BarcodeRegister?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-app bg-warning btn-lg" target="_blank"><i class="fas fa-barcode"></i> QR Code</a>
                        <a href="Pages/Payroll/PayrollPerProject/SelfRegistration/index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-app bg-success" target="_blank"><i class="fas fa-users"></i> Start Here</a>
                    </div>
                </div>

            </div>
        </section>

    </body>

    </html>
<?php
}
?>