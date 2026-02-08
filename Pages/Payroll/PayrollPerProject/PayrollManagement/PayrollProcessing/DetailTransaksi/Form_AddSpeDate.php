<div id="Form_AddSpeDate" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSpeDate"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddSpeDate" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddSpeDate" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="PeriodeKata_Hd_FormAddSpeDate" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormAddSpeDate">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormAddSpeDate" class="col-sm col-form-label text-muted">Special Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="TglSpecial" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#TglSpecial" id="TglSpecial_FormAddSpeDate" placeholder="Date" />
                                    <div class="input-group-append" data-target="#TglSpecial" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="KetDate_FormAddSpeDate" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetDate_FormAddSpeDate" placeholder="required"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormAddSpeDate" readonly hidden>
                    <input type="text" id="LastIdPay_FormAddSpeDate" readonly hidden>
                    <input type="text" id="TabWindow_FormAddSpeDate" readonly hidden>
                    <input type="text" id="Periode_Hd_FormAddSpeDate" readonly hidden>

                    <input type="text" id="TglAwal_FormAddSpeDate" readonly hidden>
                    <input type="text" id="TglAkhir_FormAddSpeDate" readonly hidden>

                    <input type="text" id="TglCutoff_Hd_FormAddSpeDate" readonly hidden>

                    <button type="reset" id="BtnReset_AddSpeDate"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSpeDate">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSpeDate" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSpeDate" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const TglSpecial = new tempusDominus.TempusDominus(document.getElementById('TglSpecial'), {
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