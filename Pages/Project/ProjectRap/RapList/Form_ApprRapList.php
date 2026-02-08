<div id="Form_ApprRapList" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AppRapList"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AppRapList" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-book"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='IdTrRapHd_AppForm' readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-hotel"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='NmProjectView_AppForm'>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                                    </div>
                                    <textarea class="form-control"  rows="5" id='AlmtProjectView_AppForm'></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-danger">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluAppForm" value="true" required>
                                        <label class="form-check-label" for="CheckDuluAppForm">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Setelah RAP ini diapprove, Anda tidak dapat lagi merubah isi detail RAP dan RAP sudah dapat dijalankan untuk transaksi. <br>RAP ini akan berubah status menjadi Locked.
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text"  id='IdProjectView_AppForm' hidden>
                    

                    <button type="reset" id="BtnReset_AppRapList"></button>

                    <div class="modal-footer">
                        <div id="Loading_AppRapList" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_ApprRapList" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprRapList" class="btn btn-success btn-sm col-3">Approve Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
