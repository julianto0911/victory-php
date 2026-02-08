<?php
if (!in_array('155_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $IdEmpLoan = $_GET['detail_2'];

    include('Function/TglBulanTahun.php');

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

        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_employee_loan.IdEmployee,
                                            payroll_ms_employee.NmEmployee
                                        FROM
                                            tr_employee_loan
                                            JOIN payroll_ms_employee ON tr_employee_loan.IdEmployee = payroll_ms_employee.IdEmployee
                                        WHERE
                                            tr_employee_loan.IdEmpLoan = '$IdEmpLoan'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdEmployee = $data_q2['IdEmployee'];
        $NmEmployee = $data_q2['NmEmployee'];


?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Loan | <?php echo $NmEmployee; ?></title>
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
                                <small>Employee Loan</small><br>
                            </h4>
                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color: inherit;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color: inherit;' href="media?page=a700&<?php echo ('detail_1=' . $IdProjectDefault); ?>">loan Management</a></li>
                                <li class=" breadcrumb-item active"><?php echo $NmEmployee; ?></li>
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
                    require_once "Form_AddLoan.php";
                    require_once "Form_SubmitLoan.php";
                    require_once "Form_PostingLoan.php";
                    require_once "Form_ApproveLoan.php";

                    require_once "Form_DelLoan.php";
                    require_once "Form_UnsubmitLoan.php";
                    ?>


                    <input type="text" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly name="IdProjectDefault_view" hidden readonly>
                    <input type="number" id="IdEmpLoan_view" value="<?php echo $IdEmpLoan; ?>" readonly name="IdEmpLoan_view" hidden readonly>
                    <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProject; ?>" readonly name="NmProjectDefault_view" hidden readonly>
                    <input type="text" id="IdEmployee_view" value="<?php echo $IdEmployee; ?>" readonly name="IdEmployee_view" hidden readonly>
                    <input type="text" id="NmEmployee_view" value="<?php echo $NmEmployee; ?>" readonly name="NmEmployee_view" hidden readonly>

                    <div id="view"><?php include "View_DetailLoan.php"; ?></div>

                </div>

                <script src="Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Ajax_DetailLoan.js"></script>
            </section>


        </body>

        </html>




<?php
    }
}
