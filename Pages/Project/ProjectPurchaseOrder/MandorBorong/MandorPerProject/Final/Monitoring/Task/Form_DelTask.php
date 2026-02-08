<div id="Form_DelTask" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelTask"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelTask" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">From Division</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm"  id="IdDiv_Asal_FormDelTask" required style="pointer-events: none;">  
                                        <option value="" selected disabled>Your Div</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdDivison, NmDivision FROM sys_division WHERE AktifDivision = 'y' ORDER BY NmDivision");
                                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                                                $IdDivison = $data_q2['IdDivison'];
                                                                $NmDivision = $data_q2['NmDivision'];
                                                                echo "<option value=" . $IdDivison . ">" .$NmDivision. "</option>";
                                                        }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-4'>
                                <label class="text-muted">Send to Division</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm"  id="IdDiv_Tujuan_FormDelTask" required style="pointer-events: none;">  
                                        <option value="" selected disabled>tujuan</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdDivison, NmDivision FROM sys_division WHERE AktifDivision = 'y' ORDER BY NmDivision");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdDivison = $data_q1['IdDivison'];
                                                                $NmDivision = $data_q1['NmDivision'];
                                                                echo "<option value=" . $IdDivison . ">" .$NmDivision. "</option>";
                                                        }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" placeholder="Isi permintaan disini" rows="5" spellcheck="false" id="KetTaskHd_FormDelTask"></textarea>
                                </div>
                            </div>
                        </div>




                    </div>

                    <input type = 'text' id="IdSpkUpahHd_FormDelTask" hidden readonly>
                    <input type = 'number' id="IdProjectDefault_FormDelTask" hidden readonly>
                    <input type = 'number' id="IdDivPengirim_FormDelTask" hidden readonly>
                    <input type = 'number' id="IdTaskHd_FormDelTask" hidden readonly>
                    <input type = 'text' id="AsalTransaksi_FormDelTask" hidden readonly>

                    
                    

                    <button type="reset" id="BtnReset_DelTask"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelTask">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelTask" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelTask" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
