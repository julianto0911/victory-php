<div id="Form_ApproveKonversi" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveKonversi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveKonversi" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <select class="form-control form-control-sm" id="IdProject_FormApprove" required style="pointer-events: none;">  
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

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID Konversi</label>
                                    <input type="text" class="form-control form-control-sm" id="IdKonversi_FormApprove">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID Rap</label>
                                    <input type="text" class="form-control form-control-sm" id="IdTrRapHd_FormApprove">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" id="KetKonversi_FormApprove" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailKonversiApprove">
                                        <label class="custom-control-label" for="LihatDetailKonversiApprove">Lihat detail Konversi ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="text" id="NmMsCoaProjectHd_Asal_FormApprove" hidden>
                        <input type="text" id="NmMsCoaProjectHd_Tujuan_FormApprove" hidden>
                        <input type="text" id="NilaiKonversi_FormApprove" hidden>

                        <span id="DetailKonversiApprove"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailKonversiApprove" style="display:none" />

                        

                    </div>

                    <button type="reset" id="BtnReset_ApproveKonversi"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveKonversi" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_ApproveKonversi" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveKonversi" class="btn btn-success btn-sm col-3">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- LihatDetailKonversi --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailKonversiApprove").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdTrRapHd_FormPost =  $('#IdTrRapHd_FormApprove').val();
                    var IdProject_FormPost =  $('#IdProject_FormApprove').val();
                    var IdKonversi_FormPost =  $('#IdKonversi_FormApprove').val();

                    var NmMsCoaProjectHd_Asal_FormPost =  $('#NmMsCoaProjectHd_Asal_FormApprove').val();
                    var NmMsCoaProjectHd_Tujuan_FormPost =  $('#NmMsCoaProjectHd_Tujuan_FormApprove').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailKonversiApprove").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectRap/RapKonversi/DetailKonversi_Post.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdTrRapHd_FormPost=' + IdTrRapHd_FormPost + '&IdProject_FormPost=' + IdProject_FormPost + '&NmMsCoaProjectHd_Asal_FormPost=' + NmMsCoaProjectHd_Asal_FormPost + '&NmMsCoaProjectHd_Tujuan_FormPost=' + NmMsCoaProjectHd_Tujuan_FormPost + '&IdKonversi_FormPost=' + IdKonversi_FormPost,
                    success: function(data) {

                        $("#DetailKonversiApprove").html(data);
                        $("#loaderIcon-DetailKonversiApprove").hide();
                    }
                });
            });
        });
    </script>