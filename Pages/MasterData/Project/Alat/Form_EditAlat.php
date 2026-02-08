<div id="Form_EditAlat" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Kode Alat</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdMsAlat_FormEdit">
                                </div>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm"  id="StatusMsAlat_FormEdit" required>  
                                        <option value="" selected disabled>Status</option>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>  
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Nama Alat</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmMsAlat_FormEdit">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Satuan</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm select2"  id="IdMsItemSat_FormEdit" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Select Unit</option>
                                            <?php
                                                $q3 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                                        $IdMsItemSat = $data_q3['IdMsItemSat'];
                                                        $NmMsItemSat = $data_q3['NmMsItemSat'];

                                                        echo "<option value=" . $IdMsItemSat . ">".$NmMsItemSat. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Budgeting Account</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm select2"  id="KdMsCoaProjectDt_FormEdit" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Chart Of Account</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT KdMsCoaProjectDt, NmMsCoaProjectDt FROM ms_coa_project_dt WHERE StatusMsCoaProjectDt = 'y' AND KdMsCoaProjectHd=5 ORDER BY NmMsCoaProjectDt");
                                                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                                                echo "<option value=" . $KdMsCoaProjectDt . ">".$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
                                                            }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Accounting Account</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm select2"  id="KdCoaDetail_FormEdit" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Chart Of Account</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT KdMsCoaProjectDt, NmMsCoaProjectDt FROM ms_coa_project_dt WHERE StatusMsCoaProjectDt = 'y' AND KdMsCoaProjectHd=2 ORDER BY NmMsCoaProjectDt");
                                                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                                                echo "<option value=" . $KdMsCoaProjectDt . ">".$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
                                                            }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class='col-sm'>
                                <textarea class="summernote" id="KetAlat_FormEdit"></textarea>
                            </div>
                        </div>



                        
                    </div>

                    <button type="reset" id="BtnReset_EditAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditAlat">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditAlat" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditAlat" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Summmernote -->
    <script type="text/javascript">
        $(function() {
            $('.summernote').summernote({
                height: 100,
                spellCheck: false,
                placeholder: 'Keterangan Alat (Optional)',
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    //['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>

