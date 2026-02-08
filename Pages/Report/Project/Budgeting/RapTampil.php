<?php
    if(isset($_POST['BttnSearchRap'])){
        
        include('Function/TglMysql_Vuk.php');

        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 
        $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 
        $KdMsCoaProjectHd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd'])); 

        //mengambil nama project
            $q1 = mysqli_query($koneksi,"SELECT
                                            tr_project.NmProject 
                                        FROM
                                            tr_project
                                        WHERE
                                            tr_project.IdProject = '".$IdProject."' 
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
                $NmProject = $data_q1['NmProject'];

        //mengambil coa
            if($KdMsCoaProjectHd == '%'){
                $FilterAccount_Kata = 'All Account';
            }
            else {
                $q2 = mysqli_query($koneksi,"SELECT
                                                ms_coa_project_hd.NmMsCoaProjectHd
                                            FROM
                                                ms_coa_project_hd
                                            WHERE
                                                ms_coa_project_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd."'       
                                            ");
                $data_q2 = mysqli_fetch_array($q2);
                $NmMsCoaProjectHd = $data_q2['NmMsCoaProjectHd'];

                $FilterAccount_Kata = $KdMsCoaProjectHd.' - '.$NmMsCoaProjectHd;

            }




        ?>

            <!-- FILTER INFO -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                FILTER : <br>
                                <div class="row">
                                    <div class="col-3">
                                        <li>Project
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo '#'.$IdProject.' - '.$NmProject; ?></li>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <li>Rap No
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $IdTrRapHd; ?></li>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <li>View Account Group
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $FilterAccount_Kata; ?></li>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <li>View Periode
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo 'From first record date until '.datetoindo(date("Y-m-d")); ?></li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- RESULT --> 
                <?php
                    $q3 = mysqli_query($koneksi,"SELECT
                                                    ms_coa_project_hd.NmMsCoaProjectHd,
                                                    ms_coa_project_hd.KdMsCoaProjectHd
                                                FROM
                                                    ms_coa_project_hd
                                                WHERE
                                                    ms_coa_project_hd.KdMsCoaProjectHd like '".$KdMsCoaProjectHd."'       
                                                ");
                    while($data_q3 = mysqli_fetch_array($q3)){
                        $KdMsCoaProjectHd_detail = $data_q3['KdMsCoaProjectHd'];
                        $NmMsCoaProjectHd = $data_q3['NmMsCoaProjectHd'];

                        ?>
                            <div class="card card-primary collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title"><?php echo $KdMsCoaProjectHd_detail.' - '.strtoupper($NmMsCoaProjectHd); ?></h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                       
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm">
                                            <?php
                                                
                                                if($KdMsCoaProjectHd_detail == '6'){
                                                    echo '<quote class="text-warning"><i class="fa-solid fa-triangle-exclamation"></i> WARNING : Used Budget staff project belum terrecord pada system.</quote><br><br>';
                                                }
                                            ?>
                                                                
                                            <table class="table table-bordered table-hover" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th class="col-1">No</th>
                                                        <th class="col-2">Account Code</th>
                                                        <th class="col-3">Account Name</th>
                                                        <th class="text-right col-2">Budget</th>
                                                        <th class="text-right col-2">Used</th>
                                                        <th class="text-right col-2">Available</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        //mengambil detail tiap header
                                                        $no = 1;
                                                        $Gt_Budget = 0;
                                                        $Gt_Used = 0;
                                                        $Gt_Avail = 0;

                                                        $q4 = mysqli_query($koneksi,"SELECT
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt,
                                                                                        ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget
                                                                                    FROM
                                                                                        tr_project_rap_dt,
                                                                                        ms_coa_project_dt
                                                                                    WHERE
                                                                                        tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                        ms_coa_project_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."'
                                                                                    GROUP BY
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                                                    ORDER BY
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                                                    ");
                                                        while($data_q4 = mysqli_fetch_array($q4)){
                                                            $KdMsCoaProjectDt = $data_q4['KdMsCoaProjectDt'];
                                                            $NmMsCoaProjectDt = $data_q4['NmMsCoaProjectDt'];

                                                            $TotalBudget = $data_q4['TotalBudget'];
                                                            $Gt_Budget = $Gt_Budget + $TotalBudget;

                                                            //mengambil total keluar
                                                            if($KdMsCoaProjectHd_detail == 1){
                                                                //prelim
                                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                                SUM(tr_prelim_request_dt.JumlahKeluar) AS TotalCredit
                                                                                            FROM
                                                                                                tr_prelim_request_dt,
                                                                                                ms_project_prelim
                                                                                            WHERE
                                                                                                tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                                                ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                tr_prelim_request_dt.IdProject = '".$IdProject."' AND
                                                                                                tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                                            ");
                                                                
                                                            }
                                                            if($KdMsCoaProjectHd_detail == 2){
                                                                //material PO
                                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                                SUM(tr_po_dt.Subtotal) AS TotalCredit
                                                                                            FROM
                                                                                                tr_po_dt,
                                                                                                ms_inventory_barang,
                                                                                                tr_po_hd
                                                                                            WHERE
                                                                                                tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                                ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                                                tr_po_hd.IdProject = '".$IdProject."' AND
                                                                                                tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                                            ");

                                                                //material Other Cost
                                                                $q5_1 = mysqli_query($koneksi,"SELECT
                                                                                                    SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakaiCostMaterial
                                                                                                FROM
                                                                                                    tr_po_cost_dt,
                                                                                                    tr_po_hd
                                                                                                where
                                                                                                    tr_po_cost_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                    tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                                                    tr_po_hd.IdProject = '".$IdProject."'
                                                                                            ");
                                                                $data_q5_1 = mysqli_fetch_array($q5_1);
                                                                $BudgetTerpakaiCostMaterial_dba = $data_q5_1['BudgetTerpakaiCostMaterial'];

                                                                if($BudgetTerpakaiCostMaterial_dba == ''){
                                                                    $BudgetTerpakaiCostMaterial = 0;
                                                                }
                                                                else {
                                                                    $BudgetTerpakaiCostMaterial = $BudgetTerpakaiCostMaterial_dba;
                                                                }

                                                            }
                                                            if($KdMsCoaProjectHd_detail == 3){
                                                                //subkon
                                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                                SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS TotalCredit
                                                                                            FROM
                                                                                                tr_spk_subkon_dt,
                                                                                                tr_spk_subkon_hd
                                                                                            WHERE
                                                                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt."' AND
                                                                                                tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                                                                                tr_spk_subkon_hd.IdProject = '".$IdProject."' AND
                                                                                                tr_spk_subkon_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                                            ");
                                                            }
                                                            if($KdMsCoaProjectHd_detail == 4){
                                                                //Upah Mandor
                                                                $q5 = mysqli_query($koneksi,"SELECT
                                                                                                SUM(tr_spk_upah_dt.Subtotal) AS TotalCredit
                                                                                            FROM
                                                                                                tr_spk_upah_dt,
                                                                                                tr_spk_upah_hd
                                                                                            WHERE
                                                                                                tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                                                                                tr_spk_upah_hd.IdProject = '".$IdProject."' AND
                                                                                                tr_spk_upah_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                                            ");
                                                            }
                                                            if($KdMsCoaProjectHd_detail == 5){
                                                                //Alat Sewa
                                                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                                                    SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalCredit
                                                                                                FROM
                                                                                                    tr_spk_finalsewaalat_dt,
                                                                                                    tr_spk_finalsewaalat_hd
                                                                                                WHERE
                                                                                                    tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                                                                                    tr_spk_finalsewaalat_hd.IdProject = '".$IdProject."'  AND
                                                                                                    tr_spk_finalsewaalat_hd.IdTrRapHd = '".$IdTrRapHd."' 
                                                                                                ");

                                                                //alat beli
                                                                    $q5_1 = mysqli_query($koneksi,"SELECT
                                                                                                        SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBeli
                                                                                                    FROM
                                                                                                        tr_spk_alatbeli_dt,
                                                                                                        tr_spk_alatbeli_hd
                                                                                                    WHERE
                                                                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                                                                                        tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                                        tr_spk_alatbeli_hd.IdProject = '".$IdProject."' AND
                                                                                                        tr_spk_alatbeli_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                                                ");
                                                                    $data_q5_1 = mysqli_fetch_array($q5_1);
                                                                    $TotalBeli_dba = $data_q5_1['TotalBeli'];

                                                                    if($TotalBeli_dba == ''){
                                                                        $BudgetTerpakaiBeli = 0;
                                                                    }
                                                                    else {
                                                                        $BudgetTerpakaiBeli = $TotalBeli_dba;
                                                                    }

                                                                //Alat cost
                                                                    $q5_2 = mysqli_query($koneksi,"SELECT
                                                                                                        SUM(tr_alat_cost_dt.JumlahKotor) AS BudgetTerpakaiCost
                                                                                                    FROM
                                                                                                        tr_alat_cost_dt,
                                                                                                        tr_spk_alatbeli_hd
                                                                                                    where
                                                                                                        tr_alat_cost_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                        tr_alat_cost_dt.IdSpkAlatbeliHd  = tr_spk_alatbeli_hd.IdSpkAlatbeliHd  AND
                                                                                                        tr_spk_alatbeli_hd.IdProject = '".$IdProject."' AND
                                                                                                        tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd."'
                                                                                                ");
                                                                    $data_q5_2 = mysqli_fetch_array($q5_2);
                                                                    $BudgetTerpakaiCost_dba = $data_q5_2['BudgetTerpakaiCost'];

                                                                    if($BudgetTerpakaiCost_dba == ''){
                                                                        $BudgetTerpakaiCost = 0;
                                                                    }
                                                                    else {
                                                                        $BudgetTerpakaiCost = $BudgetTerpakaiCost_dba;
                                                                    }

                                                                    //echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';
                                                                    //echo 'BudgetTerpakaiBeli = '.$BudgetTerpakaiBeli.'<br>';
                                                                    //echo 'BudgetTerpakaiCost = '.$BudgetTerpakaiCost.'<br>';



                                                            }
                                                            if($KdMsCoaProjectHd_detail == 6){
                                                                //Staff project
                                                                
                                                            }


                                                            $data_q5 = mysqli_fetch_array($q5);
                                                                //material ada other cost
                                                                    if($KdMsCoaProjectHd_detail == 2){
                                                                        $TotalCredit_Po = $data_q5['TotalCredit'];
                                                                        $TotalCredit = $TotalCredit_Po + $BudgetTerpakaiCostMaterial;
                                                                    }
                                                                    
                                                                    
                                                                    

                                                                //alat
                                                                    else if($KdMsCoaProjectHd_detail == 5){
                                                                        $TotalCredit_Po = $data_q5['TotalCredit'];
                                                                        $TotalCredit = $TotalCredit_Po + $BudgetTerpakaiBeli+ $BudgetTerpakaiCost;
    
                                                                        //echo 'TotalCredit_Po '.$TotalCredit_Po.'<br>';
                                                                    }
                                                                    else {
                                                                        $TotalCredit = $data_q5['TotalCredit'];
                                                                    }

                                                                $AvaiBudget = $TotalBudget - $TotalCredit;

                                                                $Gt_Used = $Gt_Used + $TotalCredit;
                                                                $Gt_Avail = $Gt_Avail + $AvaiBudget;
                                                                
                                                                //echo 'TotalCredit_Po = '.$TotalCredit_Po.'<br>';
                                                                    //echo 'BudgetTerpakaiCostMaterial = '.$BudgetTerpakaiCostMaterial.'<br>';
                                                                    //echo '$TotalCredit = '.$TotalCredit.'<br>';

                                                                

                                                            ?>
                                                    
                                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                                    <td><?php echo $no; ?></td>
                                                                    <td><?php echo $KdMsCoaProjectDt; ?></td>
                                                                    <td><?php echo $NmMsCoaProjectDt; ?></td>
                                                                    <td class="text-right"><?php echo number_format($TotalBudget,0,',','.'); ?></td>
                                                                    <td class="text-right"><?php echo number_format($TotalCredit,0,',','.'); ?></td>
                                                                    <td class="text-right"><?php echo number_format($AvaiBudget,0,',','.'); ?></td>
                                                                </tr>



                                                                <tr class="expandable-body">
                                                                    <td colspan="6" class="table-sm">
                                                                        <?php
                                                                            //mengabil detail transaksi
                                                                                if($KdMsCoaProjectHd_detail == 1){
                                                                                    //prelim
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                        tr_prelim_request_dt.JumlahKeluar AS JumlahKeluar,
                                                                                                                        tr_prelim_request_dt.IdMsPrelim AS KodeKeluar,
                                                                                                                        ms_project_prelim.NmMsPrelim AS NamaKeluar,
                                                                                                                        tr_prelim_request_dt.TglPrelimReq AS TglKeluar,
                                                                                                                        tr_prelim_request_dt.IdPrelimReqHd AS DocNo,
                                                                                                                        tr_prelim_request_dt.NmPenerima AS PayeeName
                                                                                                                    FROM
                                                                                                                        tr_prelim_request_dt,
                                                                                                                        ms_project_prelim
                                                                                                                    WHERE
                                                                                                                        tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' AND
                                                                                                                        tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                                                                        ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                                                                    ORDER BY
                                                                                                                        tr_prelim_request_dt.TglPrelimReq
                                                                                                                ");
                                                                                                            
                                                                                }
                                                                                if($KdMsCoaProjectHd_detail == 2){
                                                                                    //material PO
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                        tr_po_dt.Subtotal AS JumlahKeluar,
                                                                                                                        tr_po_dt.IdBarang AS KodeKeluar,
                                                                                                                        ms_inventory_barang.NmBarang AS NamaKeluar,
                                                                                                                        tr_po_hd.TglPoHd AS TglKeluar,
                                                                                                                        tr_po_dt.IdPoHd AS DocNo,
                                                                                                                        ms_supplier.NmSupplier AS PayeeName
                                                                                                                    FROM
                                                                                                                        tr_po_dt,
                                                                                                                        ms_inventory_barang,
                                                                                                                        tr_po_hd,
                                                                                                                        ms_supplier
                                                                                                                    WHERE
                                                                                                                        tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                                                                        tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' AND
                                                                                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                                                        ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                                        tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                                                        tr_po_hd.IdProject = '".$IdProject."' 
                                                                                                                    ORDER BY
                                                                                                                        tr_po_hd.TglPoHd
                                                                                                                ");

                                                                                }
                                                                                if($KdMsCoaProjectHd_detail == 3){
                                                                                    //subkon
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                        tr_spk_subkon_dt.AllTotalSubkonDt AS JumlahKeluar,
                                                                                                                        tr_spk_subkon_dt.KdPekerjaanSubkonDt AS KodeKeluar,
                                                                                                                        tr_spk_subkon_dt.NmPekerjaanSubkonDt AS NamaKeluar,
                                                                                                                        tr_spk_subkon_hd.TglSpkSubkonHd AS TglKeluar,
                                                                                                                        tr_spk_subkon_hd.IdSpkSubkonHd AS DocNo,
                                                                                                                        ms_supplier.NmSupplier AS PayeeName
                                                                                                                    FROM
                                                                                                                        tr_spk_subkon_dt,
                                                                                                                        tr_spk_subkon_hd,
                                                                                                                        ms_supplier
                                                                                                                    WHERE
                                                                                                                        tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                                                                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                                                        tr_spk_subkon_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' AND
                                                                                                                        tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt."'
                                                                                                                    ORDER BY
                                                                                                                        tr_spk_subkon_hd.TglSpkSubkonHd
                                                                                                                ");

                                                                                }
                                                                                if($KdMsCoaProjectHd_detail == 4){
                                                                                    //Mandor Borong
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                        tr_spk_upah_dt.Subtotal AS JumlahKeluar,
                                                                                                                        tr_spk_upah_dt.KdPekerjaan AS KodeKeluar,
                                                                                                                        tr_spk_upah_dt.NmPekerjaan AS NamaKeluar,
                                                                                                                        tr_spk_upah_hd.TglCreateSpkUpahHd AS TglKeluar,
                                                                                                                        tr_spk_upah_hd.IdSpkUpahHd AS DocNo,
                                                                                                                        ms_mandor.NmMandor AS PayeeName
                                                                                                                    FROM
                                                                                                                        tr_spk_upah_dt,
                                                                                                                        tr_spk_upah_hd,
                                                                                                                        ms_mandor
                                                                                                                    WHERE
                                                                                                                        tr_spk_upah_dt.IdSpkUpahHd  = tr_spk_upah_hd.IdSpkUpahHd  AND
                                                                                                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                                                                                                        tr_spk_upah_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' AND
                                                                                                                        tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                                                                    ORDER BY
                                                                                                                        tr_spk_upah_hd.TglCreateSpkUpahHd
                                                                                                                ");

                                                                                }
                                                                                if($KdMsCoaProjectHd_detail == 5){
                                                                                    //alat --> baru alat sewa
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                        tr_spk_finalsewaalat_dt.TotalDpp AS JumlahKeluar,
                                                                                                                        tr_spk_finalsewaalat_hd.IdMsAlat AS KodeKeluar,
                                                                                                                        ms_alat.NmMsAlat AS NamaKeluar,
                                                                                                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd AS TglKeluar,
                                                                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd AS DocNo,
                                                                                                                        ms_supplier.NmSupplier AS PayeeName
                                                                                                                    FROM
                                                                                                                        tr_spk_finalsewaalat_dt,
                                                                                                                        tr_spk_finalsewaalat_hd,
                                                                                                                        ms_alat,
                                                                                                                        ms_supplier
                                                                                                                    WHERE
                                                                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd  = tr_spk_finalsewaalat_dt.IdSpkSewaHd  AND
                                                                                                                        tr_spk_finalsewaalat_hd.IdMsAlat = ms_alat.IdMsAlat AND
                                                                                                                        tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                                                        tr_spk_finalsewaalat_hd.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                                                        tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                                                                    ORDER BY
                                                                                                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd
                                                                                                                ");

                                                                                }
                                                                                if($KdMsCoaProjectHd_detail == 6){
                                                                                    //staff proyek --> 
                                                                                    

                                                                                }


                                                                                $ada_q6 = mysqli_num_rows($q6);
                                                                               
                                                                                if($ada_q6 == 0){
                                                                                    echo '<p class="text-danger"><i class="fa-solid fa-circle-info"></i> No data for this account</p>';
                                                                                }
                                                                                else {
                                                                                    ?>
                                                                                        <p>
                                                                                            <table class="table table-bordered table-hover mx-auto" style="width: 90%;">
                                                                                                <thead>
                                                                                                    <tr class="bg-success">
                                                                                                        <th class="col-sm-1">No</th>
                                                                                                        <th class="col-sm-2">Date</th>
                                                                                                        <th class="col-sm-1">Code</th>
                                                                                                        <th class="col-sm-2">Name</th>
                                                                                                        <th class="col-sm-2">Payee</th>
                                                                                                        <th class="col-sm-2">Doc No</th>
                                                                                                        <th class="text-right col-sm-2">Amount</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <?php
                                                                                                        
                                                                                                        $NoDetail = 1;
                                                                                                        $Gt_JumlahKeluar = 0;
                                                                                                        while($data_q6 = mysqli_fetch_array($q6)){
                                                                                                            $TglKeluar = $data_q6['TglKeluar'];
                                                                                                            $KodeKeluar = $data_q6['KodeKeluar'];
                                                                                                            $NamaKeluar = $data_q6['NamaKeluar'];
                                                                                                            $JumlahKeluar  = $data_q6['JumlahKeluar']; //po
                                                                                                            $DocNo = $data_q6['DocNo'];
                                                                                                            $PayeeName =  $data_q6['PayeeName'];

                                                                                                            $Gt_JumlahKeluar = $Gt_JumlahKeluar + $JumlahKeluar;
                                                                                                          
                                                                                                            ?>
                                                                                                                <tr>
                                                                                                                    <td><?php echo $NoDetail; ?></td>
                                                                                                                    <td><?php echo datetoindo($TglKeluar); ?></td>
                                                                                                                    <td><?php echo $KodeKeluar; ?></td>
                                                                                                                    <td><?php echo $NamaKeluar; ?></td>
                                                                                                                    <td><?php echo $PayeeName; ?></td>
                                                                                                                    <td>
                                                                                                                        <?php 
                                                                                                                            if($KdMsCoaProjectHd_detail == 1){
                                                                                                                                ?>
                                                                                                                                    <a href="Pages/Project/ProjectPurchaseOrder/ProjectSide/Prelim/Report/ReportReim?<?php echo ('detail_1='.$DocNo.'&detail_2='.$IdProject); ?>" rel="noopener" target="_blank"><quote class="text-white"><?php echo $DocNo; ?></quote> <i class="fa-solid fa-download"></i></a> 
                                                                                                                                <?php
                                                                                                                            }
                                                                                                                            else if($KdMsCoaProjectHd_detail == 2){
                                                                                                                                ?>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/PoReportPrint?<?php echo ('detail_1='.$IdProject.'&detail_2=2&detail_3='.$DocNo); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $DocNo; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                <?php
                                                                                                                            }
                                                                                                                            else if($KdMsCoaProjectHd_detail == 3){
                                                                                                                                ?>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Report/PrintRealSpk?<?php echo ('detail_1='.$IdProject.'&detail_2='.$DocNo.'&detail_3=3&detail_4='.$NmProject); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $DocNo; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                <?php
                                                                                                                            }
                                                                                                                            else if($KdMsCoaProjectHd_detail == 4){
                                                                                                                                ?>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/ReportSpkUpah/PrintSpk?<?php echo ('detail_1='.$IdProject.'&detail_2=2&detail_3='.$DocNo.'&detail_4='.$NmProject); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $DocNo; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                <?php
                                                                                                                            }
                                                                                                                            else if($KdMsCoaProjectHd_detail == 5){
                                                                                                                                ?>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoSewaALat/Report/index?<?php echo ('detail_1='.$DocNo.'&detail_2='.$IdProject.'&detail_3=Rental'); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $DocNo; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                <?php
                                                                                                                            }




                                                                                                                        ?>
                                                                                                                        
                                                                                                                    </td>
                                                                                                                    <td class="text-right"><?php echo number_format($JumlahKeluar,0,',','.'); ?></td>
                                                                                                                </tr>
                                                                                                            <?php
                                                                                                            $NoDetail++;
                                                                                                        }
                                                                                                        
                                                                                                    ?>
                                                                                                </tbody>
                                                                                                <tfoot>
                                                                                                    <tr class="bg-secondary">
                                                                                                        <th colspan="6">TOTAL</th>
                                                                                                        <th class="text-right"><?php echo number_format($Gt_JumlahKeluar,0,',','.'); ?></th>
                                                                                                    </tr>
                                                                                                </tfoot>

                                                                                            </table>
                                                                                            
                                                                                        </p>
                                                                                    <?php

                                                                                    //mengambil other cost khusus untuk material
                                                                                        if($KdMsCoaProjectHd_detail == 2){
                                                                                            if($BudgetTerpakaiCostMaterial >0){
                                                                                                $NoCost = 1;
                                                                                                $Gt_JumlahKotor = 0;
                                                                                                $q7 = mysqli_query($koneksi,"SELECT
                                                                                                                            tr_po_cost_dt.IdPoCostDt,
                                                                                                                            ms_general_cost.NmGeneralCost,
                                                                                                                            tr_po_hd.TglPoHd AS TglPoCost,
                                                                                                                            tr_po_cost_dt.IdGeneralCost,
                                                                                                                            ms_supplier.NmSupplier AS NmSupplierCost,
                                                                                                                            tr_po_hd.IdPoHd AS IdPoHdCost,
                                                                                                                            tr_po_cost_dt.JumlahKotor AS JumlahKotorCost
                                                                                                                        FROM
                                                                                                                            tr_po_cost_dt,
                                                                                                                            ms_coa_project_dt,
                                                                                                                            ms_general_cost,
                                                                                                                            tr_po_hd,
                                                                                                                            ms_supplier
                                                                                                                        WHERE
                                                                                                                            tr_po_cost_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' and
                                                                                                                            ms_general_cost.IdGeneralCost = tr_po_cost_dt.IdGeneralCost AND
                                                                                                                            tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                                                                            tr_po_hd.IdProject = '".$IdProject."' AND
                                                                                                                            tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                                                            tr_po_cost_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                                                                        ");

                                                                                                ?>
                                                                                                        <i class="text-warning">&nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; Other Costs</i>
                                                                                                        <table class="table table-bordered table-hover mx-auto" style="width: 90%;">
                                                                                                            <thead>
                                                                                                                <tr class="bg-success">
                                                                                                                    <th class="col-sm-1">No</th>
                                                                                                                    <th class="col-sm-2">Date</th>
                                                                                                                    <th class="col-sm-1">Code</th>
                                                                                                                    <th class="col-sm-2">Name</th>
                                                                                                                    <th class="col-sm-2">Payee</th>
                                                                                                                    <th class="col-sm-2">Doc No</th>
                                                                                                                    <th class="text-right col-sm-2">Amount</th>
                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                <?php
                                                                                                                    while($data_q7 = mysqli_fetch_array($q7)){
                                                                                                                        $NmGeneralCost = $data_q7['NmGeneralCost'];
                                                                                                                        $IdPoCostDt = $data_q7['IdPoCostDt'];
                                                                                                                        $TglPoCost = $data_q7['TglPoCost'];
                                                                                                                        $IdGeneralCost  = $data_q7['IdGeneralCost'];
                                                                                                                        $NmSupplierCost = $data_q7['NmSupplierCost'];
                                                                                                                        $IdPoHdCost = $data_q7['IdPoHdCost'];
                                                                                                                        $JumlahKotorCost = $data_q7['JumlahKotorCost'];

                                                                                                                        $Gt_JumlahKotor = $Gt_JumlahKotor + $JumlahKotorCost;

                                                                                                                        ?>
                                                                                                                            <tr>
                                                                                                                                <td><?php echo $NoCost; ?></td>
                                                                                                                                <td><?php echo datetoindo($TglPoCost); ?></td>
                                                                                                                                <td><?php echo $IdGeneralCost; ?></td>
                                                                                                                                <td><?php echo $NmGeneralCost; ?></td>
                                                                                                                                <td><?php echo $NmSupplierCost; ?></td>
                                                                                                                                <td><?php echo $IdPoHdCost; ?></td>
                                                                                                                                <td class="text-right"><?php echo number_format($JumlahKotorCost,0,',','.'); ?></td>
                                                                                                                            </tr>
                                                                                                                        <?php
                                                                                                                        $NoCost++;
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </tbody>
                                                                                                            <tfoot>
                                                                                                                <tr class="bg-secondary">
                                                                                                                    <th colspan="6">TOTAL OTHER COST</th>
                                                                                                                    <th class="text-right"><?php echo number_format($Gt_JumlahKotor,0,',','.'); ?></th>
                                                                                                                </tr>
                                                                                                            </tfoot>
                                                                                                        </table>
                                                                                                    <br>
                                                                                                <?php
                                                                                            }

                                                                                        }

                                                                                    //mengambil asset beli untuk alat
                                                                                        if($KdMsCoaProjectHd_detail == 5){
                                                                                            $NoBeli = 1;
                                                                                            $Gt_JumlahKotorBeli = 0;
                                                                                            $q8 = mysqli_query($koneksi,"SELECT
                                                                                                                                tr_spk_alatbeli_dt.TotalDpp AS JumlahKeluarBeli,
                                                                                                                                tr_spk_alatbeli_hd.TgkSpkAlatbeliHd AS TglKeluarBeli,
                                                                                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd  AS IdSpkAlatbeliHd,
                                                                                                                                ms_supplier.NmSupplier AS NmSupplierBeli,
                                                                                                                                tr_spk_alatbeli_dt.IdAssetProject,
                                                                                                                                tr_spk_alatbeli_dt.NmAsset
                                                                                                                            FROM
                                                                                                                                tr_spk_alatbeli_dt,
                                                                                                                                tr_spk_alatbeli_hd,
                                                                                                                                ms_supplier
                                                                                                                            WHERE
                                                                                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = tr_spk_alatbeli_dt.IdSpkAlatbeliHd  AND
                                                                                                                                tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                                                                tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                                                                                tr_spk_alatbeli_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                                                                                tr_spk_alatbeli_hd.IdProject  = '".$IdProject."'
                                                                                                                            ORDER BY
                                                                                                                                tr_spk_alatbeli_hd.TgkSpkAlatbeliHd
                                                                                                                        ");

                                                                                                ?>
                                                                                                        
                                                                                                        <i class="text-warning">&nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; Asset Buy</i>
                                                                                                        <table class="table table-bordered table-hover mx-auto" style="width: 90%;">
                                                                                                        
                                                                                                            <thead>
                                                                                                                <tr class="bg-success">
                                                                                                                    <th class="col-sm-1">No</th>
                                                                                                                    <th class="col-sm-2">Date</th>
                                                                                                                    <th class="col-sm-1">Code</th>
                                                                                                                    <th class="col-sm-2">Name</th>
                                                                                                                    <th class="col-sm-2">Payee</th>
                                                                                                                    <th class="col-sm-2">Doc No</th>
                                                                                                                    <th class="text-right col-sm-2">Amount</th>
                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                <?php
                                                                                                                    while($data_q8 = mysqli_fetch_array($q8)){
                                                                                                                        $NmAsset = $data_q8['NmAsset'];
                                                                                                                        $IdPoCostDt = $data_q8['DocNo'];
                                                                                                                        $TglKeluarBeli = $data_q8['TglKeluarBeli'];
                                                                                                                        $IdAssetProject  = $data_q8['IdAssetProject'];
                                                                                                                        $NmSupplierBeli = $data_q8['NmSupplierBeli'];
                                                                                                                        $IdSpkAlatbeliHd = $data_q8['IdSpkAlatbeliHd'];
                                                                                                                        $JumlahKeluarBeli = $data_q8['JumlahKeluarBeli'];

                                                                                                                        $Gt_JumlahKotorBeli = $Gt_JumlahKotorBeli + $JumlahKeluarBeli;

                                                                                                                        ?>
                                                                                                                            <tr>
                                                                                                                                <td><?php echo $NoBeli; ?></td>
                                                                                                                                <td><?php echo datetoindo($TglKeluarBeli); ?></td>
                                                                                                                                <td><?php echo $IdAssetProject; ?></td>
                                                                                                                                <td><?php echo $NmAsset; ?></td>
                                                                                                                                <td><?php echo $NmSupplierBeli; ?></td>
                                                                                                                                <td>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoBeliALat/Report/index?<?php echo ('detail_1='.$IdSpkAlatbeliHd.'&detail_2='.$IdProject.'&detail_3=Rental'); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $IdSpkAlatbeliHd; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                </td>
                                                                                                                                <td class="text-right"><?php echo number_format($JumlahKeluarBeli,0,',','.'); ?></td>
                                                                                                                            </tr>
                                                                                                                        <?php
                                                                                                                        $NoBeli++;
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </tbody>
                                                                                                            <tfoot>
                                                                                                                <tr class="bg-secondary">
                                                                                                                    <th colspan="6">TOTAL BELI ASSET</th>
                                                                                                                    <th class="text-right"><?php echo number_format($Gt_JumlahKotorBeli,0,',','.'); ?></th>
                                                                                                                </tr>
                                                                                                            </tfoot>
                                                                                                        </table>
                                                                                                    <br>
                                                                                                <?php

                                                                                                //cost
                                                                                                $NoCost = 1;
                                                                                                $Gt_JumlahKotor = 0;
                                                                                                $q9 = mysqli_query($koneksi,"SELECT
                                                                                                                                tr_alat_cost_dt.IdAlatCostDt,
                                                                                                                                ms_general_cost.NmGeneralCost,
                                                                                                                                tr_spk_alatbeli_hd.TgkSpkAlatbeliHd AS TglPoCost,
                                                                                                                                tr_alat_cost_dt.IdGeneralCost,
                                                                                                                                ms_supplier.NmSupplier AS NmSupplierCost,
                                                                                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd AS IdPoHdCost,
                                                                                                                                tr_alat_cost_dt.JumlahKotor AS JumlahKotorCost
                                                                                                                            FROM
                                                                                                                                tr_alat_cost_dt,
                                                                                                                                ms_coa_project_dt,
                                                                                                                                ms_general_cost,
                                                                                                                                tr_spk_alatbeli_hd,
                                                                                                                                ms_supplier
                                                                                                                            WHERE
                                                                                                                                tr_alat_cost_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                                                                                ms_coa_project_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' and
                                                                                                                                ms_general_cost.IdGeneralCost = tr_alat_cost_dt.IdGeneralCost AND
                                                                                                                                tr_alat_cost_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                                                                                                                tr_spk_alatbeli_hd.IdProject = '".$IdProject."' AND
                                                                                                                                tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier  AND
                                                                                                                                tr_spk_alatbeli_hd.IdTrRapHd = '".$IdTrRapHd."'
                                                                                                                            ");

                                                                                                    ?>
                                                                                                        <i class="text-warning">&nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; &nbsp;  &nbsp;  &nbsp; Other Cost</i>
                                                                                                        <table class="table table-bordered table-hover mx-auto" style="width: 90%;">
                                                                                                            <thead>
                                                                                                                <tr class="bg-success">
                                                                                                                    <th class="col-sm-1">No</th>
                                                                                                                    <th class="col-sm-2">Date</th>
                                                                                                                    <th class="col-sm-1">Code</th>
                                                                                                                    <th class="col-sm-2">Name</th>
                                                                                                                    <th class="col-sm-2">Payee</th>
                                                                                                                    <th class="col-sm-2">Doc No</th>
                                                                                                                    <th class="text-right col-sm-2">Amount</th>
                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                <?php
                                                                                                                    while($data_q9 = mysqli_fetch_array($q9)){
                                                                                                                        $NmGeneralCost = $data_q9['NmGeneralCost'];
                                                                                                                        $IdPoCostDt = $data_q9['IdPoCostDt'];
                                                                                                                        $TglPoCost = $data_q9['TglPoCost'];
                                                                                                                        $IdGeneralCost  = $data_q9['IdGeneralCost'];
                                                                                                                        $NmSupplierCost = $data_q9['NmSupplierCost'];
                                                                                                                        $IdPoHdCost = $data_q9['IdPoHdCost'];
                                                                                                                        $JumlahKotorCost = $data_q9['JumlahKotorCost'];

                                                                                                                        $Gt_JumlahKotor = $Gt_JumlahKotor + $JumlahKotorCost;

                                                                                                                        ?>
                                                                                                                            <tr>
                                                                                                                                <td><?php echo $NoCost; ?></td>
                                                                                                                                <td><?php echo datetoindo($TglPoCost); ?></td>
                                                                                                                                <td><?php echo $IdGeneralCost; ?></td>
                                                                                                                                <td><?php echo $NmGeneralCost; ?></td>
                                                                                                                                <td><?php echo $NmSupplierCost; ?></td>
                                                                                                                                <td>
                                                                                                                                    <a  href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoBeliALat/Report/index?<?php echo ('detail_1='.$IdPoHdCost.'&detail_2='.$IdProject.'&detail_3=Rental'); ?>" rel="noopener" target="_blank" > <quote class="text-white"><?php echo $IdPoHdCost; ?></quote> <i class="fa-solid fa-download"></i> </a>   
                                                                                                                                </td>
                                                                                                                                <td class="text-right"><?php echo number_format($JumlahKotorCost,0,',','.'); ?></td>
                                                                                                                            </tr>
                                                                                                                        <?php
                                                                                                                        $NoCost++;
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </tbody>
                                                                                                            <tfoot>
                                                                                                                <tr class="bg-secondary">
                                                                                                                    <th colspan="6">TOTAL OTHER COST</th>
                                                                                                                    <th class="text-right"><?php echo number_format($Gt_JumlahKotor,0,',','.'); ?></th>
                                                                                                                </tr>
                                                                                                            </tfoot>
                                                                                                        </table>
                                                                                                    <br>
                                                                                                <?php










                                                                                        }
                                                                                    



                                                                                }

                                                                        ?>                                                                        
                                                                    </td>
                                                                </tr>

                                                            <?php
                                                            $no++;
                                                        }
                                                    ?>

                                                </tbody>
                                                <tfoot>
                                                    <tr class = 'bg-secondary'>
                                                        <th colspan="3">TOTAL</th>
                                                        <th class="text-right"><?php echo number_format($Gt_Budget,0,',','.'); ?></th>
                                                        <th class="text-right"><?php echo number_format($Gt_Used,0,',','.'); ?></th>
                                                        <th class="text-right"><?php echo number_format($Gt_Avail,0,',','.'); ?></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                        







                                   

                                </div>
                            </div>

                        <?php
                    }
                                


                ?>





                
       

















        







        <?php
    }
?>