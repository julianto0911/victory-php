<div id="Form_AddBarangPo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddBarangPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddBarangPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control select2" id="IdBarang" required style="width: 100%;">
                                        <option value="" hidden selected disabled>Pilih Barang</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT 
                                                                        tr_po_request_dt.IdBarang,
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek,
                                                                        tr_po_request_dt.IdPoReqDt
                                                                        FROM 
                                                                        tr_po_request_dt,
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek 
                                                                    WHERE 
                                                                        tr_po_request_dt.StatusPoReq = 'b' AND
                                                                        tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                        tr_po_request_dt.IdProject = '" . $IdProject . "'
                                                                    ");

                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdBarang = $data_q1['IdBarang'];
                                            $NmBarang = $data_q1['NmBarang'];
                                            $NmMsMerek  = $data_q1['NmMsMerek'];
                                            $IdPoReqDt  = $data_q1['$IdPoReqDt'];

                                            echo "<option value=" . $IdBarang . ">" . $IdBarang . ' - ' . $NmMsMerek . ' - ' . $NmBarang . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group" id="Detail_AddBarang_1"></div> <!-- MENUJU detail requestOrder -->
                            </div>
                        </div>

                        <input type="number" id="IdProject_Default_FormAdd" hidden readonly>
                        <input type="text" id="PakaiRap_FormAdd" hidden readonly>
                        <input type="text" id="PakaiKomparasiHarga_FormAdd" hidden readonly>
                        <input type="text" id="IdPoHd_Default_FormAdd" hidden readonly>
                        <input type="text" id="Ppn_Default_FormAdd" hidden readonly>
                        <input type="text" id="PphId_FormAdd" hidden readonly>

                        <input type="text" id="KoefDpp_FormAdd" hidden readonly>

                    </div>

                    <button type="reset" id="BtnReset_AddBarangPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddBarangPo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddBarangPo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddBarangPo" class="btn btn-warning btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Detail_AddBarang_1  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdBarang').change(function() {

            var IdBarang = $('#IdBarang').val();
            var IdProject_Default_FormAdd = $('#IdProject_Default_FormAdd').val();
            var PakaiRap_FormAdd = $('#PakaiRap_FormAdd').val();
            var PakaiKomparasiHarga_FormAdd = $('#PakaiKomparasiHarga_FormAdd').val();
            var IdPoHd_Default_FormAdd = $('#IdPoHd_Default_FormAdd').val();
            var Ppn_Default_FormAdd = $('#Ppn_Default_FormAdd').val();
            var PphId_FormAdd = $('#PphId_FormAdd').val();


            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Detail_AddBarang_1.php',
                data: 'IdBarang=' + IdBarang + '&IdProject_Default_FormAdd=' + IdProject_Default_FormAdd + '&PakaiRap_FormAdd=' + PakaiRap_FormAdd + '&PakaiKomparasiHarga_FormAdd=' + PakaiKomparasiHarga_FormAdd + '&IdPoHd_Default_FormAdd=' + IdPoHd_Default_FormAdd + '&Ppn_Default_FormAdd=' + Ppn_Default_FormAdd + '&PphId_FormAdd=' + PphId_FormAdd,
                success: function(data) {

                    $("#Detail_AddBarang_1").html(data);
                }
            });
        });
    });
</script>