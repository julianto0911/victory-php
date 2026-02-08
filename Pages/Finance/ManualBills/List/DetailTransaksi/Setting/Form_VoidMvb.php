<div id="Form_VoidMvb" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidMvb"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidMvb" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-7 text-warning">
                                <i class="fa-solid fa-skull-crossbones"></i> KPI score will apply to this transaction
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InputByDba_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">Inputed By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="InputByDba_FormVoidMvb">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PostByDba_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">Posted By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="PostByDba_FormVoidMvb">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KpiScore_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">KPI Score (Point)</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control form-control-sm bg-secondary" id="KpiScore_FormVoidMvb" value="4" readonly>
                            </div>
                        </div>

                        <hr style="border: 0.5px solid;" class="text-warning">

                        <div class="form-group row">
                            <label for="IdMvb_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">Bills No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdMvb_FormVoidMvb" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="Alasan Void ( Required )" id="AlasanVoid_FormVoidMvb" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                        <label class="form-check-label" for="CheckDulu">
                                            <i class="fa-solid fa-triangle-exclamation "></i> Warning !<br>
                                            <li>Dengan menjalankan void ini, maka akan terbentuk jurnal line baru. </li>
                                            <li>User Id anda akan tercatat sebagai pihak yang bertanggungjawab jika terjadi sesuatu dikemudian hari.</li>
                                            <li>Harap setujui pernyataan ini untuk melanjutkan.</li>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="TabWindow_FormVoidMvb" hidden readonly>

                    <button type="reset" id="BtnReset_VoidMvb"></button>

                    <div class="row">
                        <div class="col-sm text-left">
                            <div id="Loading_VoidMvb">
                                <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <button type="button" id="BtnClose_VoidMvb" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                            <button type="button" id="BtnSave_VoidMvb" class="btn btn-danger btn-xs col-6">Void Now</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>