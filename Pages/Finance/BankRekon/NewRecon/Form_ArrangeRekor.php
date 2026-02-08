<div id="Form_ArrangeRekor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ArrangeRekor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ArrangeRekor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <input type="text" id="IdTrRekonHd_FormArrange">


                        <input type="number" id="JumlahDataGl_FormArrange">
                        <input type="number" id="JumlahDataStatment_FormArrange">

                        <button type="reset" id="BtnReset_ArrangeRekor"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ArrangeRekor">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_ArrangeRekor" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_ArrangeRekor" class="btn btn-info btn-xs col-6">Proccess</button>
                            </div>
                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>