<div id="Form_AddTask" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTask"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTask" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Your Division</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdDivPengirim_FormAddTask" required style="pointer-events: none;">
                                        <option value="" selected disabled>Your Div</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdDivison, NmDivision FROM sys_division WHERE AktifDivision = 'y' ORDER BY NmDivision");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdDivison = $data_q2['IdDivison'];
                                            $NmDivision = $data_q2['NmDivision'];
                                            echo "<option value=" . $IdDivison . ">" . $NmDivision . "</option>";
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
                                    <select class="form-control form-control-sm" id="IdDivTujuan_FormAddTask" required>
                                        <option value="" selected disabled>tujuan</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdDivison, NmDivision FROM sys_division WHERE AktifDivision = 'y' AND IdDivison = '2'  ORDER BY NmDivision");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdDivison = $data_q1['IdDivison'];
                                            $NmDivision = $data_q1['NmDivision'];
                                            echo "<option value=" . $IdDivison . ">" . $NmDivision . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" placeholder="Isi permintaan disini" rows="5" spellcheck="false" id="KetTask_FormAddTask"></textarea>
                                </div>
                            </div>
                        </div>




                    </div>

                    <input type='text' id="IdSpkUpahHd_FormAddTask" readonly hidden>
                    <input type='number' id="IdProjectDefault_FormAddTask" readonly hidden>
                    <input type='text' id="AsalTransaksi_FormAddTask" readonly hidden>
                    <input type='number' id="IdTaskHd_FormAddTask" readonly hidden>
                    <input type='text' id="NmProjectDefault_FormAddTask" readonly hidden>
                    <input type='text' id="TelegramNotif_FormAddTask" readonly hidden>

                    <button type="reset" id="BtnReset_AddTask"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTask">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddTask" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTask" class="btn btn-warning btn-sm col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>