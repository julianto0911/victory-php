<div id="Form_AddSingleSw" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSingleSw"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddSingleSw" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row form-group">
                            <label for="NmProject_FormAddSingleSw" class="col-sm col-form-label text-muted">Operating unit ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddSingleSw">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-12 d-flex justify-content-center align-items-center">
                                <div class="text-center text-warning">
                                    <i>
                                        List of employees without active shift assignments.
                                        无当前班次分配的员工列表
                                    </i>
                                </div>
                            </div>
                        </div>
                        
                        

                        <div class="row">
                            <label for="IdEmp_FormAddSingleSw" class="col-sm col-form-label text-muted">Employee</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm select2" id="IdEmp_FormAddSingleSw" style="width:100%">
                                    <option value="" hidden selected disabled></option>
                                    <?php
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

                                        echo "<option value='$IdEmp'>$IdEmp - $NmEmp - $NmDiv - $NmDuty</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetDt_FormAddSingleSw" class="col-sm col-form-label text-muted">Note</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetDt_FormAddSingleSw" name="KetDt_FormAddSingleSw" spellcheck="false" placeholder="optional"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormAddSingleSw" readonly hidden>
                    <input type="text" id="LastIdShift_FormAddSingleSw" readonly hidden>
                    <input type="text" id="TabWindow_FormAddSingleSw" readonly hidden>

                    <button type="reset" id="BtnReset_AddSingleSw"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSingleSw">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSingleSw" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSingleSw" class="btn btn-success btn-xs col-3">Save</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>