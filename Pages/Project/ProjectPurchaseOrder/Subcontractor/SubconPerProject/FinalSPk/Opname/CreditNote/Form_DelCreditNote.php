<div id="Form_DelCreditNote" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelCreditNote"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelCreditNote" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">ID CN</label>
                                    <input type="text" class="form-control" id="IdUpahCnDt_FormDelCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">No SPK</label>
                                    <input type="text" class="form-control" id="IdSpkUpahHd_DefaultFormDelCreditNote">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Mandor</label>
                                        <input type="text" class="form-control" id="IdMandorCreditNote_FormDelCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">&nbsp;</label>
                                    <input type="text" class="form-control" id="NmMandorCreditNote_FormDelCreditNote">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Keterangan</label>
                                    <textarea rows="5" class="form-control" placeholder="Isi dengan barang yang diambil. Semua nilai disini akan dipotong pada pembayaaran hasil opname" id="KetUpahCnDt_FormDelCreditNote" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Total Pengambilan</label>
                                    <input type="text" class="form-control" id="TotalUpahCnDt_FormDelCreditNote" placeholder="Sesuai bukti" spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Tanggal</label>
                                    <div class="input-group date" id="DatePicker-2" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#DatePicker-2" id="TglUpahCnDt_FormDelCreditNote" required placeholder="Required" />
                                        <div class="input-group-append" data-target="#DatePicker-2" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                     <label class="small">File Bukti Lama</label>
                                    <input type="text" class="form-control form-control-sm" id="FotoBuktiUpahCnDt_FormDelCreditNote" >   
                                </div>
                            </div>
                        </div>

                        
                        
                    </div>

                    <input type="number" id= 'IdProjectDefault_FormDelCreditNote'  readonly hidden>
                    <input type="text" id= 'TabWindowDefault_FormDelCreditNote'  readonly hidden>
                    <input type="number" id= 'IdTaskHd_FormDelCreditNote'  readonly hidden>


                    <button type="reset" id="BtnReset_DelCreditNote"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelCreditNote">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelCreditNote" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelCreditNote" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>




