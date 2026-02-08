<div id="Form_EditIsiDraft" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Urutan</label>
                                    <input type="number" class = 'form-control' id="UrutanDraft_FormEditDraft" placeholder="Required" spellcheck="false">
                                </div>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan</label>
                                    <input type="text" class = 'form-control' id="KdPekerjaanDraftDt_FormEditDraft" placeholder="Required" spellcheck="false">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Pekerjaan</label>
                                    <input type="text" class = 'form-control' id="NmPekerjaanDraftDt_FormEditDraft" placeholder="Required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Satuan</label>
                                        <select class="form-control select2"  id="IdMsSatuan_FormEditDraft" required>  
                                            <option value="" hidden selected disabled>Pilih</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdMsItemSat = $data_q1['IdMsItemSat'];
                                                                $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                                echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
                                                        }
                                                    ?>
                                        </select>
                                </div>
                            </div>

                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Volume Pekerjaan</label>
                                    <input type="number" class = 'form-control'  id="VolumeDraftDt_FormEditDraft" placeholder="Estimasi" spellcheck="false">
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Pekerjaan</label>
                                        <select class="form-control"  id="TypePekerjaan_FormEditDraft" required>  
                                            <option value="" selected disabled>Pilih</option>
                                            <option value="install" >Install</option>
                                            <option value="supply" >Supply</option>
                                            <option value="all" >All In</option>
                                        </select>
                                </div>                              
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Budgeting No</label>
                                    <input type="text" id="IdTrRapHd_FormEditDraft" class="form-control">           
                                </div>
                            </div>

                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Coa Connected</label>
                                    <select class="form-control select2"  id="KdMsCoaProjectDt_FormEditDraft" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q20 = mysqli_query($koneksi, "SELECT 
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt
                                                                                FROM 
                                                                                    tr_project_rap_dt,
                                                                                    ms_coa_project_dt
                                                                                WHERE 
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                                    ms_coa_project_dt.KdMsCoaProjectHd = 3 AND
                                                                                    IdTrRapHd = '".$IdTrRapHd."'
                                                                                GROUP BY
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt
                                                                                ORDER BY 
                                                                                    KdMsCoaProjectHd
                                                                                ");
                                                    while ($data_q20 = mysqli_fetch_array($q20)) {
                                                            $KdMsCoaProjectDt = $data_q20['KdMsCoaProjectDt'];
                                                            $NmMsCoaProjectDt = $data_q20['NmMsCoaProjectDt'];
                                                            echo "<option value=" . $KdMsCoaProjectDt . ">" .$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>

                           
                            
                        </div>

                        <span id="DetailRapEdit"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRapEdit" style="display:none" />



                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Uraian</label>
                                    <textarea class="summernote" id="UraianDraftDt_FormEdit" ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number"  id="IdProjectDefault_FormEditDraft" readonly hidden>
                    <input type="text" id="IdDraftHd_FormEditDraft" readonly hidden>
                    <input type="number" id="IdTaskHd_FormEditDraft"  readonly hidden>


                    <input type="text" id="TelegramNotif_FormEditDraft"  readonly hidden>
                    <input type="text" id="NmProject_FormEditDraft"  readonly hidden>

                    <input type="number" id="IdDraftDt_FormEditDraft" readonly hidden>

                    

                    <button type="reset" id="BtnReset_EditDraft"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditDraft">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditDraft" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditDraft" class="btn btn-success btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({

            })
        })
    </script>

<!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
   
<!-- Cek RAP -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KdMsCoaProjectDt_FormEditDraft').change(function() {

                var KdMsCoaProjectDt_FormEditDraft = $('#KdMsCoaProjectDt_FormEditDraft').val();
                var IdProjectDefault_FormEditDraft  = $('#IdProjectDefault_FormEditDraft').val();

                var VolumeDraftDt_FormEditDraft  = $('#VolumeDraftDt_FormEditDraft').val();
                var IdDraftHd_FormEditDraft  = $('#IdDraftHd_FormEditDraft').val();
                
                var IdTrRapHd_FormEditDraft  = $('#IdTrRapHd_FormEditDraft').val();

                $("#loaderIcon-DetailRapEdit").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/DetailRapFormAddIsiDraft.php',
                    data:'KdMsCoaProjectDt_FormAddIsiDraft=' + KdMsCoaProjectDt_FormEditDraft + '&IdProjectDefault_FormAddIsiDraft=' + IdProjectDefault_FormEditDraft + '&VolumeDraftDt_FormAddIsiDraft=' + VolumeDraftDt_FormEditDraft + '&IdDraftHd_FormAddIsiDraft=' + IdDraftHd_FormEditDraft + '&IdTrRapHd_FormAddIsiDraft=' + IdTrRapHd_FormEditDraft,
                    success: function(data) {

                        $("#DetailRapEdit").html(data);
                        $("#loaderIcon-DetailRapEdit").hide();
                    }
                });
            });
        });
    </script>

    




