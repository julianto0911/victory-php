<?php
$q1000 = mysqli_query($koneksi, "SELECT
                                    a.Disposal_Gain AS Coa_Gain,
                                    a.Disposal_Gain_Posision AS Pos_Gain,
                                    a.Disposal_Loss AS Coa_Loss,
                                    a.Disposal_Loss_Posision AS Pos_Loss,
                                    a.Piutang AS Coa_Piutang,
                                    g.NmCoaDetail AS NmCoaDetail_Gain,
                                    l.NmCoaDetail AS NmCoaDetail_Loss,
                                    m.NmCoaDetail AS NmCoaDetail_Piutang,
                                    s.NmSupplier AS NmSupplierSetting,
                                    a.IdSupplier AS IdSupplierSetting
                                FROM
                                    ms_asset_coa a
                                    LEFT JOIN mscoa4_detail g ON g.KdCoaDetail = a.Disposal_Gain  AND g.StatusCoaDetail = 'y'
                                    LEFT JOIN mscoa4_detail l ON l.KdCoaDetail = a.Disposal_Loss AND l.StatusCoaDetail = 'y'
                                    LEFT JOIN mscoa4_detail m ON m.KdCoaDetail = a.Piutang AND m.StatusCoaDetail = 'y'
                                    JOIN ms_supplier s ON a.IdSupplier = s.IdSupplier
                                WHERE
                                    a.Tipe = 'AssetDisposal' 
                                    AND a.StatusAssetCoa = 'y'
                            ");

$data_q1000 = mysqli_fetch_assoc($q1000);
$Coa_Gain = $data_q1000['Coa_Gain'];
$NmCoaDetail_Gain = $data_q1000['NmCoaDetail_Gain'];

$Coa_Loss = $data_q1000['Coa_Loss'];
$NmCoaDetail_Loss = $data_q1000['NmCoaDetail_Loss'];

$Coa_Piutang = $data_q1000['Coa_Piutang'];
$NmCoaDetail_Piutang = $data_q1000['NmCoaDetail_Piutang'];

$Pos_Gain = $data_q1000['Pos_Gain'];
$Pos_Loss = $data_q1000['Pos_Loss'];

$IdSupplierSetting = $data_q1000['IdSupplierSetting'];
$NmSupplierSetting = $data_q1000['NmSupplierSetting'];

?>

<div class="row">
    <div class="col">
        <blockquote class='bg-dark quote-warning'>
            <div class='row form-group'>
                <div class='col-3 text-muted'>Gain Account on Disposal of Asset</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo  $Coa_Gain . ' - ' . $NmCoaDetail_Gain . ' (' . $Pos_Gain . ')'; ?></div>
            </div>

            <div class='row form-group'>
                <div class='col-3 text-muted'>Loss Account on Disposal of Asset</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo  $Coa_Loss . ' - ' . $NmCoaDetail_Loss . ' (' . $Pos_Loss . ')';; ?></div>
            </div>

            <div class='row form-group'>
                <div class='col-3 text-muted'>Outsanding Inflow</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo  $Coa_Piutang . ' - ' . $NmCoaDetail_Piutang; ?></div>
            </div>

            <div class='row form-group'>
                <div class='col-3 text-muted'>Vendor/Cust Code</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo  $IdSupplierSetting . ' - ' . $NmSupplierSetting; ?></div>
            </div>
        </blockquote>

        <style>
            blockquote.quote-info {
                border-left: 3px solid #17a2b8;
                padding-left: 1rem;
                margin: 1rem 0;
            }

            blockquote.quote-warning {
                border-left: 3px solid #ffc107;
                padding-left: 1rem;
                margin: 1rem 0;
            }
        </style>

    </div>
</div>