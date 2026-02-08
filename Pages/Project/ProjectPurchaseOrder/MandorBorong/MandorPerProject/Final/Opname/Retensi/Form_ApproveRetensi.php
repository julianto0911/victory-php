<div id="Form_ApproveRetensi" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveRetensi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveRetensi" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm border-warning" type="text" value="RETENSI">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm" id="IdSpkUpahHd_DefaultFormApproveRetensi" type="text">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm" id="IdOpnameUpahHd_FormApproveRetensi" type="text">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Alasan Penolakan</label>
                                    <textarea class="text-sm form-control form-control-sm" placeholder="Wajib diisi jika ditolak, dan kosongkan jika disetujui" rows="2" id="AlasanPenolakanPosting_FormApproveRetensi"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatApproveRetensi">
                                        <label class="custom-control-label" for="LihatApproveRetensi">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRetensiApprove"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRetensiApprove" style="display:none" />

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <i class="text-warning">Dengan submit data ini, anda akan mengirimkan task ke PM</i>
                                </div>
                            </div>
                        </div>






                    </div>

                    <input type="number" id='IdProjectDefault_DefaultFormApproveRetensi' readonly hidden>
                    <input type="text" id="CatatanHd_FormApproveRetensi" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormApproveRetensi" readonly hidden>
                    <input type="text" id="TelegramNotif_FormApproveRetensi" readonly hidden>
                    <input type="text" id="IdTaskHd_FormApproveRetensi" readonly hidden>



                    <button type="reset" id="BtnReset_ApproveRetensi"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveRetensi">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_ApproveRetensi" class="btn bg-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ApproveRetensi" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveRetensi" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch detail -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatApproveRetensi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProjectDefault_FormAddRetensi = $('#IdProjectDefault_DefaultFormApproveRetensi').val();
                var IdSpkUpahHdDefault_FormAddRetensi = $('#IdSpkUpahHd_DefaultFormApproveRetensi').val();
                var TabWindowDefault_FormAddRetensi = 0;
                var UpahMaxPayOff_FormAddRetensi = 0;
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailRetensiApprove").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/DetailRetensi.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAddRetensi=' + IdProjectDefault_FormAddRetensi + '&IdSpkUpahHdDefault_FormAddRetensi=' + IdSpkUpahHdDefault_FormAddRetensi + '&TabWindowDefault_FormAddRetensi=' + TabWindowDefault_FormAddRetensi + '&UpahMaxPayOff_FormAddRetensi=' + UpahMaxPayOff_FormAddRetensi,
                success: function(data) {

                    $("#DetailRetensiApprove").html(data);
                    $("#loaderIcon-DetailRetensiApprove").hide();
                }
            });
        });
    });
</script>