<div class="row">
    <div class="col-md-12">
        <div class="timeline">
            <!-- 1st timeline -->
            <div class="time-label">
                <span class="bg-primary small"><?php echo datetoindo($TanggalPerolehan); ?></span>
            </div>

            <div>
                <i class="fas fa-envelope bg-warning"></i>
                <div class="timeline-item">
                    <h3 class="timeline-header">Acquisition </h3>

                    <div class="timeline-body">
                        <?php
                        echo 'This asset was purchased for <b>Rp. ' . number_format($HargaPerolehan, 2) . '</b> under <b>' . $NmProjectDetail . '</b> project ';
                        ?>
                    </div>
                </div>
            </div>

            <!-- ambil data dari history -->
            <?php

            //echo 'IdAssetProject = ' . $IdAssetProject . '<br>';
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_history_asset.DescHistory
                                            FROM
                                                tr_history_asset
                                            WHERE
                                                tr_history_asset.IdAssetProject = '$IdAssetProject'

                                        ");

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $DescHistory = $data_q1['DescHistory'];
                $partsDescHistory = explode("/", $DescHistory);

                $TypeHistory = $partsDescHistory[0];
                $TypeHistory = str_replace(["(", ")"], "", $TypeHistory);

                $IdHistory = $partsDescHistory[1];
                $IdHistory = str_replace(["(", ")"], "", $IdHistory);

                //echo 'DescHistory = ' . $DescHistory . '<br>';
                //echo 'IdHistory = ' . $IdHistory . '<br>';

                //onsite request menuju table tr_onsitereq_hd
                if ($TypeHistory == 'Onsite') {
                    $Timelinehd_Kata = 'Onsite Request';

                    $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_onsitereq_hd.ReqDate AS TglTimeline,
                                                        tr_onsitereq_hd.ReqDesc AS DescTimeline,
                                                        tr_onsitereq_hd.StatusOnsiteReq AS StatusTimeline,
                                                        tr_onsitereq_hd.Solution AS SolutionTimeline,
                                                        tr_onsitereq_hd.FotoAsset,
                                                        tr_onsitereq_hd.FotoPart,
                                                        tr_onsitereq_hd.IdOnsiteReq AS IdOnsiteReqTimeline
                                                    FROM
                                                        tr_onsitereq_hd
                                                    WHERE
                                                        tr_onsitereq_hd.IdOnsiteReq = '$IdHistory' AND
                                                        tr_onsitereq_hd.StatusOnsiteReq in ('b','v') 
                                                ");
                    $data_q2 = mysqli_fetch_assoc($q2);
                    $TglTimeline = $data_q2['TglTimeline'];
                    $DescTimeline = $data_q2['DescTimeline'];
                    $StatusTimeline = $data_q2['StatusTimeline'];
                    $SolutionTimeline = $data_q2['SolutionTimeline'];

                    $FotoAsset  = $data_q2['FotoAsset'];
                    $FotoPart  = $data_q2['FotoPart'];

                    $IdOnsiteReqTimeline = $data_q2['IdOnsiteReqTimeline'];
                }


                //reminder ==> tr_reminder_hd
                else if ($TypeHistory == 'Reminder') {
                    $Timelinehd_Kata = 'Reminder Transaction ';

                    $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_reminder_hd.DoneDate AS TglTimeline,
                                                        ms_reminder.NmMsReminder AS DescTimeline,
                                                        tr_reminder_hd.IdReminderHd AS IdOnsiteReqTimeline
                                                    FROM
                                                        tr_reminder_hd
                                                        JOIN ms_reminder ON tr_reminder_hd.IdMsReminder = ms_reminder.IdMsReminder
                                                    WHERE
                                                        tr_reminder_hd.IdReminderHd = '$IdHistory' 
                                                ");

                    $data_q2 = mysqli_fetch_assoc($q2);
                    $TglTimeline = $data_q2['TglTimeline'];
                    $DescTimeline = $data_q2['DescTimeline'];
                    $StatusTimeline = 'b';
                    $IdOnsiteReqTimeline = $data_q2['IdOnsiteReqTimeline'];
                    $SolutionTimeline = '5000';
                }


                //ASD Disposal
                else if ($TypeHistory == 'ASD') {

                    $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_asset_disposal_hd.TglDisposal AS TglTimeline,
                                                        tr_asset_disposal_hd.TransaksiNo AS IdOnsiteReqTimeline
                                                    FROM
                                                        tr_asset_disposal_hd
                                                    WHERE
                                                        tr_asset_disposal_hd.IdAssetProject = '$IdAssetProject' AND
                                                        tr_asset_disposal_hd.StatusDisposalHd in('e','f')
                                                ");

                    $data_q2 = mysqli_fetch_assoc($q2);
                    $TglTimeline = $data_q2['TglTimeline'];
                    $IdOnsiteReqTimeline = $data_q2['IdOnsiteReqTimeline'];
                    $DescTimeline = '';

                    $StatusTimeline = 'b';
                    $Timelinehd_Kata = 'Asset Disposal';
                    $SolutionTimeline = 'ASD';
                }

                //echo 'IdOnsiteReqTimeline = ' . $IdOnsiteReqTimeline . '<br>';
                //echo 'StatusTimeline = ' . $StatusTimeline . '<br>';

                if ($StatusTimeline == 'v') {
                    $IsiSolusiTimeline = '<h6 class="text-danger">This request has been rejected</h6>';
                } else {
                    if ($SolutionTimeline == '2000') {
                        $SolusiDetail_1 = '<h6 class="text-warning">Issued a purchase order (2000)</h6>';
                    } else if ($SolutionTimeline == '5000') {
                        $SolusiDetail_1 = '<h6 class="text-warning">Issued service and maintenance work orders (5000)</h6>';
                    } else if ($SolutionTimeline == '200T') {
                        $SolusiDetail_1 = '<h6 class="text-warning">Shipped goods from another project (Logistics)</h6>';
                    } else if ($SolutionTimeline == 'ASD') {
                        $SolusiDetail_1 = '<h6 class="text-warning">Asset Disposal</h6>';
                    }

                    $IsiSolusiTimeline = $SolusiDetail_1;
                }



            ?>
                <div class="time-label">
                    <span class="bg-primary small"><?php echo datetoindo($TglTimeline); ?></span>
                </div>

                <div>
                    <i class="fas fa-envelope bg-warning"></i>
                    <div class="timeline-item">
                        <h3 class="timeline-header">
                            <div class="row">
                                <div class="col-sm">
                                    <a href="#" class="text-warning"><?php echo 'ID#' . $IdOnsiteReqTimeline . ' - ' . $Timelinehd_Kata . '</a> ' . $DescTimeline; ?>
                                </div>
                            </div>
                        </h3>

                        <br>

                        <div class="timeline-body">

                            <div class="timeline-thumbnail">
                                <?php

                                if (isset($FotoAsset) && !empty($FotoPart)) {
                                    echo '<img src="UploadFile/AssetManagement/ReqLapangan/' . $FotoAsset . '" alt="Thumbnail" class="img-thumbnail" style="width:100px; height:100px; margin-right:10px;" onclick="showImageModal(this.src)">';
                                    echo '<img src="UploadFile/AssetManagement/ReqLapangan/' . $FotoPart . '" alt="Thumbnail" class="img-thumbnail" style="width:100px; height:100px;" onclick="showImageModal(this.src)">';
                                }

                                ?>
                            </div>

                            <br>

                            <div>
                                <?php echo $IsiSolusiTimeline; ?>
                            </div>

                            <?php


                            if ($SolutionTimeline == '2000' and $StatusTimeline == 'b') {
                                include 'Onsite_2000.php';
                            } else if ($SolutionTimeline == '5000' and $StatusTimeline == 'b') {
                                include 'Onsite_5000.php';
                            } else if ($SolutionTimeline == '200T' and $StatusTimeline == 'b') {
                                include 'Onsite_200T.php';
                            } else if ($SolutionTimeline == 'ASD' and $StatusTimeline == 'b') {
                                include 'AssetDisposalAsd.php';
                            }


                            ?>
                        </div>

                    </div>
                </div>
            <?php
            }
            ?>

            <div>
                <i class="fas fa-clock bg-danger"></i>
            </div>

        </div>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img id="modalImage" src="" style="max-width:100%; height:auto;">
            </div>
        </div>
    </div>
</div>

<script>
    function showImageModal(src) {
        document.getElementById("modalImage").src = src;
        $('#imageModal').modal('show'); // Jika pakai jQuery & Bootstrap
    }
</script>