<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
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
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$Id_Header = $_GET['detail_1'];



if ($Id_Header) {
    $q000 = mysqli_query($koneksi, "SELECT
                                        tr_shiftassign_hd.IdProject AS IdProject_Hd,
                                        tr_project.NmProject AS NmProject_Hd,
                                        tr_shiftassign_hd.StatusShiftAssign AS StatusShiftAssign_Hd,
                                        tr_shiftassign_hd.IdShiftAssignHd AS IdShiftAssignHd_Hd,
                                        tr_shiftassign_hd.StartDate AS StartDate_Hd,
                                        tr_shiftassign_hd.IdSlot AS IdSlot_Hd,
                                        tr_timeslot.NmSlot AS NmSlot_Hd,
                                        tr_timeslot.StartSlot AS StartSlot_Hd,
                                        tr_timeslot.EndSlot AS EndSlot_Hd,
                                        tr_shiftassign_hd.LastUpdateBy,
                                        tr_shiftassign_hd.LastUpdateDate,
                                        tr_shiftassign_hd.ApproveBy,
                                        tr_shiftassign_hd.ApproveDate,
                                        tr_shiftassign_hd.DoneBy,
                                        tr_shiftassign_hd.DoneDate
                                    FROM
                                        tr_shiftassign_hd
                                        JOIN tr_project ON tr_shiftassign_hd.IdProject = tr_project.IdProject
                                        JOIN tr_timeslot ON tr_shiftassign_hd.IdSlot = tr_timeslot.IdSlot
                                    WHERE
                                        tr_shiftassign_hd.IdShiftAssign  = '$Id_Header'
                                ");
    $data_q000 = mysqli_fetch_assoc($q000);
    $IdProject_Hd = $data_q000['IdProject_Hd'];
    $NmProject_Hd = $data_q000['NmProject_Hd'];
    $StatusShiftAssign_Hd = $data_q000['StatusShiftAssign_Hd'];
    $IdShiftAssignHd_Hd = $data_q000['IdShiftAssignHd_Hd'];

    $StartDate_Hd = $data_q000['StartDate_Hd'];

    $IdSlot_Hd = $data_q000['IdSlot_Hd'];
    $NmSlot_Hd = $data_q000['NmSlot_Hd'];

    $StartSlot_Hd = $data_q000['StartSlot_Hd'];
    $EndSlot_Hd = $data_q000['EndSlot_Hd'];


    //signer input
    $LastUpdateBy  = $data_q000['LastUpdateBy'];
    $LastUpdateDate  = $data_q000['LastUpdateDate'];
    $PayInput = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $LastUpdateBy . "'
                                    ");
    $data_PayInput = mysqli_fetch_array($PayInput);
    $NamaYangInput = $data_PayInput['NamaYangInput'];
    $SignYangInput = $data_PayInput['SignYangInput'];


    //approve
    $ApproveBy  = $data_q000['ApproveBy'];
    $ApproveDate  = $data_q000['ApproveDate'];
    $ApprovePost = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangApprove,
                                            SignFile AS SignYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ApproveBy . "'
                                    ");
    $data_Approve = mysqli_fetch_array($ApprovePost);
    $NamaYangApprove = $data_Approve['NamaYangApprove'];
    $SignYangApprove = $data_Approve['SignYangApprove'];







?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Report PSA <?php echo $Id_Header; ?></title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

        <style>
            @media print {
                .table th {
                    background-color: #08204d !important;
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>

        <!-- kertas print -->
        <style media="print">
            @page {
                size: auto;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <section class="invoice">

                <!-- header -->
                <div class="row">
                    <div class="col-4">
                        <img src="../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                    </div>
                    <div class="col-8">
                        <div class="row">
                            <div class="col-12 text-right">
                                <h3 class="text-bold">Employee Shift Assignment</h3>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-3 text-muted">
                                Operating Unit
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdProject_Hd . '- ' . $NmProject_Hd; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-3 text-muted">
                                Draft No
                            </div>
                            <div class="col-6 text-right">
                                <?php
                                echo $Id_Header;
                                ?>
                            </div>
                        </div>


                        <?php
                        if ($StatusShiftAssign_Hd == 'c' or $StatusShiftAssign_Hd == 'd') {
                            echo "
                                    <div class='row'>
                                        <div class='col-3'></div>
                                        <div class='col-3 text-muted'>
                                            Transaction No
                                        </div>
                                        <div class='col-6 text-right'>
                                            $IdShiftAssignHd_Hd
                                        </div>
                                </div>
                            ";
                        }
                        ?>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-3 text-muted">
                                Start Date
                            </div>
                            <div class="col-6 text-right">
                                <?php echo DateToIndo($StartDate_Hd); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-3 text-muted">
                                Shift Slot
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $NmSlot_Hd . ' (' . $StartSlot_Hd . ' - ' . $EndSlot_Hd . ')'; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-3 text-muted">
                                Status
                            </div>
                            <div class="col-6 text-right">
                                <?php
                                if ($StatusShiftAssign_Hd == 'b') {
                                    echo 'Draft';
                                } else if ($StatusShiftAssign_Hd == 'c') {
                                    echo 'Release';
                                } else if ($StatusShiftAssign_Hd == 'd') {
                                    echo 'Mark As Completed';
                                }
                                ?>
                            </div>
                        </div>

                    </div>
                </div>

                <br>

                <!-- Content -->
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm text-sm" style="width: 100%;">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white">
                                    <th class="align-middle">No</th>
                                    <th class="align-middle">Employee ID</th>
                                    <th class="align-middle">Name</th>
                                    <th class="align-middle">Division</th>
                                    <th class="align-middle">Job Desc</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $No = 1;
                                $q100 = mysqli_query($koneksi, "SELECT
                                                                    tr_shiftassign_dt.IdEmployee,
                                                                    payroll_ms_employee.NmEmployee,
                                                                    ms_jobdesk_divisi.NmJobdeskDiv,
                                                                    ms_duty.NmDuty
                                                                FROM
                                                                    tr_shiftassign_dt
                                                                    JOIN payroll_ms_employee ON tr_shiftassign_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                                    JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                                    JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv
                                                                    JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                                WHERE
                                                                    tr_shiftassign_dt.IdShiftAssign = '$Id_Header'
                                                            ");

                                while ($data_q100 = mysqli_fetch_assoc($q100)) {
                                    $IdEmp = $data_q100['IdEmployee'];
                                    $NmEmp = $data_q100['NmEmployee'];
                                    $NmDiv = $data_q100['NmJobdeskDiv'];
                                    $NmDuty =  $data_q100['NmDuty'];

                                    echo "
                                            <tr>
                                                <td>$No</td>
                                                <td>$IdEmp</td>
                                                <td>$NmEmp</td>
                                                <td>$NmDiv</td>
                                                <td>$NmDuty</td>
                                            </tr>
                                        ";

                                    $No++;
                                }
                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- signer -->
                <div class="row">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    Site Supervisor,
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                </td>
                                <td style="width: 25%;">
                                    Created By,
                                    <br>
                                    <br>
                                    <img src="../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="100px" height="100px">
                                    <br>
                                    <b><?php echo ucwords($NamaYangInput); ?></b><br><i><?php echo $LastUpdateDate; ?></i>
                                </td>
                                <td style="width: 25%;">
                                    Approved By,
                                    <br>
                                    <br>
                                    <?php
                                    if ($StatusShiftAssign_Hd == 'c') {
                                        echo "
                                                <img src='../../../../../UploadFile/MasterData/User/Tandatangan/$SignYangApprove' width='100px' height='100px'>
                                                <br>
                                                <b>" . ucwords($NamaYangApprove) . "</b><br><i>$ApproveDate</i>
                                            ";
                                    } else {
                                        echo "
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <b>Project Manager</b><br>
                                            ";
                                    }
                                    ?>
                                </td>
                                <td style="width: 25%;">
                                    HR Head Office,
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <b>HR & GA Manager</b><br>
                                </td>
                            </tr>



                        </tbody>
                    </table>
                </div>

            </section>
        </div>

    </body>

    </html>

<?php
}
