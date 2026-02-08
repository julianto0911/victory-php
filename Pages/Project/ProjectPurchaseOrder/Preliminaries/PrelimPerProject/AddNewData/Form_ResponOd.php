<div id="Form_ResponOd" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ResponOd"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ResponOd" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <input type="text" id="NmProject_FormResponOd" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <input type="text" id="TglDocKata_FormResponOd" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <textarea class="form-control form-control-sm" id="AlasanTolak_FormResponOd" placeholder="Harus diisi jika direject" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <i class="fa-solid fa-backward-fast text-danger"></i> Kembali ke Admin finance lapangan<br>
                                    <i class="fa-solid fa-forward-fast text-success"></i> Mengirim task ke finance untuk validasi
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormResponOd" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormResponOd" hidden readonly>
                    <input type="number" id="IdTaskHdDetailKalender_FormResponOd" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormResponOd" hidden readonly>
                    <input type="text" id="TglDoc_FormResponOd" hidden readonly>

                    <button type="reset" id="BtnReset_ResponOd"></button>

                    <div class="modal-footer">
                        <div id="Loading_ResponOd">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_ResponOd" class="btn btn-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ResponOd" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ResponOd" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>