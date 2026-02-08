<div class="row">
    <div class="col-sm">
        <div class="callout callout-warning">


            <input type="text" value="<?php echo $IdOnsiteReq; ?>" id="IdOnsiteReq_view" readonly hidden>
            <input type="number" value="<?php echo $TabWindow; ?>" id="TabWindow_view" readonly hidden>
            <input type="number" value="<?php echo $IdProjectLokasiAlat; ?>" id="IdProjectLokasiAlat_view" readonly hidden>

            <input type="text" value="<?php echo $IdAssetProject; ?>" id="IdAssetProject_view" readonly hidden>
            <input type="text" value="<?php echo $NmAsset; ?>" id="NmAsset_view" readonly hidden>
            <input type="text" value="<?php echo $IdSolusi; ?>" id="IdSolusi_view" readonly hidden>
            <input type="text" value="<?php echo $StatusOnsiteReq; ?>" id="StatusOnsiteReq_view" readonly hidden>


            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($StatusOnsiteReq == 'a') {
                        echo '<button data-toggle="modal" data-target="#Form_Proses" onclick="Proses()" class="btn btn-warning btn-sm" title="Add Action"><i class="fa-solid fa-plus"></i> Add Or Change Action</button>';
                    }
                    ?>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-sm">
                    <?php
                    $IdPoReqDtCari = "(Onsite/$IdOnsiteReq)";

                    //Masuk ke do material
                    if ($IdSolusi == '2000') {
                        echo '<div class="row">';
                        echo '<div class="col-sm">';
                        if ($StatusOnsiteReq == 'a') {
                            echo '<button data-toggle="modal" data-target="#Form_AddDo2000" onclick="AddDo2000()" class="btn btn-success btn-sm" title="Add DO"><i class="fa-solid fa-plus"></i> Add Parts</button>';
                        }
                        echo '</div>';

                        echo '<div class="col-sm">';
                        echo '<h4 class="text-warning text-right">CREATE MATERIAL 2000 DO</h4>';
                        echo '</div>';

                        echo '</div>';


                        //ambil table dari tr_po_request_dt
                        echo '
                                <table class="table table-sm table-hover" syle="width:100%">
                                    <thead>
                                        <tr>
                                            <th>DO ID</th>
                                            <th>Part No</th>
                                            <th>Brand Name</th>
                                            <th>Part Name</th>
                                            <th class="text-right">Req Qty</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    ';

                        $q300 = mysqli_query($koneksi, "SELECT 
                                                            tr_po_request_dt.IdPoReqDt,
                                                            tr_po_request_dt.IdBarang,
                                                            ms_inventory_barang.NmBarang,
                                                            ms_inventory_merek.NmMsMerek,
                                                            tr_po_request_dt.QtyPoReq
                                                        FROM 
                                                            tr_po_request_dt
                                                            JOIN ms_inventory_barang ON tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang
                                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                        WHERE 
                                                            tr_po_request_dt.KetPoReq LIKE '" . $IdPoReqDtCari . "%'
                                                    ");

                        while ($data_q300 = mysqli_fetch_assoc($q300)) {
                            $IdPoReqDt = $data_q300['IdPoReqDt'];
                            $IdBarang = $data_q300['IdBarang'];
                            $NmBarang  = $data_q300['NmBarang'];
                            $NmMsMerek = $data_q300['NmMsMerek'];
                            $QtyPoReq = $data_q300['QtyPoReq'];

                            echo '
                                    <tr>
                                        <td>' . $IdPoReqDt . '</td>
                                        <td>' . $IdBarang . '</td>
                                        <td>' . $NmMsMerek . '</td>
                                        <td>' . $NmBarang . '</td>
                                        <td class="text-right">' . $QtyPoReq . '</td>
                                        <td class="text-right">
                                        ';

                            if ($StatusOnsiteReq == 'a') {
                                echo '<button data-toggle="modal" data-target="#Form_DelDo2000" onclick="DelDo2000(' . $IdPoReqDt . ')" class="btn btn-danger btn-xs" title="DeLete DO">DEL</button>';
                            }

                            echo '      </td>
                                    </tr>
                                ';

                            echo '<input type="text" value="' . $IdPoReqDt . '" id="IdPoReqDt_view-' . $IdPoReqDt . '" hidden readonly>';
                            echo '<input type="text" value="' . $IdBarang . '" id="IdBarang_view-' . $IdPoReqDt . '" hidden readonly>';
                            echo '<input type="text" value="' . $NmBarang . '" id="NmBarang_view-' . $IdPoReqDt . '" hidden readonly>';
                        }


                        echo '      </tbody>
                                </table>
                                ';
                    }

                    //masuk ke do alat
                    else if ($IdSolusi == '5000') {
                        echo '<div class="row">';
                        echo '<div class="col-sm">';
                        if ($StatusOnsiteReq == 'a') {
                            echo '<button data-toggle="modal" data-target="#Form_AddDo5000" onclick="AddDo5000()" class="btn btn-success btn-sm" title="Add DO"><i class="fa-solid fa-plus"></i> Add Request</button>';
                        }
                        echo '</div>';

                        echo '<div class="col-sm">';
                        echo '<h4 class="text-warning text-right">CREATE SERVICE & MAINTANCE 5000 DO</h4>';
                        echo '</div>';

                        echo '</div>';


                        //ambil data dari tr_alat_req_dt
                        echo '
                                <table class="table table-sm table-hover" syle="width:100%">
                                    <thead>
                                        <tr>
                                            <th>DO ID</th>
                                            <th>Description</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    ';

                        $q300 = mysqli_query($koneksi, "SELECT 
                                                            tr_alat_req_dt.IdAlatReqDt,
                                                            tr_alat_req_dt.KetAlatReqDt
                                                        FROM 
                                                            tr_alat_req_dt
                                                        WHERE 
                                                            tr_alat_req_dt.KetAlatReqDt LIKE '" . $IdPoReqDtCari . "%'
                                                    ");

                        while ($data_q300 = mysqli_fetch_assoc($q300)) {
                            $IdAlatReqDt = $data_q300['IdAlatReqDt'];
                            $KetAlatReqDt = $data_q300['KetAlatReqDt'];

                            echo '
                                    <tr>
                                        <td>' . $IdAlatReqDt . '</td>
                                        <td>' . $KetAlatReqDt . '</td>
                                        <td class="text-right">
                                    ';

                            if ($StatusOnsiteReq == 'a') {
                                echo '<button data-toggle="modal" data-target="#Form_DelDo5000" onclick="DelDo5000(' . $IdAlatReqDt . ')" class="btn btn-danger btn-xs" title="DeLete DO">DEL</button>';
                            }

                            echo '   </td>
                                            </tr>
                                    ';

                            echo '<input type="text" value="' . $IdAlatReqDt . '" id="IdAlatReqDt_view-' . $IdAlatReqDt . '"  readonly hidden>';
                            echo '<input type="text" value="' . $KetAlatReqDt . '" id="KetAlatReqDt_view-' . $IdAlatReqDt . '"  readonly hidden>';
                        }


                        echo '      </tbody>
                                </table>
                            ';
                    }

                    //material transfer
                    else if ($IdSolusi == '200T') {
                        echo '<div class="row">';

                        echo '<div class="col-sm">';
                        if ($StatusOnsiteReq == 'a') {
                            echo '<button data-toggle="modal" data-target="#Form_AddDo200T" onclick="AddDo200T()" class="btn btn-success btn-sm" title="Add DO"><i class="fa-solid fa-plus"></i> Select Doc</button>';
                        }
                        echo '</div>';

                        echo '<div class="col-sm">';
                        echo '<h4 class="text-warning text-right">MATERIAL TRANSFER</h4>';
                        echo '</div>';

                        echo '</div>';


                        //ambil data dari tr_mac_dt
                        $q300 = mysqli_query($koneksi, "SELECT
                                                            tr_mac_dt.IdMacHd,
                                                            tr_mac_dt.IdMacDt,
                                                            tr_mac_dt.IdBarang,
                                                            tr_mac_dt.Qty,
                                                            ms_inventory_barang.NmBarang,
                                                            ms_inventory_merek.NmMsMerek,
                                                            tr_mac_hd.IdProjectTujuan AS IdProjectAsal,
                                                            tr_project.NmProject AS NmProjectAsal
                                                        FROM
                                                            tr_mac_dt
                                                            JOIN ms_inventory_barang ON tr_mac_dt.IdBarang = ms_inventory_barang.IdBarang
                                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                            JOIN tr_mac_hd ON tr_mac_dt.IdMacHd = tr_mac_hd.IdMacHd 
                                                            JOIN tr_project ON tr_mac_hd.IdProjectTujuan = tr_project.IdProject
                                                        WHERE
                                                            KetMacDt like '$IdPoReqDtCari%';
                                                    ");

                    ?>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Shipper</th>
                                    <th>MAC Header</th>
                                    <th>MAC Detail</th>
                                    <th>Item Code</th>
                                    <th>Item Brand</th>
                                    <th>Item Code</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($data_q300 = mysqli_fetch_assoc($q300)) {
                                    $IdMacHd = $data_q300['IdMacHd'];
                                    $IdMacDt = $data_q300['IdMacDt'];
                                    $IdBarang = $data_q300['IdBarang'];
                                    $Qty = $data_q300['Qty'];
                                    $NmBarang  = $data_q300['NmBarang'];
                                    $NmMsMerek = $data_q300['NmMsMerek'];

                                    $IdProjectAsal = $data_q300['IdProjectAsal'];
                                    $NmProjectAsal = $data_q300['NmProjectAsal'];


                                    echo '
                                            <tr>
                                                <td>' . $IdProjectAsal . '-' . $NmProjectAsal . '</td>
                                                <td>' . $IdMacHd . '</td>
                                                <td>' . $IdMacDt . '</td>
                                                <td>' . $IdBarang . '</td>
                                                <td>' . $NmMsMerek . '</td>
                                                <td>' . $NmBarang . '</td>
                                                <td class="text-right">' . number_format($Qty, 2) . '</td>
                                                <td class="text-right">';
                                    if ($StatusOnsiteReq == 'a') {
                                        echo '<button data-toggle="modal" data-target="#Form_DelDo200T" onclick="DelDo200T(' . $IdMacDt . ')" class="btn btn-danger btn-xs" title="DeLete DO">DEL</button>';
                                    }

                                    echo '</td>
                                            </tr>
                                        ';


                                    echo '<input type="text" value="' . $IdMacDt . '" id="IdMacDt_view-' . $IdMacDt . '"  readonly hidden>';
                                    echo '<input type="text" value="' . $IdBarang . '" id="IdBarang_view-' . $IdMacDt . '"  readonly hidden>';
                                    echo '<input type="text" value="' . $IdMacHd . '" id="IdMacHd_view-' . $IdMacDt . '"  readonly hidden>';
                                }

                                ?>

                            </tbody>

                        </table>

                    <?php
                    }

                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- form action -->
<script>
    function Proses() {
        $("#PesanError_Proses, #BtnReset_Proses, #Loading_Proses").hide();
        $("#ModalTitle_Proses").html("Action");
        $('#Form_Proses').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormProses").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormProses").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormProses").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormProses").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormProses").val(NmAsset_view).attr("readonly", "readonly");



    }
</script>


<!-- 2000 Add DO -->
<script>
    function AddDo2000() {
        $("#PesanError_AddDo2000, #BtnReset_AddDo2000, #Loading_AddDo2000, #FormAddDo2000_Det_1_id").hide();
        $("#ModalTitle_AddDo2000").html("Add New Parts");
        $('#Form_AddDo2000').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormAddDo2000").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddDo2000").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormAddDo2000").val(IdSolusi_view).attr("readonly", "readonly");




        //cpontent
        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormAddDo2000").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddDo2000").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddDo2000").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>


