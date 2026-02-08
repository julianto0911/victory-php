<div id="Form_DelHujan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelHujan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelHujan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdHd_FormDelHujan" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormDelHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEvenDt_FormDelHujan" class="col-sm col-form-label text-muted">Force Majeure ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEvenDt_FormDelHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormDelHujan" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TipePayrollAdjKata_FormDelHujan" class="col-sm col-form-label text-muted">Even</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TipePayrollAdjKata_FormDelHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglPayrollAdjKata_FormDelHujan" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TglPayrollAdjKata_FormDelHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartEven_FormDelHujan" class="col-sm col-form-label text-muted">Start</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="StartEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartEdit" id="StartEven_FormDelHujan" />
                                    <div class="input-group-append" data-target="#StartEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndEven_FormDelHujan" class="col-sm col-form-label text-muted">End</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="EndEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndEdit" id="EndEven_FormDelHujan" />
                                    <div class="input-group-append" data-target="#EndEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="KetEven_FormDelHujan" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" placeholder="optional" id="KetEven_FormDelHujan"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormDelHujan" readonly hidden>
                        <input type="text" id="TipePayrollAdj_FormDelHujan" readonly hidden>
                        <input type="text" id="TglPayrollAdj_FormDelHujan" readonly hidden>

                        <button type="reset" id="BtnReset_DelHujan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelHujan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelHujan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelHujan" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>