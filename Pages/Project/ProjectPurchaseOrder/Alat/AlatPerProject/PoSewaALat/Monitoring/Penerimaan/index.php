<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Logistics</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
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
                                                        IdGrAlatHd,
                                                        TglGrAlatHd,
                                                        NoSj,
                                                        TglSj,
                                                        DocSj,
                                                        PostDate,
                                                        StatusGrAlatHd,
                                                        IdPayment AS IdPaymentGr
                                                    FROM
                                                        tr_gr_alat_hd
                                                    WHERE
                                                        IdPoHd = '$IdSpkSewaHd' AND
                                                        IdProject = '$IdProjectDefault' AND
                                                        StatusGrAlatHd in ('d','e')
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
                            $IdPaymentGr  = $data_q4['IdPaymentGr'];
                ?>
                            <table class="table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr class="text-warning">
                                        <th>
                                            <?php
                                            if ($StatusGrHd == 'd') {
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
                                        <th>Post Date @ <?php echo DateTigaDigit($PostingDate); ?></th>
                                        <th>Delivery Doc No <?php echo $NoSuratJalan; ?></th>
                                        <th>Delivery Doc Date <?php echo DateTigaDigit($TglSuratJalan); ?></th>
                                        <th>ID Pay <?php echo $IdPaymentGr; ?></th>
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
                                            <div class="table-resposive">
                                                <table class="table table-sm table-hover" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th class="">Id</th>
                                                            <th class="">Assets</th>
                                                            <th class="">Description</th>
                                                            <th class="text-right">Account</th>
                                                            <th class="text-right">Uom</th>
                                                            <th class="text-right">Received</th>
                                                            <th class="text-right">U Price</th>
                                                            <th class="text-right">Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $Gt_AmountGr = 0;
                                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                                        tr_gr_alat_dt.IdTransaksiDt AS IdDt,
                                                                                        tr_spk_finalsewaalat_dt.NmAlatSewaDt AS IdAsset,
                                                                                        tr_spk_finalsewaalat_dt.UraianSewaDt AS KetDt,
                                                                                        tr_gr_alat_dt.QtyTerima AS QtyOrder,
                                                                                        tr_gr_alat_dt.KdCoaDetail,
                                                                                        ms_item_satuan.NmMsItemSat AS NmSatuan,
                                                                                        mscoa4_detail.NmCoaDetail,
                                                                                        tr_spk_finalsewaalat_dt.DppSatuan
                                                                                    FROM
                                                                                        tr_gr_alat_dt,
                                                                                        tr_spk_finalsewaalat_dt,
                                                                                        ms_item_satuan,
                                                                                        mscoa4_detail
                                                                                    WHERE
                                                                                        tr_gr_alat_dt.IdGrAlatHd = '$IdGrHd' AND
                                                                                        tr_gr_alat_dt.IdTransaksiDt = tr_spk_finalsewaalat_dt.IdSpkSewaDt  AND
                                                                                        tr_spk_finalsewaalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                                        mscoa4_detail.KdCoaDetail = tr_gr_alat_dt.KdCoaDetail
                                                                                ");

                                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                                            $IdDt = $data_q3['IdDt']; //id po detail
                                                            $IdAsset = $data_q3['IdAsset'];
                                                            $NmAsset = $IdAsset;

                                                            $KetDt = $data_q3['KetDt'];
                                                            $QtyOrder =  $data_q3['QtyOrder'];
                                                            $NmSatuan =  $data_q3['NmSatuan'];
                                                            $KdCoaDetailDba =  $data_q3['KdCoaDetail'];
                                                            $NmCoaDetailDba =  $data_q3['NmCoaDetail'];

                                                            $DppSatuan =  $data_q3['DppSatuan'];
                                                            $SubtotalDpp =  $QtyOrder * $DppSatuan;

                                                            $Gt_AmountGr = $Gt_AmountGr + $SubtotalDpp;

                                                        ?>

                                                            <tr>
                                                                <td><?php echo $IdDt; ?></td>
                                                                <td><?php echo $NmAsset; ?></td>
                                                                <td><?php echo $KetDt; ?></td>
                                                                <td class="text-right"><?php echo $KdCoaDetailDba . ' - ' . $NmCoaDetailDba; ?></td>
                                                                <td class="text-right"><?php echo $NmSatuan; ?></td>
                                                                <td class="text-right"><?php echo fmtQty4($QtyOrder); ?></td>
                                                                <td class="text-right"><?php echo fmtQty2($DppSatuan); ?></td>
                                                                <td class="text-right"><?php echo fmtQty2($SubtotalDpp); ?></td>
                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>

                                                        <tr style="border-top: none; border-bottom: none;">
                                                            <th colspan="7" style="border: none;"></th>
                                                            <th class="text-right text-lg" style="border: none;">
                                                                <?php echo fmtQty2($Gt_AmountGr); ?>
                                                            </th>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                <?php
                        }
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>