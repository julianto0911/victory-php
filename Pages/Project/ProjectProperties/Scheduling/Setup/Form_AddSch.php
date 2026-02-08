<div id="Form_AddSch" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Project</label>
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormAddSch">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Tanggal</label>
                                    <div class="input-group date" id="TglSchDt1" data-target-input="nearest" >
                                        <input type="text" class="form-control form-control-sm datepicker-input" data-target="#TglSchDt1" id="TglSchDt_FormAddSch" placeholder="Pilih tanggal"/>
                                        <div class="input-group-append" data-target="#TglSchDt1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                <label class="text-muted">Rencana Kumulatif</label>
                                    <div class="input-group mb-3 input-group-sm">
                                        <input type="number" class="form-control form-control-sm" id="RencanaKumulatif_FormAddSch" min="0" placeholder="Tanpa tanda %">
                                        <div class="input-group-append">
                                            <span class="input-group-text">&nbsp; %&nbsp;</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormAddSch" hidden>
                    <input type="text" id="IdSchHd_FormAddSch" hidden>

                    <button type="reset" id="BtnReset_AddSch"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSch">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSch" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSch" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


    <script>
        $('#TglSchDt1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

     <style>
        /* remove arrowinput number */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }
    </style>
