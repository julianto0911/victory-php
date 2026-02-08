<div id="Form_AddVendor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Vendor</label>
                                    <select class="form-control select2"  id="IdSupplier" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                            $IdSupplier = $data_q1['IdSupplier'];
                                                            $NmSupplier = $data_q1['NmSupplier'];
                                                            echo "<option value=" . $IdSupplier . ">" .$NmSupplier. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Catatan</label>
                                    <textarea id="KetSubkonKompHd" class="form-control" spellcheck="false" placeholder="optional.." rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_Komparasi_AddVendorForm" readonly hidden>
                    <input type="text" id="IdDraftHd_Komparasi_Komparasi_AddVendorForm" readonly hidden>
                    <input type="text" id="IdTrRapHd_AddVendorForm" readonly hidden>
                    <input type="number" id="IdTaskHd_AddVendorForm" readonly hidden>

                    <button type="reset" id="BtnReset_AddVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddVendor" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddVendor" class="btn btn-info btn-sm col-3">Add Vendor</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
