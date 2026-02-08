<?php

if (!in_array('77_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    include('Function/DatePendek.php');
    $IdEmployee = $_GET['detail_1'];
    $IdProjectDefault = $_GET['detail_2'];
    $NmEmployee = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];

    //echo 'IdEmployee = '.$IdEmployee.'<br>';
    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'TabWindow = '.$TabWindow.'<br>';


    //echo 'TabWindow = '.$TabWindow.'<br>';
    //echo 'IdProjectDefault = '.$IdProjectDefault ;

    //CEK EMPLOYEE CABANG AWAL DARI ID 
    //echo 'IdEmployee = ' . $IdEmployee . '<br>';
    $KodeAwal = substr($IdEmployee, 2, 4);
    //echo 'KodeAwal = ' . $KodeAwal . '<br>';
    $q300 = mysqli_query($koneksi, "SELECT
                                        IdProject AS IdProjectIdEmp,
                                        NmProject AS NmProjectIdEmp
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '" . $KodeAwal . "'
                                    ");
    $data_q300 = mysqli_fetch_assoc($q300);
    $IdProjectIdEmp = $data_q300['IdProjectIdEmp'];
    $NmProjectIdEmp = $data_q300['NmProjectIdEmp'];
    //echo 'IdProjectIdEmp = ' . $IdProjectIdEmp . '<br>';
    //echo 'NmProjectIdEmp = ' . $NmProjectIdEmp . '<br>';

    //cek project
    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
    ?>
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You are not a member of this project.</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    <?php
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

    ?>

        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title><?php echo $IdEmployee; ?> | <?php echo $NmEmployee; ?></title>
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
                                <?php echo $IdEmployee; ?>
                                <small><?php echo $NmEmployee; ?></small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Pending</a></li>
                                <li class="breadcrumb-item active"><?php echo $IdEmployee; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <?php
                    //document
                    include 'DetailDocument/Form_AddDoc.php';
                    include 'DetailDocument/Form_DelDoc.php';

                    //bank detail
                    include 'DetailBank/Form_AddBank.php';
                    include 'DetailBank/Form_EditBank.php';
                    include 'DetailBank/Form_DelBank.php';

                    //contact detail
                    include 'DetailContact/Form_AddContact.php';
                    include 'DetailContact/Form_EditContact.php';
                    include 'DetailContact/Form_DelContact.php';

                    //primary
                    include 'DetailPrimaryData/Form_EditPrimary.php';

                    //JOB DESK
                    include 'DetailJobDeskData/Form_EditJobDesk.php';

                    //TAX DATA
                    include 'DetailTaxData/Form_EditTax.php';
                    include 'DetailTaxData/Form_AddSplit.php';
                    include 'DetailTaxData/Form_EditSplit.php';
                    include 'DetailTaxData/Form_DelSplit.php';
                    include 'DetailTaxData/Form_AddDefaultSplit.php';

                    //SALARY
                    include 'DetailSalary/Form_EditSalary.php';
                    include 'DetailSalary/Form_DelSalary.php';
                    include 'DetailSalary/Form_AddAdditional.php';
                    include 'DetailSalary/Form_DelAdditional.php';
                    include 'DetailSalary/Form_EditAdditional.php';



                    //APPROVAL DATA draft ==> master
                    include 'Form_ApproveDetail.php';





                    ?>

                    <div id="pesan-sukses" class="callout callout-success"></div>


                    <div id="view"><?php include "View_DetailEmp.php"; ?></div>



                </div>

                <!-- doso -->

            </section>


            <script src="Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/Ajax_DetailEmp.js"></script>

        </tbody>

        </html>

<?php
    }
}
?>