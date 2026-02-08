<div class="card card-danger">
    <div class="card-header">
        Term & Conditions
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php
        if ($StatusPoHd == 'a') {
        ?>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <label class="small">Category</label>
                        <select class="form-control form-control-sm select2 select2-danger " id="IdTermCondHd" name="IdTermCondHd" required data-dropdown-css-class="select2-danger" style="width: 100%;">
                            <option value="" hidden disabled selected>Pilih</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT 
                                                                            IdMsDoc, 
                                                                            NmMsDoc 
                                                                        FROM 
                                                                            ms_project_documentations 
                                                                        WHERE 
                                                                            StatusMsDoc = 'y' 
                                                                        ORDER BY 
                                                                            NmMsDoc
                                                                        ");

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdTermCondHd = $data_q1['IdMsDoc'];
                                $NmTermCondHd = $data_q1['NmMsDoc'];

                                echo "<option value=" . $IdTermCondHd . ">" . $NmTermCondHd . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    <span id="Detail_Term"></span>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Term" style="display:none" />
                </div>
            </div>
        <?php
        } else {
            $q2 = mysqli_query($koneksi, "SELECT
                                                tr_spk_material_tc.IdTermCondDt,
                                                ms_term_condition_dt.NmTermCondDt
                                            FROM
                                                tr_spk_material_tc,
                                                ms_term_condition_dt
                                            WHERE
                                                tr_spk_material_tc.IdPoMaterialHd = '" . $IdPoHd . "' AND
                                                tr_spk_material_tc.IdTermCondDt = ms_term_condition_dt.IdTermCondDt
                                            ");

            while ($data_q2 = mysqli_fetch_array($q2)) {
                $NmTermCondDt = $data_q2['NmTermCondDt'];



                echo '<li>', $NmTermCondDt . '</li><br>';
            }
        }
        ?>


    </div>
</div>

<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdTermCondHd').change(function() {

            var IdTermCondHd = $('#IdTermCondHd').val();

            $("#loaderIcon-Term").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Detail_Term.php',
                data: 'IdTermCondHd=' + IdTermCondHd,
                success: function(data) {

                    $("#Detail_Term").html(data);
                    $("#loaderIcon-Term").hide();
                }
            });
        });
    });
</script>