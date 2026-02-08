<div id="Form_ApprovePay" class="modal fade">
    <div class="modal-dialog  ">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprovePay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprovePay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Doc No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-sm" id="IdPayGeneral_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Total Pembayaran</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="TotalTagihan_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Kembali ke Finance untuk diperbaiki/hapus<br>
                                    <i class="fa-solid fa-forward text-success"></i> APPROVE, Menuju Finance untuk dibayar
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Alasan penolakan</label>
                                    <textarea rows="2" class="form-control form-control-sm" placeholder="Harus diisi jika ditolak, Kosongkan jika submit" id="AlasanTolak_FormApprovePay" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- default -->
                    <input type="number" id="IdProjectDefault_FormApprovePay" readonly hidden>
                    <input type="number" id="IdTaskHdDefault_FormApprovePay" readonly hidden>
                    <input type="number" id="TabWindowDefault_FormApprovePay" readonly hidden>
                    <input type="text" id="AsalTransaksiDefault_FormApprovePay" readonly hidden>
                    <input type="text" id="IdDraftHdDefault_FormApprovePay" readonly hidden>

                    <!-- content -->
                    <input type="number" id="IdTaskGeneral_FormApprovePay" readonly hidden> <!-- task berasal dari transaksi yang akan dikerjakan -->
                    <input type="number" id="TipePembayaranGeneral_FormApprovePay" readonly hidden>
                    <input type="text" id="IdOpnameGeneral_FormApprovePay" readonly hidden>

                    <!-- tax -->
                    <input type="text" id="TagihanPpnGeneral_FormApprovePay" readonly hidden>





                    <button type="reset" id="BtnReset_ApprovePay"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprovePay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectOwner" class="btn btn-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ApprovePay" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovePay" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>