<div id="Form_InfoRapDet" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_InfoRapDet"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_InfoRapDet" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='KdMsCoaProjectDt_gabung_Form_Info' readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-regular fa-clipboard"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='NmRapDetailForm_Info' readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-info-circle"></i></span>
                                    </div>
                                    <textarea class="form-control text-muted" rows="10"  required id="KetRapDetailForm_Info" readonly></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-user-plus"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='LastUpdateByForm_Info' readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-clock-rotate-left"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='LastUpdateDateForm_Info' readonly>
                                </div>
                            </div>
                        </div>

                        

                        <input type="text"  id='IdTrRapDtForm_Info' readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_InfoRapDet"></button>

                    <div class="modal-footer">
                        <button type="button" id="BtnClose_InfoRapDet" class="btn btn-secondary btn-sm col-12" data-dismiss="modal">Close</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
