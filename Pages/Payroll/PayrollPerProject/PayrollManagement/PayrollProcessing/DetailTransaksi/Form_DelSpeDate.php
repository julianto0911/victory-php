<div id="Form_DelSpeDate" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSpeDate"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelSpeDate" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdPaySpeDay_FormDelSpeDate" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdPaySpeDay_FormDelSpeDate">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmProject_FormDelSpeDate" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="PeriodeKata_Hd_FormDelSpeDate" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormDelSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormDelSpeDate" class="col-sm col-form-label text-muted">Special Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="TglSpecialEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#TglSpecialEdit" id="TglSpecial_FormDelSpeDate" placeholder="Date" />
                                    <div class="input-group-append" data-target="#TglSpecialEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="KetDate_FormDelSpeDate" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetDate_FormDelSpeDate" placeholder="required"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormDelSpeDate" readonly hidden>
                    <input type="text" id="LastIdPay_FormDelSpeDate" readonly hidden> 
                    <input type="text" id="TabWindow_FormDelSpeDate" readonly hidden>
                    <input type="text" id="Periode_Hd_FormDelSpeDate" readonly hidden>

                    <input type="text" id="TglAwal_FormDelSpeDate" readonly hidden>
                    <input type="text" id="TglAkhir_FormDelSpeDate" readonly hidden>

                    <input type="text" id="TglCutoff_Hd_FormDelSpeDate" readonly hidden>

                    <button type="reset" id="BtnReset_DelSpeDate"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSpeDate">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSpeDate" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSpeDate" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>