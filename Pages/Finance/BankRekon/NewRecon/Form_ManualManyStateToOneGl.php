<div id="Form_ManualManyStateToOneGl" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ManualManyStateToOneGl"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ManualManyStateToOneGl" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdGlD_Gl" class="col-sm col-form-label text-muted">Id General Ledger</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="IdGlD_Gl">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglGlHd_Gl" class="col-sm col-form-label text-muted">Ledger Header No</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="IdGlHd_Gl">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NilaiDt_Gl" class="col-sm col-form-label text-muted">Ledger Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="NilaiDtKata_Gl">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetGL_Gl" class="col-sm col-form-label text-muted">Ledger Description</label>
                            <div class="col-sm-6">
                                <textarea class="form-control form-control-sm" id="KetGL_Gl" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <select class="form-control form-control-sm border-info" id="JenisTransaksi_Gl" required>
                                    <option value="" selected disabled>Filter Data</option>
                                    <option value="1">Tampilkan Yang Nominal Sesuai</option>
                                    <option value="2">Tampilkan Semua</option>
                                </select>
                            </div>
                        </div>


                        <span id="DetailJenisTransaksi_Gl"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailJenisTransaksi_Gl" style="display:none" />


                        <input type="text" id="Posisi_Gl" readonly hidden>
                        <input type="text" id="KdCoaDetail_Gl" readonly hidden>
                        <input type="text" id="TglAwal_Gl" readonly hidden>
                        <input type="text" id="TglAkhir_Gl" readonly hidden>
                        <input type="text" id="JumlahDataGl_Gl" readonly hidden>
                        <input type="text" id="IdTrRekonHd_Gl" readonly hidden>
                        <input type="number" id="IdMsBank_Gl" readonly hidden>

                        <input type="text" id="NilaiDt_Gl" readonly hidden>
                        <input type="text" id="TglGlHd_Gl" readonly hidden>




                        <button type="reset" id="BtnReset_ManualManyStateToOneGl"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ManualManyStateToOneGl">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_ManualManyStateToOneGl" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_ManualManyStateToOneGl" class="btn btn-info btn-xs col-5">Process</button>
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
        $('#JenisTransaksi_Gl').change(function() {
            var JenisTransaksi_Gl = $('#JenisTransaksi_Gl').val();
            var KdCoaDetail_Gl = $('#KdCoaDetail_Gl').val();
            var TglAwal_Gl = $('#TglAwal_Gl').val();
            var TglAkhir_Gl = $('#TglAkhir_Gl').val();
            var JumlahDataGl_Gl = $('#JumlahDataGl_Gl').val();
            var Posisi_Gl = $('#Posisi_Gl').val();
            var NilaiDt_Gl = $('#NilaiDt_Gl').val();
            var IdMsBank_Gl = $('#IdMsBank_Gl').val();
            var IdTrRekonHd_Gl = $('#IdTrRekonHd_Gl').val();


            $("#loaderIcon-Broker").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/BankRekon/NewRecon/DetailJenisTransaksi_ManualManyStateToOneGl.php',
                data: 'JenisTransaksi_Gl=' + JenisTransaksi_Gl + '&KdCoaDetail_Gl=' + KdCoaDetail_Gl + '&TglAwal_Gl=' + TglAwal_Gl + '&TglAkhir_Gl=' + TglAkhir_Gl + '&JumlahDataGl_Gl=' + JumlahDataGl_Gl + '&Posisi_Gl=' + Posisi_Gl + '&NilaiDt_Gl=' + NilaiDt_Gl + '&IdMsBank_Gl=' + IdMsBank_Gl + '&IdTrRekonHd_Gl=' + IdTrRekonHd_Gl,
                success: function(data) {

                    $("#DetailJenisTransaksi_Gl").html(data);
                    $("#loaderIcon-DetailJenisTransaksi_Gl").hide();
                }
            });
        });
    });
</script>