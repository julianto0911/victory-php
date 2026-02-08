<?php
    //mengambik data dari tr_spk_alat_hd
    $NoSpa = 0;
    $Spa1 = mysqli_query($koneksi,"SELECT
                                        tr_spk_alat_hd.IdSpkAlatHd,
                                        tr_spk_alat_hd.TglSpkAlat,
                                        tr_spk_alat_hd.IdProject,
                                        tr_project.NmProject,
                                        tr_spk_alat_hd.TotalSpkAlat,
                                        tr_spk_alat_hd.SisaTagihan,
                                        ms_supplier.NmSupplier,
                                        tr_spk_alat_hd.IdSupplier
                                    FROM
                                        tr_spk_alat_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_spk_alat_hd.StatusSpkAlatHd = 'f' AND
                                        tr_spk_alat_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_alat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_spk_alat_hd.SisaTagihan > 0
                                    ");
    while($data_Spa1 = mysqli_fetch_array($Spa1)){
        $IdSpkAlatHd_Spa = $data_Spa1['IdSpkAlatHd'];
        $TglSpkAlat_Spa = $data_Spa1['TglSpkAlat'];
        $IdProject_Spa = $data_Spa1['IdProject'];
        $NmProject_Spa = $data_Spa1['NmProject'];
        $TotalSpkAlat_Spa = $data_Spa1['TotalSpkAlat'];
        $SisaTagihan_Spa = $data_Spa1['SisaTagihan'];
        $NmLawanTrans_Spa = $data_Spa1['NmSupplier'];
        $IdLawanTrans_Spa = $data_Spa1['IdSupplier'];

        $TypeTrans_Spa = substr($IdSpkAlatHd_Spa,4,3);
            if($TypeTrans_Spa == 'SPA'){
                $TypeTransKata_Spa = 'Pembayaran Alat '.$NmProject_Spa;
            }

    

    
    ?>            
            <tr>
                <td>
                    <quote class="text-muted"><?php echo datetoindo($TglSpkAlat_Spa); ?></quote><br>
                    <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoALat/ReportPoAlat/PrintPoAlat?<?php echo ('detail_1='.$IdProject_Spa.'&detail_2='.$IdSpkAlatHd_Spa); ?>" target="_blank" class="text-white"> <?php echo $IdSpkAlatHd_Spa; ?> <i class="fa-solid fa-download text-primary"></i> </a>
                </td>
                <td>
                    <quote class="text-muted"><?php echo $TypeTransKata_Spa; ?></quote><br>
                    <?php echo strtoupper($NmLawanTrans_Spa); ?>
                </td>
                <td class="text-right align-middle">
                    <div class="row">
                        <div class="col-sm">
                            <quote class="text-muted">Tag : </quote>
                        </div>
                        <div class="col-sm">
                            <quote class="text-muted"><?php echo number_format($TotalSpkAlat_Spa, 0, ',', '.'); ?></quote>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            Sisa :
                        </div>
                        <div class="col-sm">
                            <?php echo number_format($SisaTagihan_Spa, 0, ',', '.'); ?>
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <a data-toggle="modal" data-target="#Form_UtamaSpa" onclick="UtamaSpa(<?php echo $NoSpa; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                </td>
            </tr>

            <input type="text" id="IdSpkAlatHd_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo $IdSpkAlatHd_Spa; ?>" hidden>
            <input type="text" id="NmProject_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo $NmProject_Spa; ?>" hidden>
            <input type="text" id="NmLawanTrans_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo  $NmLawanTrans_Spa; ?>" hidden>

            <input type="text" id="TypeTrans_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo $TypeTrans_Spa; ?>"  hidden>
            <input type="text" id="IdProject_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo $IdProject_Spa; ?>" hidden>
            <input type="text" id="IdLawanTrans_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo $IdLawanTrans_Spa; ?>" hidden>

            <input type="text" id="TotalDibayar_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($TotalSpkAlat_Spa, 0, ',', '.'); ?>" hidden>
            <input type="text" id="JumlahPembayaran_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($TotalSpkAlat_Spa, 0, ',', '.'); ?>" hidden>
            <input type="text" id="SisaPembayaran_Spa_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($TotalSpkAlat_Spa, 0, ',', '.'); ?>" hidden>


        <?php
        $NoSpa++;
    }
?>

<!-- UtamaSpa -->
    <script>
        function UtamaSpa(NoSpa) {
            $("#PesanError_UtamaSpa, #BtnReset_UtamaSpa, #Loading_UtamaSpa, #Detail_Spa_div").hide();
            $("#ModalTitle_UtamaSpa").html("Processing Transaction");

            var IdSpkAlatHd_Spa_view = $("#IdSpkAlatHd_Spa_view-" + NoSpa).val();
            $("#IdSpkAlatHd_Spa_FormSpa").val(IdSpkAlatHd_Spa_view).attr("readonly", "readonly");

            var TypeTrans_Spa_view = $("#TypeTrans_Spa_view-" + NoSpa).val();
            $("#TypeTrans_FormSpa").val(TypeTrans_Spa_view).attr("readonly", "readonly");

            var IdProject_Spa_view = $("#IdProject_Spa_view-" + NoSpa).val();
            $("#IdProject_FormSpa").val(IdProject_Spa_view).attr("readonly", "readonly");

            var NmProject_Spa_view = $("#NmProject_Spa_view-" + NoSpa).val();
            $("#NmProject_FormSpa").val(NmProject_Spa_view).attr("readonly", "readonly");

            var NmLawanTrans_Spa_view = $("#NmLawanTrans_Spa_view-" + NoSpa).val();
            $("#NmLawanTrans_FormSpa").val(NmLawanTrans_Spa_view).attr("readonly", "readonly");

            var IdLawanTrans_Spa_view = $("#IdLawanTrans_Spa_view-" + NoSpa).val();
            $("#IdLawanTrans_FormSpa").val(IdLawanTrans_Spa_view).attr("readonly", "readonly");

            var TotalDibayar_Spa_view = $("#TotalDibayar_Spa_view-" + NoSpa).val();
            $("#TotalDibayar_FormSpa").val(TotalDibayar_Spa_view).attr("readonly", "readonly");

            var JumlahPembayaran_Spa_view = $("#JumlahPembayaran_Spa_view-" + NoSpa).val();
            $("#JumlahPembayaran_FormSpa").val(JumlahPembayaran_Spa_view).attr("readonly", "readonly");

            var SisaPembayaran_Spa_view = $("#SisaPembayaran_Spa_view-" + NoSpa).val();
            $("#SisaPembayaran_FormSpa").val(SisaPembayaran_Spa_view).attr("readonly", "readonly");


        }
    </script>
