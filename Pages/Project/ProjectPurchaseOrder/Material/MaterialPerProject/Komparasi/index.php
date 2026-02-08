<?php
if (!in_array('103_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <table id="TableIdKomparasi1" class="table table-bordered table-hover table-sm" style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Items</th>
                <th>Brand</th>
                <th>Date</th>
                <th class='text-right'>Qty</th>
                <th>Description</th>
                <th class='text-center'>Price Comparison (Dpp)</th>
                <th class='text-center'>Status</th>
                <th class='text-center'>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_po_request_dt.IdPoReqDt,
                                            tr_po_request_dt.TglPoReq,
                                                                    tr_po_request_dt.TglPasangPoReq,
                                                                    tr_po_request_dt.IdBarang,
                                                                    tr_po_request_dt.QtyPoReq,
                                                                    tr_po_request_dt.KetPoReq,
                                                                    tr_po_request_dt.StatusPoReq,
                                                                    ms_inventory_barang.NmBarang,
                                                                    ms_inventory_merek.NmMsMerek,
                                                                    ms_item_satuan.NmMsItemSat,
                                                                    tr_po_request_dt.KdMsCoaProjectHd,
                                                                    ms_inventory_barang.IdMsMerek,
                                                                    ms_item_satuan.IdMsItemSat
                                                                FROM
                                                                    tr_po_request_dt,
                                                                    ms_inventory_barang,
                                                                    ms_inventory_merek,
                                                                    ms_item_satuan
                                                                WHERE
                                                                    tr_po_request_dt.IdProject = '" . $IdProject . "' AND
                                                                    tr_po_request_dt.StatusPoReq != 'e' AND
                                                                    tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                    ms_inventory_barang.IdMsItemSat =  ms_item_satuan.IdMsItemSat AND
                                                                    tr_po_request_dt.StatusPoReq in('b') AND
                                                                    tr_po_request_dt.KdMsCoaProjectHd = 2
                                                                ORDER BY 
                                                                    tr_po_request_dt.StatusPoReq,
                                                                    tr_po_request_dt.TglPasangPoReq                                
                                                        ");
            while ($data_q1 = mysqli_fetch_array($q1)) {
                $IdPoReqDt = $data_q1['IdPoReqDt'];
                $TglPoReq = $data_q1['TglPoReq'];
                $TglPasangPoReq = $data_q1['TglPasangPoReq'];
                $IdBarang = $data_q1['IdBarang'];
                $QtyPoReq = $data_q1['QtyPoReq'];
                $KetPoReq = $data_q1['KetPoReq'];
                $StatusPoReq = $data_q1['StatusPoReq'];

                $NmBarang = $data_q1['NmBarang'];
                $NmMsMerek  = $data_q1['NmMsMerek'];

                //echo 'noo = ' . $no . '<br>';
                //echo 'IdPoReqDt = ' . $IdPoReqDt . '<br>';

                if ($StatusPoReq == 'b') {
                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock-open text-success"></i> Belum Diorder ';
                } else if ($StatusPoReq == 'c') {
                    $StatusPoReq_Tampil = '<span class = "badge badge-success col-12 text-xs">Sedang diproses</span>';
                } else if ($StatusPoReq == 'd') {
                    $StatusPoReq_Tampil = '<span class = "badge badge-secondary col-12 text-xs">Diterima Logistik</span>';
                }

                $NmMsItemSat = $data_q1['NmMsItemSat'];
                $KdMsCoaProjectHd = $data_q1['KdMsCoaProjectHd'];
                $IdMsMerek = $data_q1['IdMsMerek'];
                $IdMsItemSat = $data_q1['IdMsItemSat'];

                //megambil PPN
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


            ?>
                <tr>
                    <td style="width:3%;"><?php echo $IdPoReqDt; ?></td>
                    <td>
                        <?php echo $IdBarang; ?><br><?php echo $NmBarang; ?>

                    </td>
                    <td style="width:8%;"><?php echo $NmMsMerek; ?></td>
                    <td>
                        Order : <?php echo datetoindo($TglPoReq); ?><br>
                        Install : <?php echo datetoindo($TglPasangPoReq); ?>

                    </td>
                    <td class='text-right' style="width:5%;"><?php echo number_format($QtyPoReq, 2, ',', '.'); ?><br>
                        <quote class="text-muted">/ <?php echo $NmMsItemSat; ?></quote>
                    </td>
                    <td><?php echo $KetPoReq; ?></td>
                    <td>
                        <?php
                        //mengambil komparasi

                        $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_po_komparasi.HargaSatKomparasi,
                                                        ms_supplier.Nmsupplier,
                                                        tr_po_komparasi.IdKomparasi,
                                                        tr_po_komparasi.QtyKomparasi,
                                                        tr_po_komparasi.IdPpn
                                                    FROM
                                                        tr_po_komparasi,
                                                         ms_supplier
                                                    WHERE
                                                        tr_po_komparasi.IdBarang = '" . $IdBarang . "' and
                                                        tr_po_komparasi.IdPoReqDt = '" . $IdPoReqDt . "' and
                                                        tr_po_komparasi.IdSupplier = ms_supplier.IdSupplier
                                                    ");

                        while ($data_q2 = mysqli_fetch_array($q2)) {
                            $HargaSatKomparasiKotor = $data_q2['HargaSatKomparasi'];
                            $Nmsupplier  = $data_q2['Nmsupplier'];
                            $IdKomparasi  = $data_q2['IdKomparasi'];
                            $QtyKomparasi = $data_q2['QtyKomparasi'];

                            $IdPpn = $data_q2['IdPpn'];

                            if ($IdPpn == '0') {
                                $UnitPriceKata = 'Unit Price <quote class = "text-danger">Excl Ppn</quote>';
                            } else {
                                $UnitPriceKata = 'Unit Price <quote class = "text-success"> Incl Ppn</quote>';
                            }



                            if (strpos($HargaSatKomparasiKotor, ".") !== false) {
                                // Is float
                                $decimalsKomp = strlen($HargaSatKomparasiKotor) - (strpos($HargaSatKomparasiKotor, ".") + 1);
                            } else {
                                // Is integer == no decimals
                                $decimalsKomp = 0;
                            }

                            $HargaSatKomparasi =  number_format($HargaSatKomparasiKotor, $decimalsKomp, ',', '.');



                            //menggabungkan urutan nomor
                            //$GabNo = (($no.$NoKomp)+6000000); 

                        ?>
                            <div class="row">
                                <div class="col-sm text-warning">
                                    <?php echo $Nmsupplier; ?>
                                </div>
                                <div class="col-sm-3">
                                    <?php
                                    if (in_array('103_y', $ValidasiInput)) {
                                    ?>
                                        <a data-toggle="modal" data-target="#Form_DelKomHarga" onclick="DelKomHarga(<?php echo $IdKomparasi; ?>);" class="text-danger float-right">&nbsp; &nbsp; &nbsp; &nbsp; Del</a>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    <?php echo $UnitPriceKata; ?>
                                </div>
                                <div class="col-sm text-right">
                                    : Rp. <?php echo $HargaSatKomparasi; ?>
                                </div>
                            </div>

                            <br>

                            <input type="number" id="IdKomparasiView-<?php echo $IdKomparasi; ?>" value="<?php echo $IdKomparasi; ?>" hidden readonly>
                            <input type="text" id="NmsupplierKomView-<?php echo $IdKomparasi; ?>" value="<?php echo $Nmsupplier; ?>" hidden readonly>
                            <input type="text" id="HargaSatKomView-<?php echo $IdKomparasi; ?>" value="<?php echo number_format($HargaSatKomparasi, 2, ',', '.'); ?>" hidden readonly>
                            <input type="number" id="IdPoReqDtkompView-<?php echo $IdKomparasi; ?>" value="<?php echo $IdPoReqDt; ?>" hidden readonly>
                            <input type="text" id="IdBarangKompView-<?php echo $IdKomparasi; ?>" value="<?php echo $IdBarang; ?>" readonly hidden>

                        <?php

                        }

                        ?>
                        <input type="number" id="IdProjectKomparasiView" value="<?php echo $IdProject; ?>" hidden readonly>

                    </td>
                    <td><?php echo $StatusPoReq_Tampil; ?></td>
                    <td class='text-center' style="width:3%;">
                        <?php
                        if ($StatusPoReq == 'b') {
                            if (in_array('103_y', $ValidasiInput)) {
                        ?>
                                <a data-toggle="modal" data-target="#Form_KomparasiHarga" onclick="KomparasiHarga(<?php echo $no; ?>);" class="btn btn-warning btn-xs col-12">Compare</a><br><br>
                            <?php
                            } else {
                                echo '<a class="btn btn-warning btn-xs disabled col-12">Compare</a><br><br>';
                            }

                            if (in_array('103_y', $ValidasiPost)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_RejectOrder" onclick="RejectOrder(<?php echo $no; ?>);" class="btn btn-danger btn-xs btn-solid col-12">Reject</a>
                        <?php
                            } else {
                                echo '<a class="btn btn-danger btn-xs disabled col-12">Reject</a>';
                            }
                        }
                        ?>
                    </td>
                </tr>

                <?php
                if (strpos($QtyPoReq, ".") !== false) {
                    // Is float
                    $decimals = strlen($QtyPoReq) - (strpos($QtyPoReq, ".") + 1);
                } else {
                    // Is integer == no decimals
                    $decimals = 0;
                }

                $QtyPoReqKata =  number_format($QtyPoReq, $decimals, ',', '.');

                ?>

                <input type="number" id="KdMsCoaProjectHdLuarView-<?php echo $no; ?>" value="<?php echo $KdMsCoaProjectHd; ?>" readonly hidden>
                <input type="text" id="TglPasangPoReqLuarView-<?php echo $no; ?>" value="<?php echo $TglPasangPoReq; ?>" readonly hidden>
                <input type="number" id="IdMsMerekLuarView-<?php echo $no; ?>" value="<?php echo $IdMsMerek; ?>" readonly hidden>
                <input type="text" id="NmBarangLuarView-<?php echo $no; ?>" value="<?php echo $NmBarang; ?>" readonly hidden>
                <input type="text" id="IdMsItemSatLuarView-<?php echo $no; ?>" value="<?php echo $IdMsItemSat; ?>" readonly hidden>
                <input type="text" id="QtyPoReqLuarView-<?php echo $no; ?>" value="<?php echo $QtyPoReq; ?>" readonly hidden>
                <input type="text" id="KetPoReqLuarView-<?php echo $no; ?>" value="<?php echo $KetPoReq; ?>" readonly hidden>
                <input type="text" id="IdProjectDefaultLuarView-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
                <input type="text" id="NilaiTax_AddBarang_LuarView-<?php echo $no; ?>" value="<?php echo $NilaiTax_AddBarang; ?>" readonly hidden>
                <input type="text" id="IdBarangLuarView-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" readonly hidden>
                <input type="text" id="IdPoReqDtLuarView-<?php echo $no; ?>" value="<?php echo $IdPoReqDt; ?>" readonly hidden>
                <input type="text" id="QtyPoReqLuarKataView-<?php echo $no; ?>" value="<?php echo $QtyPoReqKata; ?>" readonly hidden>

            <?php
                $no++;
            }
            ?>
        </tbody>
    </table>

    <!-- table properties  -->
    <script>
        $(function() {
            $('#TableIdKomparasi1').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [
                    [0, "desc"]
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
            });
        });
    </script>


    <!-- komparasi harga -->
    <script>
        function KomparasiHarga(no) {
            $("#PesanError_KomparasiHarga, #BtnReset_KomparasiHarga, #Loading_KomparasiHarga, #Detail_History_Div").hide();
            $("#ModalTitle_KomparasiHarga").html("Add Komparasi Harga");
            $('#Form_KomparasiHarga').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormKomparasi").val(PakaiRapDefault).attr("readonly", "readonly");

            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormKomparasi").val(IdProject_Default).attr("readonly", "readonly");


            //kontant
            var IdBarangLuarView = $("#IdBarangLuarView-" + no).val();
            $("#IdBarang_FormKomparasi").val(IdBarangLuarView).attr("readonly", "readonly");

            var NmBarangLuarView = $("#NmBarangLuarView-" + no).val();
            $("#NmBarangView_FormKomparasi").val(NmBarangLuarView).attr("readonly", "readonly");

            var IdMsMerekLuarView = $("#IdMsMerekLuarView-" + no).val();
            $("#IdMsMerekView_FormKomparasi").val(IdMsMerekLuarView).attr("readonly", "readonly");

            //var QtyPoReqLuarView = $("#QtyPoReqLuarView-" + no).val();
            //$("#QtyPoReqView_FormKomparasi").val(QtyPoReqLuarView).attr("readonly", "readonly");

            var IdMsItemSatLuarView = $("#IdMsItemSatLuarView-" + no).val();
            $("#IdMsItemSatView_FormKomparasi").val(IdMsItemSatLuarView).attr("readonly", "readonly");


            var IdPoReqDtLuarView = $("#IdPoReqDtLuarView-" + no).val();
            $("#IdPoReqDtView_FormKomparasi").val(IdPoReqDtLuarView).attr("readonly", "readonly");

            var NilaiTax_AddBarang_LuarView = $("#NilaiTax_AddBarang_LuarView-" + no).val();
            $("#NilaiTax_AddBarang_FormKomparasi").val(NilaiTax_AddBarang_LuarView).attr("readonly", "readonly");

            var KetPoReqLuarView = $("#KetPoReqLuarView-" + no).val();
            $("#KetPoReq_FormKomparasi").val(KetPoReqLuarView).attr("readonly", "readonly");

            var QtyPoReqLuarKataView = $("#QtyPoReqLuarKataView-" + no).val();
            $("#QtyPoReqView_FormKomparasi").val(QtyPoReqLuarKataView).attr("readonly", "readonly");

        }
    </script>

    <!-- delete komparasi harga -->
    <script>
        function DelKomHarga(IdKomparasi) {
            $("#PesanError_DelKomHarga, #BtnReset_DelKomHarga, #Loading_DelKomHarga").hide();
            $("#ModalTitle_DelKomHarga").html("Delete Komparasi Harga");
            $('#Form_DelKomHarga').modal({
                backdrop: 'static',
                keyboard: false
            });


            //default
            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormDelKom").val(PakaiRapDefault).attr("readonly", "readonly");

            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectKomparasi_FormDelKom").val(IdProject_Default).attr("readonly", "readonly");

            //kontent
            var IdKomparasiView = $("#IdKomparasiView-" + IdKomparasi).val();
            $("#IdKomparasiView_FormDelKom").val(IdKomparasiView).attr("readonly", "readonly");

            var IdBarangKompView = $("#IdBarangKompView-" + IdKomparasi).val();
            $("#IdBarang_FormDelKom").val(IdBarangKompView).attr("readonly", "readonly");

            var NmsupplierKomView = $("#NmsupplierKomView-" + IdKomparasi).val();
            $("#NmsupplierKom_FormDelKom").val(NmsupplierKomView).attr("readonly", "readonly");

            var HargaSatKomView = $("#HargaSatKomView-" + IdKomparasi).val();
            $("#HargaSatKom_FormDelKom").val(HargaSatKomView).attr("readonly", "readonly");

            var IdPoReqDtkompView = $("#IdPoReqDtkompView-" + IdKomparasi).val();
            $("#IdPoReqDtKomp_FormKomparasi").val(IdPoReqDtkompView).attr("readonly", "readonly");
        }
    </script>

    <!-- Reject Order -->
    <script>
        function RejectOrder(no) {
            $("#PesanError_RejectOrder, #BtnReset_RejectOrder, #Loading_RejectOrder").hide();
            $("#ModalTitle_RejectOrder").html("Reject Order");
            $('#Form_RejectOrder').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormRejectOrder").val(PakaiRapDefault).attr("readonly", "readonly");

            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormRejectOrder").val(IdProject_Default).attr("readonly", "readonly");

            //cpmtemt
            var IdBarangLuarView = $("#IdBarangLuarView-" + no).val();
            $("#IdBarang_FormRejectOrder").val(IdBarangLuarView).attr("readonly", "readonly");

            var NmBarangLuarView = $("#NmBarangLuarView-" + no).val();
            $("#NmBarangView_FormRejectOrder").val(NmBarangLuarView).attr("readonly", "readonly");

            var IdMsMerekLuarView = $("#IdMsMerekLuarView-" + no).val();
            $("#IdMsMerekView_FormRejectOrder").val(IdMsMerekLuarView).attr("readonly", "readonly");

            var QtyPoReqLuarView = $("#QtyPoReqLuarView-" + no).val();
            $("#QtyPoReqView_FormRejectOrder").val(QtyPoReqLuarView).attr("readonly", "readonly");

            var IdMsItemSatLuarView = $("#IdMsItemSatLuarView-" + no).val();
            $("#IdMsItemSatView_FormRejectOrder").val(IdMsItemSatLuarView).attr("readonly", "readonly");

            var IdPoReqDtLuarView = $("#IdPoReqDtLuarView-" + no).val();
            $("#IdPoReqDtView_FormRejectOrder").val(IdPoReqDtLuarView).attr("readonly", "readonly");

            var NilaiTax_AddBarang_LuarView = $("#NilaiTax_AddBarang_LuarView-" + no).val();
            $("#NilaiTax_AddBarang_FormRejectOrder").val(NilaiTax_AddBarang_LuarView).attr("readonly", "readonly");

            //teleram
            var NmProject_Default = $("#NmProject_Default").val();
            $("#NmProject_FormRejectOrder").val(NmProject_Default).attr("readonly", "readonly");

            var TelegramNotif_Default = $("#TelegramNotif_Default").val();
            $("#TelegramNotif_FormRejectOrder").val(TelegramNotif_Default).attr("readonly", "readonly");


        }
    </script>
<?php
}
