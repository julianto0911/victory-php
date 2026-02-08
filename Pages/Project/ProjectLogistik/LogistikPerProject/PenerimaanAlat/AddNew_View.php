<div class="row">
    <!-- DETAIL PENERIMAAN BARANG -->
    <?php
    if ($StatusGrAlatHd == 'a') {
    ?>
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control select2" id="IdSupplier" required style="width: 100%;" required name="IdSupplier">
                                    <option value="" hidden selected disabled>Pilih Supplier / Vendor</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdSupplier = $data_q1['IdSupplier'];
                                        $NmSupplier = $data_q1['NmSupplier'];
                                        echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                    </div>

                    <span id="Detail_penerimaan_1"></span> <!-- menuju ke nomor po -->
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-penerimaan_1" style="display:none" />
                </div>
            </div>
        </div>
    <?php
    }

    //sudah di save
    else {
    ?>
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control form-control-sm" id="IdSupplier" required style="width: 100%; pointer-events: none;" required name="IdSupplier">
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE  IdSupplier = '$IdSupplier' AND StatusSupplier = 'y' ORDER BY NmSupplier");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdSupplier = $data_q1['IdSupplier'];
                                        $NmSupplier = $data_q1['NmSupplier'];
                                        echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <input type="text" class="form-control form-control-sm" value="<?php echo $TypeTransaksiKata . ' - ' . $IdPoHd; ?>" readonly>
                            <input type="text" name="IdPoHdMix" id="IdPoHdMix" value="<?php echo $IdPoHd . ',' . $TypeTransaksi; ?>" readonly hidden>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <?php
                        //maintaina
                        if ($TypeTransaksi == 'SMA') {
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                tr_gr_alat_dt.IdTransaksiDt AS IdDt,
                                                                tr_spk_maintainalat_dt.IdAssetProject AS IdAsset,
                                                                ms_maintain_alat.NmMsMainAlat AS NmKategori,
                                                                tr_spk_maintainalat_dt.UraianMainAlatDt AS KetDt,
                                                                tr_gr_alat_dt.QtyTerima AS QtyOrder,
                                                                tr_gr_alat_dt.KdCoaDetail,
                                                                ms_item_satuan.NmMsItemSat AS NmSatuan,
                                                                tr_spk_maintainalat_dt.Qty AS QtyPesanSpk
                                                            FROM
                                                                tr_gr_alat_dt,
                                                                tr_spk_maintainalat_dt,
                                                                ms_maintain_alat,
                                                                ms_item_satuan
                                                            WHERE
                                                                tr_gr_alat_dt.IdGrAlatHd = '$IdGrAlatHd' AND
                                                                tr_gr_alat_dt.IdTransaksiDt = tr_spk_maintainalat_dt.IdMainAlatDt AND
                                                                tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat AND
                                                                tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                        ");
                        }

                        //sawa alat
                        else if ($TypeTransaksi == 'SSA') {
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                tr_gr_alat_dt.IdTransaksiDt AS IdDt,
                                                                tr_spk_finalsewaalat_dt.NmAlatSewaDt AS IdAsset,
                                                                tr_spk_finalsewaalat_dt.UraianSewaDt AS KetDt,
                                                                tr_gr_alat_dt.QtyTerima AS QtyOrder,
                                                                tr_gr_alat_dt.KdCoaDetail,
                                                                ms_item_satuan.NmMsItemSat AS NmSatuan,
                                                                tr_spk_finalsewaalat_dt.QtySewaDt AS QtyPesanSpk
                                                            FROM
                                                                tr_gr_alat_dt,
                                                                tr_spk_finalsewaalat_dt,
                                                                ms_item_satuan
                                                            WHERE
                                                                tr_gr_alat_dt.IdGrAlatHd = '$IdGrAlatHd' AND
                                                                tr_gr_alat_dt.IdTransaksiDt = tr_spk_finalsewaalat_dt.IdSpkSewaDt  AND
                                                                tr_spk_finalsewaalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                        ");
                        }

                        //sawa alat
                        else if ($TypeTransaksi == 'SBA') {
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                tr_gr_alat_dt.IdTransaksiDt AS IdDt,
                                                                tr_spk_alatbeli_dt.IdAssetProject AS IdAsset,
                                                                tr_spk_alatbeli_dt.UraianAlatDt AS KetDt,
                                                                tr_gr_alat_dt.QtyTerima AS QtyOrder,
                                                                tr_gr_alat_dt.KdCoaDetail,
                                                                ms_item_satuan.NmMsItemSat AS NmSatuan,
                                                                tr_spk_alatbeli_dt.NmAsset AS NmAsset,
                                                                tr_gr_alat_dt.IdAssetKat,
                                                                tr_spk_alatbeli_dt.Qty AS QtyPesanSpk
                                                            FROM
                                                                tr_gr_alat_dt,
                                                                tr_spk_alatbeli_dt,
                                                                ms_item_satuan
                                                            WHERE
                                                                tr_gr_alat_dt.IdGrAlatHd = '$IdGrAlatHd' AND
                                                                tr_gr_alat_dt.IdTransaksiDt = tr_spk_alatbeli_dt.IdAlatBeliDt  AND
                                                                tr_spk_alatbeli_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                        ");
                        }
                        ?>

                        <div class="col-sm">
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Id</th>
                                        <th>Assets</th>
                                        <th>Work Order</th>
                                        <th>Description</th>
                                        <th class="text-right">Uom</th>
                                        <th class="text-right">Order</th>
                                        <th class="text-right">Parsial</th>
                                        <th class="text-right col-sm-1">Receive</th>
                                        <th class="text-right">Account</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;

                                    $StatusHd =  $StatusGrAlatHd;

                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $IdDt = $data_q3['IdDt']; //id po detail
                                        $IdAsset = $data_q3['IdAsset'];
                                        if ($IdAsset == '0') {
                                            $NmAsset = 'Asset pihak ketiga';
                                        } else {
                                            $q30 = mysqli_query($koneksi, "SELECT
                                                                                tr_asset_project_hd.NmAsset
                                                                            FROM
                                                                                tr_asset_project_hd
                                                                            WHERE
                                                                                tr_asset_project_hd.IdAssetProject = '$IdAsset'
                                                                            ");
                                            $data_q30 = mysqli_fetch_assoc($q30);
                                            $NmAsset = $IdAsset . '' . $data_q30['NmAsset'];
                                        }

                                        //echo 'StatusGrAlatHd = ' . $StatusGrAlatHd . '<br>';
                                        //echo 'StatusHd = ' . $StatusHd . '<br>';

                                        $NmKategori = $data_q3['NmKategori'];
                                        $KetDt = $data_q3['KetDt'];
                                        $QtyOrder =  $data_q3['QtyOrder']; //received
                                        $NmSatuan =  $data_q3['NmSatuan'];
                                        $KdCoaDetailDba =  $data_q3['KdCoaDetail'];
                                        $IdAssetKatDba =  $data_q3['IdAssetKat'];

                                        $QtyPesanSpk =  $data_q3['QtyPesanSpk'];



                                        if ($StatusHd == 'b' or $StatusHd == 'c' or $StatusHd == 'd'  or $StatusHd == 'e') {

                                            //echo 'StatusHd = ' . $StatusHd . '<br>';
                                            //echo 'IdPoHd = ' . $IdPoHd . '<br>';
                                            //echo 'IdDt = ' . $IdDt . '<br>';

                                            // barng sudah diterima sebagian
                                            $q40 = mysqli_query($koneksi, "SELECT 
                                                                                sum(tr_gr_alat_dt.QtyTerima) AS Qty_terimaSebelumnya
                                                                            FROM
                                                                                tr_gr_alat_dt,
                                                                                tr_gr_alat_hd
                                                                            WHERE
                                                                                tr_gr_alat_dt.IdGrAlatHd = tr_gr_alat_hd.IdGrAlatHd AND
                                                                                tr_gr_alat_hd.IdPoHd = '$IdPoHd' AND
                                                                                tr_gr_alat_dt.IdTransaksiDt = '$IdDt' AND
                                                                                tr_gr_alat_hd.IdGrAlatHd != '$IdGrAlatHd' AND
                                                                                tr_gr_alat_hd.StatusGrAlatHd !='v'
                                                                        ");
                                            $data_q40 = mysqli_fetch_array($q40);

                                            $Qty_terimaSebelumnya = $data_q40['Qty_terimaSebelumnya'];

                                            if ($Qty_terimaSebelumnya == '') {
                                                $Qty_terimaSebelumnya = 0;
                                            }
                                        }

                                        $Qty_backOrder = $QtyPesanSpk - $Qty_terimaSebelumnya;

                                        /*
                                        echo 'IdPoHd = ' . $IdPoHd . '<br>';
                                        echo 'IdDt = ' . $IdDt . '<br>';
                                        echo 'IdGrAlatHd = ' . $IdGrAlatHd . '<br>';
                                        echo 'QtyPesanSpk = ' . $QtyPesanSpk . '<br>';
                                        echo 'Qty_terimaSebelumnya = ' . $Qty_terimaSebelumnya . '<br>';
                                        echo 'Qty_backOrder = ' . $Qty_backOrder . '<br>';
                                        echo '<br>';
                                        */
                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdDt; ?></td>
                                            <td><?php echo $NmAsset; ?></td>
                                            <td>
                                                <?php
                                                if ($TypeTransaksi == 'SSA') {
                                                    echo 'Sewa Alat';
                                                } else if ($TypeTransaksi == 'SMA') {
                                                    echo $NmKategori;
                                                } else if ($TypeTransaksi == 'SBA') {
                                                    $NmAssetSBA =  $data_q3['NmAsset'];
                                                    echo $NmAssetSBA;
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $KetDt; ?></td>
                                            <td class="text-right"><?php echo $NmSatuan; ?></td>
                                            <td class="text-right"><?php echo $QtyPesanSpk; ?></td>
                                            <td class="text-right"><?php echo $Qty_terimaSebelumnya; ?></td>
                                            <td class="text-right">
                                                <?php
                                                if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                                                ?>
                                                    <input type='number' id='QtyTerima-<?php echo $no; ?>' class="form-control text-right" placeholder="Max <?php echo $Qty_backOrder; ?>" required='true' name='QtyTerima-<?php echo $no; ?>' max='<?php echo $Qty_backOrder; ?>' min='0' step="any" value="<?php echo $QtyOrder; ?>">
                                                    <input type='number' id='Qty_backOrder-<?php echo $no; ?>' value="<?php echo $Qty_backOrder; ?>" readonly name='Qty_backOrder-<?php echo $no; ?>' hidden>
                                                <?php
                                                } else {
                                                    echo $QtyOrder;
                                                }
                                                ?>
                                            </td>
                                            <td class="text-right col-sm-4">
                                                <?php
                                                if ($TypeTransaksi == 'SBA') {
                                                    if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                                                        echo '<select class="form-control select2" id="IdAssetKat-' . $no . '" required style="width:100%;" name="IdAssetKat-' . $no . '">';
                                                    } else {
                                                        echo '<select class="form-control form-control-sm" id="IdAssetKat-' . $no . '" required style="width:100%; pointer-events: none;" name="IdAssetKat-' . $no . '">';
                                                    }

                                                    echo '<option value=""></option>';

                                                    $q4 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat, KdCoaAktiva FROM ms_asset_kategori WHERE StatusAssetKat = 'y'  ORDER BY NmAssetKat");
                                                    while ($data_q4 = mysqli_fetch_array($q4)) {
                                                        $IdAssetKat = $data_q4['IdAssetKat'];
                                                        $NmAssetKat = $data_q4['NmAssetKat'];
                                                        $KdCoaAktiva = $data_q4['KdCoaAktiva'];

                                                        if ($IdAssetKatDba == $IdAssetKat) {
                                                            echo "<option value=" . $IdAssetKat . ',' . $KdCoaAktiva . " selected>" . $NmAssetKat . "</option>";
                                                        } else {
                                                            echo "<option value=" . $IdAssetKat . ',' . $KdCoaAktiva . ">" . $NmAssetKat . "</option>";
                                                        }
                                                    }
                                                    echo '</select>';
                                                } else {
                                                    if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                                                        echo '<select class="form-control select2" id="KdCoaDetail-' . $no . '" required style="width:100%;" name="KdCoaDetail-' . $no . '">';
                                                    } else {
                                                        echo '<select class="form-control form-control-sm" id="KdCoaDetail-' . $no . '" required style="width:100%; pointer-events: none;" name="KdCoaDetail-' . $no . '">';
                                                    }

                                                    echo '<option value=""></option>';

                                                    $q4 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' AND UseOnLogistics = 'Y'  ORDER BY NmCoaDetail");

                                                    if ($KdCoaDetailDba == 0) {
                                                        echo '<option value="0" selected>None</option>';
                                                    } else {
                                                        echo '<option value="0">None</option>';
                                                    }

                                                    while ($data_q4 = mysqli_fetch_array($q4)) {
                                                        $KdCoaDetail = $data_q4['KdCoaDetail'];
                                                        $NmCoaDetail = $data_q4['NmCoaDetail'];


                                                        if ($KdCoaDetailDba == $KdCoaDetail) {
                                                            echo "<option value=" . $KdCoaDetail . " selected>" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                                        } else {
                                                            echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                                        }
                                                    }
                                                    echo '</select>';
                                                }
                                                ?>
                                            </td>
                                        </tr>

                                        <input type='number' id='IdPoDt-<?php echo $no; ?>' value="<?php echo $IdDt; ?>" readonly name='IdPoDt-<?php echo $no; ?>' hidden>
                                        <!--<input type='number' id='QtyTerima-<?php echo $no; ?>' value="<?php echo $QtyOrder; ?>" readonly name='QtyTerima-<?php echo $no; ?>'> -->
                                    <?php
                                        $no++;
                                    }
                                    ?>
                                    <input type="text" id="JumlahData" value="<?php echo $no - 1; ?>" readonly name="JumlahData" hidden>
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>


    <input type='number' id="IdProject_FormAdd_PenerimaanMaterial" value="<?php echo $IdProject; ?>" name="IdProject_FormAdd_PenerimaanMaterial" readonly hidden>


    <!-- SURAT JALAN -->
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            SURAT JALAN
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="progress progress-xxs">
                                <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <?php
                        if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                        ?>
                            <div class="form-group">
                                <div class="input-group date" id="TglSj" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSj" id="TglSj_FormAdd" name="TglSj_FormAdd" placeholder="Tanggal Surat Jalan" required value="<?php echo datependek($TglSj); ?>" />
                                    <div class="input-group-append" data-target="#TglSj" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        } else {
                            echo 'DATE : ' . DateToIndo($TglSj) . '<br>';
                        }
                        ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <?php
                            if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                                echo '<input type="text" id="NoSj_ormAdd" name="NoSj_ormAdd" class="form-control form-control-sm" required placeholder="Nomor Surat Jalan" required onkeypress="return event.charCode != 32" style="text-transform:uppercase" value="' . $NoSj . '">';
                            } else {
                                echo 'NO : ' . $NoSj;
                            }
                            ?>
                        </div>
                    </div>
                </div>


                <!----- FOTO SAT AMBIL BARANG -->
                <?php
                if ($DocSj != '') {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <?php

                                $fileType = pathinfo($DocSj, PATHINFO_EXTENSION);

                                if ($fileType == 'pdf' or $fileType == 'PDF') {
                                ?>
                                    <embed type="application/pdf" src="UploadFile/Logistik/PenerimaanAlat/<?php echo $IdProject; ?>/<?php echo $DocSj; ?>" class="col-sm" height="400px"></embed>
                                <?php
                                } else {
                                ?>
                                    <img src="UploadFile/Logistik/PenerimaanAlat/<?php echo $IdProject; ?>/<?php echo $DocSj; ?>" width="100%">
                                <?php
                                }

                                ?>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

                <?php
                if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <div class="input-group small">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="Doc_1" name="Doc_1">
                                        <label class="custom-file-label" for="Doc_1">Upload Surat Jalan</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>


<!-- Detail_penerimaan_1 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#IdSupplier").on('change', function() {
            var IdProject_FormAdd_PenerimaanMaterial = $('#IdProject_FormAdd_PenerimaanMaterial').val();
            var IdSupplier = $('#IdSupplier').val();

            $("#loaderIcon-penerimaan_1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/Detail_penerimaan_1.php',
                data: 'IdProject_FormAdd_PenerimaanMaterial=' + IdProject_FormAdd_PenerimaanMaterial + '&IdSupplier=' + IdSupplier,
                success: function(data) {

                    $("#Detail_penerimaan_1").html(data);
                    $("#loaderIcon-penerimaan_1").hide();
                }
            });
        });
    });
</script>

<script>
    $('#TglSj').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<!-- remove arrow @ input text -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>