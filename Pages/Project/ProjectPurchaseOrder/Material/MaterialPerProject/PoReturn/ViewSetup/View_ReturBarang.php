<div class="card card-primary">
    <div class="card-header py-1 px-3">
        <h3 class="card-title text-sm">Item List</h3>
    </div>
    <div class="card-body">
        <div class="row form-group">
            <div class="col">
                Barang yang dapat diretur adalah barang dengan kepemilikan <?php echo $NmProject; ?> dan berlokasi di <?php echo $NmProject; ?>
            </div>
        </div>

        <div id="alertItem"></div>


        <div class="row">
            <?php
            if ($StatusPoReturHd == 'a') {
            ?>
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted small">Item</label>
                        <select class="form-control select2" id="IdBarangComb" name="IdBarangComb" style="width:100%">
                            <option value="" hidden selected disabled>Choose One</option>
                            <?php
                            $q20 = mysqli_query($koneksi, "SELECT 
                                                                tr_po_dt.IdBarang,
                                                                ms_inventory_barang.NmBarang,
                                                                ms_inventory_merek.NmMsMerek,
                                                                tr_po_dt.QtyOrder,
                                                                tr_po_dt.HargaSatuan AS DppSatuan
                                                            FROM 
                                                                tr_po_dt,
                                                                ms_inventory_barang,
                                                                ms_inventory_merek
                                                            WHERE 
                                                                tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                                ms_inventory_barang.IdBarang = tr_po_dt.IdBarang AND
                                                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek

                                                            ORDER BY 
                                                                tr_po_dt.IdBarang
                                                        ");

                            while ($data_q20 = mysqli_fetch_assoc($q20)) {
                                $IdBarang = $data_q20['IdBarang'];
                                $NmBarang = $data_q20['NmBarang'];
                                $NmMsMerek = $data_q20['NmMsMerek'];
                                $QtyOrder = $data_q20['QtyOrder'];
                                $DppSatuan  = $data_q20['DppSatuan'];
                            ?>
                                <option value='<?php echo $IdBarang . ',' . $QtyOrder . ',' . $DppSatuan; ?>'><?php echo $IdBarang . ' - ' . $NmMsMerek . ' - ' . $NmBarang; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
            <?php
            }
            ?>

            <div class="col-sm">
                <span id="DetailItem"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailItem" style="display:none" />
            </div>

        </div>

        <div id="list">
            <div id="DataList"></div>
        </div>

    </div>
</div>

<!-- dropdown detail item -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdBarangComb').change(function() {

            var IdBarangComb = $('#IdBarangComb').val();
            var IdPoHd = $('#IdPoHd_FormAdd').val();
            var IdProject = $('#IdProject_FormAdd').val();
            var IdPoReturHd = $('#IdPoReturHd_FormAdd').val();

            $("#loaderIcon-DetailItem").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/ViewSetup/DetailItem.php',
                data: 'IdBarangComb=' + IdBarangComb + '&IdPoHd=' + IdPoHd + '&IdProject=' + IdProject + '&IdPoReturHd=' + IdPoReturHd,
                success: function(data) {

                    $("#DetailItem").html(data);
                    $("#loaderIcon-DetailItem").hide();
                }
            });
        });
    });
</script>

<!-- fetch data -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>

<!-- menampilkan record -->
<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord() {
        var b_IdProject = $('#IdProject_FormAdd').val();
        var b_IdPoReturHd = $('#IdPoReturHd_FormAdd').val();
        var b_IdPoHd = $('#IdPoHd_FormAdd').val();
        var b_StatusPoReturHd = $('#StatusPoReturHd_FormAdd').val();


        $.ajax({
            type: 'post',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/ViewSetup/GetDataItem.php',
            data: {
                b_IdProject: b_IdProject,
                b_IdPoReturHd: b_IdPoReturHd,
                b_IdPoHd: b_IdPoHd,
                b_StatusPoReturHd: b_StatusPoReturHd,
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }
</script>