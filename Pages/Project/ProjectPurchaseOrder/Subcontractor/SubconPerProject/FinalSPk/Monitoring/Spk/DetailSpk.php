<?php
$RevShow = $i - 1;
//echo 'tab ini = i = ' . $i . '<br>'; //tab yang sedang show
//echo 'RevShow = ' . $RevShow . '<br>'; //RevId yang sedang dilihat
//echo 'SPK revisi terakhir = MaxRev = ' . $MaxRev . '<br>'; //SPK revisi terakhir
//echo 'PakaiRap = ' . $PakaiRap . '<br>';

if ($RevShow == $MaxRev) {
    //Main tab
    ?>
        <div class="row">
            <div class="col-sm">
                <?php
                $GT_Dpp_Tab = 0; //per tipe perkerjaan
                $GT_Ppn_Tab = 0;//per tipe perkerjaan
                $GT_Pph_Tab = 0;//per tipe perkerjaan
                $GT_All_Tab = 0;//per tipe perkerjaan
                
                $GT_DppLain_Tab = 0;
                $q1 = mysqli_query($koneksi, "SELECT
                                                tr_spk_subkon_dt.TypePekerjaan
                                            FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                tr_spk_subkon_dt.Rev = '" . $RevShow . "'
                                            GROUP BY
                                                tr_spk_subkon_dt.TypePekerjaan
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $TypePekerjaan = $data_q1['TypePekerjaan'];
    
                    ?>
        
                        <div class="callout callout-warning">
                            <h6 class="text-bold text-warning"><i><?php echo strtoupper($TypePekerjaan); ?></i></h6>
        
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Description</th>
                                        <th class="text-right" style="width: 10%;">Volume</th>
                                        <th class="text-right" style="width: 15%;">Unit Price</th>
                                        <th class="text-right" style="width: 15%;">DPP Full</th>
                                        <th class="text-right" style="width: 15%;">DPP Atas PPN</th>
                                        <th class="text-right" style="width: 15%;">PPN</th>
                                        <th class="text-right" style="width: 15%;">PPH</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
        
                                    // Initialize variables before loop
                                    $KetPpn = '';
                                    $KetPph = '';
        
                                    //ambil detail
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_subkon_dt.Urutan,
                                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.UraianSubkonDt,
                                                                    tr_spk_subkon_dt.VolLap,
                                                                    tr_spk_subkon_dt.DppSatuan,
                                                                    tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                    ms_item_satuan.NmMsItemSat,
                                                                    tr_spk_subkon_dt.IdPpn,
                                                                    tr_spk_subkon_dt.IdPph,
                                                                    tr_spk_subkon_dt.NilaiPpn,
                                                                    tr_spk_subkon_dt.NilaiPph
                                                                FROM
                                                                    tr_spk_subkon_dt,
                                                                    ms_item_satuan
                                                                WHERE
                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                    tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                    tr_spk_subkon_dt.TypePekerjaan = '" . $TypePekerjaan . "' AND
                                                                    ms_item_satuan.IdMsItemSat = tr_spk_subkon_dt.IdMsSatuanSubkonDt AND
                                                                    tr_spk_subkon_dt.Rev = '" . $RevShow . "'
                                                                ORDER BY
                                                                    tr_spk_subkon_dt.Urutan
                                                                ");
        
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $Urutan = $data_q2['Urutan'];
                                        $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                                        $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                                        $UraianSubkonDt = $data_q2['UraianSubkonDt'];
                                        $VolLap = $data_q2['VolLap'];
                                        $DppSatuan = $data_q2['DppSatuan'];  //dpp satuan full
                                        $AllTotalSubkonDt = $data_q2['AllTotalSubkonDt']; //total dpp full
                                        $NmMsItemSat = $data_q2['NmMsItemSat'];
        
                                        $NilaiPpn = $data_q2['NilaiPpn'];
                                        $NilaiPph = $data_q2['NilaiPph'];
        
                                        //PPN
                                        $IdPpn = $data_q2['IdPpn'];
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                                KetTax AS KetPpn,
                                                                                KoefDpp
                                                                            FROM
                                                                                ms_tax
                                                                            WHERE
                                                                                ms_tax.IdTax = '" . $IdPpn . "'
                                                                            ");
                                        $data_qPpn = mysqli_fetch_assoc($qPpn);
                                        if ($data_qPpn) {
                                            $KetPpn = isset($data_qPpn['KetPpn']) ? $data_qPpn['KetPpn'] : '';
                                            $KoefDpp = isset($data_qPpn['KoefDpp']) ? $data_qPpn['KoefDpp'] : 0;
                                        } else {
                                            $KoefDpp = 0;
                                        }
        
                                        //echo 'DppSatuan = ' . $DppSatuan . '<br>';
                                        //echo 'KoefDpp = ' . $KoefDpp . '<br>';
        
                                        //PPH
                                        $IdPph = $data_q2['IdPph'];
        
                                        $qPph = mysqli_query($koneksi, "SELECT
                                                                                KetTax AS KetPph
                                                                            FROM
                                                                                ms_tax
                                                                            WHERE
                                                                                ms_tax.IdTax = '" . $IdPph . "'
                                                                            ");
                                        $data_qPph = mysqli_fetch_assoc($qPph);
                                        if ($data_qPph) {
                                            $KetPph = isset($data_qPph['KetPph']) ? $data_qPph['KetPph'] : '';
                                        }
        
        
                                        $GT_Dpp_Tab = $GT_Dpp_Tab + $AllTotalSubkonDt;
                                        $GT_Ppn_Tab = $GT_Ppn_Tab + $NilaiPpn;
                                        $GT_Pph_Tab = $GT_Pph_Tab + $NilaiPph;
                                        $GT_All_Tab = $GT_Dpp_Tab + $GT_Ppn_Tab + $GT_Pph_Tab;
        
                                        
        
                                        $TotalDppLainSatuan = $AllTotalSubkonDt * $KoefDpp;
                                        
                                        
                                        $GT_Dpp_Lain_Tab = ($AllTotalSubkonDt * $KoefDpp);
        
                                        $GT_DppLain_Tab = $GT_DppLain_Tab + $GT_Dpp_Lain_Tab;

                                        
        
                                    ?>
                                        <tr>
                                            <td><?php echo $Urutan; ?></td>
                                            <td>
                                                <quote class="text-bold"><?php echo $KdPekerjaanSubkonDt; ?></quote><br>
                                                <?php echo $NmPekerjaanSubkonDt; ?><br><br>
                                                <quote class="text-muted"><?php echo $UraianSubkonDt; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($VolLap, 2, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                            </td>
        
                                            <td class="text-right">
                                                <?php echo number_format($AllTotalSubkonDt, 2, ',', '.'); ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($TotalDppLainSatuan, 2, ',', '.'); ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPpn; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPph; ?></quote>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                     //echo 'AllTotalSubkonDt = '.$AllTotalSubkonDt.'<br>';
                                    //echo '$GT_Dpp_Tab = '.$GT_Dpp_Tab.'<br>';
                                    //echo '<br>';
                                    ?>
                                    
        
                                </tbody>
                            </table>
                        </div>
                    <?php
                }
                ?>
                <input type="number" id="TotalDppLama_view" value="<?php echo $GT_Dpp_Tab; ?>" readonly hidden>
                <input type="text" id="PakaiRap_view" value="<?php echo $PakaiRap; ?>" readonly hidden>
            </div>
        </div>
    
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <tfoot>
                        <tr>
                            <th class="text-right">
                                TOTAL DPP FULL<br>
                                TOTAL DPP Atas PPN<br>
                                TOTAL <?php echo !empty($KetPpn) ? $KetPpn : 'PPN'; ?> <br>
                                TOTAL PPh <br>
                                GRAND TOTAL <br><br>
                                RETENSI
                            </th>
                            <th class="text-right" style="width: 30%;">
                                <?php echo number_format($GT_Dpp_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format(round($GT_DppLain_Tab), 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_Ppn_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_Pph_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_All_Tab, 2, ',', '.'); ?><br><br>
                                <?php echo number_format($Retensi, 2, ',', '.'); ?> %
                            </th>
                        </tr>
    
                    </tfoot>
    
                </table>
            </div>
        </div>
    
    <?php
} 

//tab sudah lewat   
else {
    //mengambil data dari tr_spk_subkon_rev_hd dan tr_spk_subkon_rev_dt
    ?>
        <div class="row">
            <div class="col-sm">
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                tr_spk_subkon_rev_dt.TypePekerjaan
                                            FROM
                                                tr_spk_subkon_rev_dt
                                            WHERE
                                                tr_spk_subkon_rev_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                tr_spk_subkon_rev_dt.StatusSubkonDt in('a','b') AND
                                                tr_spk_subkon_rev_dt.Rev = '" . $RevShow . "'
                                            GROUP BY
                                                tr_spk_subkon_rev_dt.TypePekerjaan
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $TypePekerjaan = $data_q1['TypePekerjaan'];
    
                ?>
    
                    <div class="callout callout-warning">
                        <h6 class="text-bold text-warning"><i><?php echo strtoupper($TypePekerjaan); ?></i></h6>
    
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>Description</th>
                                    <th class="text-right" style="width: 10%;">Volume</th>
                                    <th class="text-right" style="width: 15%;">Unit Price</th>
                                    <th class="text-right" style="width: 15%;">Amount</th>
                                    <th class="text-right" style="width: 15%;">PPN</th>
                                    <th class="text-right" style="width: 15%;">PPH</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $GT_Dpp_Tab = 0;
                                $GT_Ppn_Tab = 0;
                                $GT_Pph_Tab = 0;
                                $GT_All_Tab = 0;
    
                                // Initialize variables before loop
                                $KetPpn = '';
                                $KetPph = '';
    
                                //ambil detail
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_subkon_rev_dt.Urutan,
                                                                tr_spk_subkon_rev_dt.KdPekerjaanSubkonDt,
                                                                tr_spk_subkon_rev_dt.NmPekerjaanSubkonDt,
                                                                tr_spk_subkon_rev_dt.UraianSubkonDt,
                                                                tr_spk_subkon_rev_dt.VolLap,
                                                                tr_spk_subkon_rev_dt.DppSatuan,
                                                                tr_spk_subkon_rev_dt.AllTotalSubkonDt,
                                                                ms_item_satuan.NmMsItemSat,
                                                                tr_spk_subkon_rev_dt.IdPpn,
                                                                tr_spk_subkon_rev_dt.IdPph,
                                                                tr_spk_subkon_rev_dt.NilaiPpn,
                                                                tr_spk_subkon_rev_dt.NilaiPph
                                                            FROM
                                                                tr_spk_subkon_rev_dt,
                                                                ms_item_satuan
                                                            WHERE
                                                                tr_spk_subkon_rev_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                tr_spk_subkon_rev_dt.StatusSubkonDt in('a','b') AND
                                                                tr_spk_subkon_rev_dt.TypePekerjaan = '" . $TypePekerjaan . "' AND
                                                                ms_item_satuan.IdMsItemSat = tr_spk_subkon_rev_dt.IdMsSatuanSubkonDt AND
                                                                tr_spk_subkon_rev_dt.Rev = '" . $RevShow . "'
                                                            ORDER BY
                                                                tr_spk_subkon_rev_dt.Urutan
                                                            ");
    
                                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                    $Urutan = $data_q2['Urutan'];
                                    $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                                    $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                                    $UraianSubkonDt = $data_q2['UraianSubkonDt'];
                                    $VolLap = $data_q2['VolLap'];
                                    $DppSatuan = $data_q2['DppSatuan'];
                                    $AllTotalSubkonDt = $data_q2['AllTotalSubkonDt'];
                                    $NmMsItemSat = $data_q2['NmMsItemSat'];
    
                                    $NilaiPpn = $data_q2['NilaiPpn'];
                                    $NilaiPph = $data_q2['NilaiPph'];
    
                                    //PPN
                                    $IdPpn = $data_q2['IdPpn'];
    
                                    $qPpn = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPpn
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPpn . "'
                                                                        ");
                                    $data_qPpn = mysqli_fetch_assoc($qPpn);
                                    if ($data_qPpn) {
                                        $KetPpn = isset($data_qPpn['KetPpn']) ? $data_qPpn['KetPpn'] : '';
                                    }
    
                                    //PPH
                                    $IdPph = $data_q2['IdPph'];
    
                                    $qPph = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPph
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPph . "'
                                                                        ");
                                    $data_qPph = mysqli_fetch_assoc($qPph);
                                    if ($data_qPph) {
                                        $KetPph = isset($data_qPph['KetPph']) ? $data_qPph['KetPph'] : '';
                                    }
    
    
                                    $GT_Dpp_Tab = $GT_Dpp_Tab + $AllTotalSubkonDt;
                                    $GT_Ppn_Tab = $GT_Ppn_Tab + $NilaiPpn;
                                    $GT_Pph_Tab = $GT_Pph_Tab + $NilaiPph;
                                    $GT_All_Tab = $GT_Dpp_Tab + $GT_Ppn_Tab + $GT_Pph_Tab;
    
                                ?>
                                    <tr>
                                        <td><?php echo $Urutan; ?></td>
                                        <td>
                                            <quote class="text-bold"><?php echo $KdPekerjaanSubkonDt; ?></quote><br>
                                            <?php echo $NmPekerjaanSubkonDt; ?><br><br>
                                            <quote class="text-muted"><?php echo $UraianSubkonDt; ?></quote>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($VolLap, 2, ',', '.'); ?><br>
                                            <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($AllTotalSubkonDt, 2, ',', '.'); ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                            <quote class="text-muted"><?php echo $KetPpn; ?></quote>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                            <quote class="text-muted"><?php echo $KetPph; ?></quote>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <tfoot>
                        <tr>
                            <th class="text-right">
                                TOTAL DPP <br>
                                TOTAL PPN <br>
                                TOTAL PPh <br>
                                GRAND TOTAL <br><br>
                                RETENSI
                            </th>
                            <th class="text-right" style="width: 30%;">
                                <?php echo number_format($GT_Dpp_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_Ppn_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_Pph_Tab, 2, ',', '.'); ?><br>
                                <?php echo number_format($GT_All_Tab, 2, ',', '.'); ?><br><br>
                                <?php echo number_format($Retensi, 2, ',', '.'); ?> %
                            </th>
                        </tr>
    
                    </tfoot>
    
                </table>
            </div>
        </div>
    
    <?php
}
?>


<!-- add new rev -->
<script>
    function AddRev() {
        $("#PesanError_AddRev, #BtnReset_AddRev, #Loading_AddRev, #DetailRev1").hide();
        $("#ModalTitle_AddRev").html("Add Addendum");
        $('#Form_AddRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //devault
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormAddRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddRev").val(IdTaskHd_view).attr("readonly", "readonly");




        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormAddRev").val(MaxRev_view).attr("readonly", "readonly");


        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormAddRev").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormAddRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormAddRev").val(NmSupplier_view).attr("readonly", "readonly");


        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormAddRev").val(PakaiRap_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormAddRev").val(IdTrRapHd_view).attr("readonly", "readonly");






    }
</script>

<!-- Del new rev -->
<script>
    function DelRev() {
        $("#PesanError_DelRev, #BtnReset_DelRev, #Loading_DelRev").hide();
        $("#ModalTitle_DelRev").html("Delete Addendum");
        $('#Form_DelRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormDelRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormDelRev").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormDelRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormDelRev").val(MaxRev_view).attr("readonly", "readonly");



        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormDelRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormDelRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormDelRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- Submit rev -->
<script>
    function SubmitRev() {
        $("#PesanError_SubmitRev, #BtnReset_SubmitRev, #Loading_SubmitRev").hide();
        $("#ModalTitle_SubmitRev").html("Submit Addendum");
        $('#Form_SubmitRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormSubmitRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormSubmitRev").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormSubmitRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormSubmitRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormSubmitRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormSubmitRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormSubmitRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormSubmitRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormSubmitRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- PM Response rev -->
<script>
    function PmRev() {
        $("#PesanError_PmRev, #BtnReset_PmRev, #Loading_PmRev").hide();
        $("#ModalTitle_PmRev").html("PM Response Addendum");
        $('#Form_PmRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormPmRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormPmRev").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormPmRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPmRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormPmRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormPmRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormPmRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormPmRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormPmRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- OD Response rev -->
<script>
    function OdRev() {
        $("#PesanError_OdRev, #BtnReset_OdRev, #Loading_OdRev").hide();
        $("#ModalTitle_OdRev").html("OD Response Addendum");
        $('#Form_OdRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormOdRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormOdRev").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormOdRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormOdRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormOdRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormOdRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormOdRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormOdRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormOdRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>