<!-- 2000 Del DO -->
<script>
    function DelDo2000(id) {
        $("#PesanError_DelDo2000, #BtnReset_DelDo2000, #Loading_DelDo2000").hide();
        $("#ModalTitle_DelDo2000").html("Delete Parts");
        $('#Form_DelDo2000').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormDelDo2000").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelDo2000").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormDelDo2000").val(IdSolusi_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormDelDo2000").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormDelDo2000").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormDelDo2000").val(NmAsset_view).attr("readonly", "readonly");




        //cpontent
        var IdPoReqDt_view = $("#IdPoReqDt_view-" + id).val();
        $("#IdPoReqDt_FormDelDo2000").val(IdPoReqDt_view).attr("readonly", "readonly");

        var IdBarang_view = $("#IdBarang_view-" + id).val();
        $("#IdBarang_FormDelDo2000").val(IdBarang_view).attr("readonly", "readonly");

        var NmBarang_view = $("#NmBarang_view-" + id).val();
        $("#NmBarang_FormDelDo2000").val(NmBarang_view).attr("readonly", "readonly");

    }
</script>

<!-- 5000 Add DO -->
<script>
    function AddDo5000() {
        $("#PesanError_AddDo5000, #BtnReset_AddDo5000, #Loading_AddDo5000").hide();
        $("#ModalTitle_AddDo5000").html("Add New Request");
        $('#Form_AddDo5000').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormAddDo5000").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddDo5000").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormAddDo5000").val(IdSolusi_view).attr("readonly", "readonly");



        //cpontent
        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormAddDo5000").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddDo5000").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddDo5000").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- 5000 Del DO -->
