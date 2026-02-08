<?php    
    $NoSps = 0;        
    $q1 = mysqli_query($koneksi,"SELECT
                                    tr_subkon_payment.TglSubPay,
                                    tr_subkon_payment.IdSpkSubkonHd,
                                    tr_project.NmProject,
                                    tr_spk_subkon_hd.IdProject,
                                    ms_supplier.NmSupplier,
                                    tr_spk_subkon_hd.IdSupplier,
                                    tr_subkon_payment.TotalTagihan,
                                    tr_subkon_payment.SisaTagihan
                                FROM
                                    tr_subkon_payment,
                                    tr_spk_subkon_hd,
                                    tr_project,
                                    ms_supplier

                                WHERE
                                    tr_subkon_payment.StatusSubPay = 'a' AND
                                    tr_subkon_payment.TotalTagihan > 0 AND
                                    tr_spk_subkon_hd.IdSpkSubkonHd = tr_subkon_payment.IdSpkSubkonHd AND
                                    tr_spk_subkon_hd.IdProject = tr_project.IdProject AND
                                    tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                ");   
                                
                                

    while($data_q1 = mysqli_fetch_array($q1)){
        $TglSpkAlat_Sps = $data_q1['TglSubPay'];        
        $IdSpkSubkonHd_Sps = $data_q1['IdSpkSubkonHd'];    

        $IdProject_Sps = $data_q1['IdProject'];
        $NmProject_Sps = $data_q1['NmProject'];

        $NmLawanTrans_Sps = $data_q1['NmSupplier'];
        $IdLawanTrans_Sps = $data_q1['IdSupplier'];

        $TotalSpk_Sps = $data_q1['TotalTagihan'];
        $SisaTagihan_Sps = $data_q1['SisaTagihan'];

        $TypeTrans_Sps = substr($IdSpkSubkonHd_Sps,4,3);
            if($TypeTrans_Sps == 'SPS'){
                $TypeTransKata_Sps = 'Pembayaran Subkon '.$NmProject_Sps;
            }
            
     
        ?>
            <tr>
                <td>
                    <quote class="text-muted"><?php echo datetoindo($TglSpkAlat_Sps); ?></quote><br>
                    <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoALat/ReportPoAlat/PrintPoAlat?<?php echo ('detail_1='.$IdProject_Spa.'&detail_2='.$IdSpkAlatHd_Spa); ?>" target="_blank" class="text-white"> <?php echo $IdSpkSubkonHd_Sps; ?> <i class="fa-solid fa-download text-primary"></i> </a>
                </td>
                <td>
                    <quote class="text-muted"><?php echo $TypeTransKata_Sps; ?></quote><br>
                    <?php echo strtoupper($NmLawanTrans_Sps); ?>
                </td>
                <td class="text-right align-middle">
                    <div class="row">
                        <div class="col-sm">
                            <quote class="text-muted">Tag : </quote>
                        </div>
                        <div class="col-sm">
                            <quote class="text-muted"><?php echo number_format($TotalSpk_Sps, 0, ',', '.'); ?></quote>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            Sisa :
                        </div>
                        <div class="col-sm">
                            <?php echo number_format($SisaTagihan_Sps, 0, ',', '.'); ?>
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <a data-toggle="modal" data-target="#Form_UtamaSps" onclick="UtamaSps(<?php echo $NoSps; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                </td>
            </tr>

            <input type="text" id="IdSpkSubkonHd_Sps_view-<?php echo $NoSps; ?>" value="<?php echo $IdSpkSubkonHd_Sps; ?>" >
            <input type="text" id="NmProject_Sps_view-<?php echo $NoSps; ?>" value="<?php echo $NmProject_Sps; ?>" >
            <input type="text" id="NmLawanTrans_Sps_view-<?php echo $NoSps; ?>" value="<?php echo  $NmLawanTrans_Sps; ?>" >

            <input type="text" id="TypeTrans_Sps_view-<?php echo $NoSps; ?>" value="<?php echo $TypeTrans_Sps; ?>"  >
            <input type="text" id="IdProject_Sps_view-<?php echo $NoSps; ?>" value="<?php echo $IdProject_Sps; ?>" >
            <input type="text" id="IdLawanTrans_Sps_view-<?php echo $NoSps; ?>" value="<?php echo $IdLawanTrans_Sps; ?>" >

            <input type="text" id="TotalDibayar_Sps_view-<?php echo $NoSps; ?>" value="<?php echo number_format($TotalSpk_Sps, 0, ',', '.'); ?>" >
            <input type="text" id="JumlahPembayaran_Sps_view-<?php echo $NoSps; ?>" value="<?php echo number_format($TotalSpk_Sps, 0, ',', '.'); ?>" >
            <input type="text" id="SisaPembayaran_Sps_view-<?php echo $NoSps; ?>" value="<?php echo number_format($SisaTagihan_Sps, 0, ',', '.'); ?>" >

        <?php
        $NoSps++;
    }
?>

<!-- UtamaSpa -->
    <script>
        function UtamaSps(NoSps) {
            $("#PesanError_UtamaSps, #BtnReset_UtamaSps, #Loading_UtamaSps, #Detail_Sps_div").hide();
            $("#ModalTitle_UtamaSps").html("Processing Transaction");

            var IdSpkSubkonHd_Sps_view = $("#IdSpkSubkonHd_Sps_view-" + NoSps).val();
            $("#IdSpkSubkonHd_FormSps").val(IdSpkSubkonHd_Sps_view).attr("readonly", "readonly");

            var TypeTrans_Sps_view = $("#TypeTrans_Sps_view-" + NoSps).val();
            $("#TypeTrans_FormSps").val(TypeTrans_Sps_view).attr("readonly", "readonly");

            var IdProject_Sps_view = $("#IdProject_Sps_view-" + NoSps).val();
            $("#IdProject_FormSps").val(IdProject_Sps_view).attr("readonly", "readonly");

            var NmProject_Sps_view = $("#NmProject_Sps_view-" + NoSps).val();
            $("#NmProject_FormSps").val(NmProject_Sps_view).attr("readonly", "readonly");

            var NmLawanTrans_Sps_view = $("#NmLawanTrans_Sps_view-" + NoSps).val();
            $("#NmLawanTrans_FormSps").val(NmLawanTrans_Sps_view).attr("readonly", "readonly");

            var IdLawanTrans_Sps_view = $("#IdLawanTrans_Sps_view-" + NoSps).val();
            $("#IdLawanTrans_FormSps").val(IdLawanTrans_Sps_view).attr("readonly", "readonly");

            var TotalDibayar_Sps_view = $("#TotalDibayar_Sps_view-" + NoSps).val();
            $("#TotalDibayar_FormSps").val(TotalDibayar_Sps_view).attr("readonly", "readonly");

            var JumlahPembayaran_Sps_view = $("#JumlahPembayaran_Sps_view-" + NoSps).val();
            $("#JumlahPembayaran_FormSps").val(JumlahPembayaran_Sps_view).attr("readonly", "readonly");

            var SisaPembayaran_Sps_view = $("#SisaPembayaran_Sps_view-" + NoSps).val();
            $("#SisaPembayaran_FormSps").val(SisaPembayaran_Sps_view).attr("readonly", "readonly");


        }
    </script>