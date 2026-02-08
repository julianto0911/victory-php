<div id="Form_DelAdditional" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAdditional"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelAdditional" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdEmpJaminan_FormDelAdditional" class="col-sm col-form-label text-muted">Additional ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmpJaminan_FormDelAdditional">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormDelAdditional" class="col-sm col-form-label text-muted">Employee ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormDelAdditional" placeholder="Per Day">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormDelAdditional" class="col-sm col-form-label text-muted">Employee Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormDelAdditional" placeholder="Per Day">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdJaminan_FormDelAdditional" class="col-sm col-form-label text-muted">Benefits</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="IdJaminan_FormDelAdditional" style="pointer-events: none;">
                                    <option value="" hidden selected>Required</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdJaminan,
                                                                        NmJaminan
                                                                    FROM
                                                                        ms_payroll_jaminan
                                                                    WHERE
                                                                        StatusJaminan = 'Y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdJaminan = $data_q1['IdJaminan'];
                                        $NmJaminan = $data_q1['NmJaminan'];

                                        echo "<option value='$IdJaminan'>$NmJaminan</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <input type="number" id="IdProject_FormDelAdditional" hidden readonly>

                        <button type="reset" id="BtnReset_DelAdditional"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelAdditional">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelAdditional" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelAdditional" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>