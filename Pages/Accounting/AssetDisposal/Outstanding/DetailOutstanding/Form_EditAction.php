<div id="Form_EditAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditAction"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditAction" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="TglDisposal_FormEditAction" class="col-sm col-form-label text-muted">Disposal Date</label>
                            <div class="col-7">
                                <div class="input-group date" id="TglDisposalEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#TglDisposalEdit" id="TglDisposal_FormEditAction" placeholder="Accounting Date" />
                                    <div class="input-group-append" data-target="#TglDisposalEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="AccAction_FormEditAction" class="col-sm col-form-label text-muted">Categories</label>
                            <div class="col-7">
                                <select class="form-control form-control-sm" style="width: 100%;" id="AccAction_FormEditAction">
                                    <option value="" disabled selected>Select One</option>
                                    <option value="1">Asset Disposal by Sale</option>
                                    <option value="2">Asset Disposal by Write-off</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" placeholder="Remark (Optional)" rows="4" id="AccRemark_FormEditAction"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormEditAction" hidden>
                        <input type="number" id="TabWindow_FormEditAction" hidden>
                        <input type="text" id="TanggalPenyusutanAkhirGlobal_FormEditAction" hidden>


                        <button type="reset" id="BtnReset_EditAction"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditAction">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditAction" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditAction" class="btn btn-warning btn-xs col-6">Edit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const TglDisposalEdit = new tempusDominus.TempusDominus(document.getElementById('TglDisposalEdit'), {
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