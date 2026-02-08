<?php
    //mengambil detail nama coa
        $q21 = mysqli_query($koneksi,"SELECT
                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_Tujuan,
                                        ms_coa_project_dt.KdMsCoaProjectHd AS KdMsCoaProjectHd_Tujuan
                                    FROM
                                        ms_coa_project_dt
                                    WHERE
                                        KdMsCoaProjectDt  = '".$KdMsCoaProjectDt_Tujuan."'
                                    ");
        $data_q21 = mysqli_fetch_array($q21);
        $NmMsCoaProjectDt_Tujuan = $data_q21['NmMsCoaProjectDt_Tujuan'];
        $KdMsCoaProjectHd_Tujuan = $data_q21['KdMsCoaProjectHd_Tujuan'];

     //USED BUDGET
        //prelim 1
            if($KdMsCoaProjectHd_Tujuan == 1){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS UsedBudget
                                                FROM
                                                    tr_prelim_request_dt,
                                                    ms_project_prelim
                                                WHERE
                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."' AND
                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                    ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                                    tr_prelim_request_dt.IdProject = '".$IdProject_FormPost."'
                                            ");
                
            }
        //material 2
            else if($KdMsCoaProjectHd_Tujuan == 2){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_po_dt.Subtotal) AS UsedBudget
                                                FROM
                                                    tr_po_dt,
                                                    ms_inventory_barang,
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                    ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                                    tr_po_hd.IdPoHd  = tr_po_dt.IdPoHd AND
                                                    tr_po_hd.IdProject = '".$IdProject_FormPost."' AND
                                                    tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."'
                                            ");
                
            }

        //subkon 3
            else if($KdMsCoaProjectHd_Tujuan == 3){     
                $q1 = mysqli_query($koneksi,"SELECT
                                                    SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedBudget
                                                FROM
                                                    tr_spk_subkon_dt,
                                                    tr_spk_subkon_hd
                                                WHERE
                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                                    tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                    tr_spk_subkon_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."' AND
                                                    tr_spk_subkon_hd.IdProject = '".$IdProject_FormPost."' 
                                            ");
            }
            
        //Upah 4
        else if($KdMsCoaProjectHd_Tujuan == 4){     
            $q1 = mysqli_query($koneksi,"SELECT
                                                SUM(tr_spk_upah_dt.Subtotal) AS UsedBudget
                                            FROM
                                                tr_spk_upah_dt,
                                                tr_spk_upah_hd
                                            WHERE
                                                tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                                tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd_FormPost."'  AND
                                                tr_spk_upah_hd.IdProject = '".$IdProject_FormPost."' AND
                                                tr_spk_upah_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."' AND
                                                tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."'
                                        ");
        }

        //ALat 5
        else if($KdMsCoaProjectHd_Tujuan == 5){    
            /*
            $q1 = mysqli_query($koneksi,"SELECT
                                                SUM(tr_spk_alat_dt.Subtotal) AS UsedBudget
                                            FROM
                                                tr_spk_alat_dt,
                                                tr_spk_alat_hd
                                            WHERE
                                                tr_spk_alat_dt.IdSpkAlatHd = tr_spk_alat_hd.IdSpkAlatHd AND
                                                tr_spk_alat_dt.IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                tr_spk_alat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                                tr_spk_alat_hd.IdProject = '".$IdProject_FormPost."' AND
                                                tr_spk_alat_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."'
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
                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                            tr_spk_alatbeli_hd.IdProject = '".$IdProject_FormPost."' AND
                                            tr_spk_alatbeli_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_Tujuan."'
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
                                                tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."' AND
                                                tr_spk_finalsewaalat_hd.IdProject = '".$IdProject_FormPost."' 
                                        "); 
        }


        
       
        
        if($KdMsCoaProjectHd_Tujuan == 5){
            $data_q1_beli = mysqli_fetch_array($q1_beli);
            $UsedBudgetBeli_PostTujuan = $data_q1_beli['UsedBudget_beli'];
            
            $data_q1_Sewa = mysqli_fetch_array($q1_sewa);
            $UsedBudgetSewa_PostTujuan = $data_q1_Sewa['UsedBudget_sewa'];
            
            $UsedBudgetCek = $UsedBudgetBeli_PostTujuan + $UsedBudgetSewa_PostTujuan;
            
        }
        else {
            $data_q1 = mysqli_fetch_array($q1);
             $UsedBudgetCek = $data_q1['UsedBudget'];
        }
        
        

        if($UsedBudgetCek == ''){
            $UsedBudget_Tujuan = 0;
        }
        else{
            $UsedBudget_Tujuan = $UsedBudgetCek;
        }

?>
            
            <div class="row">
                <div class="col-sm">
                    <div class="card card-success">
                        <div class="card-header" style="padding: 0.3rem;">
                            BUDGET TUJUAN
                        </div>
                        <div class="card-body border border-success">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <?php echo $NmMsCoaProjectHd_Tujuan_FormPost; ?><br>
                                        <?php echo $KdMsCoaProjectDt_Tujuan; ?> - <?php echo $NmMsCoaProjectDt_Tujuan; ?>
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
                                                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."'  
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
                                                    <p class="text-xl">Konversi Masuk</p>
                                                </th>
                                                <th class="text-right">
                                                    <?php echo number_format($TotalBudget,0,',','.'); ?><br>
                                                    <?php echo number_format($UsedBudget_Tujuan,0,',','.'); ?><br>
                                                    <?php echo number_format($TotalBudget-$UsedBudget_Tujuan,0,',','.'); ?><br>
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
                <div class="col-sm">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="CheckDulu_FormPost" value="true" required>
                                <label class="form-check-label" for="CheckDulu_FormPost">
                                    <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning">Data yang sudah Diposting/Diapprove/Dihapus tidak dapat di rubah kembali</quote>
                                </label>
                        </div>
                    </div>
                </div>
            </div>

