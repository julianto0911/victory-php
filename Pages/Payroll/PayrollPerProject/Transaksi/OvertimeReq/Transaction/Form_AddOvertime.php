<div id="Form_AddOvertime" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddOvertime"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddOvertime" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="NmProject_Form" class="col-sm col-form-label text-muted">Operating unit ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_Form">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdJobdescMain_Form" class="col-sm col-form-label text-muted">Main Division</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm select2" id="IdJobdescMain_Form">
                                    <option value="" hidden selected disabled></option>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        IdJobdeskDiv AS IdJobdescMain,
                                                                        NmJobdeskDiv AS NmJobdescMain
                                                                    FROM
                                                                        ms_jobdesk_divisi
                                                                    WHERE
                                                                        StatusJobdeskDiv = 'y' 
                                                                ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdJobdescMain = $data_q2['IdJobdescMain'];
                                        $NmJobdescMain = $data_q2['NmJobdescMain'];

                                        echo '
                                            <option value=' . $IdJobdescMain . '>' . $NmJobdescMain . '</option>
                                        ';
                                    }
                                    ?>
                                </select>


                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="OvertimeDate_Form" class="col-sm col-form-label text-muted">Overtime Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="OvertimeDate" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#OvertimeDate" id="OvertimeDate_Form" />
                                    <div class="input-group-append" data-target="#OvertimeDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdMandor_Form" class="col-sm col-form-label text-muted">Foreman / Spv</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm select2" id="IdMandor_Form">
                                    <option value="" hidden selected disabled></option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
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

                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdMandor = $data_q1['IdEmployee'];
                                        $NmMandor = $data_q1['NmEmployee'];
                                        $NmDuty = $data_q1['NmDuty'];

                                        echo '
                                            <option value=' . $IdMandor . '>' . $IdMandor . ' - ' . $NmMandor . ' - ' . $NmDuty . '</option>
                                        
                                        ';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <input type="text" class="form-control form-control-sm" id="IdProject_Form" hidden>
                    <button type="reset" id="BtnReset_AddOvertime"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddOvertime">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddOvertime" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddOvertime" class="btn btn-info btn-xs col-3">Create</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const OvertimeDate = new tempusDominus.TempusDominus(document.getElementById('OvertimeDate'), {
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