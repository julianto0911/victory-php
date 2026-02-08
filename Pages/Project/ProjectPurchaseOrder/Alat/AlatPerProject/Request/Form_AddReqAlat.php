<div id="Form_AddReqAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddReqAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddReqAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="TglAlatInstallDt" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAlatInstallDt" id="TglAlatInstallDt_FormAddReqAlat" placeholder="Tgl pakai alat (HO perlu 2 hari untuk proses)" />
                                        <div class="input-group-append" data-target="#TglAlatInstallDt" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" placeholder="Masukan request alat anda disini" rows="6" spellcheck="false" id="KetAlatReqDt_FormAddReqAlat"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormAddReqAlat" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormAddReqAlat">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                            <quote class="text-warning"> Silahkan infokan ke project manager anda untuk segera approve request yang anda ajukan. <br>Hanya request yang sudah di approve yang dapat diproses HO. </quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <input type="number" id="IdProject_Default_FormAddReqAlat" readonly hidden>
                    <input type="text" id="NmProject_Default_FormAddReqAlat" readonly hidden>
                    <input type="text" id="TelegramNotif_FormAddReqAlat" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormAddReqAlat" readonly hidden>

                    <button type="reset" id="BtnReset_AddReqAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddReqAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddReqAlat" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddReqAlat" class="btn btn-info btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    $('#TglAlatInstallDt').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>