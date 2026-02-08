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
                        <div class="form-group row">
                            <label for="aaaaa" class="col-4 col-form-label text-muted">Open Transaction</label>
                            <div class="col-sm">
                                <div class="input-group date" id="TglDoc" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#TglDoc" id="TglDoc_FormAdd" placeholder="New Date" value="Select Date" />
                                    <div class="input-group-append" data-target="#TglDoc" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormAddTanggal" readonly hidden>
                        <input type="text" id="PakaiRapDefault_FormAddTanggal" readonly hidden>
                        <input type="text" id="NmProject_FormAddTanggal" readonly hidden>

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
    $(document).ready(function() {
        const TglDoc = new tempusDominus.TempusDominus(document.getElementById('TglDoc'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>