<div id="Form_ManualRekon" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ManualRekon"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ManualRekon" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdRekonRekorDt_Statement" class="col-sm col-form-label text-muted">Id Bank Statement</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="IdRekonRekorDt_Statement">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglRekorKata_Statement" class="col-sm col-form-label text-muted">Date On Statement</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="TglRekorKata_Statement">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="JumlahRekorKata_Statement" class="col-sm col-form-label text-muted">Transaction Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="JumlahRekorKata_Statement">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetRekor_Statement" class="col-sm col-form-label text-muted">Transaction Amount</label>
                            <div class="col-sm-6">
                                <textarea class="form-control form-control-sm" id="KetRekor_Statement" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <select class="form-control form-control-sm border-warning" id="JenisTransaksi" required>
                                    <option value="" selected disabled>Filter Data</option>
                                    <option value="1">Tampilkan Yang Nominal Sesuai</option>
                                    <option value="2">Tampilkan Semua</option>
                                </select>
                            </div>
                        </div>


                        <span id="DetailJenisTransaksi"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailJenisTransaksi" style="display:none" />


                        <input type="text" id="TglRekor_Statement" hidden readonly>
                        <input type="text" id="Posisi_Statement" hidden readonly>

                        <input type="text" id="KdCoaDetailManualForm" hidden readonly>
                        <input type="text" id="TglAwalManualForm" hidden readonly>
                        <input type="text" id="TglAkhirManualForm" hidden readonly>
                        <input type="text" id="JumlahRekorRight_ManualForm" hidden readonly>
                        <input type="text" id="IdTrRekonHd_ManualForm" hidden readonly>

                        <button type="reset" id="BtnReset_ManualRekon"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ManualRekon">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_ManualRekon" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_ManualRekon" class="btn btn-warning btn-xs col-5">Process</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!---- drop down -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#JenisTransaksi').change(function() {
            var JenisTransaksi = $('#JenisTransaksi').val();
            var KdCoaDetailManualForm = $('#KdCoaDetailManualForm').val();
            var TglAwalManualForm = $('#TglAwalManualForm').val();
            var TglAkhirManualForm = $('#TglAkhirManualForm').val();
            var JumlahRekorKataManualForm = $('#JumlahRekorRight_ManualForm').val();
            var Posisi_Statement = $('#Posisi_Statement').val();



            $("#loaderIcon-Broker").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/BankRekon/NewRecon/DetailJenisTransaksi.php',
                data: 'JenisTransaksi=' + JenisTransaksi + '&KdCoaDetailManualForm=' + KdCoaDetailManualForm + '&TglAwalManualForm=' + TglAwalManualForm + '&TglAkhirManualForm=' + TglAkhirManualForm + '&JumlahRekorKataManualForm=' + JumlahRekorKataManualForm + '&Posisi_Statement=' + Posisi_Statement,
                success: function(data) {

                    $("#DetailJenisTransaksi").html(data);
                    $("#loaderIcon-DetailJenisTransaksi").hide();
                }
            });
        });
    });
</script>