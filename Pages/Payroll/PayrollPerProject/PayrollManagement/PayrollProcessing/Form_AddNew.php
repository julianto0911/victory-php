<div id="Form_AddNew" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNew"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddNew" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddNew" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddNew">
                            </div>
                        </div>

                        <div class=" row">
                            <label for="Periode_FormAddNew" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="Periode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Periode" id="Periode_FormAddNew" />
                                    <div class="input-group-append" data-target="#Periode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="FullDay_FormAddNew" class="col-sm col-form-label text-muted">Business days</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control form-control-sm" id="FullDay_FormAddNew" placeholder="Jumlah Hari kerja efektif bulan ini">
                            </div>
                        </div>

                        <div class="row">
                            <label for="KetHd_FormAddNew" class="col-sm col-form-label text-muted">Note</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetHd_FormAddNew" rows="2" spellcheck="false" placeholder="optional"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormAddNew" hidden readonly>

                    <button type="reset" id="BtnReset_AddNew"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddNew">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddNew" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddNew" class="btn btn-info btn-xs col-3">Create</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const Periode = new tempusDominus.TempusDominus(document.getElementById('Periode'), {
            localization: {
                dateFormats: {
                    L: 'MM-yyyy'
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
                    date: false,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>