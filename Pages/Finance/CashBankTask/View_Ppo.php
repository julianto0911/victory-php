<?php
    //mengambil detail transaksi dari tr_prelim_request_hd
    $NoPpo = 0;
    $q1Ppo = mysqli_query($koneksi,"SELECT
                                        tr_prelim_request_hd.IdPrelimReqHd,
                                        tr_prelim_request_hd.TglReim,
                                        tr_project.NmProject,
                                        tr_prelim_request_hd.TotalReim,
                                        tr_prelim_request_hd.IdProject,
                                        tr_prelim_request_hd.TotalDibayar
                                    FROM
                                        tr_prelim_request_hd,
                                        tr_project
                                    WHERE
                                        tr_prelim_request_hd.StatusPrelimReqHd = 'd' AND
                                        tr_prelim_request_hd.IdProject = tr_project.IdProject AND
                                        tr_prelim_request_hd.SisaTagihan > 0
                                    ");
                                    
    while($Data_q1Ppo = mysqli_fetch_array($q1Ppo)){
        $IdPrelimReqHd_ppo = $Data_q1Ppo['IdPrelimReqHd'];
        $TglReim_ppo  = $Data_q1Ppo['TglReim'];
        $NmProject_ppo  = $Data_q1Ppo['NmProject'];
        $TotalReim_ppo  = $Data_q1Ppo['TotalReim'];
        $IdProject_ppo = $Data_q1Ppo['IdProject'];
        $TotalDibayar_ppo = $Data_q1Ppo['TotalDibayar'];

        $TypeTrans_ppo= substr($IdPrelimReqHd_ppo,4,3);
            if($TypeTrans_ppo == 'PPO'){
                $TypeTransKata_ppo = 'Prelim Reimbursement';
            }


        ?>

            <tr>
                <td>
                    <quote class="text-muted"><?php echo datetoindo($TglReim_ppo); ?></quote><br>
                    <a href="Pages\Project\ProjectPurchaseOrder\ProjectSide\Prelim\Report\ReportReim?<?php echo ('detail_1='.$IdPrelimReqHd_ppo.'&detail_2='.$IdProject_ppo); ?>" target="_blank" class="text-white"> <?php echo $IdPrelimReqHd_ppo; ?> <i class="fa-solid fa-download text-primary"></i> </a>
                </td>
                <td>
                    <quote class="text-muted"><?php echo $TypeTransKata_ppo; ?></quote><br>
                    <?php echo strtoupper($NmProject_ppo); ?>
                </td>
                <td class="text-right align-middle">
                    <div class="row">
                        <div class="col-sm">
                            <quote class="text-muted">Tag : </quote>
                        </div>
                        <div class="col-sm">
                            <quote class="text-muted"><?php echo number_format($TotalReim_ppo, 0, ',', '.'); ?></quote>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            Sisa :
                        </div>
                        <div class="col-sm">
                            <?php echo number_format($TotalReim_ppo, 0, ',', '.'); ?>
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <a data-toggle="modal" data-target="#Form_UtamaPpo" onclick="UtamaPpo(<?php echo $NoPpo; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                </td>
            </tr>

            <input type="text" id="IdPrelimReqHd_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo $IdPrelimReqHd_ppo; ?>" hidden>
            <input type="text" id="NmProject_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo $NmProject_ppo; ?>" hidden>
            <input type="text" id="NmLawanTrans_ppo_view-<?php echo $NoPpo; ?>" value="Intern Proses" hidden>

            <input type="text" id="TypeTrans_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo $TypeTrans_ppo; ?>" hidden>
            <input type="text" id="IdProject_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo $IdProject_ppo; ?>" hidden>
            <input type="text" id="IdLawanTrans_ppo_view-<?php echo $NoPpo; ?>" value="1" hidden>

            <input type="text" id="TotalDibayar_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo number_format($TotalDibayar_ppo, 0, ',', '.'); ?>" hidden>
            <input type="text" id="JumlahPembayaran_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo number_format($TotalDibayar_ppo, 0, ',', '.'); ?>" hidden>
            <input type="text" id="SisaPembayaran_ppo_view-<?php echo $NoPpo; ?>" value="<?php echo number_format($TotalDibayar_ppo, 0, ',', '.'); ?>" hidden>

        <?php
        $NoPpo++;
    }
?>

<!-- UtamaPpo -->
    <script>
        function UtamaPpo(NoPpo) {
            $("#PesanError_UtamaPpo, #BtnReset_UtamaPpo, #Loading_UtamaPpo, #CashBankDetail_Div").hide();
            $("#ModalTitle_UtamaPpo").html("Processing Transaction");

            var IdPrelimReqHd_ppo_view = $("#IdPrelimReqHd_ppo_view-" + NoPpo).val();
            $("#IdPrelimReqHd_FormPpo").val(IdPrelimReqHd_ppo_view).attr("readonly", "readonly");

            var TypeTrans_ppo_view = $("#TypeTrans_ppo_view-" + NoPpo).val();
            $("#TypeTrans_FormPpo").val(TypeTrans_ppo_view).attr("readonly", "readonly");

            var IdProject_ppo_view = $("#IdProject_ppo_view-" + NoPpo).val();
            $("#IdProject_FormPpo").val(IdProject_ppo_view).attr("readonly", "readonly");

            var NmProject_ppo_view = $("#NmProject_ppo_view-" + NoPpo).val();
            $("#NmProject_FormPpo").val(NmProject_ppo_view).attr("readonly", "readonly");

            var NmLawanTrans_ppo_view = $("#NmLawanTrans_ppo_view-" + NoPpo).val();
            $("#NmLawanTrans_FormPpo").val(NmLawanTrans_ppo_view).attr("readonly", "readonly");

            var IdLawanTrans_ppo_view = $("#IdLawanTrans_ppo_view-" + NoPpo).val();
            $("#IdLawanTrans_FormPpo").val(IdLawanTrans_ppo_view).attr("readonly", "readonly");

            var TotalDibayar_ppo_view = $("#TotalDibayar_ppo_view-" + NoPpo).val();
            $("#TotalDibayar_FormPpo").val(TotalDibayar_ppo_view).attr("readonly", "readonly");

            var JumlahPembayaran_ppo_view = $("#JumlahPembayaran_ppo_view-" + NoPpo).val();
            $("#JumlahPembayaran_FormPpo").val(JumlahPembayaran_ppo_view).attr("readonly", "readonly");

            var SisaPembayaran_ppo_view = $("#SisaPembayaran_ppo_view-" + NoPpo).val();
            $("#SisaPembayaran_FormPpo").val(SisaPembayaran_ppo_view).attr("readonly", "readonly");


        }
    </script>




