<div id="Form_AddTanggal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTanggal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTanggal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="input-group date" id="TglDoc" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglDoc" id="TglDoc_FormAdd" placeholder="Select Date" />
                                        <div class="input-group-append" data-target="#TglDoc" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormAddTanggal" readonly hidden>

                    </div>

                    <button type="reset" id="BtnReset_AddTanggal"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTanggal">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddTanggal" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTanggal" class="btn btn-info btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    $('#TglDoc').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true,
        minDate: moment().startOf('day').subtract(365, 'days').toDate(),

    });
</script>