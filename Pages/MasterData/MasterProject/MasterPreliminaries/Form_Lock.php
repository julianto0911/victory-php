<div id="Form_LockPrelim" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_LockPrelim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_LockPrelim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense Code</label>
                                    <input type="text" class="form-control form-control-sm" id='IdMsPrelim_FormLock' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select id="StatusMsPrelim_FormLock" class="form-control form-control-sm" style="pointer-events: none;">
                                        <option value="" disabled>Status</option>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense/Prelim Name</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsPrelim_FormLock' placeholder="required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Budgeting Account</label>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectDt_FormLock" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Chart Of Account</option>
                                        <?php
                                        foreach ($coas as $coa) {
                                            $KdMsCoaProjectDtB = $coa['id'];
                                            $NmMsCoaProjectDtB = $coa['name'];

                                            echo "<option value=" . $KdMsCoaProjectDtB . ">" . $KdMsCoaProjectDtB . ' - ' . $NmMsCoaProjectDtB . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Accounting Account</label>
                                    <select class="form-control form-control-sm" id="KdCoaAcc_FormLock" required style="width:100%; pointer-events: none;">
                                        <option value="" hidden selected disabled></option>
                                        <?php
                                        foreach ($accounts as $account) {
                                            $KdMsCoaProjectDt = $account['id'];
                                            $NmMsCoaProjectDt = $account['name'];

                                            echo "<option value=" . $KdMsCoaProjectDt . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetMsPrelim_FormLock" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_LockPrelim"></button>

                    <div class="modal-footer">
                        <div id="Loading_LockPrelim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_LockPrelim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_LockPrelim" class="btn btn-success btn-sm col-3">Lock/Unlock</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>