<script>
    function DelDo5000(id) {
        $("#PesanError_DelDo5000, #BtnReset_DelDo5000, #Loading_DelDo5000").hide();
        $("#ModalTitle_DelDo5000").html("Delete");
        $('#Form_DelDo5000').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormDelDo5000").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelDo5000").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormDelDo5000").val(IdSolusi_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormDelDo5000").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormDelDo5000").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormDelDo5000").val(NmAsset_view).attr("readonly", "readonly");




        //cpontent
        var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + id).val();
        $("#IdPoReqDt_FormDelDo5000").val(IdAlatReqDt_view).attr("readonly", "readonly");


        var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + id).val();
        $("#NmBarang_FormDelDo5000").val(KetAlatReqDt_view).attr("readonly", "readonly");

    }
</script>

<!-- 200T TRANSFER Add DO -->
<script>
    function AddDo200T() {
        $("#PesanError_AddDo200T, #BtnReset_AddDo200T, #Loading_AddDo200T, #FormAddDo200T_Det_1_id").hide();
        $("#ModalTitle_AddDo200T").html("Add Transfer Connetcting");
        $('#Form_AddDo200T').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormAddDo200T").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddDo200T").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormAddDo200T").val(IdSolusi_view).attr("readonly", "readonly");


        var StatusOnsiteReq_view = $("#StatusOnsiteReq_view").val();
        $("#StatusOnsiteReq_FormAddDo200T").val(StatusOnsiteReq_view).attr("readonly", "readonly");


        //cpontent
        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormAddDo200T").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddDo200T").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddDo200T").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- 200T Del DO -->
