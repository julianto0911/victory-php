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
                                    tr_overtime_hd.OvertimeDate AS OvertimeDate_Header,
                                    tr_overtime_hd.IdMandor AS IdMandor_Header,
                                    payroll_ms_employee.NmEmployee AS NmMandor_Header,
                                    ms_jobdesk_divisi.NmJobdeskDiv AS NmJobdeskDiv_Header,
                                    tr_overtime_hd.IdJobdescMain AS IdJobdescMain_Header,
                                    tr_overtime_hd.StatusOvertimeHd AS StatusOvertimeHd_Header,
                                    tr_overtime_hd.IdOvertimeHd AS IdOvertimeHd_Header,
                                    tr_overtime_hd.IdProjectOvertimeHd,
                                    tr_project.NmProject,
                                    tr_overtime_hd.LastUpdateBy,
                                    tr_overtime_hd.LastUpdateDate,
                                    tr_overtime_hd.PostBy,
                                    tr_overtime_hd.PostDate,
                                    tr_overtime_hd.ApproveBy,
                                    tr_overtime_hd.ApproveDate
                                FROM
                                    tr_overtime_hd
                                    JOIN payroll_ms_employee ON tr_overtime_hd.IdMandor = payroll_ms_employee.IdEmployee 
                                    JOIN ms_jobdesk_divisi ON tr_overtime_hd.IdJobdescMain = ms_jobdesk_divisi.IdJobdeskDiv 
                                    JOIN tr_project ON tr_overtime_hd.IdProjectOvertimeHd = tr_project.IdProject

                                WHERE
                                    tr_overtime_hd.Id = '$Id_Header'
                                ");
    $data_q000 = mysqli_fetch_assoc($q000);
    $OvertimeDate_Header = $data_q000['OvertimeDate_Header'];
    $IdMandor_Header  = $data_q000['IdMandor_Header'];
    $NmMandor_Header  = $data_q000['NmMandor_Header'];
    $NmJobdeskDiv_Header = $data_q000['NmJobdeskDiv_Header'];
    $IdJobdescMain_Header = $data_q000['IdJobdescMain_Header'];

    $StatusOvertimeHd_Header = $data_q000['StatusOvertimeHd_Header'];
    $IdOvertimeHd_Header = $data_q000['IdOvertimeHd_Header'];

    $IdProjectOvertimeHd  = $data_q000['IdProjectOvertimeHd'];
    $NmProject  = $data_q000['NmProject'];

    //ambil slot
    $slotList400 = [];
    $q400 = mysqli_query($koneksi, "SELECT IdSlot, NmSlot, StartSlot, EndSlot FROM tr_timeslot WHERE StatusSlot = 'Y'");
    while ($row400 = mysqli_fetch_assoc($q400)) {
        $slotList400[] = $row400;
    }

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


    //Poating
    $PostBy  = $data_q000['PostBy'];
    $PostDate  = $data_q000['PostDate'];
    $PayPost = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPost,
                                            SignFile AS SignYangPost
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "'
                                    ");
    $data_Post = mysqli_fetch_array($PayPost);
    $NamaYangPost = $data_Post['NamaYangPost'];
    $SignYangPost = $data_Post['SignYangPost'];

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
        <title>Report OTR <?php echo $Id_Header; ?></title>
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
                                <h3 class="text-bold">OVER TIME REQUEST</h3>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Operating Unit
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdProjectOvertimeHd . '- ' . $NmProject; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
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
                        if ($StatusOvertimeHd_Header == 'd') {
                            echo "
                                    <div class='row'>
                                        <div class='col-3'>

                                        </div>
                                        <div class='col-3 text-muted'>
                                            Transaction No
                                        </div>
                                        <div class='col-6 text-right'>
                                             $IdOvertimeHd_Header
                                        </div>
                                </div>
                            ";
                        }

                        ?>


                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Division
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $NmJobdeskDiv_Header; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Overtime Date
                            </div>
                            <div class="col-6 text-right">
                                <?php echo datetoindo($OvertimeDate_Header); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Site Supervisor
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdMandor_Header . ' - ' . $NmMandor_Header; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Status
                            </div>
                            <div class="col-6 text-right">
                                <?php
                                if ($StatusOvertimeHd_Header == 'c') {
                                    echo 'Draft';
                                } else if ($StatusOvertimeHd_Header == 'd') {
                                    echo 'Final';
                                }
                                ?>
                            </div>
                        </div>
                    </div>


                </div>

                <br>

                <!-- content -->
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

                                    <?php
                                    foreach ($slotList400 as $slot) {
                                        echo "
                                            <th class='text-center col-sm-2'>
                                                {$slot['NmSlot']}
                                                <br>
                                                " . substr($slot['StartSlot'], 0, 5) . " - " . substr($slot['EndSlot'], 0, 5) . "
                                            </th>
                                        ";
                                    }
                                    ?>

                                    <th class="align-middle text-right">Total(hour)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q100 = mysqli_query($koneksi, "SELECT
                                                                    tr_overtime_dt.IdDt,
                                                                    tr_overtime_dt.IdEmployee AS IdEmp_Dt,
                                                                    payroll_ms_employee.NmEmployee AS NmEmp_Dt,
                                                                    ms_jobdesk_divisi.NmJobdeskDiv AS NmJobdeskDiv_Dt,
                                                                    ms_duty.NmDuty AS NmDuty_Dt,
                                                                    payroll_ms_employee_job.IdJobdeskDiv AS IdJobdeskDiv_Dt,
                                                                    tr_overtime_dt.IdSlot AS IdSlot_Dt,
                                                                    tr_overtime_dt.TotalJam AS TotalJam_Dt
                                                                FROM
                                                                    tr_overtime_dt
                                                                    JOIN payroll_ms_employee ON tr_overtime_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                                    JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                                    JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv
                                                                    JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                                WHERE
                                                                    tr_overtime_dt.IdHd = '$Id_Header'
                                                                ORDER BY
                                                                    tr_overtime_dt.IdEmployee
                                                            ");

                                $NoDt = 1;
                                while ($data_q100 = mysqli_fetch_assoc($q100)) {
                                    $IdDt = $data_q100['IdDt'];
                                    $IdEmp_Dt = $data_q100['IdEmp_Dt'];
                                    $NmEmp_Dt  = $data_q100['NmEmp_Dt'];
                                    $NmJobdeskDiv_Dt = $data_q100['NmJobdeskDiv_Dt'];
                                    $NmDuty_Dt  = $data_q100['NmDuty_Dt'];
                                    $IdJobdeskDiv_Dt = $data_q100['IdJobdeskDiv_Dt'];

                                    $IdSlot_Dt = $data_q100['IdSlot_Dt']; // hasil dari database
                                    $IdSlot_Pecah = explode(',', $IdSlot_Dt); // jadi array slot

                                    $TotalJam_Dt =  $data_q100['TotalJam_Dt'];

                                    echo "
                                        <tr>
                                            <td>$NoDt</td>
                                            <td>$IdEmp_Dt</td>
                                            <td>$NmEmp_Dt</td>
                                            <td>$NmJobdeskDiv_Dt</td>
                                            <td>$NmDuty_Dt</td>
                                    ";

                                    $TotalJamLembur = 0;
                                    foreach ($slotList400 as $slot) {
                                        $IdSlot = $slot['IdSlot'];
                                        $isChecked = in_array($IdSlot, $IdSlot_Pecah) ? 'checked' : '';


                                        //lembur
                                        /*
                                        $StartSlot = $slot['StartSlot']; // format: HH:MM:SS
                                        $EndSlot = $slot['EndSlot'];

                                        $start = strtotime($StartSlot);
                                        $end = strtotime($EndSlot);

                                        $durationInSeconds = $end - $start;
                                        $durationInHours = $durationInSeconds / 3600;

                                        //$durationInHoursFormatted = number_format($durationInHours, 2);

                                        //echo "Durasi slot ({$slot['NmSlot']}): $durationInHoursFormatted jam<br>";
                                        // Tambahkan ke total hanya jika slot dicentang
                                        if ($isChecked) {
                                            $TotalJamLembur += $durationInHours;
                                        }

                                        $durationInHoursFormatted = number_format($durationInHours, 2);
                                        */


                                        echo "
                                            <td class='text-center'>
                                                <div class='custom-control custom-checkbox'>
                                                    <input type='checkbox' class='custom-control-input' $isChecked disabled>
                                                    <label for='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-label'></label>
                                                </div>
                                            </td>
                                        ";
                                    }

                                    //$TotalJamLemburFormatted = number_format($TotalJamLembur, 2);
                                    echo "<td class='text-right'> $TotalJam_Dt </td>";
                                    echo "</tr>
                                    ";

                                    $NoDt++;
                                }

                                ?>
                            </tbody>
                            <tfoot>
                                <tr class="text-center text-bold text-uppercase">
                                    <td colspan='8' class="align-middle" style="padding-top: 15px;">The total number of overtime workers is <?php echo $NoDt - 1; ?> people</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>


                <!-- signer -->
                <div class="row">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 20%;">
                                    Site Supervisor,
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <b><?php echo ucwords($NmMandor_Header); ?></b><br><i><?php echo $LastUpdateDate; ?></i>
                                </td>
                                <td style="width: 20%;">
                                    Created By,
                                    <br>
                                    <br>
                                    <img src="../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="100px" height="100px">
                                    <br>
                                    <b><?php echo ucwords($NamaYangInput); ?></b><br><i><?php echo $LastUpdateDate; ?></i>
                                </td>
                                <td style="width: 20%;">
                                    Posted By,
                                    <br>
                                    <br>
                                    <img src="../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPost; ?>" width="100px" height="100px">
                                    <br>
                                    <b><?php echo ucwords($NamaYangPost); ?></b><br><i><?php echo $PostDate; ?></i>
                                </td>
                                <td style="width: 20%;">
                                    Approved By,
                                    <br>
                                    <br>
                                    <?php
                                    if ($StatusOvertimeHd_Header == 'd') {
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
                                <td style="width: 20%;">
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


                <!-- barcode -->
                <div class="row">
                    <div class="col-sm text-left">
                        Print By <?php echo $UserId; ?> At <?php echo date('l, d-m-Y  H:i:s'); ?>
                    </div>
                    <?php
                    if ($StatusOvertimeHd_Header == 'd') {
                    ?>
                        <div class="col-sm text-right">
                            <img src="../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdOvertimeHd_Header; ?>"><br>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </section>
        </div>
    </body>

    </html>
<?php
}
