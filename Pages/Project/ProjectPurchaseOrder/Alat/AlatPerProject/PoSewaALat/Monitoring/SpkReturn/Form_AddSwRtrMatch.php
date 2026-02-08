<div id="Form_AddSwRtrMatch" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSwRtrMatch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSwRtrMatch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdProjectDefault_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdProjectDefault_FormAddSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmProjectDefault_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-8">
                                <input type="text" id="NmProjectDefault_FormAddSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdAlatReturHd_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Return No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturHd_FormAddSwRtrMatch" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSpkSewaHd_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">References</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdSpkSewaHd_FormAddSwRtrMatch" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InvReturNo_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Return Document</label>
                            <div class="col-sm-8">
                                <input type="text" id="InvReturNo_FormAddSwRtrMatch" class="form-control form-control-sm" placeholder="required" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InvReturDate_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Return Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="InvReturDate" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvReturDate" id="InvReturDate_FormAddSwRtrMatch" placeholder="Gl Date" />
                                    <div class="input-group-append" data-target="#InvReturDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="DppReturHd_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">DPP</label>
                            <div class="col-sm-8">
                                <input type="text" id="DppReturHd_FormAddSwRtrMatch" class="form-control form-control-sm text-right">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PpnReturHd_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">PPN</label>
                            <div class="col-sm-8">
                                <input type="text" id="PpnReturHdMatching_FormAddSwRtrMatch" class="form-control form-control-sm text-right">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PphReturHdMatching_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">PPh</label>
                            <div class="col-sm-8">
                                <input type="text" id="PphReturHdMatching_FormAddSwRtrMatch" class="form-control form-control-sm text-right">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="SelisihGt_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Misc</label>
                            <div class="col-sm-8">
                                <input type="text" id="SelisihGt_FormAddSwRtrMatch" class="form-control form-control-sm text-right">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="GrandTotalReturMatching_FormAddSwRtrMatch" class="col-sm col-form-label text-muted">Grand Total</label>
                            <div class="col-sm-8">
                                <input type="text" id="GrandTotalReturMatching_FormAddSwRtrMatch" class="form-control form-control-sm text-right">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Solusi_FormAddSwRtrMatch" class="col-sm col-form-label text-muted" title="Jika di check refund, maka masuk ke outstanding inflow. Jika uncheck akan masuk ke outstanding outflow">Refund / CN <i class="fa-solid fa-circle-info text-warning fa-beat"></i></label>
                            <div class="col-sm-8">
                                <div class='custom-control custom-checkbox'>
                                    <input type='checkbox' name='Solusi_FormAddSwRtrMatch' id='Solusi_FormAddSwRtrMatch' class='custom-control-input' value="true">
                                    <label for='Solusi_FormAddSwRtrMatch' class='custom-control-label'></label>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>

                    <input id="IdDivPengirim_FormAddSwRtrMatch" hidden readonly>
                    <input id="AsalTransaksi_FormAddSwRtrMatch" hidden readonly>
                    <input id="IdTaskHd_FormAddSwRtrMatch" hidden readonly>

                    <button type="reset" id="BtnReset_AddSwRtrMatch"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSwRtrMatch">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSwRtrMatch" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSwRtrMatch" class="btn btn-warning btn-xs col-3">Save matching</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const InvReturDate = new tempusDominus.TempusDominus(document.getElementById('InvReturDate'), {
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