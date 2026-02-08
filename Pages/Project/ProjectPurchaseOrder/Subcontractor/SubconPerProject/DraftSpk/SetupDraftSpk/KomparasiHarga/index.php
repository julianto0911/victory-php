<?php
    //card header
            if($StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
                ?>
                    <div class="card card-outline card-primary collapsed-card">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Komparasi Harga</h3>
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
                            <h3 class="card-title text-sm">Komparasi Harga</h3>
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
                <i class="fa-solid fa-circle-info"></i> Semua harga dalam DPP. System akan grossup otomatis saat final SPK !
            </div>
            <div class="col-sm-2">
                <?php 
                    if(in_array('87_y',$ValidasiInput)){
                        if($StatusSubkonHd == 's'){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddVendor" data-toggle="modal" data-target="#Form_AddVendor"  onclick="AddVendor()">Add New Vendor</button>
                            <?php
                        }
                    }
                ?>
            </div>
        </div>

       

            <table class="table" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 30%;">REQUIREMENTS</th>
                        <th>OFFERS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <!-- table requirment -->
                        <td>
                            <table class="table table-hover border" style="width: 100%;">
                                <caption style="caption-side:top">&nbsp;</caption>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pekerjaan</th>
                                        <th class="text-right">Vol</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $No_Req = 1;
                                        $Gt_Install = 0;
                                        $Gt_Supply = 0;
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                        tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                        tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                        tr_spk_subkon_dt.UraianSubkonDt,
                                                                        tr_spk_subkon_dt.VolLap,
                                                                        tr_spk_subkon_dt.TypePekerjaan,
                                                                        ms_item_satuan.NmMsItemSat,
                                                                        tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                        tr_spk_subkon_dt.Urutan
                                                                    FROM
                                                                        tr_spk_subkon_dt,
                                                                        ms_item_satuan
                                                                    where
                                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                        tr_spk_subkon_dt.StatusSubkonDt = 'm' AND
                                                                        tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat
                                                                    order by
                                                                        tr_spk_subkon_dt.TypePekerjaan,
                                                                        tr_spk_subkon_dt.Urutan ASC
                                                                    ");
                                        while($data_q2 = mysqli_fetch_array($q2)){
                                            $IdDraftDt_Req = $data_q2['IdSpkSubkonDt'];
                                            $KdPekerjaanDraftDt_Req  = $data_q2['KdPekerjaanSubkonDt'];
                                            $NmPekerjaanDraftDt_Req =  $data_q2['NmPekerjaanSubkonDt'];
                                            $UraianDraftDt_Req  =  $data_q2['UraianSubkonDt'];

                                            $VolumeDraftDt  =  $data_q2['VolLap'];
                                            $NmMsItemSat =  $data_q2['NmMsItemSat'];

                                            
                                            $TypePekerjaan =  $data_q2['TypePekerjaan'];
                                            $KdMsCoaProjectDt =  $data_q2['KdMsCoaProjectDtSubkonDt'];

                                            $UrutanReq = $data_q2['Urutan'];

                   
                                            ?>
                                                <tr style="height: 150px;">
                                                    <td>
                                                        <?php echo $UrutanReq; ?><br>
                                                        <qupte class="text-muted small">#<?php echo $IdDraftDt_Req; ?></qupte>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if($TypePekerjaan == 'install'){
                                                                echo '<span class="badge badge-warning text-sm">'.strtoupper($TypePekerjaan).'</span>';
                                                            }
                                                            else if($TypePekerjaan == 'supply'){
                                                                echo '<span class="badge badge-success text-sm">'.strtoupper($TypePekerjaan).'</span>';
                                                            }
                                                            else if($TypePekerjaan == 'all'){
                                                                $TypePekerjaanKata = 'ALL IN';
                                                                echo '<span class="badge badge-danger text-sm">'.strtoupper($TypePekerjaanKata).'</span>';
                                                            }
                                                        ?>
                                                        <br>
                                                        <quote class="text-bold"><?php echo $KdPekerjaanDraftDt_Req.' - '.$NmPekerjaanDraftDt_Req ; ?></quote><br>
                                                        <quote class="text-muted"><?php echo $UraianDraftDt_Req ; ?></quote>
                                                    </td>
                                                    <td class="text-right">
                                                        <br>
                                                        <?php echo number_format($VolumeDraftDt, 2, ',', '.'); ?><br>
                                                        <quote class="text-muted"><?php echo $NmMsItemSat;?></quote>
                                                    </td>
                                                </tr>
                                            <?php
                                            $No_Req++;
                                        }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">
                                            <!-- budget -->
                                            <?php
                                                if($IdTrRapHd != 'NoRap'){
                                                    ?>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <!-- table budgeting -->
                                                                
                                                                            <?php
                                                                                //mengabil detail rap
                                                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                                                ms_coa_project_dt.NmMsCoaProjectDt
                                                                                                            FROM
                                                                                                                ms_coa_project_dt
                                                                                                            where
                                                                                                                ms_coa_project_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' 
                                                                                                            ");
                                                                                $data_q5 = mysqli_fetch_array($q5);
                                                                                $NmMsCoaProjectDt = $data_q5['NmMsCoaProjectDt'];

                                                                                    
                                                                            ?>


                                                                                <table class="table table-hover border" style="width: 100%;">
                                                                                    <caption style="caption-side:top" class="text-white">Budget <?php echo $IdTrRapHd; ?></caption>
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th><?php echo $KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt; ?></th>
                                                                                            <th class="text-right">Vol</th>
                                                                                            <th class="text-right">Total</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php
                                                                                            $gt_budget = 0;
                                                                                            $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                            tr_project_rap_dt.IdTrRapDt,
                                                                                                                            tr_project_rap_dt.VolRapDetail,
                                                                                                                            tr_project_rap_dt.NmRapDetail,
                                                                                                                            tr_project_rap_dt.SubtotalRapDetail

                                                                                                                        FROM
                                                                                                                            tr_project_rap_dt
                                                                                                                        WHERE
                                                                                                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                                                            KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'                                                            
                                                                                                                        ");
                                                                                            while($data_q6 = mysqli_fetch_array($q6)){
                                                                                                $IdTrRapDt  = $data_q6['IdTrRapDt'];
                                                                                                $VolRapDetail  = $data_q6['VolRapDetail'];
                                                                                                $NmRapDetail  = $data_q6['NmRapDetail'];
                                                                                                $SubtotalRapDetail = $data_q6['SubtotalRapDetail'];

                                                                                                $gt_budget = $gt_budget + $SubtotalRapDetail;

                                                                                                ?>
                                                                                                    <tr>
                                                                                                        <td><i class="fa-solid fa-play text-warning"></i> <?php echo $NmRapDetail; ?></td>
                                                                                                        <td class="text-right"><?php echo number_format($VolRapDetail,0,',','.'); ?></td>
                                                                                                        <td class="text-right"><?php echo number_format($SubtotalRapDetail,0,',','.'); ?></td>
                                                                                                        
                                                                                                    </tr>
                                                                                                <?php
                                                                                            }

                                                                                            //mengambil userd buded
                                                                                            //===> Subkon
                                                                                                $q7 = mysqli_query($koneksi,"SELECT
                                                                                                                                SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS TotalUsedBudget
                                                                                                                            FROM
                                                                                                                                tr_spk_subkon_hd,
                                                                                                                                tr_spk_subkon_dt
                                                                                                                            WHERE
                                                                                                                                tr_spk_subkon_hd.IdSpkSubkonHd  = tr_spk_subkon_dt.IdSpkSubkonHd and
                                                                                                                                tr_spk_subkon_hd.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                                                                tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                                                                                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt."'
                                                                                                                            ");
                                                                                                $data_q7 = mysqli_fetch_array($q7);
                                                                                                $TotalUsedBudget = $data_q7['TotalUsedBudget'];
                                                                                            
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
                                                                                                                                        tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                                                                                                                ");
                                                                                                $Data_Mvb = mysqli_fetch_array($q3_Mvb);
                                                                                                $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];
                                                                                                
                                                                                            $AvaiBudget = $gt_budget - $TotalUsedBudget - $UsedBudget_Mvb;

                                                                                        ?>
                                                                                    </tbody>
                                                                                    <tfoot>
                                                                                        <tr>
                                                                                            <th colspan="2">Total Budget</th>
                                                                                            <th class="text-right"><?php echo number_format($gt_budget,0,',','.'); ?></th>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th colspan="2">Used</th>
                                                                                            <th class="text-right"><?php echo number_format($TotalUsedBudget,0,',','.'); ?></th>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th colspan="2">Available</th>
                                                                                            <th class="text-right"><?php echo number_format($AvaiBudget,0,',','.'); ?></th>
                                                                                        </tr>
                                                                                    </tfoot>
                                                                                </table>
                                                                        
                                                            </div>
                                                        </div>
                                                    <?php
                                                }
                                                else {
                                                    ?>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                Open Budget Project.
                                                            </div>
                                                        </div>
                                                    <?php
                                                }
                                            ?>
                                        </th>
                                        
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
               

                        <!-- table Penawaran -->
                        <td>                          
                            <?php                                
                                $NoPengenal = 1;
                                $NoVendor = 1;
                                $q3 = mysqli_query($koneksi,"SELECT 
                                                                ms_supplier.NmSupplier,
                                                                tr_subkon_komp_hd.IdWarna,
                                                                tr_subkon_komp_hd.IdSubkonKompHd,
                                                                tr_subkon_komp_hd.IdSupplier,
                                                                tr_subkon_komp_hd.StatusSubkonKompHd,
                                                                tr_subkon_komp_hd.KetSubkonKompHd
                                                            FROM
                                                                tr_subkon_komp_hd,
                                                                ms_supplier
                                                            WHERE
                                                                tr_subkon_komp_hd.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                tr_subkon_komp_hd.IdSupplier = ms_supplier.IdSupplier
                                                            ORDER BY
                                                                tr_subkon_komp_hd.IdSubkonKompHd ASC
                                                            ");

                                while($data_q3 = mysqli_fetch_array($q3)){
                                    $NmSupplier = $data_q3['NmSupplier'];
                                    $IdWarna = $data_q3['IdWarna'];
                                    $IdSubkonKompHd  = $data_q3['IdSubkonKompHd'];
                                    $IdSupplier = $data_q3['IdSupplier'];

                                    $StatusSubkonKompHd = $data_q3['StatusSubkonKompHd'];
                                    $KetSubkonKompHd = $data_q3['KetSubkonKompHd'];

                                    ?>
                                        
                                        <table class="table table-hover <?php echo $IdWarna; ?> border" style="width: 33%;" align="left">
                                            <caption style="caption-side:top" class="<?php echo $IdWarna; ?> text-center text-bold">
                                                <?php 
                                                    if($StatusSubkonKompHd == 'b'){
                                                        echo '<span class="badge badge-success text-xs fa-beat"> DIPILIH </span>';
                                                    }
                                                    echo '&nbsp; '.$NmSupplier; 

                                                ?>
                                            
                                            </caption>
                                            
                                            <thead>
                                                <tr class="text-right">
                                                    <th>DPP Satuan</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php
                                                    $Gt_Subtotal = 0;
                                                    $q4 = mysqli_query($koneksi,"SELECT
                                                                                    tr_subkon_komp_dt.IdSubkonKompDt,
                                                                                    tr_subkon_komp_dt.IdSpkSubkonDt as IdDraftDt_Komp,
                                                                                    tr_subkon_komp_dt.VolSubkonKompDt,
                                                                                    tr_subkon_komp_dt.HargaSubkonKompDt,
                                                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt AS KdPekerjaanDraftDtKompDt,
                                                                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt AS NmPekerjaanDraftDtKompDt,
                                                                                    tr_subkon_komp_hd.PersenGUPph,
                                                                                    tr_subkon_komp_hd.DocToPay
                                                                                FROM
                                                                                    tr_subkon_komp_dt,
                                                                                    tr_spk_subkon_dt,
                                                                                    tr_subkon_komp_hd
                                                                                WHERE
                                                                                    tr_subkon_komp_dt.IdSubkonKompHd = '".$IdSubkonKompHd."'  AND
                                                                                    tr_subkon_komp_dt.IdSpkSubkonDt  = tr_spk_subkon_dt.IdSpkSubkonDt  AND
                                                                                    tr_subkon_komp_hd.IdSubkonKompHd = tr_subkon_komp_dt.IdSubkonKompHd
                                                                                ORDER BY
                                                                                    tr_spk_subkon_dt.TypePekerjaan,
                                                                                    tr_spk_subkon_dt.Urutan  ASC                                                    
                                                                                ");

                                                    while($data_q4 = mysqli_fetch_array($q4)){
                                                        $IdSubkonKompDt = $data_q4['IdSubkonKompDt'];
                                                        $IdDraftDt_Komp = $data_q4['IdDraftDt_Komp'];
                                                        $VolSubkonKompDt = $data_q4['VolSubkonKompDt'];

                                                        $KdPekerjaanDraftDtKompDt = $data_q4['KdPekerjaanDraftDtKompDt']; 
                                                        $NmPekerjaanDraftDtKompDt = $data_q4['NmPekerjaanDraftDtKompDt']; 

                                                        $HargaSubkonKompDt = $data_q4['HargaSubkonKompDt'];

                                                        $Subtotal_Komp = $HargaSubkonKompDt * $VolSubkonKompDt;

                                                        $Gt_Subtotal = $Gt_Subtotal + $Subtotal_Komp;

                                                        $PersenGUPph = $data_q4['PersenGUPph'];
                                                        $DocToPay = $data_q4['DocToPay'];

                                                        


                                                        ?>
                                                            <tr style="height: 150px;" class="text-right">
                                                                <td>
                                                                    <?php
                                                                        //echo '#'.$IdDraftDt_Komp.'-';
                                                                        if($StatusSubkonHd == 's' and in_array('87_y',$ValidasiInput)){
                                                                            ?>
                                                                                <a data-toggle="modal" data-target="#Form_AddHargaSatuanInstall" onclick="AddHargaSatuanInstall(<?php echo $NoPengenal; ?>);" class="<?php echo $IdWarna; ?>"><b><em><ins><?php echo number_format($HargaSubkonKompDt,2,',','.'); ?></ins></em></b></a><br>
                                                                            <?php
                                                                        }
                                                                        else {
                                                                            echo number_format($HargaSubkonKompDt,2,',','.');
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo number_format($Subtotal_Komp,2,',','.'); ?>
                                                                </td>
                                                            </tr>

                                                            
                                                            <input type="text" value="<?php echo $IdDraftHd; ?>" id="IdDraftHd_Komp_View" readonly hidden>
                                                            <input type="number" value="<?php echo $IdSubkonKompDt; ?>" id="IdSubkonKompDt_View-<?php echo $NoPengenal; ?>" readonly hidden>
                                                            <input type="text" value="<?php echo $NmSupplier; ?>" id="NmSupplier_Komp_View-<?php echo $NoPengenal; ?>" readonly hidden>
                                                            <input type="text" value="<?php echo number_format($HargaSubkonKompDt,2,',','.'); ?>" id="HargaSubkonKompDt_Komp_View-<?php echo $NoPengenal; ?>" readonly hidden>
                                                            <input type="text" value="<?php echo $NmPekerjaanDraftDtKompDt; ?>" id="NmPekerjaanDraftDt_View-<?php echo $NoPengenal; ?>" readonly hidden>
                                                            <input type="text" value="<?php echo $KdPekerjaanDraftDtKompDt; ?>" id="KdPekerjaanDraftDt_View-<?php echo $NoPengenal; ?>" readonly hidden>
                                                            
                                                        
                                                        <?php
                                                        $NoPengenal++;
                                                    }
                                                ?>

                                                <!-- untuk choose vendor -->
                                                <input type="text" value="<?php echo $IdSubkonKompHd; ?>" id="IdSubkonKompHd_View-<?php echo $NoVendor; ?>" readonly hidden>
                                                <input type="text" value="<?php echo $NmSupplier; ?>" id="NmSupplierChoose_View-<?php echo $NoVendor; ?>" readonly hidden>
                                                <input type="text" value="<?php echo $IdSupplier; ?>" id="IdSupplierChoose_View-<?php echo $NoVendor; ?>" readonly hidden>

                                                <!-- gross up -->
                                                <input type="number" value="<?php echo $PersenGUPph; ?>" id="PersenGUPph_View-<?php echo $NoVendor; ?>" readonly hidden>
                                                <input type="number" value="<?php echo $DocToPay; ?>" id="DocToPay_View-<?php echo $NoVendor; ?>" readonly hidden>
                                            </body>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-left">TOTAL DPP</th>
                                                    <th class="text-right"><?php echo number_format($Gt_Subtotal,2,',','.'); ?></th>
                                                </tr>
                                                
                                                
                                                <!-- gross up -->
                                                <tr>
                                                    <td class="text-muted">
                                                        <br>
                                                        <?php
                                                            if(in_array('87_y',$ValidasiInput)){
                                                                if($StatusSubkonHd == 's'){
                                                                    echo '<br>';
                                                                }
                                                            }
                                                        ?>
                                                        Gross Up PPh
                                                    </td>
                                                    <td class="text-right">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php
                                                                    if(in_array('87_y',$ValidasiInput)){
                                                                        if($StatusSubkonHd == 's'){
                                                                            ?>
                                                                                <a data-toggle="modal" data-target="#Form_GrossUpPpn" onclick="GrossUpPpn(<?php echo $NoVendor; ?>);" class="btn btn-primary btn-xs col-sm-12">Edit</a>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div><br>
                                                        <?php
                                                            echo number_format($PersenGUPph,2,',','.').' %'; 
                                                        ?>
                                                    </td>
                                                </tr>
                                                

                                                <!-- payment term -->
                                                <tr style="height:200px;">
                                                    <td colspan="2">
                                                        <div class="row">
                                                            <div class="col-sm text-right">
                                                                <?php
                                                                    if(in_array('87_y',$ValidasiInput)){
                                                                        if($StatusSubkonHd == 's'){
                                                                            ?>
                                                                                <a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay(<?php echo $NoVendor; ?>);" class="btn btn-primary btn-xs col-sm-4">Add Term</a>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php
                                                                    $q8 = mysqli_query($koneksi,"SELECT
                                                                                                    TypePay,
                                                                                                    NmTerm,
                                                                                                    PersenPay,
                                                                                                    IdPayTerm
                                                                                                FROM
                                                                                                    tr_subkon_pay_term
                                                                                                WHERE
                                                                                                    IdSubkonKompHd = '".$IdSubkonKompHd."' AND
                                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                                    IdSupplier = '".$IdSupplier."' 
                                                                                                ORDER BY
                                                                                                    TypePay
                                                                                                ");
                                                                    $ada_q8 = mysqli_num_rows($q8);
                                                                    if($ada_q8 == 0){
                                                                        echo '<quote class="text-muted">No Data Payment term recorded</quote>';
                                                                    }
                                                                    else {
                                                                        while($data_q8 = mysqli_fetch_assoc($q8)){
                                                                            $TypePay = $data_q8['TypePay'];
                                                                            $NmTerm = $data_q8['NmTerm'];
                                                                            $PersenPay = $data_q8['PersenPay'];

                                                                            if($TypePay == 'a'){
                                                                                $TypePayKata = 'Down Payment'; 
                                                                            }
                                                                            else if($TypePay == 'b'){
                                                                                $TypePayKata = 'Progress'; 
                                                                            }
                                                                            else if($TypePay == 'c'){
                                                                                $TypePayKata = 'Retensi'; 
                                                                            }

                                                                            $IdPayTerm = $data_q8['IdPayTerm'];


                                                                            ?>
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            <qoute class="text-muted"><?php echo $TypePayKata; ?></qoute>
                                                                                            
                                                                                            <br>
                                                                                            <i><?php echo $NmTerm; ?></i>
                                                                                        </div>
                                                                                        <div class="col-sm text-right">
                                                                                            <qoute class="text-muted"><?php echo $PersenPay; ?> %</qoute><br>
                                                                                            <?php 
                                                                                                if($StatusSubkonHd == 's' and in_array('87_y',$ValidasiInput)){
                                                                                                    ?>
                                                                                                        <a data-toggle="modal" data-target="#Form_DelTerm" onclick="DelTerm(<?php echo $IdPayTerm; ?>);" class="text-danger"><u>Del</u></a>
                                                                                                    <?php
                                                                                                }
                                                                                            ?>
                                                                                        </div>
                                                                                    </div>

                                                                                    <input type="number" id="IdPayTerm_view-<?php echo $IdPayTerm; ?>" value="<?php echo $IdPayTerm; ?>" hidden readonly>
                                                                                    <input type="text" id="NmSupplier_view-<?php echo $IdPayTerm; ?>" value="<?php echo $NmSupplier; ?>" hidden readonly>
                                                                                    <input type="text" id="TypePay_view-<?php echo $IdPayTerm; ?>" value="<?php echo $TypePay; ?>" hidden readonly>
                                                                                    <input type="text" id="NmTerm_view-<?php echo $IdPayTerm; ?>" value="<?php echo $NmTerm; ?>" hidden readonly>
                                                                                    <input type="number" id="PersenPay_view-<?php echo $IdPayTerm; ?>" value="<?php echo $PersenPay; ?>" hidden readonly>
                                                                            <?php
                                                                        }
                                                                        
                                                                    }

                                                                    


                                                                ?>
                                                            </div>
                                                            <!-- del Termn -->
                                                                <script>
                                                                    function DelTerm(IdPayTerm) {
                                                                        $("#PesanError_DelTerm, #BtnReset_DelTerm, #Loading_DelTerm").hide();
                                                                        $("#ModalTitle_DelTerm").html("Delete Payment Term");
                                                                        $('#Form_DelTerm').modal({
                                                                            backdrop: 'static',
                                                                            keyboard: false
                                                                        });


                                                                        //default
                                                                        var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
                                                                        $("#IdProjectDefault_FormDelTerm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                                                                                
                                                                        var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
                                                                        $("#IdDraftHd_FormDelTerm").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

                                                                        var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
                                                                        $("#IdTrRapHd_FormDelTerm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

                                                                        var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
                                                                        $("#IdTaskHd_FormDelTerm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

                                                                        //konent
                                                                        var IdPayTerm_view = $("#IdPayTerm_view-" + IdPayTerm).val();
                                                                        $("#IdPayTerm_FormDelTerm").val(IdPayTerm_view).attr("readonly","readonly");

                                                                        var NmSupplier_view = $("#NmSupplier_view-" + IdPayTerm).val();
                                                                        $("#NmSupplier_FormDelTerm").val(NmSupplier_view).attr("readonly","readonly");

                                                                        var TypePay_view = $("#TypePay_view-" + IdPayTerm).val();
                                                                        $("#TypePay_FormDelTerm").val(TypePay_view).attr("readonly","readonly");

                                                                        var NmTerm_view = $("#NmTerm_view-" + IdPayTerm).val();
                                                                        $("#NmTerm_FormDelTerm").val(NmTerm_view).attr("readonly","readonly");

                                                                        var PersenPay_view = $("#PersenPay_view-" + IdPayTerm).val();
                                                                        $("#PersenPay_FormDelTerm").val(PersenPay_view).attr("readonly","readonly");

                                                                        
                                                                        
                                                                    }
                                                                </script>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- pay To Doc -->
                                                <tr>
                                                    <td class="text-muted">
                                                        <br>
                                                        <?php
                                                            if($StatusSubkonHd == 's'){
                                                                echo '<br>';
                                                            }
                                                        ?>
                                                        Reveived Document To Pay
                                                    </td>
                                                    <td class="text-right">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php
                                                                    if(in_array('87_y',$ValidasiInput)){
                                                                        if($StatusSubkonHd == 's'){
                                                                            ?>
                                                                                <a data-toggle="modal" data-target="#Form_DocToPay" onclick="DocToPay(<?php echo $NoVendor; ?>);" class="btn btn-primary btn-xs col-sm-12">Edit</a>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div><br>
                                                        <?php
                                                            echo number_format($DocToPay,0,',','.').' Hari'; 
                                                        ?>
                                                    </td>
                                                </tr>


                                                <!-- Keterangan -->
                                                <tr>
                                                    <td colspan="2" >
                                                        <i><?php echo $KetSubkonKompHd; ?></i>
                                                    </td>
                                                </tr>

                                                <!-- button option -->
                                                <tr>
                                                    <th class="text-center" colspan="2">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php
                                                                    if($StatusSubkonHd == 's'){
                                                                        if(in_array('87_y',$ValidasiInput)){
                                                                            ?>
                                                                                <div class="row">
                                                                                    <a data-toggle="modal" data-target="#Form_DeleteVendor" onclick="DeleteVendor(<?php echo $NoVendor; ?>);" class="btn btn-danger btn-xs col-sm">Delete Vendor</a>
                                                                                </div>
                                                                            <?php
                                                                        }
                                                                        
                                                                    }
                                                                    else if($StatusSubkonHd == 't'){
                                                                        if(in_array('89_y',$ValidasiInput)){
                                                                            if($StatusSubkonKompHd == 'a'){
                                                                                ?>
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            <a data-toggle="modal" data-target="#Form_ChooseVendor" onclick="ChooseVendor(<?php echo $NoVendor; ?>);" class="btn btn-primary btn-xs col-sm">Pilih Vendor</a>
                                                                                        </div>
                                                                                    
                                                                               <?php
                                                                            }
                                                                            else if($StatusSubkonKompHd == 'b'){
                                                                                ?>
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            <a data-toggle="modal" data-target="#Form_UnChooseVendor" onclick="UnChooseVendor(<?php echo $NoVendor; ?>);" class="btn btn-danger btn-xs col-sm">Batalkan</a>
                                                                                        </div>
                                                                                   
                                                                                <?php
                                                                            }
                                                                            if($StatusSubkonKompHd == 'a'){
                                                                                ?>
                                                                                    <div class="col-sm">
                                                                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/DraftKomarasiPdf.php?Filter1=<?php echo $IdSubkonKompHd; ?>&Filter2=<?php echo $NmSupplier; ?>" class="btn btn-outline-danger btn-xs col-sm" target="_blank"  ><i class="fa-solid fa-file-pdf"></i> Download</a>
                                                                                    </div>
                                                                                </div>
                                                                                <?php
                                                                            }
                                                                        }
                                                                    } 
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                </tr>


                                            </tfoot>
                                        </table>

                                        <!-- ADD HARGA SATUAN install-->
                                            <script>
                                                function AddHargaSatuanInstall(NoPengenal) {
                                                    $("#PesanError_AddHargaSatuanInstall, #BtnReset_AddHargaSatuanInstall, #Loading_AddHargaSatuanInstall").hide();
                                                    $("#ModalTitle_AddHargaSatuanInstall").html("Update Harga Satuan Install");
                                                    $('#Form_AddHargaSatuanInstall').modal({
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    });

                                                    //default
                                                    var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
                                                    $("#IdProjectDefault_Komparasi_AddHargaSatuanInstallForm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");

                                                    var IdDraftHd_Komp_View = $("#IdDraftHd_Komp_View").val();
                                                    $("#IdDraftHd_Komp_AddHargaSatuanInstallForm").val(IdDraftHd_Komp_View).attr("readonly","readonly");

                                                    var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
                                                    $("#IdTrRapHd_AddHargaSatuanInstallForm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

                                                    var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
                                                    $("#IdTaskHd_AddHargaSatuanInstallForm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");


                                                    //detail
                                                    var IdSubkonKompDt_View = $("#IdSubkonKompDt_View-" + NoPengenal).val();
                                                    $("#IdSubkonKompDt_AddHargaSatuanInstallForm").val(IdSubkonKompDt_View).attr("readonly","readonly");
                                                    
                                                    var NmSupplier_Komp_View = $("#NmSupplier_Komp_View-" + NoPengenal).val();
                                                    $("#NmSupplier_Komp_AddHargaSatuanInstallForm").val(NmSupplier_Komp_View).attr("readonly","readonly");

                                                    var HargaSubkonKompDt_Komp_View = $("#HargaSubkonKompDt_Komp_View-" + NoPengenal).val();
                                                    $("#Harga_Komp_AddHargaSatuanInstallForm").val(HargaSubkonKompDt_Komp_View);

                                                    var NmPekerjaanDraftDt_View = $("#NmPekerjaanDraftDt_View-" + NoPengenal).val();
                                                    $("#NmPekerjaanDraftDt_AddHargaSatuanInstallForm").val(NmPekerjaanDraftDt_View).attr("readonly","readonly");

                                                    var KdPekerjaanDraftDt_View = $("#KdPekerjaanDraftDt_View-" + NoPengenal).val();
                                                    $("#KdPekerjaanDraftDt_AddHargaSatuanInstallForm").val(KdPekerjaanDraftDt_View).attr("readonly","readonly");
                                                }
                                            </script>

                                        <!-- ADD Gross up Install -->
                                            <script>
                                                function GrossUpPpn(NoVendor) {
                                                    $("#PesanError_GrossUpPpn, #BtnReset_GrossUpPpn, #Loading_GrossUpPpn").hide();
                                                    $("#ModalTitle_GrossUpPpn").html("Gross Up PPN");
                                                    $('#Form_GrossUpPpn').modal({
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    });


                                                    //default
                                                    var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
                                                    $("#IdProjectDefault_FormGUPpn").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                                                            
                                                    var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
                                                    $("#IdDraftHd_FormGUPpn").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

                                                    var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
                                                    $("#IdTrRapHd_FormGUPpn").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

                                                    var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
                                                    $("#IdTaskHd_FormGUPpn").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

                                                    //Content
                                                    var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-" + NoVendor).val();
                                                    $("#IdSubkonKompHd_FormGUPpn").val(IdSubkonKompHd_View).attr("readonly","readonly");

                                                    var NmSupplierChoose_View = $("#NmSupplierChoose_View-" + NoVendor).val();
                                                    $("#NmSupplierChoose_FormGUPpn").val(NmSupplierChoose_View).attr("readonly","readonly");

                                                    var IdSupplierChoose_View = $("#IdSupplierChoose_View-" + NoVendor).val();
                                                    $("#IdSupplierChoose_FormGUPpn").val(IdSupplierChoose_View).attr("readonly","readonly");

                                                    //nilai
                                                    var PersenGUPph_View = $("#PersenGUPph_View-" + NoVendor).val();
                                                    $("#PersenGUPph_FormGUPpn").val(PersenGUPph_View);
                                   
                                                }
                                            </script>

                                        <!-- Edit doc to pay -->
                                            <script>
                                                function DocToPay(NoVendor) {
                                                    $("#PesanError_DocToPay, #BtnReset_DocToPay, #Loading_DocToPay").hide();
                                                    $("#ModalTitle_DocToPay").html("Receive Document to pay");
                                                    $('#Form_DocToPay').modal({
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    });


                                                    //default
                                                    var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
                                                    $("#IdProjectDefault_FormDocToPay").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                                                            
                                                    var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
                                                    $("#IdDraftHd_FormDocToPay").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

                                                    var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
                                                    $("#IdTrRapHd_FormDocToPay").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

                                                    var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
                                                    $("#IdTaskHd_FormDocToPay").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

                                                    //Content
                                                    var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-" + NoVendor).val();
                                                    $("#IdSubkonKompHd_FormDocToPay").val(IdSubkonKompHd_View).attr("readonly","readonly");

                                                    var NmSupplierChoose_View = $("#NmSupplierChoose_View-" + NoVendor).val();
                                                    $("#NmSupplierChoose_FormDocToPay").val(NmSupplierChoose_View).attr("readonly","readonly");

                                                    var IdSupplierChoose_View = $("#IdSupplierChoose_View-" + NoVendor).val();
                                                    $("#IdSupplierChoose_FormDocToPay").val(IdSupplierChoose_View).attr("readonly","readonly");

                                                    //nilai
                                                    var DocToPay_View = $("#DocToPay_View-" + NoVendor).val();
                                                    $("#DocToPay_FormDocToPay").val(DocToPay_View);
                                   
                                                }
                                            </script>


                                        

                                         
                                        
                                        
                                    <?php
                                    $NoVendor++;
                                }

                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        


    </div>
</div>

<!-- ADD Vendor -->
    <script>
        function AddVendor() {
            $("#PesanError_AddVendor, #BtnReset_AddVendor, #Loading_AddVendor").hide();
            $("#ModalTitle_AddVendor").html("Add Vendor");
            $('#Form_AddVendor').modal({
                backdrop: 'static',
                keyboard: false
            });


            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_Komparasi_AddVendorForm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                    
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_Komparasi_Komparasi_AddVendorForm").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_AddVendorForm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_AddVendorForm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");
        }
    </script>

<!-- DELETE Vendor -->
    <script>
        function DeleteVendor(NoVendor) {
            $("#PesanError_DeleteVendor, #BtnReset_DeleteVendor, #Loading_DeleteVendor").hide();
            $("#ModalTitle_DeleteVendor").html("Delete Vendor");
            $('#Form_DeleteVendor').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_DelVendorForm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                    
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_DelVendorForm").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_DelVendorForm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_DelVendorForm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");


            //detail
            var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-"+NoVendor).val();
            $("#IdSukonKompHd_DelVendorForm").val(IdSubkonKompHd_View).attr("readonly","readonly");

            var NmSupplierChoose_View = $("#NmSupplierChoose_View-"+NoVendor).val();
            $("#NmSupplier_DelVendorForm").val(NmSupplierChoose_View).attr("readonly","readonly");

            var IdSupplierChoose_View = $("#IdSupplierChoose_View-"+NoVendor).val();
            $("#IdSupplier_DelVendorForm").val(IdSupplierChoose_View).attr("readonly","readonly");

        }
    </script>

<!-- choose vendor -->
    <script>
        function ChooseVendor(NoVendor) {
            $("#PesanError_ChooseVendor, #BtnReset_ChooseVendor, #Loading_ChooseVendor").hide();
            $("#ModalTitle_ChooseVendor").html("Penunjukan Vendor");
            $('#Form_ChooseVendor').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_Komparasi_ChooseVendorForm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                        
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_Komparasi_ChooseVendorForm").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_ChooseVendorForm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_ChooseVendorForm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

            //tele
            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_ChooseVendorForm").val(TelegramNotif_SetupDraftView).attr("readonly","readonly");

            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_ChooseVendorForm").val(NmProject_SetupDraftView).attr("readonly","readonly");


            //detail
            var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-"+NoVendor).val();
            $("#IdSukonKompHd_ChooseVendorForm").val(IdSubkonKompHd_View).attr("readonly","readonly");

            var NmSupplierChoose_View = $("#NmSupplierChoose_View-"+NoVendor).val();
            $("#NmSupplier_ChooseVendorForm").val(NmSupplierChoose_View).attr("readonly","readonly");

            var IdSupplierChoose_View = $("#IdSupplierChoose_View-"+NoVendor).val();
            $("#IdSupplier_ChooseVendorForm").val(IdSupplierChoose_View).attr("readonly","readonly");

            


        }
    </script>

<!-- Unchoose vendor -->
    <script>
        function UnChooseVendor(NoVendor) {
            $("#PesanError_UnChooseVendor, #BtnReset_UnChooseVendor, #Loading_UnChooseVendor").hide();
            $("#ModalTitle_UnChooseVendor").html("Pembatalan Pemilihan Vendor");
            $('#Form_UnChooseVendor').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_Komparasi_UnChooseVendorForm").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                        
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_Komparasi_UnChooseVendorForm").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_UnChooseVendorForm").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_UnChooseVendorForm").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

            //tele
            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_UnChooseVendorForm").val(TelegramNotif_SetupDraftView).attr("readonly","readonly");

            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_UnChooseVendorForm").val(NmProject_SetupDraftView).attr("readonly","readonly");


            //detail
            var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-"+NoVendor).val();
            $("#IdSukonKompHd_UnChooseVendorForm").val(IdSubkonKompHd_View).attr("readonly","readonly");

            var NmSupplierChoose_View = $("#NmSupplierChoose_View-"+NoVendor).val();
            $("#NmSupplier_UnChooseVendorForm").val(NmSupplierChoose_View).attr("readonly","readonly");

            var IdSupplierChoose_View = $("#IdSupplierChoose_View-"+NoVendor).val();
            $("#IdSupplier_UnChooseVendorForm").val(IdSupplierChoose_View).attr("readonly","readonly");


        }
    </script>

<!-- ADD Payment Termn -->
    <script>
        function AddPay(NoVendor) {
            $("#PesanError_AddPay, #BtnReset_AddPay, #Loading_AddPay").hide();
            $("#ModalTitle_AddPay").html("Add Payment Term");
            $('#Form_AddPay').modal({
                backdrop: 'static',
                keyboard: false
            });


            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormAddPay").val(IdProjectDefault_SetupDraftView).attr("readonly","readonly");
                    
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_FormAddPay").val(IdDraftHd_SetupDraftView).attr("readonly","readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormAddPay").val(IdTrRapHd_SetupDraftView).attr("readonly","readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormAddPay").val(IdTaskHd_SetupDraftView).attr("readonly","readonly");

            //konent
            var IdSubkonKompHd_View = $("#IdSubkonKompHd_View-" + NoVendor).val();
            $("#IdSubkonKompHd_FormAddPay").val(IdSubkonKompHd_View).attr("readonly","readonly");

            var NmSupplierChoose_View = $("#NmSupplierChoose_View-" + NoVendor).val();
            $("#NmSupplierChoose_FormAddPay").val(NmSupplierChoose_View).attr("readonly","readonly");

            var IdSupplierChoose_View = $("#IdSupplierChoose_View-" + NoVendor).val();
            $("#IdSupplierChoose_FormAddPay").val(IdSupplierChoose_View).attr("readonly","readonly");

            
        }
    </script>



