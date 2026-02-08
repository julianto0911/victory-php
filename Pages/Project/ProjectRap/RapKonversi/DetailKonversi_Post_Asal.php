<?php
    //mengambil detail nama coa
        $q2 = mysqli_query($koneksi,"SELECT
                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_Asal,
                                        ms_coa_project_dt.KdMsCoaProjectHd AS KdMsCoaProjectHd_Asal
                                    FROM
                                        ms_coa_project_dt
                                    WHERE
                                        KdMsCoaProjectDt  = '".$KdMsCoaProjectDt_Asal."'
                                    ");
        $data_q2 = mysqli_fetch_array($q2);
        $NmMsCoaProjectDt_Asal = $data_q2['NmMsCoaProjectDt_Asal'];
        $KdMsCoaProjectHd_Asal = $data_q2['KdMsCoaProjectHd_Asal'];

     //USED BUDGET
        //prelim 1
            if($KdMsCoaProjectHd_Asal == 1){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS UsedBudget
                                                FROM
                                                    tr_prelim_request_dt,
                                                    ms_project_prelim
                                                WHERE
                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."' AND
                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                    ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."' AND
                                                    tr_prelim_request_dt.IdProject = '".$IdProject_FormPost."'
                                            ");
                
            }
        //material 2
            else if($KdMsCoaProjectHd_Asal == 2){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_po_dt.Subtotal) AS UsedBudget
                                                FROM
                                                    tr_po_dt,
                                                    ms_inventory_barang,
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                    ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."' AND
                                                    tr_po_hd.IdPoHd  = tr_po_dt.IdPoHd AND
                                                    tr_po_hd.IdProject = '".$IdProject_FormPost."' AND
                                                    tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."'
                                            ");
                
            }

        //subkon 3
            else if($KdMsCoaProjectHd_Asal == 3){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedBudget
                                                FROM
                                                    tr_spk_subkon_dt,
                                                    tr_spk_subkon_hd
                                                WHERE
                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_Asal."' AND
                                                    tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                    tr_spk_subkon_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."' AND
                                                    tr_spk_subkon_hd.IdProject = '".$IdProject_FormPost."' 
                                            ");
            }
            
        //Upah 4
        else if($KdMsCoaProjectHd_Asal == 4){     
            $q1 = mysqli_query($koneksi,"SELECT
                                                SUM(tr_spk_upah_dt.Subtotal) AS UsedBudget
                                            FROM
                                                tr_spk_upah_dt,
                                                tr_spk_upah_hd
                                            WHERE
                                                tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                                tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd_FormPost."'  AND
                                                tr_spk_upah_hd.IdProject = '".$IdProject_FormPost."' AND
                                                tr_spk_upah_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."' AND
                                                tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."'
                                        ");
        }

        //ALat 5
        else if($KdMsCoaProjectHd_Asal == 5){     
            /*
            $q1 = mysqli_query($koneksi,"SELECT
                                                SUM(tr_spk_alat_dt.Subtotal) AS UsedBudget
                                            FROM
                                                tr_spk_alat_dt,
                                                tr_spk_alat_hd
                                            WHERE
                                                tr_spk_alat_dt.IdSpkAlatHd = tr_spk_alat_hd.IdSpkAlatHd AND
                                                tr_spk_alat_dt.IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                tr_spk_alat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."' AND
                                                tr_spk_alat_hd.IdProject = '".$IdProject_FormPost."' AND
                                                tr_spk_alat_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."'
                                        ");
            */
            //beli
            $q1_beli = mysqli_query($koneksi,"SELECT
                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS UsedBudget_beli
                                        FROM
                                            tr_spk_alatbeli_dt,
                                            tr_spk_alatbeli_hd
                                        WHERE
                                            tr_spk_alatbeli_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                            tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."' AND
                                            tr_spk_alatbeli_hd.IdProject = '".$IdProject_FormPost."' AND
                                            tr_spk_alatbeli_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Asal."'
                                    ");
                                    
            //sewa
            $q1_sewa = mysqli_query($koneksi,"SELECT
                                                SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS UsedBudget_sewa
                                            FROM
                                                tr_spk_finalsewaalat_dt,
                                                tr_spk_finalsewaalat_hd
                                            WHERE
                                                tr_spk_finalsewaalat_dt.IdSpkSewaHd = tr_spk_finalsewaalat_hd.IdSpkSewaHd AND
                                                tr_spk_finalsewaalat_hd.IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."' AND
                                                tr_spk_finalsewaalat_hd.IdProject = '".$IdProject_FormPost."' 
                                        ");  
                                        
                                        
        }


        
        
        
        if($KdMsCoaProjectHd_Asal == 5){
            $data_q1_beli = mysqli_fetch_array($q1_beli);
            $UsedBudgetBeli_PostAsal = $data_q1_beli['UsedBudget_beli'];
            
            $data_q1_Sewa = mysqli_fetch_array($q1_sewa);
            $UsedBudgetSewa_PostAsal = $data_q1_Sewa['UsedBudget_sewa'];
            
            $UsedBudgetCek = $UsedBudgetBeli_PostAsal + $UsedBudgetSewa_PostAsal;
            
        }
        else {
            $data_q1 = mysqli_fetch_array($q1);
            $UsedBudgetCek = $data_q1['UsedBudget'];
        }
        

        if($UsedBudgetCek == ''){
            $UsedBudget_Asal = 0;
        }
        else{
            $UsedBudget_Asal = $UsedBudgetCek;
        }

?>
            
            <div class="row">
                <div class="col-sm">
                    <div class="card card-danger">
                        <div class="card-header" style="padding: 0.3rem;">
                            BUDGET ASAL
                        </div>
                        <div class="card-body border border-danger">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <?php echo $NmMsCoaProjectHd_Asal_FormPost; ?><br>
                                        <?php echo $KdMsCoaProjectDt_Asal; ?> - <?php echo $NmMsCoaProjectDt_Asal; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm">
                                    <table class="table table-hover text-nowrap table-sm">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>COA</th>
                                                <th>Name</th>
                                                <th class="text-right">Budget</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                //mengambuil detail rap
                                                $no=1;
                                                $TotalBudget = 0; 
                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                IdTrRapDt,
                                                                                KdMsCoaProjectDt,
                                                                                NmRapDetail,
                                                                                SubtotalRapDetail
                                                                            FROM
                                                                                tr_project_rap_dt
                                                                            WHERE
                                                                                IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."'  
                                                                            ");
                                                while($data_q5 = mysqli_fetch_array($q5)){
                                                    $IdTrRapDt = $data_q5['IdTrRapDt'];
                                                    $KdMsCoaProjectDt = $data_q5['KdMsCoaProjectDt'];
                                                    $NmRapDetail = $data_q5['NmRapDetail'];
                                                    $SubtotalRapDetail = $data_q5['SubtotalRapDetail'];

                                                    $TotalBudget = $SubtotalRapDetail+$TotalBudget;
                                                    
                                                    
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $IdTrRapDt; ?></td>
                                                            <td><?php echo $KdMsCoaProjectDt; ?></td>
                                                            <td><?php echo $NmRapDetail; ?></td>
                                                            <td class="text-right"><?php echo number_format($SubtotalRapDetail,0,',','.'); ?></td>
                                                        </tr>
                                                    <?php
                                                    $no++;
                                                }

                                                
                                            ?>
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th colspan="3">
                                                    Total Budget<br>
                                                    Used Budget<br>
                                                    Available<br>
                                                    <p class="text-xl">Konversi Keluar</p>
                                                </th>
                                                <th class="text-right">
                                                    <?php echo number_format($TotalBudget,0,',','.'); ?><br>
                                                    <?php echo number_format($UsedBudget_Asal,0,',','.'); ?><br>
                                                    <?php echo number_format($TotalBudget-$UsedBudget_Asal,0,',','.'); ?><br>
                                                    <p class="text-xl">Rp. <?php echo number_format($NilaiKonversi,0,',','.'); ?></p>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm text-center">
                    <div class="form-group">
                        <i class="fa-solid fa-square-caret-down fa-3x text-warning"></i>
                    </div>
                </div>
            </div>