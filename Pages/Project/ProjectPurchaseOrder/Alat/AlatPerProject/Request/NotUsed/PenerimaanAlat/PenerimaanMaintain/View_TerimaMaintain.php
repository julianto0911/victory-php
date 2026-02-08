<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_maintainalat_hd.TglSpkAlatMainHd AS TglSpKSewaHd,
                                    tr_spk_maintainalat_hd.IdTrRapHd,
                                    tr_spk_maintainalat_hd.StatusSpkAlatMainHd AS StatusSpkSewaHd,
                                    tr_spk_maintainalat_hd.KetAlatMainHd AS KetSpkSewaHd,
                                    ms_supplier.NmSupplier,
                                    tr_spk_maintainalat_hd.IdSupplier,
                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd  AS IdSpkSewaHd
                                    FROM
                                    tr_spk_maintainalat_hd,
                                    ms_supplier
                                    WHERE
                                    tr_spk_maintainalat_hd.IdAlatReqDt = '$IdAlatReqDt'  AND
                                    tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                    tr_spk_maintainalat_hd.IdProject = '$IdProjectDefault'  
                                ");

$data_q1 = mysqli_fetch_array($q1);
$IdSpkSewaHd = $data_q1['IdSpkSewaHd'];
$TglSpKSewaHd = $data_q1['TglSpKSewaHd'];
$IdTrRapHd = $data_q1['IdTrRapHd'];
$StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];
$KetSpkSewaHd = $data_q1['KetSpkSewaHd'];
$NmSupplier = $data_q1['NmSupplier'];
$IdSupplier = $data_q1['IdSupplier'];

$IdMsAlat = '';
$AwalSewa = '';
$AkhirSewa = '';
$NmMsAlat = '';

if ($StatusSpkSewaHd == 'a') {
    $StatusSpkSewaHdKata = '<quote class="text-success text-bold"><em>SPK sedang diproses HO</em></quote>';
} else if ($StatusSpkSewaHd == 'b') {
    $StatusSpkSewaHdKata = '<quote class="text-success text-bold"><em>SPK Sedang menunggu Approval</em></quote>';
} else if ($StatusSpkSewaHd == 'c') {
    $StatusSpkSewaHdKata = '<quote class="text-success text-bold"><em>Alat Belum Diterima</em></quote>';
} else if ($StatusSpkSewaHd == 'd') {
    $StatusSpkSewaHdKata = '<quote class="text-warning text-bold"><em>Penerimaan menunggu Approval PM</em></quote>';
} else if ($StatusSpkSewaHd == 'e') {

    $StatusSpkSewaHdKata = '<quote class="text-warning"><em>Menunggu Penerimaan alat</em></quote>';
} else if ($StatusSpkSewaHd == 'f') {
    $StatusSpkSewaHdKata = '<quote class="text-warning"><em>Menunggu Posting Penerimaan Alat</em></quote>';
}


?>


<!-- BUTTON -->
<div class="row">
    <?php
    if (in_array('28_y', $ValidasiInput) and $StatusSpkSewaHd == 'e') {
        echo '<input type="submit" name="Save_AddNew" value="Submit Data" class="btn btn-primary btn-xs col-sm-1 form-group" onclick="return confirm(`Apakah anda yakin akan submit data ini ?`)">';
    }
    ?>
</div>


