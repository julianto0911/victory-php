<?php
if (!in_array('53_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <div class="row text-right">
        <?php
        $q700 = mysqli_query($koneksi, "SELECT
                                        IdDisposalHd,
                                        LastUpdateBy AS RequestBy,
                                        LastUpdateDate AS RequestDate,
                                        StatusDisposalHd,
                                        KetReqHd,
                                        PostBy,
                                        PostDate
                                    FROM 
                                        tr_asset_disposal_hd
                                    WHERE 
                                        IdAssetProject = '$IdAssetProject' 
                            ");

        $q701 = mysqli_query($koneksi, "SELECT
                                        IdDisposalHd,
                                        LastUpdateBy AS RequestBy,
                                        LastUpdateDate AS RequestDate,
                                        StatusDisposalHd,
                                        KetReqHd,
                                        PostBy,
                                        PostDate
                                    FROM 
                                        tr_asset_disposal_hd
                                    WHERE 
                                        IdAssetProject = '$IdAssetProject'  AND
                                        StatusDisposalHd not in ('r','v')
                            ");

        $ada_q701 = mysqli_num_rows($q701);

        if ($ada_q701 == 0) {
            if (in_array('53_y', $ValidasiInput)) {
                echo '
                    <div class="col-sm">
                        <a data-toggle="modal" data-target="#Form_AddDisposal" onclick="AddDisposal();" class="btn btn-primary btn-xs col-2">Add</a>
                    </div>
                ';
            }
        }

        ?>
    </div>


    <div class="row">
        <div class="col-sm">
            <?php
            $ada_q700 = mysqli_num_rows($q700);
            if ($ada_q700 == 0) {
                echo 'No Disposal data recorded';
            } else {
                $UrutDisp = 1;
                while ($data_q700 = mysqli_fetch_assoc($q700)) {
                    $IdDisposalHd = $data_q700['IdDisposalHd'];
                    $RequestBy = $data_q700['RequestBy'];
                    $RequestDate = $data_q700['RequestDate'];
                    $KetReqHd = $data_q700['KetReqHd'];
                    $StatusDisposalHd = $data_q700['StatusDisposalHd'];

                    $PostBy = $data_q700['PostBy'];
                    $PostDate = $data_q700['PostDate'];

                    if ($StatusDisposalHd == 'a') {
                        $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                    } else if ($StatusDisposalHd == 'b') {
                        $StatusKata = '<i class="fa-solid fa-lock text-warning"></i> Request Posted';
                    } else if ($StatusDisposalHd == 'c' or $StatusDisposalHd == 'd') {
                        $StatusKata = '<i class="fa-solid fa-lock text-warning"></i> PROCESSING BY ACCOUNTING DEPT';
                    } else if ($StatusDisposalHd == 'e' or $StatusDisposalHd == 'f') {
                        $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> COMPLETED';
                    } else if ($StatusDisposalHd == 'r') {
                        $StatusKata = '<i class="fa-solid fa-ban text-danger"></i> REJECTED BY ACCOUNTING DEPT';
                    }


                    if ($StatusDisposalHd == 'v' or $StatusDisposalHd == 'r') {
                        $WarnaQuote  = 'quote-danger';
                    } else {
                        $WarnaQuote = 'quote-info';
                    }




            ?>
                    <blockquote class='bg-dark <?php echo $WarnaQuote; ?>'>
                        <div class='row'>
                            <div class='col-3'>Disposal ID</div>
                            <div class='col-1'>:</div>
                            <div class='col'><?php echo $IdDisposalHd; ?></div>
                        </div>
                        <div class='row'>
                            <div class='col-3'>Status</div>
                            <div class='col-1'>:</div>
                            <div class='col'><?php echo  $StatusKata; ?></div>
                        </div>
                        <div class='row'>
                            <div class='col-3'>Request By</div>
                            <div class='col-1'>:</div>
                            <div class='col'><?php echo $RequestBy . ' @ ' . $RequestDate; ?></div>
                        </div>

                        <?php
                        if ($StatusDisposalHd != 'a') {
                            echo "
                                <div class='row'>
                                    <div class='col-3'>Posted By</div>
                                    <div class='col-1'>:</div>
                                    <div class='col'>$PostBy @ $PostDate</div>
                                </div>
                            ";
                        }
                        ?>

                        <div class='row'>
                            <div class='col-3'>Request Description</div>
                            <div class='col-1'>:</div>
                            <div class='col'><?php echo  $KetReqHd; ?></div>
                        </div>

                        <div class='row text-right'>
                            <div class="col">
                                <?php
                                if ($StatusDisposalHd == 'a') {
                                    if (in_array('53_y', $ValidasiInput)) {
                                        echo '<a data-toggle="modal" data-target="#Form_DelDisposal" onclick="DelDisposal(' . $UrutDisp . ');" class="btn btn-danger btn-xs col-2 mr-2">Delete</a>';
                                    }
                                    if (in_array('53_y', $ValidasiPost)) {
                                        echo '<a data-toggle="modal" data-target="#Form_PostDisposal" onclick="PostDisposal(' . $UrutDisp . ');" class="btn bg-fuchsia btn-xs col-2">Posting</a>';
                                    }
                                }
                                ?>
                            </div>
                        </div>

                        <?php

                        if ($StatusDisposalHd == 'e') {
                            $q703 = mysqli_query($koneksi, "SELECT
                                                                    tr_asset_disposal_hd.DppFull,
                                                                    tr_asset_disposal_hd.NilaiPpn,
                                                                    tr_asset_disposal_hd.IdPpn,
                                                                    tr_asset_disposal_hd.NetAmount,
                                                                    tr_asset_disposal_hd.AccAction,
                                                                    tr_asset_disposal_hd.TglDisposal
                                                                FROM
                                                                    tr_asset_disposal_hd
                                                                WHERE
                                                                    tr_asset_disposal_hd.TransaksiNo = '$IdOnsiteReqTimeline' AND
                                                                    tr_asset_disposal_hd.StatusDisposalHd = 'e'
                                                            ");

                            $data_q703 = mysqli_fetch_assoc($q703);
                            $DppFull = $data_q703['DppFull'];
                            $NilaiPpn = $data_q703['NilaiPpn'];
                            $NetAmount = $data_q703['NetAmount'];
                            $AccAction = $data_q703['AccAction'];
                            $TglDisposal = $data_q703['TglDisposal'];

                            if ($AccAction == '1') {
                                $KataAction = 'This asset has been sold';
                            } else if ($AccAction == '2') {
                                $KataAction = 'The asset has been written off';
                            }


                            echo "
                                    <div class='row mb-3 mt-3 hover-row'>
                                        <div class='col'>
                                            <hr style='border: none; border-top: 1px solid #ffeeba; transform: scaleY(0.3); margin: 5px 0;'>
                                        </div>
                                    </div>

                                    <div class = 'row'>
                                        <div class = 'col'>$KataAction</div>
                                    </div>

                                    <div class = 'row'>
                                        <div class = 'col-3 text-muted'>Date </div>
                                        <div class = 'col-1'>:</div>
                                        <div class = 'col'>" . datetoindo($TglDisposal) . "</div>
                                    </div>
                                ";

                            if ($AccAction == 1) {
                                echo "
                                    <div class = 'row'>
                                        <div class = 'col-3 text-muted'>DPP </div>
                                        <div class = 'col-1'>:</div>
                                        <div class = 'col'>" . number_format($DppFull, 2) . "</div>
                                    </div>

                                    <div class = 'row'>
                                        <div class = 'col-3 text-muted'>PPN </div>
                                        <div class = 'col-1'>:</div>
                                        <div class = 'col'>" . number_format($NilaiPpn, 2) . "</div>
                                    </div>

                                    <div class = 'row'>
                                        <div class = 'col-3 text-muted'>Total Amount </div>
                                        <div class = 'col-1'>:</div>
                                        <div class = 'col'>" . number_format($NetAmount, 2) . "</div>
                                    </div>
                                ";
                            }
                        }
                        ?>

                    </blockquote>

                    <input id="IdDisposalHd_view-<?php echo $UrutDisp; ?>" value="<?php echo $IdDisposalHd; ?>" readonly hidden>
                    <input id="KetReqHd_view-<?php echo $UrutDisp; ?>" value="<?php echo $KetReqHd; ?>" readonly hidden>


            <?php
                    $UrutDisp++;
                }
            }
            ?>
        </div>
    </div>


    <!-- add spec -->
    <script>
        function AddDisposal() {
            $("#PesanError_AddDisposal, #Loading_AddDisposal, #BtnReset_AddDisposal").hide();
            $("#ModalTitle_AddDisposal").html("Add Disposal Request");
            $('#Form_AddDisposal').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormAddDisposal").val(IdProjectDefault).attr("readonly", "readonly");

            var IdAssetProject_view = $("#IdAssetProject_view").val();
            $("#IdAssetProject_FormAddDisposal").val(IdAssetProject_view).attr("readonly", "readonly");

            var NmAsset_view = $("#NmAsset_view").val();
            $("#NmAsset_FormAddDisposal").val(NmAsset_view).attr("readonly", "readonly");

            var NmProjectDetailAlat_view = $("#NmProjectDetailAlat_view").val();
            $("#NmProjectDetailAlat_FormAddDisposal").val(NmProjectDetailAlat_view).attr("readonly", "readonly");


        }
    </script>

    <!-- Del spec -->
    <script>
        function DelDisposal(Id) {
            $("#PesanError_DelDisposal, #Loading_DelDisposal, #BtnReset_DelDisposal").hide();
            $("#ModalTitle_DelDisposal").html("Del Disposal Request");
            $('#Form_DelDisposal').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            //content
            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormDelDisposal").val(IdProjectDefault).attr("readonly", "readonly");

            var IdAssetProject_view = $("#IdAssetProject_view").val();
            $("#IdAssetProject_FormDelDisposal").val(IdAssetProject_view).attr("readonly", "readonly");

            var NmAsset_view = $("#NmAsset_view").val();
            $("#NmAsset_FormDelDisposal").val(NmAsset_view).attr("readonly", "readonly");

            var NmProjectDetailAlat_view = $("#NmProjectDetailAlat_view").val();
            $("#NmProjectDetailAlat_FormDelDisposal").val(NmProjectDetailAlat_view).attr("readonly", "readonly");

            //content
            var KetReqHd_view = $("#KetReqHd_view-" + Id).val();
            $("#KetReqHd_FormDelDisposal").val(KetReqHd_view).attr("readonly", "readonly");

            var IdDisposalHd_view = $("#IdDisposalHd_view-" + Id).val();
            $("#IdDisposalHd_FormDelDisposal").val(IdDisposalHd_view).attr("readonly", "readonly");

        }
    </script>

    <!-- Post spec -->
    <script>
        function PostDisposal(Id) {
            $("#PesanError_PostDisposal, #Loading_PostDisposal, #BtnReset_PostDisposal").hide();
            $("#ModalTitle_PostDisposal").html("Posting Disposal Request");
            $('#Form_PostDisposal').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormPostDisposal").val(IdProjectDefault).attr("readonly", "readonly");

            var IdAssetProject_view = $("#IdAssetProject_view").val();
            $("#IdAssetProject_FormPostDisposal").val(IdAssetProject_view).attr("readonly", "readonly");

            var NmAsset_view = $("#NmAsset_view").val();
            $("#NmAsset_FormPostDisposal").val(NmAsset_view).attr("readonly", "readonly");

            var NmProjectDetailAlat_view = $("#NmProjectDetailAlat_view").val();
            $("#NmProjectDetailAlat_FormPostDisposal").val(NmProjectDetailAlat_view).attr("readonly", "readonly");

            //contetn
            var KetReqHd_view = $("#KetReqHd_view-" + Id).val();
            $("#KetReqHd_FormPostDisposal").val(KetReqHd_view).attr("readonly", "readonly");

            var IdDisposalHd_view = $("#IdDisposalHd_view-" + Id).val();
            $("#IdDisposalHd_FormPostDisposal").val(IdDisposalHd_view).attr("readonly", "readonly");

        }
    </script>


    <style>
        blockquote.quote-info {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-danger {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }
    </style>

<?php
}
?>