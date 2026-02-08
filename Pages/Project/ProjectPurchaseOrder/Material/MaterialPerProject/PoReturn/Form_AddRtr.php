<div id="Form_AddRtr" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control select2" id="IdSupplier_FormAdd" required>
                                        <option value="" hidden selected disabled>Select supplier or vendor</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdSupplier = $data_q1['IdSupplier'];
                                            $NmSupplier = $data_q1['NmSupplier'];
                                            echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormAddRtr" hidden readonly>
                        <input type="text" id="PakaiRapDefault_FormAddRtr" hidden readonly>



                        <span id="DetailPo"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPo" style="display:none" />

                    </div>

                    <button type="reset" id="BtnReset_AddRtr"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddRtr">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddRtr" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRtr" class="btn btn-info btn-xs col-3">Create Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- dropdown ambil detail PO -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSupplier_FormAdd').change(function() {

            var a_IdSupplier = $('#IdSupplier_FormAdd').val();
            var a_IdProject = $('#IdProject_FormAddRtr').val();

            $("#loaderIcon-DetailPo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/DetailPo.php',
                data: 'a_IdSupplier=' + a_IdSupplier + '&a_IdProject=' + a_IdProject,
                success: function(data) {

                    $("#DetailPo").html(data);
                    $("#loaderIcon-DetailPo").hide();
                }
            });
        });
    });
</script>