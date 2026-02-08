<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Logistics</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                if (!in_array('70_y', $ValidasiAccess)) {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                } else {
                    $q4 = mysqli_query($koneksi, "SELECT
                                                        tr_gr_alat_hd.IdGrAlatHd,
                                                        TglGrAlatHd,
                                                        NoSj,
                                                        TglSj,
                                                        DocSj,
                                                        PostDate,
                                                        StatusGrAlatHd,
                                                        IdPayment
                                                    FROM
                                                        tr_gr_alat_hd
                                                    WHERE
                                                        tr_gr_alat_hd.IdPoHd = '$IdSpkAlatbeliHd' AND
                                                        tr_gr_alat_hd.IdProject = '$IdProjectDefault' AND
                                                        tr_gr_alat_hd.StatusGrAlatHd in('d','e')
                                                ");
                    $ada_q4 = mysqli_num_rows($q4);


                    if ($ada_q4 <= 0) {
                        echo '<i class="fa-solid fa-circle-info"></i>  No logistics transaction for this Order';
                    } else {
                        while ($data_q4 = mysqli_fetch_array($q4)) {
                            $IdGrHd = $data_q4['IdGrAlatHd'];
                            $TglGrHd = $data_q4['TglGrAlatHd'];
                            $NoSuratJalan = $data_q4['NoSj'];
                            $TglSuratJalan = $data_q4['TglSj'];
                            $PostingDate = $data_q4['PostDate'];
                            $StatusGrHd = $data_q4['StatusGrAlatHd'];
                            $Doc1 = $data_q4['DocSj'];
                            $IdPayment = $data_q4['IdPayment'];
                ?>
                            <div class="table-responsive">
                                <table class="table-sm table-hover" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>
                                                <?php
                                                if ($StatusGrHd != 'e') {
                                                ?>
                                                    <span class="badge badge-success text-sm"><?php echo $IdGrHd; ?></span>
                                                <?php
                                                } else {
                                                ?>
                                                    <span class="badge badge-danger text-sm"><?php echo $IdGrHd; ?></span>
                                                <?php
                                                }
                                                ?>
                                            </th>

                                            <th>Post Date @ <?php echo datetoindo($PostingDate); ?></th>
                                            <th>Delivery Doc No <?php echo $NoSuratJalan; ?></th>
                                            <th>Delivery Doc Date <?php echo datetoindo($TglSuratJalan); ?></th>
                                            <th>Pay ID <?php echo $IdPayment; ?></th>
                                            <th class="text-right">
                                                <?php
                                                if ($Doc1) {
                                                ?>
                                                    <a href="UploadFile/Logistik/PenerimaanAlat/<?php echo $IdProjectDefault . '/' . $Doc1; ?>" target="_blank"><i class="fa-solid fa-folder-open"></i></a>
                                                <?php
                                                }
                                                ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="6">
                                                <table class="table table-sm table-hover" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Id</th>
                                                            <th>Assets</th>
                                                            <th>Work Order</th>
                                                            <th>Description</th>
                                                            <th class="text-right">Uom</th>
                                                            <th class="">Account</th>
                                                            <th class="text-right">Qty</th>
                                                            <th class="text-right">Unit Price</th>
                                                            <th class="text-right">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $Gt_GrAll = 0;
                                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                                        tr_gr_alat_dt.IdTransaksiDt AS IdDt,
                                                                                        tr_spk_maintainalat_dt.IdAssetProject AS IdAsset,
                                                                                        ms_maintain_alat.NmMsMainAlat AS NmKategori,
                                                                                        tr_spk_maintainalat_dt.UraianMainAlatDt AS KetDt,
                                                                                        tr_gr_alat_dt.QtyTerima AS QtyOrder,
                                                                                        tr_gr_alat_dt.KdCoaDetail,
                                                                                        ms_item_satuan.NmMsItemSat AS NmSatuan,
                                                                                        mscoa4_detail.NmCoaDetail,
                                                                                        tr_spk_maintainalat_dt.DppSatuan,
                                                                                        tr_spk_maintainalat_dt.TotalDpp
                                                                                    FROM
                                                                                        tr_gr_alat_dt,
                                                                                        tr_spk_maintainalat_dt,
                                                                                        ms_maintain_alat,
                                                                                        ms_item_satuan,
                                                                                        mscoa4_detail
                                                                                    WHERE
                                                                                        tr_gr_alat_dt.IdGrAlatHd = '$IdGrHd' AND
                                                                                        tr_gr_alat_dt.IdTransaksiDt = tr_spk_maintainalat_dt.IdMainAlatDt AND
                                                                                        tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat AND
                                                                                        tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                                        mscoa4_detail.KdCoaDetail = tr_gr_alat_dt.KdCoaDetail
                                                                                ");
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

                                                            $NmKategori = $data_q3['NmKategori'];
                                                            $KetDt = $data_q3['KetDt'];
                                                            $QtyOrder =  $data_q3['QtyOrder'];
                                                            $NmSatuan =  $data_q3['NmSatuan'];
                                                            $KdCoaDetailDba =  $data_q3['KdCoaDetail'];
                                                            $NmCoaDetailDba =  $data_q3['NmCoaDetail'];

                                                            $DppSatuan =  $data_q3['DppSatuan'];
                                                            $TotalDpp =  fixFloat2($QtyOrder * $DppSatuan);
                                                            $Gt_GrAll = $Gt_GrAll + $TotalDpp;

                                                        ?>

                                                            <tr>
                                                                <td><?php echo $IdDt; ?></td>
                                                                <td><?php echo $NmAsset; ?></td>
                                                                <td><?php echo $NmKategori; ?></td>
                                                                <td><?php echo $KetDt; ?></td>
                                                                <td class="text-right"><?php echo $NmSatuan; ?></td>
                                                                <td class=""><?php echo $KdCoaDetailDba . ' - ' . $NmCoaDetailDba; ?></td>
                                                                <td class="text-right"><?php echo fmtQty2($QtyOrder); ?></td>
                                                                <td class="text-right"><?php echo fmtQty2($DppSatuan); ?></td>
                                                                <td class="text-right"><?php echo fmtQty2($TotalDpp); ?></td>
                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="8">Untaxed Amount 未含税金额</th>
                                                            <th class="text-right"><?php echo fmtQty2($Gt_GrAll); ?></th>
                                                        </tr>
                                                    </tfoot>

                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                <?php
                        }
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>