<div id="Form_AddSpkRtr" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSpkRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSpkRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="SpkTipe_FormAddSpkRtr" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-3">
                                <input type="text" id="IdProjectDefault_FormAddSpkRtr" class="form-control form-control-sm">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" id="NmProjectDefault_FormAddSpkRtr" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlasanRetur_FormAddSpkRtr" class="col-sm col-form-label text-muted">Alasan Return</label>
                            <div class="col-sm-9">
                                <input type="text" id="AlasanRetur_FormAddSpkRtr" class="form-control form-control-sm" placeholder="required">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="SpkTipe_FormAddSpkRtr" class="col-sm col-form-label text-muted">Work Order Type</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="SpkTipe_FormAddSpkRtr">
                                    <option value="" disabled selected>Choose One</option>
                                    <option value="B">Beli</option>
                                    <option value="S">Sewa</option>
                                    <option value="M">Service & Maintanance</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSupplier_FormAddSpkRtr" class="col-sm col-form-label text-muted">Vendor</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm select2" id="IdSupplier_FormAddSpkRtr">
                                    <option value="" disabled selected>Choose One</option>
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

                        <span id="DetailTipeSpk"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipeSpk" style="display:none" />


                        <input type="text" id="PakaiRapDefault_FormAddSpkRtr" hidden>

                        <button type="reset" id="BtnReset_AddSpkRtr"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddSpkRtr">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <button type="button" id="BtnClose_AddSpkRtr" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddSpkRtr" class="btn btn-danger btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>

                <!-- dropdown mode -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#SpkTipe_FormAddSpkRtr, #IdSupplier_FormAddSpkRtr').change(function() {

                            var d_SpkTipe = $('#SpkTipe_FormAddSpkRtr').val();
                            var d_IdProjectDefault = $('#IdProjectDefault_FormAddSpkRtr').val();
                            var d_IdSupplier = $('#IdSupplier_FormAddSpkRtr').val();

                            $("#loaderIcon-DetailTipeSpk").show();

                            $.ajax({
                                cache: false,
                                type: 'POST',
                                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/Detail1.php',
                                data: 'd_SpkTipe=' + d_SpkTipe + '&d_IdProjectDefault=' + d_IdProjectDefault + '&d_IdSupplier=' + d_IdSupplier,
                                success: function(data) {

                                    $("#DetailTipeSpk").html(data);
                                    $("#loaderIcon-DetailTipeSpk").hide();
                                }
                            });
                        });
                    });
                </script>

            </div>
        </div>
    </div>
</div>