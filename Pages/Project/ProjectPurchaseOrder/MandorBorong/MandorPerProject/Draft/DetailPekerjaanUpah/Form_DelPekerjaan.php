<div id="Form_DelPekerjaan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPekerjaan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPekerjaan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">SPK No</label>
                                    <input type="text" class = 'form-control form-control-sm' id="IdSpkUpahHd_FormDel" >
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">ID Detail</label>
                                    <input type="text" class = 'form-control form-control-sm' id="IdSpkUpahDt_FormDel" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="small">Group Pekerjaan</label>
                                    <input type="text" class = 'form-control form-control-sm' id="KdPekerjaanDetail_FormDel" >
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">&nbsp;</label>
                                    <input type="text" class = 'form-control form-control-sm' id="NmGroupDetail_FormDel" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">Nama Pekerjaan</label>
                                    <textarea  id="NmPekerjaanDetail_FormDel" rows="3" class = 'form-control form-control-sm'></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">Satuan</label>
                                    <input type="text" class = 'form-control form-control-sm text-center' id="NmMsItemSat_FormDel" >
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">Volume</label>
                                    <input type="text" class = 'form-control form-control-sm text-center' id="Volume_FormDel">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">Harga Satuan</label>
                                    <input type="text" class = 'form-control form-control-sm text-center' id="HargaSatuan_FormDel" >
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">Subtotal</label>
                                    <input type="text" class = 'form-control form-control-sm text-center' id="Subtotal_FormDel" >
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <input type="number"  id="IdProjectDefault_FormDel" readonly hidden>
                    <input type="text" id="StatusSpkUpahHd_FormDel" readonly hidden>
                    

                    <button type="reset" id="BtnReset_DelPekerjaan"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPekerjaan" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelPekerjaan" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPekerjaan" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
