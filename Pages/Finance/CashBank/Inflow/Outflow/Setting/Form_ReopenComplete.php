<div id="Form_ReopenComplete" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ReopenComplete"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ReopenComplete" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-7 text-warning">
                                <i class="fa-solid fa-skull-crossbones"></i> KPI score will apply to this transaction
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InputByDba_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction Inputed By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="InputByDba_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PostByDba_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction Posted By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="PostByDba_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KpiScore_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">KPI Score (Point)</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control form-control-sm bg-secondary" id="KpiScore_FormVoidMvb" value="3" readonly>
                            </div>
                        </div>

                        <hr style="border: 0.5px solid;" class="text-warning">

                        <div class="form-group row">
                            <label for="IdNcbHd_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbHd_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlasanVoid" class="col-sm col-form-label text-muted text-sm">Alasan</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" rows="2" placeholder="Alasan Void ( Required )" id="AlasanVoid_FormReopenComplete"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Pilihan" class="col-sm col-form-label text-muted text-sm">What is your problem ? </label>
                            <div class="col-sm-7">
                                <select name="Pilihan" id="Pilihan" class="form-control form-control-sm">
                                    <option value="" disabled selected> Choose One </option>
                                    <option value="1"> Ingin mengganti source of fund</option>
                                    <option value="2"> Others</option>
                                </select>
                            </div>
                        </div>

                        <span id="DetailPilihan"></span>
                        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPilihan" style="display:none" />

                        <input type="text" id="StatusNcbHd_Index_FormReopenComplete" readonly hidden>
                        <input type="text" id="TipeTransHd_FormReopenComplete" readonly hidden>
                        <input type="text" id="IdMsVoucher_FormReopenComplete" readonly hidden>



                        <button type="reset" id="BtnReset_ReopenComplete"></button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#Pilihan').change(function() {

            var Pilihan = $('#Pilihan').val();
            var IdNcbHd = $('#IdNcbHd_FormReopenComplete').val();

            $("#loaderIcon-DetailPilihan").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/Setting/DetailPilihan.php',
                data: 'Pilihan=' + Pilihan + '&IdNcbHd=' + IdNcbHd,
                success: function(data) {
                    $("#DetailPilihan").html(data);
                    $("#loaderIcon-DetailPilihan").hide();
                }
            });
        });
    });
</script>