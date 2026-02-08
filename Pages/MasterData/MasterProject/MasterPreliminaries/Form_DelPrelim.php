<div id="Form_DelPrelim" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPrelim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPrelim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm border-danger text-center" id="LockMsKata_FormDel" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID</label>
                                    <input type="text" class="form-control form-control-sm" id='IdMsPrelim_FormDel' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select id="StatusMsPrelim_FormDel" class="form-control form-control-sm" style="pointer-events: none;">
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
                                    <label class="text-muted small">Nama Biaya</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsPrelim_FormDel' placeholder="required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Preliminaries Account</label>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectDt_FormDel" required style="width:100%; pointer-events: none;">
                                        <option value="" hidden selected disabled>Chart Of Account</option>
                                        <?php
                                        foreach ($coas as $coa) {
                                            $KdMsCoaProjectDt = $coa['id'];
                                            $NmMsCoaProjectDt = $coa['name'];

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
                                    <label class="text-muted small">Accounting Account</label>
                                    <select class="form-control form-control-sm" id="KdCoaAcc_FormDel" required style="width:100%; pointer-events: none;">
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
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetMsPrelim_FormDel" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_DelPrelim"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPrelim" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelPrelim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPrelim" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>