<!-- HEADER INFO -->
<div class="row">
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <div class='row'>
                    <div class="col-sm">
                        <table class="table table-sm no-border" style="width: 100%;">
                            <tr>
                                <td style="width: 25%;" class="text-left">SPK No</td>
                                <td style="width: 25%;">: <?php echo $IdSpkSewaHd; ?></td>
                                <td style="width: 25%;" class="text-left">SPK Date</td>
                                <td style="width: 25%;">: <?php echo datetoindo($TglSpKSewaHd); ?></td>

                            </tr>
                            <tr>
                                <td style="width: 25%;" class="text-left">RAP No</td>
                                <td style="width: 25%;">: <?php echo $IdTrRapHd; ?></td>
                                <td style="width: 25%;" class="text-left">Periode</td>
                                <td style="width: 25%;">:
                                    <?php
                                    if ($TypeProses == 'S') {
                                        echo datetoindo($AwalSewa) . ' - ' . datetoindo($AkhirSewa);
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;" class="text-left">Vendor</td>
                                <td style="width: 25%;">: <?php echo $NmSupplier; ?></td>
                                <td style="width: 25%;" class="text-left">Alat</td>
                                <td style="width: 25%;">: <?php echo $IdMsAlat . ' - ' . $NmMsAlat; ?></td>
                            </tr>
                            <tr>
                                <td style="width: 25%;" class="text-left">Status</td>
                                <td style="width: 25%;">: <?php echo $StatusSpkSewaHdKata; ?></td>
                                <td style="width: 25%;" class="text-left"></td>
                                <td style="width: 25%;"></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">Item Detail</h3>
                <div class="card-tools">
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
                <table class="table table-hover table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Desciption</th>
                            <th>Note</th>
                            <th class="text-right">Uom</th>
                            <th class="text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_maintainalat_dt.Qty AS QtySewaDt,
                                                            tr_spk_maintainalat_dt.UraianMainAlatDt AS UraianSewaDt,
                                                            tr_spk_maintainalat_dt.IdMainAlatDt AS IdSpkSewaDt,
                                                            tr_spk_maintainalat_dt.IdAssetProject,
                                                            ms_item_satuan.NmMsItemSat,
                                                            ms_maintain_alat.NmMsMainAlat AS NmAsset
                                                        FROM
                                                            tr_spk_maintainalat_dt,
                                                            ms_item_satuan,
                                                            ms_maintain_alat
                                                        WHERE
                                                            tr_spk_maintainalat_dt.IdSpkMainAlatHd = '$IdSpkSewaHd' AND
                                                            tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                            tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat
                                                        ");

                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $UraianSewaDt  = $data_q1['UraianSewaDt'];
                            $QtySewaDt  = $data_q1['QtySewaDt'];
                            $IdSpkSewaDt = $data_q1['IdSpkSewaDt'];

                            $NmMsItemSat =  $data_q1['NmMsItemSat'];

                            if ($TypeProses == 'M') {
                                $NmAsset = $data_q1['NmAsset'];
                                $NmAlatSewaDt = $NmAsset;
                            }

                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td>
                                    <quote class="text-muted"> ID # <?php echo $IdSpkSewaDt; ?></quote><br>
                                    <?php echo ucwords($NmAlatSewaDt); ?>
                                </td>
                                <td><?php echo ucwords($UraianSewaDt); ?></td>
                                <td class="text-right"><?php echo $NmMsItemSat; ?></td>
                                <td class="text-right"><?php echo number_format($QtySewaDt, 2, ',', '.'); ?></td>
                            </tr>

                        <?php
                            $no++;
                        }

                        ?>

                        <!-- default -->
                        <input type="text" id="IdSpkSewaHd_view" value="<?php echo $IdSpkSewaHd; ?>" readonly hidden>
                        <input type="number" id="IdAlatReqDt_view" value="<?php echo $IdAlatReqDt; ?>" readonly hidden>
                        <input type="text" id="NmSupplier_view" value="<?php echo $NmSupplier; ?>" readonly hidden>

                        <input type="text" id="TypeProses_view" value="<?php echo $TypeProses; ?>" readonly hidden>


                    </tbody>





                </table>
            </div>
        </div>
    </div>
</div>

<!-- COST -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">Other Cost</h3>
                <div class="card-tools">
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
                <?php
                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_alat_cost_dt
                                                FROM
                                                    tr_alat_cost_dt
                                                WHERE
                                                    tr_alat_cost_dt.IdSpkAlatbeliHd = '$IdSpkSewaHd'
                                            ");
                $ada_q2 = mysqli_num_rows($q2);
                echo 'ada_q2 = ' . $ada_q2;
                ?>
                <table class="table table-hover table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Desciption</th>
                            <th>Note</th>
                            <th class="text-right">Uom</th>
                            <th class="text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>