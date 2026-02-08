<?php
    //mengam,bil data dari tr_opname_upah_hd
    $NoSou = 0;
    $q1 = mysqli_query($koneksi,"SELECT
                                    tr_opname_upah_hd.TglDoc AS TglOpname_Sou,
                                    tr_opname_upah_hd.SisaTagihan AS SisaTagihan_Sou,
                                    tr_opname_upah_hd.IdOpnameUpahHd AS IdOpnameUpahHd_Sou,
                                    tr_spk_upah_hd.IdProject AS IdProject_Sou,
                                    tr_spk_upah_hd.IdSpkUpahHd AS IdSpkUpahHd_Sou,
                                    tr_project.NmProject AS NmProject_Sou,
                                    ms_mandor.NmMandor AS NmMandor_Sou,
                                    tr_spk_upah_hd.IdMandor AS IdMandor_Sou
                                FROM
                                    tr_opname_upah_hd,
                                    tr_spk_upah_hd,
                                    tr_project,
                                    ms_mandor
                                WHERE
                                    tr_opname_upah_hd.StatusOpnameUpahHd = 'c' AND
                                    tr_opname_upah_hd.SisaTagihan > 0 AND
                                    tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                    tr_spk_upah_hd.IdProject = tr_project.IdProject AND
                                    tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor


                                ");
    while($data_q1 = mysqli_fetch_array($q1)){
        $TglOpname_Sou = $data_q1['TglOpname_Sou'];
        $SisaTagihan_Sou = $data_q1['SisaTagihan_Sou'];
        $IdOpnameUpahHd_Sou = $data_q1['IdOpnameUpahHd_Sou'];
        $IdProject_Sou = $data_q1['IdProject_Sou'];
        $IdSpkUpahHd_Sou = $data_q1['IdSpkUpahHd_Sou'];
        $NmProject_Sou = $data_q1['NmProject_Sou'];
        $NmLawanTrans_Sou = $data_q1['NmMandor_Sou'];
        $IdLawanTrans_Sou = $data_q1['IdMandor_Sou'];

        $TypeTrans_Sou = substr($IdOpnameUpahHd_Sou,4,3);
            if($TypeTrans_Sou == 'SOU'){
                $TypeTransKata_Sou = 'Pembayaran Opname Upah '.$NmProject_Sou;
            }

        
        ?>
            <tr>
                <td>
                    <quote class="text-muted"><?php echo datetoindo($TglOpname_Sou); ?></quote><br>
                    <?php echo $IdOpnameUpahHd_Sou; ?>
                    <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/ReportOpname/PrintOut?<?php echo ('detail_1='.$IdProject_Sou.'&detail_2='.$IdSpkUpahHd_Sou.'&detail_3='.$IdOpnameUpahHd_Sou.'&detail_4=2'); ?>" target="_blank" class="text-white">  <i class="fa-solid fa-download text-primary"></i> </a>
                    <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/ReportOpname/PrintOutCN?<?php echo ('detail_1='.$IdProject_Sou.'&detail_2='.$IdSpkUpahHd_Sou.'&detail_3='.$IdOpnameUpahHd_Sou.'&detail_4=2'); ?>" target="_blank" class="text-white">  <i class="fa-solid fa-download text-primary"></i> </a>
                </td>
                <td>
                    <quote class="text-muted"><?php echo $TypeTransKata_Sou; ?></quote><br>
                    <?php echo strtoupper($NmLawanTrans_Sou); ?>
                </td>
                <td class="text-right align-middle">
                    <div class="row">
                        <div class="col-sm">
                            <quote class="text-muted">Tag : </quote>
                        </div>
                        <div class="col-sm">
                            <quote class="text-muted"><?php echo number_format($SisaTagihan_Sou, 0, ',', '.'); ?></quote>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            Sisa :
                        </div>
                        <div class="col-sm">
                            <?php echo number_format($SisaTagihan_Sou, 0, ',', '.'); ?>
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <a data-toggle="modal" data-target="#Form_UtamaSou" onclick="UtamaSou(<?php echo $NoSpa; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                </td>
            </tr>

            <input type="text" id="IdOpnameUpahHd_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo $IdOpnameUpahHd_Sou; ?>" hidden>
            <input type="text" id="NmProject_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo $NmProject_Sou; ?>" hidden>
            <input type="text" id="NmLawanTrans_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo  $NmLawanTrans_Sou; ?>" hidden>

            <input type="text" id="TypeTrans_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo $TypeTrans_Sou; ?>"  hidden>
            <input type="text" id="IdProject_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo $IdProject_Sou; ?>" hidden>
            <input type="text" id="IdLawanTrans_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo $IdLawanTrans_Sou; ?>" hidden>

            <input type="text" id="TotalDibayar_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($SisaTagihan_Sou, 0, ',', '.'); ?>" hidden>
            <input type="text" id="JumlahPembayaran_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($SisaTagihan_Sou, 0, ',', '.'); ?>" hidden>
            <input type="text" id="SisaPembayaran_Sou_view-<?php echo $NoSpa; ?>" value="<?php echo number_format($SisaTagihan_Sou, 0, ',', '.'); ?>" hidden>


        <?php
        $NoSou++;
    }
    
?>

<!-- UtamaSpa -->
    <script>
        function UtamaSou(NoSou) {
            $("#PesanError_UtamaSou, #BtnReset_UtamaSou, #Loading_UtamaSou, #Detail_Sou_div").hide();
            $("#ModalTitle_UtamaSou").html("Processing Transaction");

            var IdOpnameUpahHd_Sou_view = $("#IdOpnameUpahHd_Sou_view-" + NoSou).val();
            $("#IdOpnameUpahHd_FormSou").val(IdOpnameUpahHd_Sou_view).attr("readonly", "readonly");

            var TypeTrans_Sou_view = $("#TypeTrans_Sou_view-" + NoSou).val();
            $("#TypeTrans_FormSou").val(TypeTrans_Sou_view).attr("readonly", "readonly");

            var IdProject_Sou_view = $("#IdProject_Sou_view-" + NoSou).val();
            $("#IdProject_FormSou").val(IdProject_Sou_view).attr("readonly", "readonly");

            var NmProject_Sou_view = $("#NmProject_Sou_view-" + NoSou).val();
            $("#NmProject_FormSou").val(NmProject_Sou_view).attr("readonly", "readonly");

            var NmLawanTrans_Sou_view = $("#NmLawanTrans_Sou_view-" + NoSou).val();
            $("#NmLawanTrans_FormSou").val(NmLawanTrans_Sou_view).attr("readonly", "readonly");

            var IdLawanTrans_Sou_view = $("#IdLawanTrans_Sou_view-" + NoSou).val();
            $("#IdLawanTrans_FormSou").val(IdLawanTrans_Sou_view).attr("readonly", "readonly");

            var TotalDibayar_Sou_view = $("#TotalDibayar_Sou_view-" + NoSou).val();
            $("#TotalDibayar_FormSou").val(TotalDibayar_Sou_view).attr("readonly", "readonly");

            var JumlahPembayaran_Sou_view = $("#JumlahPembayaran_Sou_view-" + NoSou).val();
            $("#JumlahPembayaran_FormSou").val(JumlahPembayaran_Sou_view).attr("readonly", "readonly");

            var SisaPembayaran_Sou_view = $("#SisaPembayaran_Sou_view-" + NoSou).val();
            $("#SisaPembayaran_FormSou").val(SisaPembayaran_Sou_view).attr("readonly", "readonly");


        }
    </script>