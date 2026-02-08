<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title text-sm">MANPOWER LIST</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableEmpId">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Division</th>
                    <th>Duty</th>
                    <th>Shift</th>
                </tr>
            </thead>
            <?php
            $NoUrutEmp = 1;
            $q1 = mysqli_query($koneksi, "SELECT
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
                                                payroll_ms_employee.IdProject = '$IdProjectDefault'
                                            ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdEmp = $data_q1['IdEmployee'];
                $NmEmp = $data_q1['NmEmployee'];
                $NmDiv = $data_q1['NmJobdeskDiv'];
                $NmDuty =  $data_q1['NmDuty'];

                //cek apa IdEmployee ada di table tr_shiftassign_dt dengan status aktuif

                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_shiftassign_hd.IdSlot
                                                FROM
                                                    tr_shiftassign_hd
                                                    JOIN tr_shiftassign_dt ON tr_shiftassign_hd.IdShiftAssign = tr_shiftassign_dt.IdShiftAssign 
                                                WHERE
                                                    tr_shiftassign_dt.IdEmployee = '$IdEmp'
                                            ");
                $data_q2 = mysqli_fetch_assoc($q2);
                $IdSlot = $data_q2['IdSlot'];

                if ($IdSlot) {
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        tr_timeslot.NmSlot,
                                                        tr_timeslot.StartSlot,
                                                        tr_timeslot.EndSlot
                                                    FROM
                                                        tr_timeslot
                                                    WHERE
                                                        tr_timeslot.IdSlot = '$IdSlot'
                                                ");
                    $data_q3 = mysqli_fetch_assoc($q3);
                    $NmSlot = $data_q3['NmSlot'];
                    $StartSlot = $data_q3['StartSlot'];
                    $EndSlot = $data_q3['EndSlot'];

                    $KetSlot = $NmSlot;
                } else {
                    $KetSlot = '<quote class="text-success">Default</quote>';
                }






                echo "
                                <tr>
                                    <td>$NoUrutEmp</td>
                                    <td>$IdEmp</td>
                                    <td>$NmEmp</td>
                                    <td>$NmDiv</td>
                                    <td>$NmDuty</td>
                                    <td>$KetSlot</td>
                                </tr>

                        ";
                $NoUrutEmp++;
            }
            ?>
        </table>

        <!-- view employee -->
        <script>
            $(function() {
                $('#TableEmpId').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [1, "asc"],
                });
            });
        </script>
    </div>
</div>