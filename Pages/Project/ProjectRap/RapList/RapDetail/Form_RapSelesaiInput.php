<div id="Form_RapSelesaiInput" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RapSelesaiInput"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RapSelesaiInput" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="row">
                        <div class="col-sm">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa-solid fa-book"></i></span>
                                </div>
                                <input type="text" class="form-control"  id= 'IdTrRapHd_selesai_form'  readonly spellcheck="false">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa-solid fa-hotel"></i></span>
                                </div>
                                <input type="text" class="form-control"  id= 'NmProject_selesai_form' readonly spellcheck="false"> 
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                                </div>
                                <textarea class="form-control" rows="5"  spellcheck="false" readonly id="AlmtProject_selesai_form"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-warning">
                        <div class="card-body">
                            <div class="row">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="CheckDulu_Selesai" value="true" required>
                                    <label class="form-check-label" for="CheckDulu_Selesai">
                                        <i class="fa-solid fa-triangle-exclamation"></i> <i>RAP yang sudah diselesaikan tidak dapat dirubah lagi.<br>Status RAP ini akan berubah dari Inputting menjadi Waiting for posting.</i>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <input type="text"  id='IdProject_Posting_Form' readonly value="<?php echo $IdProject; ?>" hidden>

                    <button type="reset" id="BtnReset_RapSelesaiInput"></button>

                    <div class="modal-footer">
                        <div id="Loading_RapSelesaiInput" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_RapSelesaiInput" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RapSelesaiInput" class="btn btn-warning btn-sm col-3">Selesaikan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
