<div id="Form_GenFp" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_GenFp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_GenFp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="Year" class="col-sm-3 col-form-label">Year</label>
                            <div class="col-sm">
                                <div class="input-group date" id="Tahun" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tahun" id="Tahun_FormGenFp" placeholder="年" />
                                    <div class="input-group-append" data-target="#Tahun" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Start_FormGenFp" class="col-sm-3 col-form-label">Start From</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="Start_FormGenFp" data-inputmask='"mask": "999-99.99999999"' data-mask placeholder="开始">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="End_FormGenFp" class="col-sm-3 col-form-label">End</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="End_FormGenFp" data-inputmask='"mask": "999-99.99999999"' data-mask placeholder="结束">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                        <label class="form-check-label" for="CheckDulu">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                            <quote class="">Nomor faktur yang di generate akan langsung tersimpan pada database dan dapat langsuung digunakan. Klik disini untuk melanjutkan.</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_GenFp"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_GenFp">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_GenFp" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_GenFp" class="btn btn-info btn-xs col-6">Generate Now</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('#Tahun').datetimepicker({
        format: 'YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>