<div id="Form_PostRetensi" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostRetensi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostRetensi" class="callout callout-warning text-warning"></div>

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
                                    <input class="form-control form-control-sm" id="IdSpkUpahHd_DefaultFormPostRetensi" type="text">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm" id="IdOpnameUpahHd_FormPostRetensi" type="text">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Alasan Penolakan</label>
                                    <textarea class="text-sm form-control form-control-sm" placeholder="Wajib diisi jika ditolak, dan kosongkan jika disetujui" rows="2" id="AlasanPenolakanPosting_FormPostRetensi"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatPostRetensi">
                                        <label class="custom-control-label" for="LihatPostRetensi">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRetensiPost"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRetensiPost" style="display:none" />

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <i class="text-warning">Dengan submit data ini, anda akan mengirimkan task ke PM</i>
                                </div>
                            </div>
                        </div>






                    </div>

                    <input type="number" id='IdProjectDefault_DefaultFormPostRetensi' readonly hidden>
                    <input type="text" id="CatatanHd_FormPostRetensi" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormPostRetensi" readonly hidden>
                    <input type="text" id="TelegramNotif_FormPostRetensi" readonly hidden>
                    <input type="text" id="IdTaskHd_FormPostRetensi" readonly hidden>



                    <button type="reset" id="BtnReset_PostRetensi"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostRetensi">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_PostRetensi" class="btn bg-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_PostRetensi" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostRetensi" class="btn bg-fuchsia btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch detail -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatPostRetensi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProjectDefault_FormAddRetensi = $('#IdProjectDefault_DefaultFormPostRetensi').val();
                var IdSpkUpahHdDefault_FormAddRetensi = $('#IdSpkUpahHd_DefaultFormPostRetensi').val();
                var TabWindowDefault_FormAddRetensi = 0;
                var UpahMaxPayOff_FormAddRetensi = 0;
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailRetensiPost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/DetailRetensi.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAddRetensi=' + IdProjectDefault_FormAddRetensi + '&IdSpkUpahHdDefault_FormAddRetensi=' + IdSpkUpahHdDefault_FormAddRetensi + '&TabWindowDefault_FormAddRetensi=' + TabWindowDefault_FormAddRetensi + '&UpahMaxPayOff_FormAddRetensi=' + UpahMaxPayOff_FormAddRetensi,
                success: function(data) {

                    $("#DetailRetensiPost").html(data);
                    $("#loaderIcon-DetailRetensiPost").hide();
                }
            });
        });
    });
</script>