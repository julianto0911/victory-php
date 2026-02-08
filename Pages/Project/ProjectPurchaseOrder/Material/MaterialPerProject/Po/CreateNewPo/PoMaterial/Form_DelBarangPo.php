<div id="Form_DelBarangPo" class="modal fade ">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelBarangPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelBarangPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdBarang_FormDel" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    Are you sure want to delete this item ?
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type='text' id="IdPoReqDt_FormDel" hidden readonly>
                    <input type='text' id="IdPoDt_FormDel" hidden readonly>
                    <input type='text' id="IdPoHd_FormDel" hidden readonly>
                    <input type='text' id="IdProject_FormDel" hidden readonly>
                    <input type='text' id="HargaSatuan_FormDel" hidden readonly>
                    <input type='text' id="Ppn_Default_FormDel" hidden readonly>
                    <input type='text' id="PphId_FormDel" hidden readonly>

                    <input type='text' id="KoefDpp_FormDel" readonly hidden>



                    <button type="reset" id="BtnReset_DelBarangPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelBarangPo" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelBarangPo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelBarangPo" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>