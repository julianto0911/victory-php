<div id="Form_DeleteRapDet" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DeleteRapDet"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DeleteRapDet" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='KdMsCoaProjectDt_gabung_Form' readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-regular fa-clipboard"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-muted" id='NmRapDetailForm' readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3 text-right">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted text-right"><i class="fa-solid fa-scale-balanced"></i></span>
                                    </div>
                                    <select class="form-control text-muted text-right"  id="IdMsItemSatForm" required disabled>  
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                            echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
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
                                        <span class="input-group-text text-muted"><i class="fa-regular fa-square"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-right text-muted" id='VolRapDetailForm'>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-money-bill-wave"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-right text-muted" id='HargaSatuanRapDetailForm'>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text text-muted"><i class="fa-solid fa-tags"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-right text-muted" id='SubtotalRapDetailForm'>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-danger">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_Delete" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_Delete">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Anda yakin ingin menghapus data ini ?
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <input type="text"  id='IdTrRapDtForm' readonly hidden>
                        <input type="text"  id='IdTrRapHd_IndexForm' readonly hidden>
                        <input type="text"  id='KdMsCoaProjectDtForm' readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_DeleteRapDet"></button>

                    <div class="modal-footer">
                        <div id="Loading_DeleteRapDet" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DeleteRapDet" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DeleteRapDet" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
