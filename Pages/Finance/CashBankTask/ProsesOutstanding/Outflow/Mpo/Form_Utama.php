<div id="Form_Utama" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Utama"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Utama" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdTrans_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Project</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Supplier</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_Form">
                                        <label class="custom-control-label" for="Switch_Form">View Transaction Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailTrans"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTrans" style="display:none" />


                    </div>


                    <input type="text" id="TypeTrans_Form" hidden>
                    <input type="text" id="IdProject_Form" hidden>
                    <input type="text" id="IdLawanTrans_Form1" hidden>

                    <button type="reset" id="BtnReset_Utama"></button>

                    <div class="modal-footer">
                        <div id="Loading_Utama">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Utama" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Utama" class="btn btn-danger btn-sm col-3">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_Form").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var TypeTrans_Form =  $('#TypeTrans_Form').val();
                    var IdProject_Form =  $('#IdProject_Form').val();
                    var IdTrans_Form  =  $('#IdTrans_Form').val();
                    var NmProject_Form  =  $('#NmProject_Form').val();
                    var IdLawanTrans_Form  =  $('#IdLawanTrans_Form1').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailTrans").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Mpo/DetailTrans.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&TypeTrans_Form=' + TypeTrans_Form + '&IdProject_Form=' + IdProject_Form + '&IdTrans_Form=' + IdTrans_Form + '&NmProject_Form=' + NmProject_Form + '&IdLawanTrans_Form=' + IdLawanTrans_Form,
                    success: function(data) {

                        $("#DetailTrans").html(data);
                        $("#loaderIcon-DetailTrans").hide();
                    }
                });
            });
        });
    </script>
