<div id="Form_EditAdditional" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditAdditional"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditAdditional" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <label for="StatusEmpJaminan_FormEditAdditional" class="col-sm col-form-label text-muted">Status</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="StatusEmpJaminan_FormEditAdditional">
                                    <option value="Y">Active</option>
                                    <option value="N">Passive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmpJaminan_FormEditAdditional" class="col-sm col-form-label text-muted">Additional ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmpJaminan_FormEditAdditional">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdEmployee_FormEditAdditional" class="col-sm col-form-label text-muted">Employee ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormEditAdditional" placeholder="Per Day">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormEditAdditional" class="col-sm col-form-label text-muted">Employee Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormEditAdditional" placeholder="Per Day">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdJaminan_FormEditAdditional" class="col-sm col-form-label text-muted">Benefits</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="IdJaminan_FormEditAdditional">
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

                        <div class="row">
                            <label for="BaseAmountOption_FormEditAdditional" class="col-sm col-form-label text-muted">Base Amount</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="BaseAmountOption_FormEditAdditional" required>
                                    <option value="" selected disabled>Select</option>
                                    <!--<option value="N">Normal Base Tarif</option>-->
                                    <option value="R">Dummy Ratio Base Tarif</option>
                                </select>
                            </div>
                        </div>




                        <div class="row form-group">
                            <label for="KetEmpJaminan_FormEditAdditional" class="col-sm col-form-label text-muted">Note</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" placeholder="Optional" rows="2" spellcheck="false" id="KetEmpJaminan_FormEditAdditional"></textarea>
                            </div>
                        </div>



                        <input type="number" id="IdProject_FormEditAdditional" hidden readonly>

                        <button type="reset" id="BtnReset_EditAdditional"></button>



                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditAdditional">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditAdditional" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditAdditional" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>