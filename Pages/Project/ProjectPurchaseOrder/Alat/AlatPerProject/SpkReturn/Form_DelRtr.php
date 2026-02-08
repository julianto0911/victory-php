<div id="Form_DelRtr" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="SpkTipe_FormDelRtr" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-3">
                                <input type="text" id="IdProjectDefault_FormDelRtr" class="form-control form-control-sm">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" id="NmProjectDefault_FormDelRtr" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdAlatReturHd_FormDelRtr" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdAlatReturHd_FormDelRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetAlatReturHd_FormDelRtr" class="col-sm col-form-label text-muted">Alasan Return</label>
                            <div class="col-sm-9">
                                <input type="text" id="KetAlatReturHd_FormDelRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TipeSpk_FormDelRtr" class="col-sm col-form-label text-muted">Work Order Type</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="TipeSpk_FormDelRtr" style="pointer-events: none;">
                                    <option value="" disabled selected>Choose One</option>
                                    <option value="B">Beli</option>
                                    <option value="S">Sewa</option>
                                    <option value="M">Service & Maintanance</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSupplier_FormDelRtr" class="col-sm col-form-label text-muted">Vendor</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdSupplier_FormDelRtr" style="pointer-events: none;">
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
                            <label for="IdSpkAlatHd_FormDelRtr" class="col-sm col-form-label text-muted">References</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdSpkAlatHd_FormDelRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="ValidasiDel">
                                        <label class="custom-control-label" for="ValidasiDel">Click here for detail data</label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <span id="DetailDel"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailDel" style="display:none" />


                        <input type="text" id="PakaiRapDefault_FormDelRtr" hidden>

                        <button type="reset" id="BtnReset_DelRtr"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelRtr">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <button type="button" id="BtnClose_DelRtr" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelRtr" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>


                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#ValidasiDel").on('change', function() {
                            if ($(this).is(':checked')) {
                                var NilaiValidasi = 1;
                                var d_IdAlatReturHd = $('#IdAlatReturHd_FormDelRtr').val();
                            } else {
                                var NilaiValidasi = 0;
                            }

                            $("#loaderIcon-DetailDel").show();

                            $.ajax({
                                cache: false,
                                type: 'POST',
                                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/DetailDel.php',
                                data: 'NilaiValidasi=' + NilaiValidasi + '&d_IdAlatReturHd=' + d_IdAlatReturHd,
                                success: function(data) {

                                    $("#DetailDel").html(data);
                                    $("#loaderIcon-DetailDel").hide();
                                }
                            });
                        });
                    });
                </script>

            </div>
        </div>
    </div>
</div>