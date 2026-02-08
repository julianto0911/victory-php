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
                                    tr_overtime_dt.IdHd = '$LastId'
                            ");

$slotList400 = [];
$q400 = mysqli_query($koneksi, "SELECT IdSlot, NmSlot, StartSlot, EndSlot FROM tr_timeslot WHERE StatusSlot = 'Y'");
while ($row400 = mysqli_fetch_assoc($q400)) {
    $slotList400[] = $row400;
}


?>

<table class="table table-sm table-hover" style="width: 100%;" id="TableEmpDtId">
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Name</th>
            <th>Division</th>
            <th>JobDesc</th>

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

            <th class="text-right">Hour</th>

        </tr>
    </thead>
    <tbody>
        <?php
        $NoDt = 1;
        while ($data_q100 = mysqli_fetch_assoc($q100)) {
            $IdDt = $data_q100['IdDt'];
            $IdEmp_Dt = $data_q100['IdEmp_Dt'];
            $NmEmp_Dt  = $data_q100['NmEmp_Dt'];
            $NmJobdeskDiv_Dt = $data_q100['NmJobdeskDiv_Dt'];
            $NmDuty_Dt  = $data_q100['NmDuty_Dt'];
            $IdJobdeskDiv_Dt = $data_q100['IdJobdeskDiv_Dt'];
            $TotalJam_Dt = $data_q100['TotalJam_Dt'];

            if ($IdJobdescMain_Header == $IdJobdeskDiv_Dt) {
                $NmJobdeskDivDt_Tampil = $NmJobdeskDiv_Dt;
            } else {
                $NmJobdeskDivDt_Tampil = '<quote class="text-danger">' . $NmJobdeskDiv_Dt . '</quote>';
            }

            //SLOT
            $IdSlot_Dt = $data_q100['IdSlot_Dt']; // hasil dari database
            $IdSlot_Pecah = explode(',', $IdSlot_Dt); // jadi array slot


            echo "
                    <tr>
                        <td>$NoDt</td>
                        <td>$IdEmp_Dt</td>
                        <td>$NmEmp_Dt</td>
                        <td>$NmJobdeskDivDt_Tampil</td>
                        <td>$NmDuty_Dt</td>";

            //ambil slot
            foreach ($slotList400 as $slot) {
                $IdSlot = $slot['IdSlot'];
                $isChecked = in_array($IdSlot, $IdSlot_Pecah) ? 'checked' : '';

                echo "
                        <td class='text-center'>
                            <div class='custom-control custom-checkbox'>
                                <input type='checkbox' class='custom-control-input' $isChecked disabled>
                                <label for='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-label'></label>
                            </div>
                        </td>
                    ";
            }

            echo "<td class='text-right'>$TotalJam_Dt</td>";
            echo "</tr>";
            $NoDt++;
        }
        ?>
    </tbody>

</table>


<!-- view employee -->
<script>
    $(function() {
        $('#TableEmpDtId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [0, "asc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>