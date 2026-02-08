<div id="Form_ApprReqPo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprReqPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprReqPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_FormApp" required readonly disabled>
                                        <option value="" hidden selected disabled>Choose request type</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT KdMsCoaProjectHd, NmMsCoaProjectHd FROM ms_coa_project_hd WHERE StatusMsCoaProjectHd = 'y' ORDER BY KdMsCoaProjectHd");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $KdMsCoaProjectHd = $data_q2['KdMsCoaProjectHd'];
                                            $NmMsCoaProjectHd = $data_q2['NmMsCoaProjectHd'];
                                            echo "<option value=" . $KdMsCoaProjectHd . ">" . $NmMsCoaProjectHd . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm is-warning">
                                <div class="form-group">
                                    <div class="input-group date" id="reservationdat_FormApp" data-target-input="nearest">
                                        <div class="input-group-append" data-target="#reservationdat_FormApp" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <input type="text" class="form-control form-control-sm datetimepicker-input" data-target="#reservationdat_FormApp" id='TglPasangPoReq_FormApp' placeholder="Install Date" />

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-copyright"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="IdMsMerekView_FormApp" required readonly disabled>
                                        <option value="" hidden selected disabled>Choose Item Brand</option>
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
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>

                                    <input type="text" id="IdBarangView_FormApp" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>

                                    <input type="text" id="NmBarangView_FormApp" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-scale-balanced"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="IdMsItemSatView_FormApp" required readonly disabled>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT 
                                                                                    ms_item_satuan.IdMsItemSat, 
                                                                                    ms_item_satuan.NmMsItemSat 
                                                                                FROM 
                                                                                    ms_item_satuan
                                                                                                                                          
                                                                                ");

                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-cart-shopping"></i></span>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-right" id='QtyPoReqView_FormApp' placeholder="Qty Order" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-circle-info"></i></span>
                                    </div>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetPoReqView_FormApp" spellcheck="false" placeholder="Descriptions"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-hand"></i></span>
                                    </div>
                                    <textarea class="form-control form-control-sm" rows="3" required id="AlasanTolak_FormApp" spellcheck="false" placeholder="Masukan alasan tolak disini"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="CheckDulu_FormApp" value="true" required>
                                    <label class="form-check-label" for="CheckDulu_FormApp">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Check untuk approval. <br>Setelah DO ini diapprove, DO sudah tidak dapat dirubah/hapus. <br> DO ini akan masuk dalam antrian pemesanan di kantor pusat.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefaultView_FormApp" hidden readonly>
                        <input type="number" id="IdPoReqDtView_FormApp" hidden readonly>
                        <input type="text" id="PakaiRapDefault_FormApp" hidden readonly>



                    </div>

                    <button type="reset" id="BtnReset_ApprReqPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprReqPo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectReqPo" class="btn btn-danger btn-xs col-2">Reject</button>
                        <button type="button" id="BtnClose_ApprReqPo" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprReqPo" class="btn bg-fuchsia btn-xs col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>