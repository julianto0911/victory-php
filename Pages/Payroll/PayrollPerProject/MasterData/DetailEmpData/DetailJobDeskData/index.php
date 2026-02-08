<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-secondary'>
            <div class="row">
                <div class="col-sm text-right">
                    <a data-toggle="modal" data-target="#Form_EditJob" onclick="EditJibDesk();" class="btn btn-solid btn-xs btn-warning col-2">Edit</a>
                </div>
            </div>

            <dl class="row">
                <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                <dt class="col-sm-4 text-muted">ID Employee</dt>
                <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                <dt class="col-sm-4 text-muted">Employee Name</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
            </dl>
        </blockquote>

        <blockquote class='bg-dark quote-primary'>
            <dl class="row">
                <?php
                //only jduty
                $q30 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee_job.IdDuty,
                                                    ms_duty.NmDuty,
                                                    payroll_ms_employee_job.Recruitment AS IdRecruitment
                                                FROM
                                                    payroll_ms_employee_job
                                                    JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                WHERE
                                                    payroll_ms_employee_job.IdEmployee = '$IdEmployee' 
                                                ");
                $data_q30 = mysqli_fetch_assoc($q30);
                $IdDuty = $data_q30['IdDuty'];
                $NmDuty = $data_q30['NmDuty'];

                $IdRecruitment = $data_q30['IdRecruitment'];
                if ($IdRecruitment == 'L') {
                    $NmRecruitment = 'Local';
                } else if ($IdRecruitment == 'H') {
                    $NmRecruitment = 'HR';
                }



                $q3 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee_job.StartWork,
                                                    payroll_ms_employee_job.IdDivision,
                                                    sys_division.NmDivision,
                                                    payroll_ms_employee_job.FingerCode,
                                                    payroll_ms_employee_job.EquipCode,
                                                    payroll_ms_employee_job.IdUserLevel,
                                                    sys_user_level.NmUserLevel,
                                                    payroll_ms_employee_job.IdJobdeskDiv,
                                                    ms_jobdesk_divisi.NmJobdeskDiv,
                                                    payroll_ms_employee_job.IdDuty,
                                                    ms_duty.NmDuty,
                                                    payroll_ms_employee_job.StatusKerja AS IdStatusKontrakTetap,
                                                    ms_cuti.NmMsCuti,
                                                    payroll_ms_employee_job.IdMsCuti
                                                FROM
                                                    payroll_ms_employee_job,
                                                    sys_division,
                                                    sys_user_level,
                                                    ms_jobdesk_divisi,
                                                    ms_duty,
                                                    ms_cuti
                                                WHERE
                                                    payroll_ms_employee_job.IdEmployee = '" . $IdEmployee . "' AND
                                                    payroll_ms_employee_job.IdDivision = sys_division.IdDivison AND
                                                    payroll_ms_employee_job.IdUserLevel = sys_user_level.IdUserLevel AND
                                                    payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv AND
                                                    payroll_ms_employee_job.IdDuty = ms_duty.IdDuty AND
                                                    ms_cuti.IdMsCuti = payroll_ms_employee_job.IdMsCuti
                                                ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $StartWork = $data_q3['StartWork'];



                $NmDivision = $data_q3['NmDivision'];
                $FingerCode = $data_q3['FingerCode'];
                $EquipCode = $data_q3['EquipCode'];
                $NmUserLevel = $data_q3['NmUserLevel'];
                $NmJobdeskDiv = $data_q3['NmJobdeskDiv'];

                $IdStatusKontrakTetap = $data_q3['IdStatusKontrakTetap'];
                if ($IdStatusKontrakTetap == 'T') {
                    $NmStatusKontrakTetap = 'Pegawai Tetap';
                } else if ($IdStatusKontrakTetap == 'K') {
                    $NmStatusKontrakTetap = 'Pegawai Kontrak';
                }

                $IdUserLevel = $data_q3['IdUserLevel'];
                $IdJobdeskDiv = $data_q3['IdJobdeskDiv'];

                $IdDivision = $data_q3['IdDivision'];

                $NmMsCuti = $data_q3['NmMsCuti'];
                $IdMsCuti = $data_q3['IdMsCuti'];


                ?>

                <dt class="col-sm-4 text-muted">Start Working</dt>
                <dd class="col-sm-8 text-bold"><?php echo datetoindo($StartWork); ?></dd>
                <dt class="col-sm-4 text-muted">Recruitment</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmRecruitment; ?></dd>
                <dt class="col-sm-4 text-muted">Status</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmStatusKontrakTetap; ?></dd>
                <dt class="col-sm-4 text-muted">Division</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmDivision; ?></dd>
                <dt class="col-sm-4 text-muted">Position</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmUserLevel; ?></dd>
                <dt class="col-sm-4 text-muted">Department</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmJobdeskDiv; ?></dd>
                <dt class="col-sm-4 text-muted">NmDuty</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmDuty; ?></dd>
                <dt class="col-sm-4 text-muted">Finger Code</dt>
                <dd class="col-sm-8 text-bold"><?php echo $FingerCode; ?></dd>
                <dt class="col-sm-4 text-muted">Equipment Code</dt>
                <dd class="col-sm-8 text-bold"><?php echo $EquipCode; ?></dd>
                <dt class="col-sm-4 text-muted">Cuti</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmMsCuti; ?></dd>

            </dl>

            <input type="text" id="StartWork_Job" value="<?php echo DatePendek($StartWork); ?>" readonly hidden>
            <input type="text" id="IdRecruit_Job" value="<?php echo $IdRecruitment; ?>" readonly hidden>
            <input type="text" id="StatusKerja_Job" value="<?php echo $IdStatusKontrakTetap; ?>" readonly hidden>

            <input type="text" id="IdUserLevel_Job" value="<?php echo $IdUserLevel; ?>" readonly hidden>
            <input type="text" id="IdJobdeskDiv_Job" value="<?php echo $IdJobdeskDiv; ?>" readonly hidden>
            <input type="text" id="IdDuty_Job" value="<?php echo $IdDuty; ?>" readonly hidden>

            <input type="text" id="IdDivision_Job" value="<?php echo $IdDivision; ?>" readonly hidden>
            <input type="text" id="FingerCode_Job" value="<?php echo $FingerCode; ?>" readonly hidden>
            <input type="text" id="EquipCode_Job" value="<?php echo $EquipCode; ?>" readonly hidden>

            <input type="text" id="EquipCode_Job" value="<?php echo $EquipCode; ?>" readonly hidden>
            <input type="number" id="IdMsCuti_Job" value="<?php echo $IdMsCuti; ?>" readonly hidden>

        </blockquote>
    </div>
