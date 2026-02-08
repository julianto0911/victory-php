<div id="Form_AddTc" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Category</label>
                                    <select class="form-control form-control-sm select2 select2-danger" id="IdTermCondHd" name="IdTermCondHd" required data-dropdown-css-class="select2-danger" style="width: 100%;">  
                                        <option value="" hidden disabled selected>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsDoc, NmMsDoc FROM ms_project_documentations WHERE StatusMsDoc = 'y' ORDER BY NmMsDoc");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdTermCondHd = $data_q1['IdMsDoc'];
                                                        $NmTermCondHd = $data_q1['NmMsDoc'];

                                                        echo "<option value=".$IdTermCondHd.">".$NmTermCondHd."</option>";       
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




                    </div>

                    <input type="number" id="IdProjectDefault_FormAddTc" hidden readonly>
                    <input type="text" id="IdDraftHd_FormAddTc" hidden readonly>
                    <input type="text" id="IdTrRapHd_FormAddTc" hidden readonly>
                    <input type="number" id="IdTaskHd_FormAddTc" hidden readonly>


                    <button type="reset" id="BtnReset_AddTc"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTc">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddTc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTc" class="btn bg-warning btn-sm col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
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
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TermAndCond/Detail_Term.php',
                    data: 'IdTermCondHd=' + IdTermCondHd,
                    success: function(data) {

                        $("#Detail_Term").html(data);
                        $("#loaderIcon-Term").hide();
                    }
                });
            });
        });
    </script>
