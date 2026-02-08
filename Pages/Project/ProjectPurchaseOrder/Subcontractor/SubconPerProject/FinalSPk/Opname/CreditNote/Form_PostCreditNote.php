<div id="Form_PostCreditNote" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostCreditNote"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostCreditNote" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">ID CN</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSubkonCnDt_FormPostCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">No SPK</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_DefaultFormPostCreditNote">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Mandor</label>
                                        <input type="text" class="form-control form-control-sm" id="NmSupplierCreditNote_FormPostCreditNote">
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Keterangan</label>
                                    <textarea rows="3" class="form-control form-control-sm" placeholder="Isi dengan barang yang diambil. Semua nilai disini akan dipotong pada pembayaaran hasil opname" id="KetSubkonCnDt_FormPostCreditNote" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Total Pengambilan</label>
                                    <input type="text" class="form-control form-control-sm" id="TotalSubkonCnDt_FormPostCreditNote" placeholder="Sesuai bukti" spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Tanggal</label>
                                    <div class="input-group date" id="DatePicker-2" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#DatePicker-2" id="TglSubkonCnDt_FormPostCreditNote" required placeholder="Required" />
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
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatBuktiSwitch">
                                        <label class="custom-control-label text-muted" for="LihatBuktiSwitch">Lihat Bukti ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailLihatBukti"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailLihatBukti" style="display:none" />
                        
                      

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Pengajuan akan terhapus<br>
                                    <i class="fa-solid fa-forward text-success"></i> APPROVE, Pengajuan akan diteruskan ke Director<br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Alasan penolakan</label>
                                    <textarea rows="3" class="form-control form-control-sm" placeholder="Harus diisi jika Kasbon ditolak, Kosongkan jika kasbon di approve" id="AlasanTolak_FormPostCreditNote" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <input type="number"  id="IdSupplierCreditNote_FormPostCreditNote"  readonly hidden>
                    <input type="number" id= 'IdProjectDefault_FormPostCreditNote'  readonly hidden>
                    <input type="text" id= 'FotoBuktiSubkonCnDt_FormPostCreditNote'  readonly hidden>
                    <input type="number" id= 'IdTaskHd_FormPostCreditNote'  readonly hidden>
                    <input type="text" id= 'TabWindowDefault_FormPostCreditNote'  readonly hidden>

                    <button type="reset" id="BtnReset_PostCreditNote"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostCreditNote">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectCreditNote" class="btn btn-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_PostCreditNote" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostCreditNote" class="btn btn-success btn-sm col-2">Approve</button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch lihat bukti --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatBuktiSwitch").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProjectDefault_FormPostCreditNote =  $('#IdProjectDefault_FormPostCreditNote').val();
                    var FotoBuktiSubkonCnDt_FormPostCreditNote =  $('#FotoBuktiSubkonCnDt_FormPostCreditNote').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailLihatBukti").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/DetailLihatBukti.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormPostCreditNote=' + IdProjectDefault_FormPostCreditNote + '&FotoBuktiSubkonCnDt_FormPostCreditNote=' + FotoBuktiSubkonCnDt_FormPostCreditNote,
                    success: function(data) {

                        $("#DetailLihatBukti").html(data);
                        $("#loaderIcon-DetailLihatBukti").hide();
                    }
                });
            });
        });
    </script>




