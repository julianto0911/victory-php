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
        if ($Asal == 'Setup') {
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
        } else if ($Asal == 'Post' or $Asal == 'Approve') {
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                    //mengambil data
                    $q1 = mysqli_query($koneksi, "SELECT
                                                                    ms_term_condition_dt.NmTermCondDt
                                                                FROM
                                                                    tr_spk_alat_tc,
                                                                    ms_term_condition_dt,
                                                                    ms_project_documentations
                                                                WHERE
                                                                    tr_spk_alat_tc.IdSpkAlatHd = '" . $IdSpkSewaAlatHd . "' AND
                                                                    tr_spk_alat_tc.IdTermCondDt = ms_term_condition_dt.IdTermCondDt AND
                                                                    ms_project_documentations.IdMsDoc = ms_term_condition_dt.IdMsDoc
                                                            ");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $NmTermCondDt = $data_q1['NmTermCondDt'];

                    ?>
                        <p>
                            <li><?php echo ucfirst(strtolower($NmTermCondDt)); ?></li>
                        </p>
                    <?php
                    }
                    ?>
                </div>
            </div>
        <?php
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
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/Detail_Term.php',
                data: 'IdTermCondHd=' + IdTermCondHd,
                success: function(data) {

                    $("#Detail_Term").html(data);
                    $("#loaderIcon-Term").hide();
                }
            });
        });
    });
</script>