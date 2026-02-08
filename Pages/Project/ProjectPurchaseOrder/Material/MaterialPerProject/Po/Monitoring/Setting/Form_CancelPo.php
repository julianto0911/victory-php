<div id="Form_CancelPo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_CancelPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_CancelPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">


                        <!-- PO BELUM TERBAYUAR DAN BELUM ADA PENERIMAAN BARANG -->
                        <div class="card">
                            <div class="card-body border border-success">
                                <div class="row">
                                    <div class="col-sm form-group text-center">
                                        PO belum ada penerimaan barang dan belum ada pembayaran.
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <button type="button" id="BtnSave_CancelPo_1" class="btn btn-outline-success col-sm text-left">Saya ingin membuka kembali PO ini</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <button type="button" id="BtnSave_CancelPo_2" class="btn btn-outline-success col-sm text-left">Saya ingin menghapus PO ini dan mengembalikan DO ke Proyek</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <button type="button" id="BtnSave_CancelPo_3" class="btn btn-outline-success col-sm text-left">Saya ingin menghapus PO dan DO sekeligus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>


                        <!-- PO SUDAH TERBAYAR DAN BELUM ADA PENERIMAAN BARANG -->
                        <div class="card">
                            <div class="card-body border border-warning">
                                <div class="row">
                                    <div class="col-sm text-center form-group">
                                        PO Sudah dibayar dan belum ada penerimaan logistic <br>( Retur pembayaran akan otomatis masuk ke outstanding finance inflow )
                                    </div>
                                </div>

                                <div class="row">
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <button type="button" id="BtnSave_CancelPo_4" class="btn btn-outline-warning col-sm text-left">Saya ingin retur PO dan retur pembayaran</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <!-- PO YANG SUDAH ADA RECODD VOID -->
                        <div class="card">
                            <div class="card-body border border-danger">
                                <div class="row">
                                    <div class="col-sm text-center form-group">
                                        PO open atau yang sudah ada record void.
                                    </div>
                                </div>

                                <div class="row">
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <button type="button" id="BtnSave_CancelPo_5" class="btn btn-outline-danger col-sm text-left">Saya ingin cancel PO</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- CHECK LIST TERM AND COND -->
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormCancelPo" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormCancelPo">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Perhatian : <br>
                                            <li>PO yang sudah dihapus tidak dapat dikembalikan lagi. </li>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- default --->
                        <input type="number" id="IdProjectDefault_FormCancelPo" hidden readonly>
                        <input type="text" id="IdPoHd_FormCancelPo" hidden readonly>
                        <input type="number" id="IdDivPengirim_FormCancelPo" hidden readonly>
                        <input type="text" id="AsalTransaksi_FormCancelPo" hidden readonly>

                        <button type="reset" id="BtnReset_CancelPo"></button>

                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <div id="Loading_CancelPo">
                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                </div>

                <button type="button" id="BtnClose_CancelPo" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
            </div>

        </div>

    </div>
</div>