<div id="Form_AddKonversi" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddKonversi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddKonversi" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <select class="form-control form-control-sm select2" id="IdProject_FormAdd" required>  
                                        <option value="" hidden selected disabled>Select Project</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject, AlmtProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdProject = $data_q1['IdProject'];
                                                        $NmProject = $data_q1['NmProject'];
                                                        $AlmtProject = $data_q1['AlmtProject'];
                                                        echo "<option value=" . $IdProject . ">" .$NmProject.' - '.$AlmtProject."</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRap"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap" style="display:none" />
                     
                    </div>

                    <button type="reset" id="BtnReset_AddKonversi"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddKonversi" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddKonversi" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddKonversi" class="btn btn-info btn-sm col-3">Ajukan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- to detail 1 -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdProject_FormAdd').change(function() {

                var IdProject_FormAdd = $('#IdProject_FormAdd').val();

                $("#loaderIcon-DetailRap").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap.php',
                    data: 'IdProject_FormAdd=' + IdProject_FormAdd,
                    success: function(data) {

                        $("#DetailRap").html(data);
                        $("#loaderIcon-DetailRap").hide();
                    }
                });
            });
        });
    </script>

    
