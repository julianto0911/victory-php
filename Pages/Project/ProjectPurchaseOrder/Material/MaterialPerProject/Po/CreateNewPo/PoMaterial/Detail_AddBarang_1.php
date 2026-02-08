<?php session_start(); ?>
<div id='Detail_AddBarang_1_div'>
    <?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdBarang = trim($_POST['IdBarang']);
    $IdProject_Default_FormAdd = trim($_POST['IdProject_Default_FormAdd']);
    $PakaiRap_FormAdd = trim($_POST['PakaiRap_FormAdd']);
    $PakaiKomparasiHarga_FormAdd = trim($_POST['PakaiKomparasiHarga_FormAdd']);
    $IdPoHd_Default_FormAdd = trim($_POST['IdPoHd_Default_FormAdd']);
    $Ppn_Default_FormAdd = trim($_POST['Ppn_Default_FormAdd']);
    $PphId_FormAdd = trim($_POST['PphId_FormAdd']);

    //echo 'IdPoHd = '.$IdPoHd.'<br>';

    //mengambil detail drop order
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_po_request_dt.IdPoReqDt,
                                        tr_po_request_dt.QtyPoReq,
                                        ms_item_satuan.NmMsItemSat,
                                        tr_po_komparasi.IdPpn AS IdPpnKomparasi
                                    FROM
                                        tr_po_request_dt,
                                        ms_inventory_barang,
                                        ms_item_satuan,
                                        tr_po_komparasi
                                    WHERE
                                        tr_po_request_dt.IdBarang = '" . $IdBarang . "' AND
                                        tr_po_request_dt.IdProject = '" . $IdProject_Default_FormAdd . "' AND
                                        tr_po_request_dt.StatusPoReq = 'b' AND
                                        tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                        ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                        tr_po_komparasi.IdBarang = tr_po_request_dt.IdBarang AND
                                        tr_po_komparasi.IdPoReqDt = tr_po_request_dt.IdPoReqDt
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $QtyPoReq =  $data_q1['QtyPoReq'];
    $NmMsItemSat =  $data_q1['NmMsItemSat'];
    $IdPoReqDt =  $data_q1['IdPoReqDt'];

    $IdPpnKomparasi =  $data_q1['IdPpnKomparasi'];


    //mengambil ppn
    $q4 = mysqli_query($koneksi, "SELECT
                                            NilaiTax
                                        FROM
                                            ms_tax
                                        WHERE
                                            NmTax = 'PPN' AND
                                            StatusTax = 'y'
                                        ");
    $data_q4 = mysqli_fetch_array($q4);
    $NilaiTax_AddBarang = ($data_q4['NilaiTax'] / 100);



    //barang sudah dpilih sebelumbya
    if ($QtyPoReq == '') {
        echo '<i class="fa-solid fa-triangle-exclamation text-red"></i> Barang ini sudah dipilih sebelumnya';
    } else {

    ?>
        <div class="row">
            <div class='col-sm'>
                <div class="form-group">
                    <label class='small text-muted'>Qty Order</label>
                    <input type="text" class="form-control" id="QtyOrder" required value="<?php echo $QtyPoReq; ?>" readonly>
                </div>
            </div>
            <div class='col-sm'>
                <div class="form-group">
                    <label class='small text-muted'>Satuan</label>
                    <input type="text" class="form-control" required value="<?php echo $NmMsItemSat; ?>" readonly>
                </div>
            </div>
        </div>

        <input type="text" id="IdBarang" value="<?php echo $IdBarang; ?>" hidden>
        <input type="text" id="IdProject" value="<?php echo $IdProject_Default_FormAdd; ?>" hidden>
        <input type="text" id="IdPoReqDt" value="<?php echo $IdPoReqDt; ?>" hidden>

        <?php

        //cek perlu komarasi atau tidak
        if ($PakaiKomparasiHarga_FormAdd == 'y') {
            //memunculkan pilihan harga satuan dari komparasi
        ?>
            <div class="row">
                <div class='col-sm'>
                    <div class="form-group">
                        <label class='small'>Harga Satuan</label>
                        <select class="form-control" id="HargaSatuanOrder" required>
                            <option value="" selected disabled>Pilih Harga Komparasi</option>
                            <?php
                            $q2 = mysqli_query($koneksi, "SELECT 
                                                                                        tr_po_komparasi.HargaSatKomparasi,
                                                                                        ms_supplier.NmSupplier,
                                                                                        tr_po_komparasi.IdPpn,
                                                                                        ms_tax.NilaiTax AS PersenPpn
                                                                                     FROM 
                                                                                        tr_po_request_dt,
                                                                                        tr_po_komparasi,
                                                                                        ms_supplier,
                                                                                        ms_tax
                                                                                    WHERE 
                                                                                        tr_po_request_dt.IdBarang = '" . $IdBarang . "' AND
                                                                                        tr_po_request_dt.IdProject = '" . $IdProject_Default_FormAdd . "'  AND
                                                                                        tr_po_request_dt.IdPoReqDt = tr_po_komparasi.IdPoReqDt AND
                                                                                        tr_po_komparasi.IdSupplier = ms_supplier.IdSupplier AND
                                                                                        tr_po_komparasi.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                        tr_po_komparasi.IdPpn = ms_tax.IdTax 
                                                                                    ");

                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                $HargaSatKomparasi = $data_q2['HargaSatKomparasi'];
                                $NmSupplier = $data_q2['NmSupplier'];

                                $IdPpn = $data_q2['IdPpn'];
                                $PersenPpn = $data_q2['PersenPpn'];

                                if ($IdPpn == 0) {
                                    //DPP
                                    echo "<option value=" . $HargaSatKomparasi . ">Dpp : Rp. " . number_format($HargaSatKomparasi, 2, ',', '.') . ' - ' . $NmSupplier . "</option>";
                                } else {
                                    //include ppn
                                    echo "<option value=" . $HargaSatKomparasi . ">Inc Ppn : Rp. " . number_format($HargaSatKomparasi, 2, ',', '.') . ' - ' . $NmSupplier . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        <?php
        } else {
        ?>
            <div class="row">
                <div class='col-sm'>
                    <div class="form-group">
                        <label class='small'>Harga Satuan</label>
                        <input type="text" class="form-control" required id="HargaSatuanOrder">
                    </div>
                </div>
            </div>
        <?php
        }

        if ($PakaiRap_FormAdd == 'y') {
        ?>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="Validasi">
                            <label class="custom-control-label" for="Validasi">Validasi RAP</label>
                        </div>
                    </div>
                </div>
            </div>

            <input type="text" value="<?php echo $IdPoHd_Default_FormAdd; ?>" hidden>

            <span id="Detail_AddBarang_2"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Broker" style="display:none" />
    <?php
        }
    }
    ?>

    <input type="text" id="IdPpnKomparasi_Form1" value="<?php echo $IdPpnKomparasi; ?>" hidden>
</div>

<!-- Detail_AddBarang_2 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdBarang = $('#IdBarang').val();
                var HargaSatuanOrder = $('#HargaSatuanOrder').val();
                var QtyOrder = $('#QtyOrder').val();
                var IdProject = $('#IdProject').val();
                var IdPoHd_Default_FormAdd = $('#IdPoHd_Default_FormAdd').val();
                var Ppn_Default_FormAdd = $('#Ppn_Default_FormAdd').val();
                var PphId_FormAdd = $('#PphId_FormAdd').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-Broker").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Detail_AddBarang_2.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdBarang=' + IdBarang + '&HargaSatuanOrder=' + HargaSatuanOrder + '&QtyOrder=' + QtyOrder + '&IdProject=' + IdProject + '&IdPoHd_Default_FormAdd=' + IdPoHd_Default_FormAdd + '&Ppn_Default_FormAdd=' + Ppn_Default_FormAdd + '&PphId_FormAdd=' + PphId_FormAdd,
                success: function(data) {

                    $("#Detail_AddBarang_2").html(data);
                    $("#loaderIcon-Broker").hide();
                }
            });
        });
    });
</script>