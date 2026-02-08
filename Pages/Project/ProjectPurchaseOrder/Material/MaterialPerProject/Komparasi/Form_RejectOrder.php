<div id="Form_RejectOrder" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RejectOrder"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RejectOrder" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Request ID</quote>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="number" id="IdPoReqDtView_FormRejectOrder" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Item Code</quote>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdBarang_FormRejectOrder" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Item Name</quote>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmBarangView_FormRejectOrder" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Item Brand</quote>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdMsMerekView_FormRejectOrder" required readonly disabled>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsMerek = $data_q1['IdMsMerek'];
                                            $NmMsMerek = $data_q1['NmMsMerek'];

                                            if ($IdMsMerek < 10) {
                                                $IdMsMerek_tampil = '00' . $IdMsMerek;
                                            } else if ($IdMsMerek < 100) {
                                                $IdMsMerek_tampil = '0' . $IdMsMerek;
                                            } else {
                                                $IdMsMerek_tampil = $IdMsMerek;
                                            }

                                            echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_tampil . ' - ' . $NmMsMerek . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Request Qty</quote>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="QtyPoReqView_FormRejectOrder" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class='col-sm-3'>
                                <quote class="align-middle text-muted">Alasan</quote>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="AlasanTolak_FormRejectOrder" spellcheck="false" placeholder="Required" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefaultView_FormRejectOrder" readonly hidden>
                        <input type="text" id="NmProject_FormRejectOrder" readonly hidden>
                        <input type="text" id="TelegramNotif_FormRejectOrder" readonly hidden>
                        <input type="text" id="PakaiRapDefault_FormRejectOrder" readonly hidden>



                    </div>

                    <button type="reset" id="BtnReset_RejectOrder"></button>

                    <div class="modal-footer">
                        <div id="Loading_RejectOrder">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_RejectOrder" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RejectOrder" class="btn btn-danger btn-xs col-3">Reject</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>