<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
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
                                    <label class="text-muted">Project</label>
                                    <input type="text" class="form-control form-control-sm   text-center" id="NmProjectDefault_FormAddPay">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Task To Do</label>
                                    <input type="text" class="form-control form-control-sm   text-center" id="IdTaskHd_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row text-center">
                            <div class="col-sm text-center">
                                <div class="form-group text-center">
                                    <select class="form-control form-control-sm text-center border border-success" id="TypePayment" required>
                                        <option value="" selected disabled>Choose Payment Type</option>
                                        <option value="1"> TOP UP</option>
                                        <option value="2"> REIMBURSE</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPay"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPay" style="display:none" />


                    </div>

                    <input type="number" id="IdProjectDefault_FormAddPay" readonly hidden>



                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">CANCEL</button>
                        <button type="button" id="BtnSave_AddPay" class="btn btn-success btn-sm col-2">SUBMIT</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TypePayment').change(function() {

            var TypePayment = $('#TypePayment').val();
            var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
            var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();

            $("#loaderIcon-DetailPay").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Detail_Pay.php',
                data: 'TypePayment=' + TypePayment + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay,
                success: function(data) {

                    $("#DetailPay").html(data);
                    $("#loaderIcon-DetailPay").hide();
                }
            });
        });
    });
</script>