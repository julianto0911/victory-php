<div id="Form_DelOtherCost" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelOtherCost"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelOtherCost" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                Are you sure want to delete this cost ?
                            </div>
                        </div>
                    </div>

                    <input type='text' id="IdPoHd_FormDelOtherCost" readonly hidden>
                    <input type='number' id="IdProject_FormDelOtherCost" readonly hidden>
                    <input type='number' id="IdPoCostDt_FormDelOtherCost" readonly hidden>
                    <input type='text' id="NmGeneralCost_FormDelOtherCost" readonly hidden>
                    <input type='text' id="Ppn_Default_FormDelOtherCost" readonly hidden>
                    <input type='text' id="PphId_FormDelOtherCost" readonly hidden>

                    <input type='text' id="KoefDpp_FormDelOtherCost" readonly hidden>


                    <button type="reset" id="BtnReset_DelOtherCost"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelOtherCost">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelOtherCost" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelOtherCost" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>