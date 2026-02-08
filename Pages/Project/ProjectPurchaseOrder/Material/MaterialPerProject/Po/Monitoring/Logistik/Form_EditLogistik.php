<div id="Form_EditLogistik" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditLogistik"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditLogistik" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm-7 text-warning">
                                <i class="fa-solid fa-skull-crossbones"></i> KPI score will apply to this transaction
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InputBy_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">Transaction Inputed By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="InputBy_FormEditLogistik" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PostingBy_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">Transaction Posted By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="PostingBy_FormEditLogistik" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KpiScore_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">KPI Score</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control form-control-sm bg-secondary" id="KpiScore_FormEditLogistik" value="1" readonly>
                            </div>
                        </div>


                        <hr style="border: 0.5px solid;" class="text-warning">

                        <div class="form-group row">
                            <label for="NmProject_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormEditLogistik" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdPoHd_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">PO Number</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdPoHd_FormEditLogistik" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdGrHd_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">GR ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdGrHd_FormEditLogistik" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoSuratJalan_FormEditLogistik" class="col-sm col-form-label text-muted text-sm">No Surat Jalan</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NoSuratJalan_FormEditLogistik" placeholder="Delivery document">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglSuratJalan" class="col-sm col-form-label text-muted text-sm">Tgl Surat Jalan</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TglSuratJalan" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSuratJalan" id="TglSuratJalan_FormEditLogistik" placeholder="Delivery Date" />
                                    <div class="input-group-append" data-target="#TglSuratJalan" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglSuratJalan" class="col-sm col-form-label text-muted text-sm">Upload Surat Jalan</label>
                            <div class="col-sm-7">
                                <div class="form-group">
                                    <div class="input-group small">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FotoSj_FormEditLogistik">
                                            <label class="custom-file-label" for="FotoSj_FormEditLogistik">Optional</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>





                        <input type="number" id="IdProject_FormEditLogistik"  readonly hidden>
                        <input type="text" id="AsalTransaksi_FormEditLogistik" hidden readonly>
                        <input type="text" id="IdTaskHd_FormEditLogistik" hidden readonly>
                        <input type="text" id="IdProjectGr_FormEditLogistik" hidden readonly>
                        <input type="text" id="ShipTo_FormEditLogistik"  readonly hidden>
                        

                        <button type="reset" id="BtnReset_EditLogistik"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditLogistik">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditLogistik" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditLogistik" class="btn btn-danger btn-xs col-6">Process</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
    $('#TglSuratJalan').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<style>
    .custom-file-label {
        height: 30px;
        font-size: 12px;
    }
</style>