<div id="Form_AddAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddAdj" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="Periode_FormAddAdj" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="PeriodeAdj" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PeriodeAdj" id="Periode_FormAddAdj" />
                                    <div class="input-group-append" data-target="#PeriodeAdj" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="TipePayrollAdj_FormAddAdj" class="col-sm col-form-label text-muted">Adjustment Type</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="TipePayrollAdj_FormAddAdj">
                                    <option value="G">General</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="InputSite_FormAddAdj" class="col-sm col-form-label text-muted">Position</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="InputSite_FormAddAdj">
                                    <option value=""></option>
                                    <option value="L">Site</option>
                                    <option value="H">Head Office</option>
                                </select>
                            </div>
                        </div>


                        <div class="row">
                            <label for="KetPayrollAdj_FormAddAdj" class="col-sm col-form-label text-muted">Note</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetPayrollAdj_FormAddAdj" rows="2" spellcheck="false" placeholder="optional"></textarea>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProject_FormAddAdj" hidden readonly>
                    <button type="reset" id="BtnReset_AddAdj"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddAdj">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddAdj" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddAdj" class="btn btn-info btn-xs col-3">Create</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const PeriodeAdj = new tempusDominus.TempusDominus(document.getElementById('PeriodeAdj'), {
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