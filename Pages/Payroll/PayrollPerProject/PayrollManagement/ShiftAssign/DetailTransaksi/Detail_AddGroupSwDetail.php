<div id='DivJobId'>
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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/DatePendek.php');
    include('../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdDivJobMix = mysqli_real_escape_string($koneksi, trim($_POST['d_IdDivJobMix']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProject']));
    $IdCriteria = mysqli_real_escape_string($koneksi, trim($_POST['d_IdCriteria']));

    /*
    echo 'IdProject = ' . $IdProject . '<br>';
    echo 'IdCriteria = ' . $IdCriteria . '<br>';
    echo 'IdDivJobMix = ' . $IdDivJobMix . '<br>';
    echo '<br>';
    */


    echo '
            <br>
            <div class="row form-group">
                <div class="col-sm-12 d-flex justify-content-center align-items-center">
                    <div class="text-center text-warning">
                        <i>
                            List of employees without active shift assignments<br>
                            无当前班次分配的员工列表
                        </i>
                    </div>
                </div>
            </div>
        ';

    if ($IdCriteria == 'Divisi') {
        $q60 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee.IdEmployee,
                                                payroll_ms_employee.NmEmployee,
                                                ms_jobdesk_divisi.NmJobdeskDiv,
                                                ms_duty.NmDuty
                                            FROM
                                                payroll_ms_employee
                                                JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv
                                                JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                            WHERE
                                                payroll_ms_employee.StatusEmployee = 'A' AND
                                                payroll_ms_employee.IdProject = '$IdProject' AND
                                                payroll_ms_employee_job.IdJobdeskDiv = '$IdDivJobMix' AND
                                                payroll_ms_employee.IdEmployee NOT IN (
                                                                                    SELECT 
                                                                                        tr_shiftassign_dt.IdEmployee 
                                                                                    FROM 
                                                                                        tr_shiftassign_dt 
                                                                                        JOIN tr_shiftassign_hd ON tr_shiftassign_dt.IdShiftAssign = tr_shiftassign_hd.IdShiftAssign
                                                                                    WHERE 
                                                                                        tr_shiftassign_hd.StatusShiftAssign not in('d', 'v')
                                                                                )
                                            ");
    }


    //
    else  if ($IdCriteria == 'Duty') {
        $q60 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee.IdEmployee,
                                                payroll_ms_employee.NmEmployee,
                                                ms_jobdesk_divisi.NmJobdeskDiv,
                                                ms_duty.NmDuty
                                            FROM
                                                payroll_ms_employee
                                                JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv
                                                JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                            WHERE
                                                payroll_ms_employee.StatusEmployee = 'A' AND
                                                payroll_ms_employee.IdProject = '$IdProject' AND
                                                payroll_ms_employee_job.IdDuty = '$IdDivJobMix' AND
                                                payroll_ms_employee.IdEmployee NOT IN (
                                                                                    SELECT 
                                                                                        tr_shiftassign_dt.IdEmployee 
                                                                                    FROM 
                                                                                        tr_shiftassign_dt 
                                                                                        JOIN tr_shiftassign_hd ON tr_shiftassign_dt.IdShiftAssign = tr_shiftassign_hd.IdShiftAssign
                                                                                    WHERE 
                                                                                        tr_shiftassign_hd.StatusShiftAssign not in('d', 'v')
                                                                                )
                                            ");
    }
    ?>

    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <th>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" id="checkAll" class="custom-control-input custom-control-input-success">
                    <label for="checkAll" class="custom-control-label"></label>
                </div>
            </th>
            <th>ID</th>
            <th>Name</th>
            <th>Division</th>
            <th>Jobdesc</th>
            </tr>
        </thead>
        <tbody>
            <?php

            //resulit
            $NoUrutGroup = 1;
            while ($data_q60 = mysqli_fetch_assoc($q60)) {
                $IdEmp = $data_q60['IdEmployee'];
                $NmEmp = $data_q60['NmEmployee'];
                $NmDiv = $data_q60['NmJobdeskDiv'];
                $NmDuty = $data_q60['NmDuty'];

                echo "
                        <tr class='clickable-row' data-id='$NoUrutGroup'>
                            <td>
                                <div class='custom-control custom-checkbox'>
                                    <input type='checkbox' name='IdEmpFormAddGroupSw-$NoUrutGroup' value='$IdEmp' id='IdEmpFormAddGroupSw-$NoUrutGroup' class='custom-control-input custom-control-input-success'>
                                    <label for='IdEmpFormAddGroupSw-$NoUrutGroup' class='custom-control-label'></label>
                                </div>
                            </td>
                            <td>$IdEmp</td>
                            <td>$NmEmp</td>
                            <td>$NmDiv</td>
                            <td>$NmDuty</td>
                        </tr>
                    ";
                $NoUrutGroup++;
            }
            ?>

            <input type="number" id="JumlahData_FormAddGroupSw" value="<?php echo $NoUrutGroup - 1; ?>" hidden readonly>
        </tbody>
    </table>

    <!-- check all -->
    <script>
        $(document).ready(function() {
            $('#checkAll').on('change', function() {
                let checked = $(this).is(':checked');
                $('input[type="checkbox"][id^="IdEmpFormAddGroupSw-"]').prop('checked', checked);
            });

            $(document).ready(function() {
                $('.clickable-row td:not(:first-child)').on('click', function() {
                    var row = $(this).closest('tr');
                    var index = row.data('id');
                    var checkbox = $('#IdEmpFormAddGroupSw-' + index);

                    checkbox.prop('checked', !checkbox.prop('checked'));
                });
            });
        });
    </script>
</div>