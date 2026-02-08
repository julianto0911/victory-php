<div id="Form_OdApprovalCn" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_OdApprovalCn"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_OdApprovalCn" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">ID CN</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSubkonCnDt_FormOdApprovalCn">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">No SPK</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_FormOdApprovalCn">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Mandor</label>
                                        <input type="text" class="form-control form-control-sm" id="NmSupplierCreditNote_FormOdApprovalCn">
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Keterangan</label>
                                    <textarea rows="3" class="form-control form-control-sm" placeholder="Isi dengan barang yang diambil. Semua nilai disini akan dipotong pada pembayaaran hasil opname" id="KetSubkonCnDt_FormOdApprovalCn" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Total Pengambilan</label>
                                    <input type="text" class="form-control form-control-sm" id="TotalSubkonCnDt_FormOdApprovalCn" placeholder="Sesuai bukti" spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Tanggal</label>
                                    <div class="input-group date" id="DatePicker-2" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#DatePicker-2" id="TglSubkonCnDt_FormOdApprovalCn" required placeholder="Required" />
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
                                        <input type="checkbox" class="custom-control-input" id="LihatBuktiSwitch1">
                                        <label class="custom-control-label text-muted" for="LihatBuktiSwitch1">Lihat Bukti ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailLihatBukti1"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailLihatBukti1" style="display:none" />
                        
                      

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Pengajuan akan terhapus<br>
                                    <i class="fa-solid fa-forward text-success"></i> APPROVE, Pengajuan akan diteruskan ke Finance<br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Alasan penolakan</label>
                                    <textarea rows="3" class="form-control form-control-sm" placeholder="Harus diisi jika Kasbon ditolak, Kosongkan jika kasbon di approve" id="AlasanTolak_FormOdApprovalCn" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <input type="number"  id="IdSupplierCreditNote_FormOdApprovalCn"  readonly hidden>
                    <input type="number" id= 'IdProjectDefault_FormOdApprovalCn'  readonly hidden>
                    <input type="text" id= 'FotoBuktiSubkonCnDt_FormOdApprovalCn'  readonly hidden>
                    <input type="number" id= 'IdTaskHd_FormOdApprovalCn'  readonly hidden>
                    <input type="text" id= 'TabWindowDefault_FormOdApprovalCn'  readonly hidden>

                    <button type="reset" id="BtnReset_OdApprovalCn"></button>

                    <div class="modal-footer">
                        <div id="Loading_OdApprovalCn">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_OdRejectCn" class="btn btn-danger btn-sm col-2"><i class="fa-solid fa-backward"></i> Reject</button>
                        <button type="button" id="BtnClose_OdApprovalCn" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_OdApprovalCn" class="btn btn-success btn-sm col-2">Approve <i class="fa-solid fa-forward"></i> </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch lihat bukti --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatBuktiSwitch1").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProjectDefault_FormOdApprovalCn =  $('#IdProjectDefault_FormOdApprovalCn').val();
                    var FotoBuktiSubkonCnDt_FormOdApprovalCn =  $('#FotoBuktiSubkonCnDt_FormOdApprovalCn').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailLihatBukti1").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/DetailLihatBukti.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormPostCreditNote=' + IdProjectDefault_FormOdApprovalCn + '&FotoBuktiSubkonCnDt_FormPostCreditNote=' + FotoBuktiSubkonCnDt_FormOdApprovalCn,
                    success: function(data) {

                        $("#DetailLihatBukti1").html(data);
                        $("#loaderIcon-DetailLihatBukti1").hide();
                    }
                });
            });
        });
    </script>




