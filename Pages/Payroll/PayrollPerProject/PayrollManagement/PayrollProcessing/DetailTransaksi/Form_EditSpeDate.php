<div id="Form_EditSpeDate" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditSpeDate"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_EditSpeDate" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdPaySpeDay_FormEditSpeDate" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdPaySpeDay_FormEditSpeDate">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmProject_FormEditSpeDate" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormEditSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="PeriodeKata_Hd_FormEditSpeDate" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormEditSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormEditSpeDate" class="col-sm col-form-label text-muted">Special Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="TglSpecialEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#TglSpecialEdit" id="TglSpecial_FormEditSpeDate" placeholder="Date" />
                                    <div class="input-group-append" data-target="#TglSpecialEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="KetDate_FormEditSpeDate" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetDate_FormEditSpeDate" placeholder="required"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormEditSpeDate" readonly hidden>
                    <input type="text" id="LastIdPay_FormEditSpeDate" readonly hidden>
                    <input type="text" id="TabWindow_FormEditSpeDate" readonly hidden>
                    <input type="text" id="Periode_Hd_FormEditSpeDate" readonly hidden>

                    <input type="text" id="TglAwal_FormEditSpeDate" readonly hidden>
                    <input type="text" id="TglAkhir_FormEditSpeDate" readonly hidden>

                    <input type="text" id="TglCutoff_Hd_FormEditSpeDate" readonly hidden>

                    <button type="reset" id="BtnReset_EditSpeDate"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditSpeDate">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditSpeDate" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditSpeDate" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const TglSpecialEdit = new tempusDominus.TempusDominus(document.getElementById('TglSpecialEdit'), {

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