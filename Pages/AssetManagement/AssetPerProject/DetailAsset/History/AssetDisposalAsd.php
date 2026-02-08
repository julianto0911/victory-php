<?php
$q300 = mysqli_query($koneksi, "SELECT
                                    tr_asset_disposal_hd.DppFull,
                                    tr_asset_disposal_hd.TglDisposal,
                                    tr_asset_disposal_hd.AccAction
                                FROM
                                    tr_asset_disposal_hd
                                WHERE
                                    tr_asset_disposal_hd.TransaksiNo = '$IdOnsiteReqTimeline' AND
                                    tr_asset_disposal_hd.StatusDisposalHd in('e','f')
                            ");
$data_q300 = mysqli_fetch_assoc($q300);
$TglDisposal = $data_q300['TglDisposal'];
$AccAction  = $data_q300['AccAction'];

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