<script>
    function DelDo200T(id) {
        $("#PesanError_DelDo200T, #BtnReset_DelDo200T, #Loading_DelDo200T").hide();
        $("#ModalTitle_DelDo200T").html("Delete");
        $('#Form_DelDo200T').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdOnsiteReq_view = $("#IdOnsiteReq_view").val();
        $("#IdOnsiteReq_FormDelDo200T").val(IdOnsiteReq_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelDo200T").val(TabWindow_view).attr("readonly", "readonly");

        var IdSolusi_view = $("#IdSolusi_view").val();
        $("#IdSolusi_FormDelDo200T").val(IdSolusi_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormDelDo200T").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormDelDo200T").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormDelDo200T").val(NmAsset_view).attr("readonly", "readonly");


        //cpontent
        var IdMacDt_view = $("#IdMacDt_view-" + id).val();
        $("#IdMacDt_FormDelDo200T").val(IdMacDt_view).attr("readonly", "readonly");

        var IdBarang_view = $("#IdBarang_view-" + id).val();
        $("#IdBarang_FormDelDo200T").val(IdBarang_view).attr("readonly", "readonly");

        var IdMacHd_view = $("#IdMacHd_view-" + id).val();
        $("#IdMacHd_FormDelDo200T").val(IdMacHd_view).attr("readonly", "readonly");

    }
</script>