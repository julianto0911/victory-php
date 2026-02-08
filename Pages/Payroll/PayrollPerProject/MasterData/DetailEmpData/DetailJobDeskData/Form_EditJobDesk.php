<div id="Form_EditJob" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditJob"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditJob" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="number" class="form-control form-control-sm border-warning" id="IdProject_FormEditJob">
                            </div>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm border-warning" id="NmProject_FormEditJob">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm border-warning" id="IdEmp_FormEditJob">
                            </div>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm border-warning" id="NmEmp_FormEditJob" placeholder="employee name">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <label class="text-muted small">Start working</label>
                                <div class="input-group date" id="StartWork1" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartWork1" id="StartWork_FormEditJob" placeholder="Start Work" />
                                    <div class="input-group-append" data-target="#StartWork1" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Recruitment</label>
                                <select class="form-control form-control-sm" id="IdRecruit_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <option value="L">Local</option>
                                    <option value="H">HR</option>
                                </select>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Status Kerja</label>
                                <select class="form-control form-control-sm" id="StatusKerja_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <option value="T">Pegawai Tetap</option>
                                    <option value="K">Pegawai Kontrak</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <label class="text-muted small">Jabatan</label>
                                <select class="form-control form-control-sm" id="IdUserLevel_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT IdUserLevel, NmUserLevel FROM sys_user_level WHERE StatusUserLevel = 'y' ORDER BY NmUserLevel");
                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $IdUserLevel = $data_q2['IdUserLevel'];
                                        $NmUserLevel = $data_q2['NmUserLevel'];
                                        echo "<option value=" . $IdUserLevel . ">" . $NmUserLevel . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Job Desc</label>
                                <select class="form-control form-control-sm" id="IdJobdeskDiv_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <?php
                                    $q5 = mysqli_query($koneksi, "SELECT IdJobdeskDiv, NmJobdeskDiv FROM ms_jobdesk_divisi WHERE StatusJobdeskDiv = 'y' ORDER BY NmJobdeskDiv");
                                    while ($data_q5 = mysqli_fetch_array($q5)) {
                                        $IdJobdeskDiv = $data_q5['IdJobdeskDiv'];
                                        $NmJobdeskDiv = $data_q5['NmJobdeskDiv'];
                                        echo "<option value=" . $IdJobdeskDiv . ">" . $NmJobdeskDiv . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Duty</label>
                                <select class="form-control form-control-sm" id="IdDuty_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <?php
                                    $q6 = mysqli_query($koneksi, "SELECT IdDuty, NmDuty FROM ms_duty WHERE StatusDuty = 'y' ORDER BY NmDuty");
                                    while ($data_q5 = mysqli_fetch_array($q6)) {
                                        $IdDuty = $data_q5['IdDuty'];
                                        $NmDuty = $data_q5['NmDuty'];
                                        echo "<option value=" . $IdDuty . ">" . $NmDuty . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <label class="text-muted small">Division</label>
                                <select class="form-control form-control-sm" id="IdDivision_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdDivison, NmDivision FROM sys_division WHERE AktifDivision = 'y' ORDER BY NmDivision");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdDivison = $data_q1['IdDivison'];
                                        $NmDivision = $data_q1['NmDivision'];
                                        echo "<option value=" . $IdDivison . ">" . $NmDivision . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Finger ID</label>
                                <input type="text" class="form-control form-control-sm" id="FingerCode_FormEditJob">
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Equipment ID</label>
                                <input type="text" class="form-control form-control-sm" id="EquipCode_FormEditJob">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <label class="text-muted small">Cuti</label>
                                <select class="form-control form-control-sm" id="IdMsCuti_FormEditJob" required>
                                    <option value="" selected disabled></option>
                                    <?php
                                    $q7 = mysqli_query($koneksi, "SELECT IdMsCuti, NmMsCuti FROM ms_cuti WHERE StatusMsCuti = 'y' ORDER BY NmMsCuti");
                                    while ($data_q7 = mysqli_fetch_array($q7)) {
                                        $IdMsCuti = $data_q7['IdMsCuti'];
                                        $NmMsCuti = $data_q7['NmMsCuti'];
                                        echo "<option value=" . $IdMsCuti . ">" . $NmMsCuti . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_EditJob"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditJob">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditJob" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditJob" class="btn btn-warning btn-xs col-3">Update Job</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- datetime -->
<script>
    $('#StartWork1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>