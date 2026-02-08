<div id="Form_EditSch" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditSch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditSch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted">ID</label>
                                    <input type="number" class="form-control form-control-sm" id="IdSchDt_FormEditSch">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Project</label>
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormEditSch">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Tanggal</label>
                                    <div class="input-group date" id="TglSchDt" data-target-input="nearest" >
                                        <input type="text" class="form-control form-control-sm datepicker-input" data-target="#TglSchDt" id="TglSchDt_FormEditSch"/>
                                        <div class="input-group-append" data-target="#TglSchDt" data-toggle="datetimepicker">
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
                                        <input type="number" class="form-control form-control-sm" id="RencanaKumulatif_FormEditSch" min="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text">&nbsp; %&nbsp;</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormEditSch" hidden>
                    <input type="text" id="IdSchHd_FormEditSch" hidden>

                    <button type="reset" id="BtnReset_EditSch"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditSch">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditSch" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditSch" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <script>
        $('#TglSchDt').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly:true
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
