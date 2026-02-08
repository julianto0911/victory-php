<div class="row form-group">
    <div class="col-sm-3">
        <label for="OvertimeDate_Form" class="col-sm col-form-label text-muted">Division</label>
    </div>
    <div class="col-sm-1">
        :
    </div>
    <div class="col-sm">
        <?php echo $NmJobdeskDiv_Header; ?>
    </div>
</div>

<div class="row form-group">
    <div class="col-sm-3">
        <label for="OvertimeDate_Form" class="col-sm col-form-label text-muted">Date</label>
    </div>
    <div class="col-sm-1">
        :
    </div>
    <div class="col-sm">
        <div class="input-group date" id="DateDetail" data-target-input="nearest">
            <?php
            if ($StatusOvertimeHd_Header == 'a') {
                echo '<input type="text" class="form-control datepicker-input form-control-sm" data-target="#DateDetail" id="DateDetail_Form" value="' . DatePendek($OvertimeDate_Header) . '" name="DateDetail_Form" />';
            } else {
                echo '<input type="text" class="form-control datepicker-input form-control-sm" data-target="#DateDetail" id="DateDetail_Form" value="' . DatePendek($OvertimeDate_Header) . '" name="DateDetail_Form" disabled />';
            }
            ?>
            <div class="input-group-append" data-target="#DateDetail" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row form-group">
    <div class="col-sm-3">
        <label for="IdMandor_Form" class="col-sm col-form-label text-muted">Foreman / SPV</label>
    </div>
    <div class="col-sm-1">
        :
    </div>
    <div class="col-sm">
        <?php
        if ($StatusOvertimeHd_Header == 'a') {
            echo '<select class="form-control form-control-sm select2" id="IdMandor_Form" style="width:100%" name="IdMandor_Form">';
        } else {
            echo '<select class="form-control form-control-sm" id="IdMandor_Form" style="width:100%" name="IdMandor_Form" disabled>';
        }
        ?>
        <option value="" hidden selected disabled></option>
        <?php
        $q10 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee.IdEmployee,
                                                payroll_ms_employee.NmEmployee,
                                                ms_duty.NmDuty
                                            FROM
                                                payroll_ms_employee
                                                JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                            WHERE
                                                payroll_ms_employee.IdProject = '$IdProjectDefault' and
                                                payroll_ms_employee.StatusEmployee = 'A'
                                        ");

        while ($data_q10 = mysqli_fetch_assoc($q10)) {
            $IdMandor = $data_q10['IdEmployee'];
            $NmMandor = $data_q10['NmEmployee'];
            $NmDuty = $data_q10['NmDuty'];

            if ($IdMandor == $IdMandor_Header) {
                echo '<option value=' . $IdMandor . ' selected>' . $IdMandor . ' - ' . $NmMandor . '-' . $NmDuty . '</option>';
            } else {
                echo '<option value=' . $IdMandor . '>' . $IdMandor . ' - ' . $NmMandor . '-' . $NmDuty . '</option>';
            }
        }
        ?>
        </select>
    </div>
</div>

<?php
if ($StatusOvertimeHd_Header == 'd' or $StatusOvertimeHd_Header == 'v') {
    echo '
            <div class="row form-group">
                <div class="col-sm-3">
                    <label for="IdOvertimeHd_Header" class="col-sm col-form-label text-muted">Document No</label>
                </div>
                <div class="col-sm-1">
                    :
                </div>
                <div class="col-sm">
                    ' . $IdOvertimeHd_Header . '
                </div>
            </div>
        ';
}


?>



<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const DateDetail = new tempusDominus.TempusDominus(document.getElementById('DateDetail'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>