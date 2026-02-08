<div class="row">
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <table id='AssetPerProjectTable' class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Asset Code</th>
                            <th>Asset Name</th>
                            <th>Acquisition Date</th>
                            <th>Asset Class</th>
                            <th>Owner</th>
                            <th>Location</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Acquisition Cost</th>
                            <th class="text-center">Status</th>
                            <th style="width: 1%;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_asset_project_hd.IdAssetProject,
                                                                tr_asset_project_hd.NmAsset,
                                                                tr_asset_project_hd.TanggalPerolehan,
                                                                tr_asset_project_hd.Qty,
                                                                tr_asset_project_hd.HargaPerolehan,
                                                                tr_asset_project_hd.Klasifikasi,
                                                                ms_item_satuan.NmMsItemSat,
                                                                tr_asset_project_hd.StatusAssetHd,
                                                                ms_assetgroup.NmAssetGroup,
                                                                tr_project.IdProject,
                                                                tr_project.NmProject,
                                                                tr_asset_project_hd.IdProjectLokasiAlat
                                                            FROM
                                                                tr_asset_project_hd,
                                                                ms_item_satuan,
                                                                ms_assetgroup,
                                                                tr_project
                                                            WHERE
                                                                tr_asset_project_hd.IdProject = tr_project.IdProject AND
                                                                tr_asset_project_hd.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                ms_assetgroup.IdAssetGroup = tr_asset_project_hd.IdAssetGroup 
                                                        ");

                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdAssetProject = $data_q1['IdAssetProject'];
                            $NmAsset = $data_q1['NmAsset'];
                            $TanggalPerolehan = $data_q1['TanggalPerolehan'];
                            $NmMsItemSat = $data_q1['NmMsItemSat'];
                            $Qty = $data_q1['Qty'];
                            $HargaPerolehan = $data_q1['HargaPerolehan'];
                            $StatusAssetHd  = $data_q1['StatusAssetHd'];

                            $IdProject  = $data_q1['IdProject'];
                            $NmProject  = $data_q1['NmProject'];

                            if ($StatusAssetHd == 'a') {
                                $StatusAssetHd_kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                            } else {
                                $StatusAssetHd_kata = '<i class="fa-solid fa-lock text-danger"></i> Locked';
                            }

                            $Klasifikasi  = $data_q1['Klasifikasi'];
                            if ($Klasifikasi == 'assy') {
                                $Klasifikasi_kata = 'Group';
                            } else {
                                $Klasifikasi_kata = 'Single';
                            }

                            $NmAssetGroup = $data_q1['NmAssetGroup'];
                            $NmAssetKat = $data_q1['NmAssetKat'];


                            //lokasi asset
                            $IdProjectLokasiAlat = $data_q1['IdProjectLokasiAlat'];

                            //echo 'IdProjectLokasiAlat = ' . $IdProjectLokasiAlat . '<br>';
                            if ($IdProjectLokasiAlat) {
                                $q10 = mysqli_query($koneksi, "SELECT
                                                                    NmProject AS NmLokasiAsset
                                                                FROM
                                                                    tr_project
                                                                WHERE
                                                                    tr_project.IdProject = '$IdProjectLokasiAlat'
                                                            ");
                                $data_q10 = mysqli_fetch_assoc($q10);
                                $NmLokasiAsset = $data_q10['NmLokasiAsset'];

                                $TampilProjectLokasiAlat = $IdProjectLokasiAlat . '-' . $NmLokasiAsset;
                            } else {
                                $TampilProjectLokasiAlat = '<div class="text-danger">Not Detected</div>';
                            }



                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $IdAssetProject; ?></td>
                                <td><?php echo $NmAsset; ?></td>
                                <td><?php echo datetoindo($TanggalPerolehan); ?></td>
                                <td>
                                    <?php echo $Klasifikasi_kata; ?><br>
                                    <quote class="text-warning"><?php echo $NmAssetGroup; ?></quote><br>
                                    <quote class="text-lime"><?php echo $NmAssetKat; ?></quote>
                                </td>
                                <td><?php echo '#' . $IdProject . ' - ' . $NmProject; ?></td>
                                <td><?php echo $TampilProjectLokasiAlat; ?></td>
                                <td class="text-right">
                                    <?php echo $Qty; ?><br>
                                    <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                </td>
                                <td class="text-right"><?php echo number_format($HargaPerolehan, 0, ',', '.'); ?></td>
                                <td class="text-center"><?php echo $StatusAssetHd_kata; ?></td>
                                <td>
                                    <?php
                                    if (in_array('53_y', $ValidasiAccess)) {
                                        echo '<a href="media?page=h002&' . ('detail_1=' . $IdProject . '&detail_2=' . $IdAssetProject . '&detail_3=0') . '" class="btn btn-info btn-xs" title="View Detail" target="_new"><i class="fa-solid fa-magnifying-glass-plus"></i></a>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#AssetPerProjectTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#AssetPerProjectTable_wrapper .col-md-6:eq(0)');
    });
</script>