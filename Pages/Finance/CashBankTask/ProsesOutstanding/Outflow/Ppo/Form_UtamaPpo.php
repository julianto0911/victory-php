<div id="Form_UtamaPpo" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UtamaPpo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UtamaPpo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                Document No
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdPrelimReqHd_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                Project
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                lawan Transaksi
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                Jumlah Tagihan
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="TotalDibayar_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                Sisa Pembayaran
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="SisaPembayaran_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                Jumlah Pembayaran
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="JumlahPembayaran_FormPpo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                Tanggal Pembayaran
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                        <div class="input-group date" id="TglBayar_Ppo" data-target-input="nearest" >
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar_Ppo" id="TglBayar_FormPpo" placeholder="Pilih tanggal"/>
                                            <div class="input-group-append" data-target="#TglBayar_Ppo" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                Pembayaran Dari
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm"  id="CashBank_FormPpo" required>  
                                        <option value="" selected disabled>Pilih</option>
                                        <option value="kas">Kas</option>
                                        <option value="bank">Bank</option>  
                                    </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCashBankPpo"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBankPpo" style="display:none" />
                        
                       


                    </div>


                    <input type="text" id="TypeTrans_FormPpo" hidden>
                    <input type="text" id="IdProject_FormPpo" hidden>
                    <input type="text" id="IdLawanTrans_FormPpo" hidden>

                    <button type="reset" id="BtnReset_UtamaPpo"></button>

                    <div class="modal-footer">
                        <div id="Loading_UtamaPpo">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_UtamaPpo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_UtamaPpo" class="btn btn-danger btn-sm col-3">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- datetime propertis -->
    <script>
        $('#TglBayar_Ppo').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

<!-- kas bank -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#CashBank_FormPpo').change(function() {

                var CashBank_FormPpo = $('#CashBank_FormPpo').val();

                $("#loaderIcon-DetailCashBankPpo").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Ppo/DetailCashBankPpo.php',
                        data: 'CashBank_FormPpo=' + CashBank_FormPpo,
                        success: function(data) {
                            $("#DetailCashBankPpo").html(data);
                            $("#loaderIcon-DetailCashBankPpo").hide();
                    }
                });
            });
        });
    </script>

