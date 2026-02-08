<?php
//card header
if ($StatusSubkonHd != 'u' and $StatusSubkonHd != 'w') {
?>
    <div class="card card-outline card-primary collapsed-card">
        <div class="card-header">
            <h3 class="card-title text-sm">Detail SPK Item</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times  fa-xs"></i>
                </button>
            </div>
        </div>
    <?php
} else {
    ?>
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title text-sm">Detail SPK Item</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times  fa-xs"></i>
                    </button>
                </div>
            </div>
        <?php
    }
        ?>

        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <i class="fa-solid fa-circle-info"></i> Semua harga dalam DPP. System akan gross up otomatis saat final SPK. Informasi besar gross up dapat anda liat di tab komparasi harga. Tax Id dapat di temukan pada tab documentation!
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm table-hover table-striped" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item</th>
                                <th class="text-center">Budget</th>
                                <th class="text-right">Vol</th>
                                <th class="text-right">DPP FULL Price</th>
                                <th class="text-right" style="width: 15%;">
                                    <?php
                                    if ($StatusSubkonHd == 'u') {
                                        echo '<i class="fa-solid fa-bell text-warning fa-fade"></i>';
                                    }
                                    ?>
                                    Taxes
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ThisOrderAkum = 0;
                            $NoDetail = 1;

                            $TotalDpp = 0;
                            $TotalPpn = 0;
                            $TotalPph = 0;

                            $TotalSisaBudgetPass = 0;

                            $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                            tr_spk_subkon_dt.UraianSubkonDt,
                                                            tr_spk_subkon_dt.TypePekerjaan,
                                                            tr_spk_subkon_dt.VolLap,
                                                            ms_item_satuan.NmMsItemSat,
                                                            tr_subkon_komp_dt.HargaSubkonKompDt,
                                                            tr_spk_subkon_dt.AllTotalSubkonDt,
                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                            tr_subkon_komp_dt.IdPpn AS IdPpnDba,
                                                            tr_subkon_komp_dt.IdPph AS IdPphDba,
                                                            tr_spk_subkon_dt.NilaiPph AS NilaiPphDba,
                                                            tr_spk_subkon_dt.Urutan,
                                                            tr_subkon_komp_dt.IdSubkonKompDt
                                                        FROM
                                                            tr_spk_subkon_dt,
                                                            ms_item_satuan,
                                                            tr_subkon_komp_hd,
                                                            tr_subkon_komp_dt
                                                        WHERE
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat AND
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = tr_subkon_komp_hd.IdSpkSubkonHd AND
                                                            tr_subkon_komp_hd.IdSubkonKompHd  = tr_subkon_komp_dt.IdSubkonKompHd AND
                                                            tr_subkon_komp_dt.IdSpkSubkonDt = tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                            tr_subkon_komp_hd.StatusSubkonKompHd = 'b'
                                                        ORDER BY
                                                            tr_spk_subkon_dt.TypePekerjaan,
                                                            tr_spk_subkon_dt.Urutan ASC
                                                        ");

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdSpkSubkonDt = $data_q1['IdSpkSubkonDt'];
                                $KdPekerjaanSubkonDt = $data_q1['KdPekerjaanSubkonDt'];
                                $NmPekerjaanSubkonDt = $data_q1['NmPekerjaanSubkonDt'];
                                $UraianSubkonDt = $data_q1['UraianSubkonDt'];

                                $TypePekerjaan = $data_q1['TypePekerjaan'];
                                $NmMsItemSat = $data_q1['NmMsItemSat'];
                                $VolSubkonDt = $data_q1['VolLap'];

                                $DppSatuan = $data_q1['HargaSubkonKompDt'];
                                $SubtotalDpp = $VolSubkonDt * $DppSatuan;

                                $KdMsCoaProjectDtSubkonDt = $data_q1['KdMsCoaProjectDtSubkonDt'];


                                $IdPpnDba = $data_q1['IdPpnDba'];
                                $IdPphDba = $data_q1['IdPphDba'];

                                //echo 'IdPphDba = '.$IdPphDba.'<br>';


                                $Urutan = $data_q1['Urutan'];
                                $IdSubkonKompDt = $data_q1['IdSubkonKompDt'];

                                //mengmabil nam account
                                $q22 = mysqli_query($koneksi, "SELECT
                                                                NmMsCoaProjectDt
                                                            from
                                                                ms_coa_project_dt
                                                            WHERE
                                                                KdMsCoaProjectDt = '" . $KdMsCoaProjectDtSubkonDt . "'
                                                            ");
                                $data_q22 = mysqli_fetch_array($q22);



                                //ppn
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetPpn_SelainSetup,
                                                                        NilaiTax AS NilaiPpn_SelainSetup
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPpnDba . "'
                                                                    ");
                                $data_qPpn = mysqli_fetch_array($qPpn);
                                $KetPpn_SelainSetup = $data_qPpn['KetPpn_SelainSetup'];


                                $NilaiPpn_SelainSetup = $data_qPpn['NilaiPpn_SelainSetup'];
                                $NilaiPpnDba = ($SubtotalDpp * $NilaiPpn_SelainSetup) / 100;

                                //pph
                                $qPph = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetPph_SelainSetup,
                                                                        NilaiTax AS NilaiPph_SelainSetup
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPphDba . "'
                                                                    ");
                                $data_qPph = mysqli_fetch_array($qPph);
                                $KetPph_SelainSetup = $data_qPph['KetPph_SelainSetup'];

                                $NilaiPph_SelainSetup = $data_qPph['NilaiPph_SelainSetup'];
                                $NilaiPphDba = ($SubtotalDpp * $NilaiPph_SelainSetup) / 100;

                                if ($IdTrRapHd != 'NoRap') {
                                    $NmMsCoaProjectDt = $data_q22['NmMsCoaProjectDt'];

                                    //JATAH
                                    //mengambil jatah subkon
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
                                                                            ms_coa_project_hd.KdMsCoaProjectHd = 3 AND
                                                                            tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                                            tr_project_rap_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                            tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDtSubkonDt . "' AND
                                                                            tr_project_rap_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                                    ");

                                    $data_q31 = mysqli_fetch_array($q31);
                                    $TotalBudget_Rap = $data_q31['TotalBudget_Rap'];

                                    /*
                                        echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
                                        echo 'KdMsCoaProjectDtSubkonDt = '.$KdMsCoaProjectDtSubkonDt.'<br>';
                                        echo 'IdTrRapHd = '.$IdTrRapHd.'<br>';
                                        echo '<br>';
                                        */

                                    //used budget
                                    //====> SUBKON
                                    $q41 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedRapBudget
                                                                    FROM
                                                                        tr_spk_subkon_hd,
                                                                        tr_spk_subkon_dt
                                                                    WHERE
                                                                        tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                                                        tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                        tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '" . $KdMsCoaProjectDtSubkonDt . "' AND
                                                                        tr_spk_subkon_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        tr_spk_subkon_dt.IdSpkSubkonHd != '" . $IdDraftHd . "'
                                                                ");

                                    $data_q41 = mysqli_fetch_array($q41);
                                    $UsedRapBudget = $data_q41['UsedRapBudget'];
                                    
                                    //===> Manual Bills
                                    $q3_Mvb = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                                                        FROM
                                                                            tr_manualbill,
                                                                            tr_manualbill_dt
                                                                        WHERE
                                                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd' AND
                                                                            tr_manualbill.IdProject = '$IdProjectDefault' AND
                                                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDtSubkonDt . "' 
                                                                    ");
                                    $Data_Mvb = mysqli_fetch_array($q3_Mvb);
                                    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];
                                    
                                    

                                    //echo 'UsedRapBudget = '.$UsedRapBudget.'<br>';

                                    //this order
                                    $ThisOrderAkum = $SubtotalDpp + $ThisOrderAkum;
                                    //echo 'ThisOrderAkum = '.$ThisOrderAkum.'<br>';

                                    //sisa budget
                                    $SisaBudget = $TotalBudget_Rap - $UsedRapBudget - $ThisOrderAkum - $UsedBudget_Mvb;
                                    //echo 'SisaBudget = '.$SisaBudget.'<br>';

                                } else {
                                    $NmMsCoaProjectDt = 'Open Budget';
                                    $TotalBudget_Rap = 0;
                                    $UsedRapBudget = 0;
                                    $ThisOrderAkum = 0;
                                    $SisaBudget = 0;
                                }


                                $TotalDpp = $TotalDpp + $SubtotalDpp;
                                $TotalPpn = $TotalPpn + $NilaiPpnDba;
                                $TotalPph = ($TotalPph + $NilaiPphDba);

                                $GrandTotal = $TotalDpp +   $TotalPpn - $TotalPph;

                            ?>
                                <tr>
                                    <td>
                                        <?php echo $Urutan; ?><br>
                                        <qupte class="text-muted small">#<?php echo $IdSpkSubkonDt; ?></qupte>
                                    </td>
                                    <td>
                                        <?php
                                        if ($TypePekerjaan == 'install') {
                                            echo '<span class="badge badge-warning text-sm">' . strtoupper($TypePekerjaan) . '</span>';
                                        } else if ($TypePekerjaan == 'supply') {
                                            echo '<span class="badge badge-success text-sm">' . strtoupper($TypePekerjaan) . '</span>';
                                        } else if ($TypePekerjaan == 'all') {
                                            $TypePekerjaanKata = 'All In';
                                            echo '<span class="badge badge-danger text-sm">' . strtoupper($TypePekerjaanKata) . '</span>';
                                        }
                                        ?>
                                        <br>
                                        <quote class="text-bold"><?php echo $KdPekerjaanSubkonDt . ' - ' . $NmPekerjaanSubkonDt; ?></quote><br>
                                        <quote class="text-muted"><?php echo $UraianSubkonDt; ?></quote>
                                        <input type="number" id="IdSpkSubkonDt-<?php echo $NoDetail; ?>" name="IdSpkSubkonDt-<?php echo $NoDetail; ?>" value="<?php echo $IdSpkSubkonDt; ?>" readonly required hidden>
                                        <input type="number" id="IdSubkonKompDt-<?php echo $NoDetail; ?>" name="IdSubkonKompDt-<?php echo $NoDetail; ?>" value="<?php echo $IdSubkonKompDt; ?>" readonly required hidden>
                                    </td>

                                    <?php  /*
                                        //INI KALO MAU PAKE BUDGET
                                        <td>
                                            <div class="row">
                                                <div class = 'col-sm'>
                                                    Account
                                                </div>
                                                <div class = 'col-sm text-right'>
                                                    <?php echo $KdMsCoaProjectDtSubkonDt.' - '.$NmMsCoaProjectDt; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class = 'col-sm'>
                                                    Total Budget
                                                </div>
                                                <div class = 'col-sm text-right'>
                                                    <?php echo number_format($TotalBudget_Rap,0,',','.'); ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class = 'col-sm'>
                                                    Used Budget
                                                </div>
                                                <div class = 'col-sm text-right'>
                                                    <?php echo number_format($UsedRapBudget,0,',','.'); ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class = 'col-sm'>
                                                    This Order (Akum)
                                                </div>
                                                <div class = 'col-sm text-right'>
                                                    <?php echo number_format($ThisOrderAkum,0,',','.'); ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class = 'col-sm'>
                                                    Available (after)
                                                </div>
                                                <div class = 'col-sm text-right'>
                                                    <?php echo number_format($SisaBudget,0,',','.'); ?>
                                                </div>
                                            </div>

                                            */ 
                                            
                                            
                                            
                                            ?>
                                    <td>
                                        <div class="row">
                                            <div class='col-sm text-center'>
                                                <?php
                                                if ($SisaBudget >= 0) {
                                                    //masih ada sisa budget
                                                    $TotalSisaBudgetPass++;
                                                ?>
                                                    <input type="checkbox" required onclick="return false;" checked>
                                                    <quote class="text-success"> Passed! </quote>
                                                <?php
                                                } else {
                                                    //over budget
                                                ?>
                                                    <input type="checkbox" required onclick="return false;" class="text-danger">
                                                    <quote class="text-danger"> Failed! </quote>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </td>



                                    <td class="text-right">
                                        <?php echo number_format($VolSubkonDt, 2, ',', '.'); ?><br>
                                        <?php echo $NmMsItemSat; ?><br>
                                    </td>

                                    <td class="text-right">
                                        <?php
                                        if ($StatusSubkonHd == 'u') {
                                        ?>
                                            <quote class="text-muted"><?php echo number_format($DppSatuan, 2, ',', '.'); ?></quote><br>
                                            <?php echo number_format($SubtotalDpp, 2, ',', '.'); ?>
                                        <?php
                                        } else {
                                        ?>
                                            <quote class="text-muted"><?php echo number_format($DppSatuan, 2, ',', '.'); ?></quote><br>
                                            <?php echo number_format($SubtotalDpp, 2, ',', '.'); ?>
                                        <?php
                                        }
                                        ?>

                                        <input type="text" id="SubtotalDpp-<?php echo $NoDetail; ?>" value="<?php echo $SubtotalDpp; ?>" readonly required hidden>
                                    </td>

                                    <td>
                                        <?php
                                        if ($StatusSubkonHd == 'u') {
                                            if (in_array('90_y', $ValidasiInput)) {
                                        ?>
                                                <select class="form-control form-control-sm text-right" id="IdPpn-<?php echo $NoDetail; ?>" name="IdPpn-<?php echo $NoDetail; ?>" required onchange="kalkulatorPpn(<?php echo $NoDetail; ?>)">
                                                    <option value="" selected disabled>Pilih PPN</option>
                                                    <!--<option value='{"IdPpn":"0","PersenPpn":"0"}'>No Ppn</option> -->
                                                    <?php
                                                    $q2 = mysqli_query($koneksi, "SELECT IdTax AS IdPpn, KetTax AS KetPpn, NilaiTax AS PersenPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' AND IdTax !=1  ORDER BY KetTax");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdPpn = $data_q2['IdPpn'];
                                                        $KetPpn = $data_q2['KetPpn'];
                                                        $PersenPpn = $data_q2['PersenPpn'];

                                                        if ($IdPpn == $IdPpnDba) {
                                                    ?>
                                                            <option value='<?php echo $IdPpn; ?>' selected><?php echo $KetPpn; ?></option>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <option value='<?php echo $IdPpn; ?>'><?php echo $KetPpn; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>

                                                <span id="IdPpnNote-<?php echo $NoDetail; ?>"></span>
                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIconIdPpnNote-<?php echo $NoDetail; ?>" style="display:none" />



                                                <!--save ppn -->
                                                <script type="text/javascript">
                                                    $(document).ready(function() {
                                                        $("#IdPpn-<?php echo $NoDetail; ?>").on('change', function() {
                                                            var IdPpn = $('#IdPpn-<?php echo $NoDetail; ?>').val();
                                                            var IdSpkSubkonDt = $('#IdSpkSubkonDt-<?php echo $NoDetail; ?>').val();
                                                            var IdSubkonKompDt = $('#IdSubkonKompDt-<?php echo $NoDetail; ?>').val();

                                                            var IdTaskHd = $('#IdTaskHd_SetupDraftView').val();
                                                            var IdDraftHd = $('#IdDraftHd_SetupDraftView').val();
                                                            var IdProjectDefault = $('#IdProjectDefault_SetupDraftView').val();

                                                            $("#IdPpnNote-<?php echo $NoDetail; ?>").show();

                                                            $.ajax({
                                                                type: 'POST',
                                                                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TaxReview/Save_PpnSatuan.php',
                                                                data: 'IdPpn=' + IdPpn + '&IdSpkSubkonDt=' + IdSpkSubkonDt + '&IdSubkonKompDt=' + IdSubkonKompDt + '&IdTaskHd=' + IdTaskHd + '&IdDraftHd=' + IdDraftHd + '&IdProjectDefault=' + IdProjectDefault,
                                                                success: function(data) {

                                                                    $("#IdPpnNote-<?php echo $NoDetail; ?>").html(data);
                                                                    $("#loaderIconIdPpnNote-<?php echo $NoDetail; ?>").hide();
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>

                                                <br>

                                                <select class="form-control form-control-sm text-right" id="IdPph-<?php echo $NoDetail; ?>" name="IdPph-<?php echo $NoDetail; ?>" required onchange="kalkulatorPph(<?php echo $NoDetail; ?>)">
                                                    <option value="" selected disabled>Pilih PPh</option>
                                                    <?php
                                                    $q3 = mysqli_query($koneksi, "SELECT IdTax AS IdPph, KetTax AS KetPph, NilaiTax AS PersenPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH'  ORDER BY KetTax");
                                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                                        $IdPph = $data_q3['IdPph'];
                                                        $KetPph = $data_q3['KetPph'];
                                                        $PersenPph = $data_q3['PersenPph'];

                                                        if ($IdPphDba == $IdPph) {
                                                    ?>
                                                            <option value='<?php echo $IdPph; ?>' selected><?php echo $KetPph; ?></option>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <option value='<?php echo $IdPph; ?>'><?php echo $KetPph; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>

                                                <span id="IdPphNote-<?php echo $NoDetail; ?>"></span>
                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIconIdPphNote-<?php echo $NoDetail; ?>" style="display:none" />

                                                <!--save ppn -->
                                                <script type="text/javascript">
                                                    $(document).ready(function() {
                                                        $("#IdPph-<?php echo $NoDetail; ?>").on('change', function() {
                                                            var IdPph = $('#IdPph-<?php echo $NoDetail; ?>').val();
                                                            var IdSpkSubkonDt = $('#IdSpkSubkonDt-<?php echo $NoDetail; ?>').val();
                                                            var IdSubkonKompDt = $('#IdSubkonKompDt-<?php echo $NoDetail; ?>').val();

                                                            var IdTaskHd = $('#IdTaskHd_SetupDraftView').val();
                                                            var IdDraftHd = $('#IdDraftHd_SetupDraftView').val();
                                                            var IdProjectDefault = $('#IdProjectDefault_SetupDraftView').val();

                                                            $("#IdPphNote-<?php echo $NoDetail; ?>").show();

                                                            $.ajax({
                                                                type: 'POST',
                                                                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TaxReview/Save_PphSatuan.php',
                                                                data: 'IdPph=' + IdPph + '&IdSpkSubkonDt=' + IdSpkSubkonDt + '&IdSubkonKompDt=' + IdSubkonKompDt + '&IdTaskHd=' + IdTaskHd + '&IdDraftHd=' + IdDraftHd + '&IdProjectDefault=' + IdProjectDefault,
                                                                success: function(data) {

                                                                    $("#IdPphNote-<?php echo $NoDetail; ?>").html(data);
                                                                    $("#loaderIconIdPphNote-<?php echo $NoDetail; ?>").hide();
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>

                                                <br>

                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <div class="text-right text-success">
                                                <?php
                                                echo $KetPpn_SelainSetup . '<br>';
                                                //echo number_format($NilaiPpnDba,2,',','.');
                                                ?>
                                            </div>
                                            <br>
                                            <div class="text-right text-warning">
                                                <?php
                                                echo $KetPph_SelainSetup . '<br>';
                                                //echo number_format($NilaiPphDba,2,',','.');
                                                ?>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php
                                $NoDetail++;
                            }
                            ?>
                            <input type="number" id="JumlahItem" name="JumlahItem" value="<?php echo $NoDetail - 1; ?>" readonly hidden>
                            <input type="number" id="TotalSisaBudgetPass" name="TotalSisaBudgetPass" value="<?php echo $TotalSisaBudgetPass; ?>" readonly hidden>
                        </tbody>

                        <tfoot>
                            <!--
                        <tr>
                            <th colspan="5">
                                TOTAL DPP <br>
                                TOTAL PPN <br>
                                TOTAL PPH <br>
                                GRAND TOTAL
                            </th>
                            
                            <th colspan="2" class="text-right">
                                <?php //echo number_format($TotalDpp,2,',','.'); 
                                ?><br>
                                <?php //echo number_format($TotalPpn,2,',','.'); 
                                ?><br>
                                <?php //echo number_format(0-$TotalPph,2,',','.'); 
                                ?><br>
                                <?php //echo number_format($GrandTotal,2,',','.'); 
                                ?>
                            </th>
                        </tr>
                        -->
                        </tfoot>


                    </table>
                </div>
            </div>
        </div>
        </div>