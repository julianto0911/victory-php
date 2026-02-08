<div id="Form_ViewRtr" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ViewRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ViewRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="SpkTipe_FormViewRtr" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-3">
                                <input type="text" id="IdProjectDefault_FormViewRtr" class="form-control form-control-sm">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" id="NmProjectDefault_FormViewRtr" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdAlatReturHd_FormViewRtr" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdAlatReturHd_FormViewRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetAlatReturHd_FormViewRtr" class="col-sm col-form-label text-muted">Alasan Return</label>
                            <div class="col-sm-9">
                                <input type="text" id="KetAlatReturHd_FormViewRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TipeSpk_FormViewRtr" class="col-sm col-form-label text-muted">Work Order Type</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="TipeSpk_FormViewRtr" style="pointer-events: none;">
                                    <option value="" disabled selected>Choose One</option>
                                    <option value="B">Beli</option>
                                    <option value="S">Sewa</option>
                                    <option value="M">Service & Maintanance</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSupplier_FormViewRtr" class="col-sm col-form-label text-muted">Vendor</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdSupplier_FormViewRtr" style="pointer-events: none;">
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdSupplier,
                                                                        NmSupplier
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        StatusSupplier = 'y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdSupplier = $data_q1['IdSupplier'];
                                        $NmSupplier = $data_q1['NmSupplier'];

                                        echo "<option value='$IdSupplier'>$IdSupplier - $NmSupplier</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSpkAlatHd_FormViewRtr" class="col-sm col-form-label text-muted">References</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdSpkAlatHd_FormViewRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="ValidasiView">
                                        <label class="custom-control-label" for="ValidasiView">Click here for detail data</label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <span id="DetailView"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailView" style="display:none" />

                        <input type="text" id="PakaiRapDefault_FormViewRtr" hidden>

                        <button type="reset" id="BtnReset_ViewRtr"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ViewRtr">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <button type="button" id="BtnClose_ViewRtr" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>

                    </div>
                </form>


                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#ValidasiView").on('change', function() {
                            if ($(this).is(':checked')) {
                                var NilaiValidasi = 1;
                                var d_IdAlatReturHd = $('#IdAlatReturHd_FormViewRtr').val();
                            } else {
                                var NilaiValidasi = 0;
                            }

                            $("#loaderIcon-DetailView").show();

                            $.ajax({
                                cache: false,
                                type: 'POST',
                                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/DetailView.php',
                                data: 'NilaiValidasi=' + NilaiValidasi + '&d_IdAlatReturHd=' + d_IdAlatReturHd,
                                success: function(data) {

                                    $("#DetailView").html(data);
                                    $("#loaderIcon-DetailView").hide();
                                }
                            });
                        });
                    });
                </script>

            </div>
        </div>
    </div>
</div>