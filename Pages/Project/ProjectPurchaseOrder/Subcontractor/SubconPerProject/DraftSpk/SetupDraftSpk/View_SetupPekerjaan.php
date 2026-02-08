<?php
    //card header
    if($StatusSubkonHd == 's' OR $StatusSubkonHd == 't' OR $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
        ?>
            <div class="card card-outline card-primary collapsed-card">
                <div class="card-header">
                    <h3 class="card-title text-sm">Detail Perhitungan Lapangan</h3>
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
    }
    else {
        ?>
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title text-sm">Detail Perhitungan Lapangan</h3>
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
        <?php
            //volume opname download
            if($StatusSubkonHd == 'p' and in_array('87_y',$ValidasiPost)){
                ?>
                    <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/DraftOpnamePdf.php?Filter=<?php echo $IdDraftHd; ?>&Filter2=<?php echo $NmPekerjaanSubkonHd; ?>" target="_blank" class="btn btn-info float-right text-decoration-none btn-xs">Download Volume Opname Draft</a>
                    <br><br>
                <?php
            }
        ?>
        <?php
            $q0 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt
                                                FROM
                                                    tr_spk_subkon_dt
                                                WHERE
                                                    tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "'  
                                                ");

            $ada_q0 = mysqli_num_rows($q0);
            if ($ada_q0 == 0) {
                echo 'No Data recorded';
            } 
            else {
                //cek install supply
                    $q2 = mysqli_query($koneksi, "SELECT
                                                        TypePekerjaan
                                                    FROM
                                                        tr_spk_subkon_dt
                                                    WHERE
                                                        IdSpkSubkonHd = '" . $IdDraftHd . "'
                                                    GROUP BY
                                                        TypePekerjaan
                                                ");

                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $TypePekerjaan = $data_q2['TypePekerjaan'];

                    
                        ?>
                            <div class="callout callout-warning">
                                <?php 
                                    echo '<h6 class="text-warning"><i>'.strtoupper($TypePekerjaan).'</i></h6>'; 
                                
                                    //megambil tr_subkon_draft_dt
                                    if($IdTrRapHd == 'NoRap'){
                                        $q3 = mysqli_query($koneksi,"SELECT
                                                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                            ms_item_satuan.NmMsItemSat,
                                                                            tr_spk_subkon_dt.VolSubkonDt,
                                                                            tr_spk_subkon_dt.UraianSubkonDt,
                                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                            tr_spk_subkon_dt.Urutan AS UrutanDraft,
                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt,
                                                                            tr_spk_subkon_dt.VolLap
                                                                        FROM
                                                                            tr_spk_subkon_dt,
                                                                            ms_item_satuan
                                                                        WHERE
                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                            tr_spk_subkon_dt.TypePekerjaan = '".$TypePekerjaan."' AND
                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat 
                                                                    ");
                                    }
                                    else{
                                        $q3 = mysqli_query($koneksi,"SELECT
                                                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                            ms_item_satuan.NmMsItemSat,
                                                                            tr_spk_subkon_dt.VolSubkonDt,
                                                                            tr_spk_subkon_dt.UraianSubkonDt,
                                                                            ms_coa_project_dt.NmMsCoaProjectDt,
                                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                            tr_spk_subkon_dt.Urutan AS UrutanDraft,
                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt,
                                                                            tr_spk_subkon_dt.VolLap
                                                                        FROM
                                                                            tr_spk_subkon_dt,
                                                                            ms_item_satuan,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                            tr_spk_subkon_dt.TypePekerjaan = '".$TypePekerjaan."' AND
                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat AND
                                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = ms_coa_project_dt.KdMsCoaProjectDt 
                                                                    ");
                                    }

                                    $ada_q3 = mysqli_num_rows($q3);

                                

                                    if($ada_q3 == 0){
                                        echo 'No Data Recorded';
                                    }
                                    else {
                                        ?>
                                        <table class="table table-sm table-hover" id="TableIdDetail" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th class="col-1">No</th>
                                                    <th class="col-2">Code</th>
                                                    <th>Description</th>
                                                    <th class="col-1 text-right">Vol Est</th>
                                                    
                                                    <?php
                                                        if($StatusSubkonHd != 'm' and $StatusSubkonHd != 'n'){
                                                            ?>
                                                                <th class="col-1 text-right">
                                                                    <?php 
                                                                        if($StatusSubkonHd == 'p' and $StatusSubkonHd == 'r'){
                                                                            ?>
                                                                                <i class="fa-solid fa-bell fa-beat text-warning"></i> 
                                                                            <?php
                                                                        }
                                                                    ?>    
                                                                
                                                                        Vol Lap 
                                                                </th>
                                                            <?php
                                                        }
                                                    ?>
                                                    
                                                    
                                                    <th class="col-2 text-right">Budget</th>
                                                    <th class="col-1 text-right"></th>
                                                           
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                   
                                                    $NoDetail = 1;
                                                    while($data_q3 = mysqli_fetch_assoc($q3)){
                                                        $IdDraftDt = $data_q3['IdSpkSubkonDt'];
                                                        $KdPekerjaanDraftDt = $data_q3['KdPekerjaanSubkonDt'];
                                                        $NmPekerjaanDraftDt = $data_q3['NmPekerjaanSubkonDt'];

                                                        $NmMsItemSat  = $data_q3['NmMsItemSat'];
                                                        $VolumeDraftDt  = $data_q3['VolSubkonDt'];
                                                        $UraianDraftDt  = $data_q3['UraianSubkonDt'];


                                                        $KdMsCoaProjectDt = $data_q3['KdMsCoaProjectDtSubkonDt'];

                                                        if($IdTrRapHd == 'NoRap'){
                                                            $NmMsCoaProjectDt = 'Open Budget';
                                                        }
                                                        else {
                                                            $NmMsCoaProjectDt = $data_q3['NmMsCoaProjectDt'];
                                                        }
                                                        

                                                        $UrutanDraft  = $data_q3['UrutanDraft'];

                                                        $IdMsSatuanSubkonDt = $data_q3['IdMsSatuanSubkonDt'];
                                                        $VolLap = $data_q3['VolLap'];

                                                        $SelisihRubah = $VolLap-$VolumeDraftDt;
                                                        if($SelisihRubah == 0){
                                                            $SelisihKata = '<quote class="text-warning">&#177; '.$SelisihRubah.'</quote>  ';
                                                        }
                                                        else if($SelisihRubah < 0){
                                                            $SelisihKata = '<quote class="text-danger"> '.$SelisihRubah.'</quote>  ';
                                                        }
                                                        else if($SelisihRubah > 0){
                                                            $SelisihKata = '<quote class="text-success"> + '.$SelisihRubah.'</quote>  ';
                                                        }

                                                        
                                                    
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $UrutanDraft; ?><br> ID : <?php echo $IdDraftDt; ?></td>
                                                                <td><?php echo $KdPekerjaanDraftDt; ?></td>
                                                                <td>
                                                                    <?php echo $NmPekerjaanDraftDt; ?>
                                                                    <quote class="text-muted"><br><?php echo $UraianDraftDt; ?></quote>
                                                                </td>
                                                                <td class="text-right align-middle">
                                                                    <?php echo $VolumeDraftDt; ?><br>
                                                                    <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                                                </td>
                                                                
                                                                <?php 
                                                                    //vol lapangan
                                                                    if($StatusSubkonHd != 'm' and $StatusSubkonHd != 'n'){
                                                                        if($StatusSubkonHd == 'p' and in_array('87_y',$ValidasiPost)){
                                                                            ?>
                                                                                <td class="text-right align-middle">
                                                                                    <a data-toggle="modal" data-target="#Form_RubahVol" onclick="RubahVol(<?php echo $IdDraftDt; ?>);" ><b><em><ins><?php echo $VolLap; ?></ins></em></b></a><br>
                                                                                    <?php echo $SelisihKata;   ?> 
                                                                                </td>
                                                                            <?php
                                                                        }
                                                                        else {
                                                                            ?>
                                                                                <td class="text-right align-middle">
                                                                                    <?php echo $VolLap;   ?> <br>
                                                                                    <?php echo $SelisihKata;   ?> 
                                                                                </td>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>
                                                                
                                                                <td class="text-right">
                                                                    <?php echo $KdMsCoaProjectDt; ?><br>
                                                                    <quote class="text-muted"><?php echo $NmMsCoaProjectDt; ?></quote>
                                                                </td>

                                                                <td class="text-center">
                                                                    <?php 
                                                                        if(in_array('87_y',$ValidasiInput)){
                                                                            if($StatusSubkonHd == 'm'){
                                                                                ?>
                                                                                    <a data-toggle="modal" data-target="#Form_EditIsiDraft" onclick="EditDraft(<?php echo $IdDraftDt; ?>);" class="btn btn-success btn-xs float-right text-decoration-none col-sm-5">Edit</a>
                                                                                    <a data-toggle="modal" data-target="#Form_HapusIsiDraft" onclick="HapusIsiDraft(<?php echo $IdDraftDt; ?>);" class="btn btn-danger btn-xs float-right text-decoration-none col-sm-5">Del</a>
                                                                                <?php
                                                                            }
                                                                        }
                                                                       
                                                                    ?>
                                                                </td>
                                                            </tr>

                                                            <input type="text" id="KdPekerjaanDraftDt_View_1-<?php echo $IdDraftDt; ?>" value="<?php echo $KdPekerjaanDraftDt; ?>" readonly hidden>
                                                            <input type="text" id="NmPekerjaanDraftDt_View_1-<?php echo $IdDraftDt; ?>" value="<?php echo $NmPekerjaanDraftDt; ?>" readonly hidden>
                                                            <input type="text" id="IdDraftDt_View_1-<?php echo $IdDraftDt; ?>" value="<?php echo $IdDraftDt; ?>" readonly hidden>

                                                            <input type="text" id="IdMsSatuan_View-<?php echo $IdDraftDt; ?>" value="<?php echo $IdMsSatuanSubkonDt; ?>" readonly hidden>
                                                            <input type="text" id="VolumeDraftDt_View-<?php echo $IdDraftDt; ?>" value="<?php echo $VolumeDraftDt; ?>" readonly hidden>
                                                            <input type="text" id="TypePekerjaan_View-<?php echo $IdDraftDt; ?>" value="<?php echo $TypePekerjaan; ?>" readonly hidden>
                                                            <input type="text" id="KdMsCoaProjectDt_View-<?php echo $IdDraftDt; ?>" value="<?php echo $KdMsCoaProjectDt; ?>" readonly hidden>

                                                            <input type="text" id="UraianDraftDt_View-<?php echo $IdDraftDt; ?>" value="<?php echo $UraianDraftDt; ?>" readonly hidden>
                                                            <input type="number" id="UrutanDraft_View-<?php echo $IdDraftDt; ?>" value="<?php echo $UrutanDraft; ?>" readonly hidden>

                                                            <input type="number" id="VolumeLap_View-<?php echo $IdDraftDt; ?>" value="<?php echo $VolLap; ?>" readonly hidden>
                                                            
                                                        <?php
                                                        $NoDetail++;
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        <?php
                                    }
                                
                                ?>

                            </div>
                        <?php


                    }
            }
        ?>
    </div>
</div>




<!-- DEL detail pekerjaan -->
    <script>
        function HapusIsiDraft(IdDraftDt) {
            $("#PesanError_HapusIsiDraft, #Loading_HapusIsiDraft, #BtnReset_HapusIsiDraft").hide();
            $("#ModalTitle_HapusIsiDraft").html("Hapus Detail pekerjaan pada Draft SPK");
            $('#Form_HapusIsiDraft').modal({backdrop: 'static', keyboard: false});

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val(); 
            $("#IdProjectDefault_FormHapusIsiDraft").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormHapusIsiDraft").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormHapusIsiDraft").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormHapusIsiDraft").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");
            
            //tele
            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormHapusIsiDraft").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormHapusIsiDraft").val(NmProject_SetupDraftView).attr("readonly", "readonly");



            //coentent
            var KdPekerjaanDraftDt_View_1 = $("#KdPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#KdPekerjaanDraftDt_FormHapusIsiDraft").val(KdPekerjaanDraftDt_View_1).attr("readonly", "readonly");

            var NmPekerjaanDraftDt_View_1 = $("#NmPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#NmPekerjaanDraftDt_FormHapusIsiDraft").val(NmPekerjaanDraftDt_View_1).attr("readonly", "readonly");

            var IdDraftDt_View_1 = $("#IdDraftDt_View_1-" + IdDraftDt).val();
            $("#IdDraftDt_FormHapusIsiDraft").val(IdDraftDt_View_1).attr("readonly", "readonly");



        }
    </script>

<!-- EDIT detail pekerjaan -->
    <script>
        function EditDraft(IdDraftDt) {
            $("#PesanError_EditDraft, #Loading_EditDraft, #BtnReset_EditDraft, #DetailRapDiv").hide();
            $("#ModalTitle_EditDraft").html("Edit Detail pekerjaan pada Draft SPK");
            $('#Form_EditIsiDraft').modal({backdrop: 'static', keyboard: false});

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val(); //default
            $("#IdProjectDefault_FormEditDraft").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); //default
            $("#IdDraftHd_FormEditDraft").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormEditDraft").val(IdTrRapHd_SetupDraftView);

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormEditDraft").val(IdTaskHd_SetupDraftView);

            //teel
            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormEditDraft").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormEditDraft").val(NmProject_SetupDraftView).attr("readonly", "readonly");


            //kontnt
            var KdPekerjaanDraftDt_View_1 = $("#KdPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#KdPekerjaanDraftDt_FormEditDraft").val(KdPekerjaanDraftDt_View_1);

            var NmPekerjaanDraftDt_View_1 = $("#NmPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#NmPekerjaanDraftDt_FormEditDraft").val(NmPekerjaanDraftDt_View_1);

            var IdDraftDt_View_1 = $("#IdDraftDt_View_1-" + IdDraftDt).val();
            $("#IdDraftDt_FormEditDraft").val(IdDraftDt_View_1).attr("readonly", "readonly");

            var IdMsSatuan_View = $("#IdMsSatuan_View-" + IdDraftDt).val();
            $("#IdMsSatuan_FormEditDraft").val(IdMsSatuan_View).select2();

            var VolumeDraftDt_View = $("#VolumeDraftDt_View-" + IdDraftDt).val();
            $("#VolumeDraftDt_FormEditDraft").val(VolumeDraftDt_View);

            var TypePekerjaan_View = $("#TypePekerjaan_View-" + IdDraftDt).val();
            $("#TypePekerjaan_FormEditDraft").val(TypePekerjaan_View);

            

            var UraianDraftDt_View = $("#UraianDraftDt_View-" + IdDraftDt).val();
            $("#UraianDraftDt_FormEdit").summernote("code", UraianDraftDt_View);

            var UrutanDraft_View = $("#UrutanDraft_View-" + IdDraftDt).val();
            $("#UrutanDraft_FormEditDraft").val(UrutanDraft_View);


        }
    </script>

<!-- Rubah Volume-->
    <script>
        function RubahVol(IdDraftDt){
            $("#PesanError_RubahVol, #BtnReset_RubahVol, #Loading_RubahVol").hide();
            $("#ModalTitle_RubahVol").html("Rubah Vol Berdasarkan Hitungan Lapangan");
            $('#Form_RubahVol').modal({backdrop: 'static', keyboard: false});

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormRubahVol").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_FormRubahVol").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            //task
            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormRubahVol").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");


            //detail
            var VolumeDraftDt_View = $("#VolumeDraftDt_View-" + IdDraftDt).val();
            $("#VolumeDraft_FormRubahVol").val(VolumeDraftDt_View).attr("readonly","readonly");

            var VolumeLap_View = $("#VolumeLap_View-" + IdDraftDt).val();
            $("#Vol_FormRubahVol").val(VolumeLap_View);

            var IdDraftDt_View_1 = $("#IdDraftDt_View_1-" + IdDraftDt).val();
            $("#IdDraftDt_FormRubahVol").val(IdDraftDt_View_1).attr("readonly","readonly");

            var KdPekerjaanDraftDt_View_1 = $("#KdPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#KdPekerjaan_FormRubahVol").val(KdPekerjaanDraftDt_View_1).attr("readonly","readonly");

            var NmPekerjaanDraftDt_View_1 = $("#NmPekerjaanDraftDt_View_1-" + IdDraftDt).val();
            $("#NmPekerjaan_FormRubahVol").val(NmPekerjaanDraftDt_View_1).attr("readonly","readonly");

            var IdMsSatuan_View = $("#IdMsSatuan_View-" + IdDraftDt).val();
            $("#IdMsSatuan_FormRubahVol").val(IdMsSatuan_View).attr("readonly","readonly");

            var IdMsSatuan_View = $("#IdMsSatuan_View-" + IdDraftDt).val();
            $("#IdMsSatuanRubah_FormRubahVol").val(IdMsSatuan_View).select2();





                                                    
        }
    </script>




