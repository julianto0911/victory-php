<div id="Form_ResponPm" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ResponPm"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ResponPm" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <input type="text" id="NmProject_FormResponPm" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <input type="text" id="TglDocKata_FormResponPm" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <textarea class="form-control form-control-sm" id="AlasanTolak_FormResponPm" placeholder="Harus diisi jika direject" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <i class="fa-solid fa-backward-fast text-danger"></i> Kembali ke Admin finance lapangan<br>
                                    <i class="fa-solid fa-forward-fast text-success"></i> Mengirim task ke oprational director
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormResponPm" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormResponPm" hidden readonly>
                    <input type="number" id="IdTaskHdDetailKalender_FormResponPm" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormResponPm" hidden readonly>
                    <input type="text" id="TglDoc_FormResponPm" hidden readonly>




                    <button type="reset" id="BtnReset_ResponPm"></button>

                    <div class="modal-footer">
                        <div id="Loading_ResponPm">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_ResponPm" class="btn btn-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ResponPm" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ResponPm" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>