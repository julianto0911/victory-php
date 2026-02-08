<div id="Form_DelSlot" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSlot"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelSlot" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="StatusSlot_FormDelSlot" class="col-sm col-form-label text-muted">Status</label>
                            <div class="col-sm-8">
                                <select id="StatusSlot_FormDelSlot" class="form-control form-control-sm" disabled>
                                    <option value="Y">Active</option>
                                    <option value="N">Passive</option>
                                </select>
                            </div>
                        </div>


                        <div class="row">
                            <label for="NmProject_FormDelSlot" class="col-sm col-form-label text-muted">Operating Unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelSlot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmSlot_FormDelSlot" class="col-sm col-form-label text-muted">Slot Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmSlot_FormDelSlot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartSlot_FormDelSlot" class="col-sm col-form-label text-muted">Clock-in</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="StartSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartSlot" id="StartSlot_FormDelSlot" />
                                    <div class="input-group-append" data-target="#StartSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <label for="RestIn_FormDelSlot" class="col-sm col-form-label text-muted">Break-out</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="RestIn" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#RestIn" id="RestIn_FormDelSlot" />
                                    <div class="input-group-append" data-target="#RestIn" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <label for="RestOut_FormDelSlot" class="col-sm col-form-label text-muted">Break-in</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="RestOut" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#RestOut" id="RestOut_FormDelSlot" />
                                    <div class="input-group-append" data-target="#RestOut" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndSlot_FormDelSlot" class="col-sm col-form-label text-muted">Clock-out</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="EndSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndSlot" id="EndSlot_FormDelSlot" />
                                    <div class="input-group-append" data-target="#EndSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetSlot_FormDelSlot" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetSlot_FormDelSlot" placeholder="Oprional"></textarea>
                            </div>
                        </div>

                    </div>


                    <input type="text" id="IdProject_FormDelSlot" hidden readonly>
                    <input type="text" id="IdSlot_FormDelSlot" hidden readonly>

                    <button type="reset" id="BtnReset_DelSlot"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSlot">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSlot" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSlot" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>