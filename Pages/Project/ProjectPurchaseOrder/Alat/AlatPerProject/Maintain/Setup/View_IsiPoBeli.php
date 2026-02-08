<!-- isi PO detail -->
<div class="card card-warning">
    <div class="card-header  py-1 px-3">
        <h3 class="card-title text-sm">Detail Items</h3>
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
        <div class="row ">
            <div class="col-sm">
                <?php
                //echo 'IdSpkMainAlatHd = '.$IdSpkAlatbeliHd.'<br>';
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_maintainalat_dt.IdAssetProject,
                                                    tr_spk_maintainalat_dt.IdMsMainAlat,
                                                    tr_spk_maintainalat_dt.UraianMainAlatDt,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_spk_maintainalat_dt.Qty,
                                                    tr_spk_maintainalat_dt.DppSatuan,
                                                    tr_spk_maintainalat_dt.TotalDpp,
                                                    tr_spk_maintainalat_dt.IdPpn,
                                                    tr_spk_maintainalat_dt.IdPph,
                                                    tr_spk_maintainalat_dt.IdBea,
                                                    tr_spk_maintainalat_dt.NilaiPpn,
                                                    tr_spk_maintainalat_dt.NilaiPph,
                                                    tr_spk_maintainalat_dt.NilaiBea,
                                                    tr_spk_maintainalat_dt.KdMsCoaProjectDt,
                                                    tr_spk_maintainalat_dt.IdMainAlatDt,
                                                    ms_maintain_alat.NmMsMainAlat,
                                                    tr_spk_maintainalat_dt.StatusMainAlatDt,
                                                    tr_spk_maintainalat_hd.StatusSpkAlatMainHd as StatusHdDetail,
                                                    tr_spk_maintainalat_dt.UrutanDt
                                                FROM
                                                    tr_spk_maintainalat_dt
                                                    JOIN ms_item_satuan ON ms_item_satuan.IdMsItemSat = tr_spk_maintainalat_dt.IdMsItemSat
                                                    JOIN ms_maintain_alat ON ms_maintain_alat.IdMsMainAlat = tr_spk_maintainalat_dt.IdMsMainAlat 
                                                    JOIN tr_spk_maintainalat_hd ON tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd
                                                WHERE
                                                    tr_spk_maintainalat_dt.IdSpkMainAlatHd = '$IdSpkAlatbeliHd' 
                                                ORDER BY
                                                    tr_spk_maintainalat_dt.UrutanDt
                                                ");

                $ada_q1 = mysqli_num_rows($q1);

                if ($ada_q1 == 0) {
                    echo 'No Detail Item';
                } else {
                ?>
                    <table class="table table-sm table-hover " style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Taxes</th>
                                <th class="text-right">Net Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $ThisOrderAkum = 0;
                            $Gt_Dpp_Item = 0;
                            $Gt_Ppn_Item = 0;
                            $Gt_Pph_Item = 0;
                            $Gt_Bea_Item = 0;

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdAssetProject = $data_q1['IdAssetProject'];
                                $UraianAlatDt = $data_q1['UraianMainAlatDt'];
                                $NmMsMainAlat =  $data_q1['NmMsMainAlat'];

                                $NmMsItemSat = $data_q1['NmMsItemSat'];

                                $Qty = $data_q1['Qty'];
                                $DppSatuan = $data_q1['DppSatuan'];
                                $TotalDpp = $data_q1['TotalDpp'];

                                $StatusAlatBeliDt = $data_q1['StatusMainAlatDt'];
                                $IdAlatBeliDt  = $data_q1['IdMainAlatDt'];

                                $StatusHdDetail = $data_q1['StatusHdDetail'];
                                $UrutanDt = $data_q1['UrutanDt'];

                                //echo 'StatusAlatBeliDt = '.$StatusAlatBeliDt.'<br>';

                                //JUKA ASSET DARI PIHAK KE 3
                                $q4 = mysqli_query($koneksi, "SELECT
                                                                    NmAsset
                                                                FROM
                                                                    tr_asset_project_hd
                                                                WHERE
                                                                    IdAssetProject = '" . $IdAssetProject . "'
                                                                ");
                                $data_q4 = mysqli_fetch_assoc($q4);


                                if ($IdAssetProject != '0') {
                                    $NmAsset =  $data_q4['NmAsset'];
                                } else {
                                    $NmAsset =  'Asset Pihak Ketiga';
                                }

                                //ppn
                                $NilaiPpn = $data_q1['NilaiPpn'];
                                $IdPpn = $data_q1['IdPpn'];
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetPpn,
                                                                        NilaiTax AS PersenPpn,
                                                                        KoefDpp
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPpn . "'
                                                                    ");
                                $data_qPpn = mysqli_fetch_array($qPpn);

                                $PersenPpn = $data_qPpn['PersenPpn'];
                                $KoefDpp = $data_qPpn['KoefDpp'];
                                $KetPpn_dba = $data_qPpn['KetPpn'];

                                //echo 'IdPpn = ' . $IdPpn . '<br>';
                                //echo 'PersenPpn = ' . $PersenPpn . '<br>';

                                if ($PersenPpn == 0) {
                                    $KetPpn = '<quote class="text-danger">PPN 0% : ' . number_format($NilaiPpn, 2, ',', '.') . '</quote>';
                                } else {
                                    $KetPpn = '<quote class="text-success">' . $KetPpn_dba . ' : ' . number_format($NilaiPpn, 2, ',', '.') . '</quote>';
                                }

                                //pph
                                $NilaiPph = $data_q1['NilaiPph'];
                                $IdPph = $data_q1['IdPph'];
                                $qPph = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetPph,
                                                                        NilaiTax AS PersenPph
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPph . "'
                                                                    ");
                                $data_qPph = mysqli_fetch_array($qPph);

                                $PersenPph = $data_qPph['PersenPph'];

                                if ($PersenPph == 0) {
                                    $KetPph = '<quote class="text-warning">PPH 0% : ' . number_format($NilaiPph, 2, ',', '.') . '</quote>';
                                } else {
                                    $KetPph_dba = $data_qPph['KetPph'];
                                    $KetPph = '<quote class="text-warning">' . $KetPph_dba . ' : ' . number_format($NilaiPph, 2, ',', '.') . '</quote>';
                                }

                                //bea
                                $NilaiBea = $data_q1['NilaiBea'];
                                $IdBea = $data_q1['IdBea'];
                                $qBea = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetBea,
                                                                        NilaiTax AS PersenBea
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdBea . "'
                                                                    ");
                                $data_qBea = mysqli_fetch_array($qBea);

                                $PersenBea = $data_qBea['PersenBea'];

                                if ($PersenBea == 0) {
                                    $KetBea = '<quote class="text-danger">BEA 0% : ' . number_format($NilaiBea, 2, ',', '.') . '</quote>';
                                } else {
                                    $KetBea_dba = $data_qBea['KetBea'];
                                    $KetBea = '<quote class="text-success">' . $KetBea_dba . ' : ' . number_format($NilaiBea, 2, ',', '.') . '</quote>';
                                }

                                //budget
                                //coa
                                $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    NmMsCoaProjectDt
                                                                FROM
                                                                    ms_coa_project_dt
                                                                WHERE
                                                                    KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'
                                                            ");
                                $data_q2 = mysqli_fetch_array($q2);
                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                //Total Budget

                                $q31 = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_Rap
                                                                FROM
                                                                    tr_project_rap_dt,
                                                                    ms_coa_project_dt,
                                                                    ms_coa_project_hd,
                                                                    tr_project_rap_hd
                                                                WHERE
                                                                    tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                    ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd and
                                                                    ms_coa_project_hd.KdMsCoaProjectHd = 5 AND
                                                                    tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                                    tr_project_rap_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                    tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                                    tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                    tr_project_rap_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                            ");

                                $data_q31 = mysqli_fetch_array($q31);
                                $TotalBudget_Rap_dba = $data_q31['TotalBudget_Rap'];

                                if ($TotalBudget_Rap_dba == '') {
                                    $TotalBudget_Rap = 0;
                                } else {
                                    $TotalBudget_Rap = $TotalBudget_Rap_dba;
                                }

                                //echo 'IdTrRapHd = '.$IdTrRapHd.'<br>';
                                //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
                                //echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';

                                //mengambil budget tepakai (sewa = tr_spk_finalsewaalat_dt)
                                $q32 = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalBudgetTerpakai_Sewa
                                                                FROM
                                                                    tr_spk_finalsewaalat_hd,
                                                                    tr_spk_finalsewaalat_dt
                                                                WHERE
                                                                    tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                    tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                                                    tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                                            ");
                                $data_q32 = mysqli_fetch_array($q32);
                                $TotalBudgetTerpakai_Sewa_dba = $data_q32['TotalBudgetTerpakai_Sewa'];

                                if ($TotalBudgetTerpakai_Sewa_dba == '') {
                                    $TotalBudgetTerpakai_Sewa = 0;
                                } else {
                                    $TotalBudgetTerpakai_Sewa = $TotalBudgetTerpakai_Sewa_dba;
                                }

                                //echo 'IdTrRapHd = '.$IdTrRapHd.'<br>';
                                //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
                                //echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';
                                //echo 'TotalBudgetTerpakai_Sewa = '.$TotalBudgetTerpakai_Sewa.'<br>';

                                //mengambil budget Beli terpakai (beli = tr_spk_alatbeli_dt)
                                $q33 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBudgetTerpakai_Beli
                                                                    FROM
                                                                        tr_spk_alatbeli_hd,
                                                                        tr_spk_alatbeli_dt
                                                                    WHERE
                                                                        tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        tr_spk_alatbeli_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                                                        tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                                                ");
                                $data_q33 = mysqli_fetch_array($q33);
                                $TotalBudgetTerpakai_Beli_dba = $data_q33['TotalBudgetTerpakai_Beli'];

                                if ($TotalBudgetTerpakai_Beli_dba == '') {
                                    $TotalBudgetTerpakai_Beli = 0;
                                } else {
                                    $TotalBudgetTerpakai_Beli = $TotalBudgetTerpakai_Beli_dba;
                                }


                                //echo 'IdTrRapHd__ = '.$IdTrRapHd.'<br>';
                                //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
                                //echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';
                                //echo 'TotalBudgetTerpakai_Beli = '.$TotalBudgetTerpakai_Beli.'<br>';

                                //mengambil budget Maintain tepakai (beli = tr_spk_maintainalat_dt)
                                $q34 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_spk_maintainalat_dt.TotalDpp) AS TotalBudgetTerpakai_Maintain
                                                                    FROM
                                                                        tr_spk_maintainalat_hd,
                                                                        tr_spk_maintainalat_dt
                                                                    WHERE
                                                                        tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd AND
                                                                        tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd != '" . $IdSpkAlatbeliHd . "'
                                                                ");
                                $data_q34 = mysqli_fetch_array($q34);
                                $TotalBudgetTerpakai_Maintain_dba = $data_q34['TotalBudgetTerpakai_Maintain'];

                                if ($TotalBudgetTerpakai_Maintain_dba == '') {
                                    $TotalBudgetTerpakai_Maintain = 0;
                                } else {
                                    $TotalBudgetTerpakai_Maintain = $TotalBudgetTerpakai_Maintain_dba;
                                }



                                //this Order Akum
                                $ThisOrderAkum = $ThisOrderAkum + $TotalDpp;

                                //Summary
                                $SisaBudget = $TotalBudget_Rap - $TotalBudgetTerpakai_Sewa - $TotalBudgetTerpakai_Beli - $ThisOrderAkum - $TotalBudgetTerpakai_Maintain;

                                if ($SisaBudget >= 0) {
                                    $SummaryKata = '<quote class = "text-success"> Validation Passed</quote>';
                                } else {
                                    $SummaryKata = '<quote class = "text-danger"> Validation Failed</quote>';
                                }

                                $DppLainSatuan = $DppSatuan * $KoefDpp;

                                //Grand total item
                                $Gt_Dpp_Item = $Gt_Dpp_Item + $TotalDpp;
                                $Gt_Ppn_Item = $Gt_Ppn_Item + $NilaiPpn;
                                $Gt_Pph_Item = $Gt_Pph_Item + $NilaiPph;
                                $Gt_Bea_Item = $Gt_Bea_Item + $NilaiBea;

                                $NetAmountSatuan = $TotalDpp + $NilaiPpn + $NilaiPph + $NilaiBea;

                                $Gt_All_Item = $Gt_Dpp_Item + $Gt_Ppn_Item + $Gt_Pph_Item + $Gt_Bea_Item;


                            ?>
                                <tr>
                                    <td><?php echo $UrutanDt; ?></td>
                                    <td>
                                        <quote class="text-warning"><i><?php echo $NmMsMainAlat; ?></i></quote><br>
                                        <?php
                                        if ($IdAssetProject != '0') {
                                            echo $IdAssetProject . '<br>';
                                        }

                                        echo $NmAsset . '<br>';
                                        echo '<quote class="text-muted">' . ucwords($UraianAlatDt) . '</quote>';
                                        ?>

                                        <br><br>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($Qty, 2, ',', '.') . ' <br><quote class="text-muted">' . $NmMsItemSat . '</quote>'; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo $KetPpn; ?><br>
                                        <?php echo $KetPph; ?><br>
                                        <?php echo $KetBea; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($NetAmountSatuan, 2, ',', '.'); ?>
                                    </td>

                                    <td class="text-right " style="width: 2%;">
                                        <?php
                                        if ($StatusHdDetail == 'a') {
                                            echo '
                                                <a data-toggle="modal" data-target="#Form_DelItem" onclick="DelItem(' . $no . ');" class="btn btn-danger btn-xs form-group"><i class="fa-solid fa-trash-can"></i></a>
                                                <a data-toggle="modal" data-target="#Form_RubahUrutan" onclick="RubahUrutan(' . $no . ');" class="btn btn-warning btn-xs"><i class="fa-solid fa-arrow-down-wide-short"></i></a>
                                            ';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <tr class="no-bordered">
                                    <td></td>
                                    <td colspan="6">
                                        <?php
                                        if ($IdTrRapHd != 'NoRap') {
                                            echo '<b>' . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . '</b>';
                                            echo '<br>';
                                            echo $SummaryKata;
                                        } else {
                                            echo '<quote class="text-success">Open Budget</quote>';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="text" id="IdAlatBeliDt_view-<?php echo $no; ?>" value="<?php echo $IdAlatBeliDt; ?>" readonly hidden>
                                <input type="text" id="IdAssetProject_view-<?php echo $no; ?>" value="<?php echo $IdAssetProject; ?>" readonly hidden>
                                <input type="text" id="NmAsset_view-<?php echo $no; ?>" value="<?php echo $NmAsset; ?>" readonly hidden>
                                <input type="text" id="UrutanDt_view-<?php echo $no; ?>" value="<?php echo $UrutanDt; ?>" hidden readonly>
                            <?php
                                $no++;
                            }

                            //dpp nilai lain
                            $GtDppNilaiLain =  ($Gt_Dpp_Item * $KoefDpp);
                            if (preg_match('/\d/', $KetPpn_dba)) {
                                $PersenPpnNew = filter_var($KetPpn_dba, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
                            } else {
                                $PersenPpnNew = 0;
                            }
                            $NilaiPpnNew = $GtDppNilaiLain * $PersenPpnNew;
                            $SelisihPpnNew = $Gt_Ppn_Item - $NilaiPpnNew;
                            if ($PersenPpnNew == 0) {
                                $PembulatanDppLain = 0;
                                //
                            } else {
                                $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                            }
                            $NewGtDppLain = round($GtDppNilaiLain + $PembulatanDppLain);

                            $Gt_All_Item = $Gt_Dpp_Item + $Gt_Ppn_Item + $Gt_Pph_Item + $Gt_Bea_Item;

                            if ($NewGtDppLain) {
                                $NewGtDppLain = $NewGtDppLain;
                            } else {
                                $NewGtDppLain = 0;
                            }

                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">
                                    Total Dpp Full <br>
                                    Total Dpp Atas PPN <br>
                                    Total PPN <br>
                                    Total PPH <br>
                                    Total Bea <br>
                                    Grand Total Item (exclude Other Cost)
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Dpp_Item, 2, ',', '.'); ?><br>
                                    <?php echo number_format($NewGtDppLain, 2, ',', '.'); ?><br>
                                    <?php echo number_format($Gt_Ppn_Item, 2, ',', '.'); ?><br>
                                    <?php echo number_format($Gt_Pph_Item, 2, ',', '.'); ?><br>
                                    <?php echo number_format($Gt_Bea_Item, 2, ',', '.'); ?><br>
                                    <?php echo number_format($Gt_All_Item, 2, ',', '.'); ?>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</div>


<!-- Po Cost -->
<?php include "View_IsiPoCost.php"; ?>

<div class="card">
    <div class='card-body'>
        <div class="row text-center text-lg">
            <div class="col-sm">
                <?php $Gt_SpkBeli = $Gt_Cost + $Gt_All_Item; ?>
                GRAND TOTAL <?php echo number_format($Gt_SpkBeli, 2, ',', '.'); ?>
            </div>
        </div>
    </div>
</div>

<input type="text" value="<?php echo $Gt_Dpp_Item; ?>" name="TotalDpp" readonly hidden>
<input type="text" value="<?php echo $Gt_Ppn_Item; ?>" name="TotalPpn" readonly hidden>
<input type="text" value="<?php echo $Gt_Pph_Item; ?>" name="TotalPph" readonly hidden>
<input type="text" value="<?php echo $Gt_Bea_Item; ?>" name="TotalBea" readonly hidden>
<input type="text" value="<?php echo $Gt_Cost; ?>" name="TotalCost" readonly hidden>
<input type="text" value="<?php echo $Gt_SpkBeli; ?>" name="TotalSpkAlat" readonly hidden>


<!-- delete detail item -->
<script>
    function DelItem(no) {
        $("#PesanError_DelItem, #BtnReset_DelItem, #Loading_DelItem").hide();
        $("#ModalTitle_DelItem").html("Delete Item");
        $('#Form_DelItem').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelItem").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkAlatbeliHd_View = $("#IdSpkAlatbeliHd_View").val();
        $("#IdSpkAlatbeliHd_FormDelItem123").val(IdSpkAlatbeliHd_View).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormDelItem").val(Asal_view).attr("readonly", "readonly");

        var IdTrRapHd_View = $("#IdTrRapHd_View").val();
        $("#IdTrRapHd_FormDelItem").val(IdTrRapHd_View).attr("readonly", "readonly");

        //kontent
        var IdAlatBeliDt_view = $("#IdAlatBeliDt_view-" + no).val();
        $("#IdAlatBeliDt_FormDelItem").val(IdAlatBeliDt_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_FormDelItem").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_FormDelItem").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- Change urutan -->
<script>
    function RubahUrutan(no) {
        $("#PesanError_RubahUrutan, #BtnReset_RubahUrutan, #Loading_RubahUrutan").hide();
        $("#ModalTitle_RubahUrutan").html("Rubah Urutan");
        $('#Form_RubahUrutan').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormRubahUrutan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkAlatbeliHd_View = $("#IdSpkAlatbeliHd_View").val();
        $("#IdSpkAlatbeliHd_FormRubahUrutan").val(IdSpkAlatbeliHd_View).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormRubahUrutan").val(Asal_view).attr("readonly", "readonly");

        var IdTrRapHd_View = $("#IdTrRapHd_View").val();
        $("#IdTrRapHd_FormRubahUrutan").val(IdTrRapHd_View).attr("readonly", "readonly");

        //kontent
        var IdAlatBeliDt_view = $("#IdAlatBeliDt_view-" + no).val();
        $("#IdAlatBeliDt_FormRubahUrutan").val(IdAlatBeliDt_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_FormRubahUrutan").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_FormRubahUrutan").val(NmAsset_view).attr("readonly", "readonly");

        var UrutanDt_view = $("#UrutanDt_view-" + no).val();
        $("#UrutanDt_FormRubahUrutan").val(UrutanDt_view);

    }
</script>


<style>
    .table .no-bordered td {
        border: none !important;
    }
</style>