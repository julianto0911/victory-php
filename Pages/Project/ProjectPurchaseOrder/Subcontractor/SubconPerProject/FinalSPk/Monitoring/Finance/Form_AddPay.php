<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm border border-warning text-center" id="IdSpkSubkonHd_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekTrans">
                                        <label class="custom-control-label" for="SwichCekTrans">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekTrans"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekTrans" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Pengajuan akan terhapus<br>
                                    <i class="fa-solid fa-forward text-warning"></i> APPROVE, Pengajuan akan diteruskan ke Finance<br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Alasan penolakan</label>
                                    <textarea rows="2" class="form-control form-control-sm" placeholder="Harus diisi jika ditolak, Kosongkan jika submit" id="AlasanTolak_FormAddPay" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormAddPay" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddPay" readonly hidden>
                    <input type="number" id="IdSupplier_FormAddPay" readonly hidden>


                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <!--<button type="button" id="BtnSave_RejectPay" class="btn btn-danger btn-sm col-2"><i class="fa-solid fa-backward"></i> REJECT</button>-->
                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">CANCEL</button>
                        <button type="button" id="BtnSave_AddPay" class="btn btn-warning btn-sm col-2">SUBMIT <i class="fa-solid fa-forward"></i> </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTrans -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekTrans").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkSubkonHd_FormAddPay = $('#IdSpkSubkonHd_FormAddPay').val();
                var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
                var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekTrans").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Detail_Pay.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkSubkonHd_FormAddPay=' + IdSpkSubkonHd_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay,
                success: function(data) {

                    $("#DetailCekTrans").html(data);
                    $("#loaderIcon-DetailCekTrans").hide();
                }
            });
        });
    });
</script>