</div>


<!-- edit Job -->
<script>
    function EditJibDesk() {
        $("#PesanError_EditJob, #BtnReset_EditJob, #Loading_EditJob").hide();
        $("#ModalTitle_EditJob").html("Edit Job Desc Data");
        $('#Form_EditJob').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormEditJob").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormEditJob").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormEditJob").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmp_FormEditJob").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        //Kontent     
        var StartWork_Job = $("#StartWork_Job").val();
        $("#StartWork_FormEditJob").val(StartWork_Job);

        var IdRecruit_Job = $("#IdRecruit_Job").val();
        $("#IdRecruit_FormEditJob").val(IdRecruit_Job);

        var StatusKerja_Job = $("#StatusKerja_Job").val();
        $("#StatusKerja_FormEditJob").val(StatusKerja_Job);



        var IdJobdeskDiv_Job = $("#IdJobdeskDiv_Job").val();
        $("#IdJobdeskDiv_FormEditJob").val(IdJobdeskDiv_Job);

        var IdDuty_Job = $("#IdDuty_Job").val();
        $("#IdDuty_FormEditJob").val(IdDuty_Job);

        var IdUserLevel_Job = $("#IdUserLevel_Job").val();
        $("#IdUserLevel_FormEditJob").val(IdUserLevel_Job);



        var IdDivision_Job = $("#IdDivision_Job").val();
        $("#IdDivision_FormEditJob").val(IdDivision_Job);

        var FingerCode_Job = $("#FingerCode_Job").val();
        $("#FingerCode_FormEditJob").val(FingerCode_Job);

        var EquipCode_Job = $("#EquipCode_Job").val();
        $("#EquipCode_FormEditJob").val(EquipCode_Job);

        var IdMsCuti_Job = $("#IdMsCuti_Job").val();
        $("#IdMsCuti_FormEditJob").val(IdMsCuti_Job);



    }
</script>