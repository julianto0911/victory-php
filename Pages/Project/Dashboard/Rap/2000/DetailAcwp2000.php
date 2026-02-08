<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>ACWP 2000</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<body>
    <?php
    $IdProjectIndex = $_GET['detail_1'];

    $q1 = mysqli_query($koneksi, "SELECT
                                        NmProject AS NmProjectIndex,
                                        AlmtProject AS AlmtProjectIndex
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectIndex'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $NmProjectIndex = $data_q1['NmProjectIndex'];
    $AlmtProjectIndex = $data_q1['AlmtProjectIndex'];

    ?>

    <!------- HEADER ------>
    <section class="content-header">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <h1><?php echo '#' . $IdProjectIndex . ' | ' . $NmProjectIndex; ?></h1>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h1>Actual Cost for Work Performed (ACWP)</h1>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <h6><i> <?php echo $AlmtProjectIndex; ?></i></h6>
                        </div>
                        <div class="col-sm text-right">
                            <h6> 2000 - MATERIAL Series</h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>



    <!------ CONTENT ----->
    <section class="content">
        <div class="container-fluid">

            <!-- weekly progress -->
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Weekly Data</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- weekly chart -->
                        <div class="col-sm">
                            <?php include 'DetailAcwp2000Chart.php'; ?>
                        </div>
                    </div>
                </div>
            </div>


            <!-- detail transaksi collapsed-card--->
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Detail Actual Transasctions</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover" id="TableId2000" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Vendor</th>
                                        <th class="text-center">PO Details</th>
                                        <th class="text-center">Payment Detail</th>
                                        <th class="text-center">Channel</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //=============> MPO
                                    $Gt_2000MPO = 0;
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        tr_material_payment.IdPoHd AS IdPoHd_MPO,
                                                                        ms_supplier.NmSupplier AS NmSupplier_MPO
                                                                    FROM
                                                                        tr_material_payment
                                                                        JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                        JOIN tr_po_hd ON tr_material_payment.IdPoHd = tr_po_hd.IdPoHd
                                                                        JOIN ms_supplier ON tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                                    WHERE
                                                                        tr_material_payment.StatusMaterialPay = 'd' AND
                                                                        tr_po_hd.IdProject = '$IdProjectIndex' AND
                                                                        tr_ncb_payment.StatusNcbPayment = 'b'
                                                                    GROUP BY
                                                                        tr_material_payment.IdPoHd
                                                                ");

                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdPoHd_MPO = $data_q1['IdPoHd_MPO'];
                                        $NmSupplier_MPO = $data_q1['NmSupplier_MPO'];
                                        $Channel = 'MPO';


                                    ?>
                                        <tr>
                                            <td><?php echo $IdPoHd_MPO; ?></td>
                                            <td><?php echo $NmSupplier_MPO; ?></td>
                                            <td class="text-left">
                                                <table class="table-sm " style="width: 100%;">
                                                    <?php
                                                    //Spk Detail
                                                    $q12 = mysqli_query($koneksi, "SELECT	
                                                                                        tr_po_dt.IdBarang as IdBarang_MPO,
                                                                                        ms_inventory_barang.KdMsCoaProjectDt as KdMsCoaProjectDt_MPO,
                                                                                        ms_coa_project_dt.NmMsCoaProjectDt as NmMsCoaProjectDt_MPO,
                                                                                        ms_inventory_merek.NmMsMerek as NmMerek_MPO,
                                                                                        ms_inventory_barang.NmBarang as NmBarang_MPO,
                                                                                        tr_po_request_dt.KetPoReq as KetPoReq_MPO
                                                                                    FROM	
                                                                                        tr_po_dt
                                                                                        JOIN ms_inventory_barang ON tr_po_dt.IdBarang = ms_inventory_barang.IdBarang
                                                                                        JOIN ms_coa_project_dt ON ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                        JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                                                        JOIN tr_po_request_dt ON tr_po_dt.IdPoHd = tr_po_request_dt.IdPoHd AND ms_inventory_barang.IdBarang = tr_po_request_dt.IdBarang
                                                                                    WHERE	
                                                                                        tr_po_dt.IdPoHd = '$IdPoHd_MPO'
                                                                                ");

                                                    while ($data_q12 = mysqli_fetch_assoc($q12)) {
                                                        $IdBarang_MPO = $data_q12['IdBarang_MPO'];
                                                        $NmBarang_MPO = $data_q12['NmBarang_MPO'];
                                                        $NmMerek_MPO = $data_q12['NmMerek_MPO'];
                                                        $KetPoReq_MPO = $data_q12['KetPoReq_MPO'];
                                                        $KdMsCoaProjectDt_MPO = $data_q12['KdMsCoaProjectDt_MPO'];
                                                        $NmMsCoaProjectDt_MPO  = $data_q12['NmMsCoaProjectDt_MPO'];


                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-1">' . $IdBarang_MPO . '</td>';
                                                        echo '<td class="border-0 col-sm-1">' . $NmMerek_MPO . '</td>';
                                                        echo '<td class="border-0 col-sm-3">' . $NmBarang_MPO . '</td>';
                                                        echo '<td class="border-0 col-sm-3">' . $KetPoReq_MPO . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $KdMsCoaProjectDt_MPO . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $NmMsCoaProjectDt_MPO . '</td>';
                                                        echo '</tr>';
                                                    }


                                                    ?>
                                                </table>
                                            </td>
                                            <td class="text-left">
                                                <table class="table-sm border-0" style="width: 100%;">
                                                    <?php
                                                    $TotalPaidQ11 = 0;
                                                    $q11 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.TglBayar AS TglBayar_MPO,
                                                                                    tr_material_payment.TotalDpp AS TotalDpp_MPO,
                                                                                    tr_material_payment.IdMaterialPayment AS IdMaterialPayment_MPO,
                                                                                    tr_material_payment.TypePayment AS TypePayment_MPO
                                                                                FROM
                                                                                    tr_ncb_payment
                                                                                    JOIN tr_material_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                                                                WHERE
                                                                                    tr_material_payment.IdPoHd = '$IdPoHd_MPO'
                                                                                ");
                                                                                
                                                    while ($data_q11 = mysqli_fetch_assoc($q11)) {
                                                        $TglBayar_MPO = $data_q11['TglBayar_MPO'];
                                                        $TotalDpp_MPO_Mula = $data_q11['TotalDpp_MPO']; //total dpp mula-mula
                                                        
                                                        
                                                        //split
                                                        $IdMaterialPayment_MPO = $data_q11['IdMaterialPayment_MPO'];
                                                        $TypePayment_MPO = $data_q11['TypePayment_MPO'];
                                                        
                                                        //dp to vendor
                                                        if($TypePayment_MPO == '2' AND $TotalDpp_MPO_Mula == 0){
                                                             $q11_split = mysqli_query($koneksi,"SELECT
                                                                                                    tr_material_payment.TotalDpp AS TotalDpp_MPO
                                                                                                FROM
                                                                                                    tr_material_payment
                                                                                                WHERE
                                                                                                    tr_material_payment.IdPoHd = '$IdPoHd_MPO' AND
                                                                                                    tr_material_payment.IdPaymentInduk = '$IdMaterialPayment_MPO' AND
                                                                                                    tr_material_payment.TypePayment = '100'
                                                                                                ");
                                                            $data_q11Split = mysqli_fetch_assoc($q11_split);
                                                            $TotalDpp_MPO = $data_q11Split['TotalDpp_MPO'];
                                                            
                                                            
                                                        }
                                                        else {
                                                             $TotalDpp_MPO = $TotalDpp_MPO_Mula;
                                                        }
                                                        
                                                        
                                                        
                                                        
                                                       

                                                        $TotalPaidQ11 = $TotalPaidQ11 + $TotalDpp_MPO;

                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_MPO) . '</td>';
                                                        echo '<td class="border-0 col-sm-6 text-right">' . number_format($TotalDpp_MPO) . '</td>';
                                                        echo '</tr>';
                                                    }

                                                    ?>
                                                </table>
                                            </td>

                                            <td class="text-center"><?php echo $Channel; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalPaidQ11); ?></td>
                                        </tr>


                                    <?php
                                        $Gt_2000MPO = $Gt_2000MPO + $TotalPaidQ11;
                                    }

                                    //=============> DPO
                                    $Gt_2000DPO = 0;
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        tr_dpo_reim_hd.IdDpoReimHd AS IdDpoReimHd_DPO
                                                                    FROM
                                                                        tr_dpo_reim_hd 
                                                                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                    WHERE
                                                                        tr_dpo_reim_hd.IdProject = '$IdProjectIndex' AND
                                                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                                                        tr_dpo_reim_hd.StatusDpoReimHd = 'e'
                                                                    GROUP BY
                                                                        tr_dpo_reim_hd.IdDpoReimHd
                                                                ");
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdDpoReimHd_DPO = $data_q2['IdDpoReimHd_DPO'];
                                        $NmSupplier_DPO = 'Dh Cash';
                                        $Channel = 'DPO';
                                    ?>
                                        <tr>
                                            <td><?php echo $IdDpoReimHd_DPO; ?></td>
                                            <td><?php echo $NmSupplier_DPO; ?></td>
                                            <td>
                                                <table class="table-sm " style="width: 100%;">
                                                    <?php
                                                    $q22 = mysqli_query($koneksi, "SELECT
                                                                                    tr_dpo_3.IdBarang AS IdBarang_DPO,
                                                                                    ms_inventory_barang.NmBarang AS NmBarang_DPO,
                                                                                    ms_inventory_merek.NmMsMerek AS NmMsMerek_DPO,
                                                                                    tr_dpo_3.KetDpo3 AS KetDpo3_DPO,
                                                                                    ms_inventory_barang.KdMsCoaProjectDt AS KdCoa_DPO,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_DPO
                                                                                FROM
                                                                                    tr_dpo_3
                                                                                    JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                                                                                    JOIN tr_dpo_2 ON tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2
                                                                                    JOIN tr_dpo_1 ON tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1
                                                                                    JOIN tr_dpo_reim_hd ON tr_dpo_1.IdDpoReimHd = tr_dpo_reim_hd.IdDpoReimHd
                                                                                    JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                                                    JOIN ms_coa_project_dt ON ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                WHERE
                                                                                    tr_dpo_3.IdProject = '$IdProjectIndex' AND
                                                                                    tr_dpo_1.StatusDpo1 = 'h' AND
                                                                                    tr_ncb_payment.StatusNcbPayment = 'b' AND
                                                                                    tr_dpo_3.KdMsCoaProjectHd = '2' AND
                                                                                    tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                                                                    tr_dpo_reim_hd.IdDpoReimHd = '$IdDpoReimHd_DPO'
                                                                            ");
                                                    while ($data_q22 = mysqli_fetch_assoc($q22)) {
                                                        $IdBarang_DPO = $data_q22['IdBarang_DPO'];
                                                        $NmBarang_DPO = $data_q22['NmBarang_DPO'];
                                                        $NmMsMerek_DPO = $data_q22['NmMsMerek_DPO'];
                                                        $KetDpo3_DPO  = $data_q22['KetDpo3_DPO'];
                                                        $KdCoa_DPO = $data_q22['KdCoa_DPO'];
                                                        $NmCoa_DPO = $data_q22['NmCoa_DPO'];


                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-1">' . $IdBarang_DPO . '</td>';
                                                        echo '<td class="border-0 col-sm-1">' . $NmMsMerek_DPO . '</td>';
                                                        echo '<td class="border-0 col-sm-3">' . $NmBarang_DPO . '</td>';
                                                        echo '<td class="border-0 col-sm-3">' . $KetDpo3_DPO . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $KdCoa_DPO . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $NmCoa_DPO . '</td>';
                                                        echo '</tr>';
                                                    }
                                                    ?>

                                                </table>

                                            </td>
                                            <td>
                                                <table class="table-sm border-0" style="width: 100%;">
                                                    <?php
                                                    $TotalPaidQ23 = 0;
                                                    $q23 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.TglBayar AS TglBayar_DPO,
                                                                                    tr_dpo_reim_hd.TotalReim AS TotalDpp_DPO
                                                                                FROM
                                                                                    tr_ncb_payment
                                                                                    JOIN tr_dpo_reim_hd ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_dpo_reim_hd.NoReffBayar
                                                                                WHERE
                                                                                    tr_dpo_reim_hd.IdDpoReimHd = '$IdDpoReimHd_DPO'
                                                                                ");
                                                    while ($data_q23 = mysqli_fetch_assoc($q23)) {
                                                        $TglBayar_DPO = $data_q23['TglBayar_DPO'];
                                                        $TotalDpp_DPO = $data_q23['TotalDpp_DPO'];

                                                        $TotalPaidQ23 = $TotalPaidQ23 + $TotalDpp_DPO;

                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_DPO) . '</td>';
                                                        echo '<td class="border-0 col-sm-6 text-right">' . number_format($TotalPaidQ23) . '</td>';
                                                        echo '</tr>';
                                                    }

                                                    ?>
                                                </table>
                                            </td>
                                            <td class="text-center"><?php echo $Channel; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalPaidQ23); ?></td>
                                        </tr>
                                    <?php
                                        $Gt_2000DPO = $Gt_2000DPO + $TotalPaidQ23;
                                    }

                                    //=============> MVB
                                    $Gt_2000MVB = 0;
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                        tr_manualbill_dt.IdMvb AS IdMvb_MVB2,
                                                                        ms_supplier.NmSupplier AS NmSupplier_MVB2
                                                                    FROM
                                                                        tr_manualbill
                                                                        JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                        JOIN tr_ncb_payment ON tr_manualbill.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                        JOIN ms_supplier ON tr_manualbill.IdSupplier = ms_supplier.IdSupplier
                                                                    WHERE
                                                                        tr_manualbill.IdProject = '$IdProjectIndex' AND
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = '2' AND
                                                                        tr_ncb_payment.StatusNcbPayment = 'b'
                                                                    GROUP BY
                                                                        tr_manualbill.IdMvb
                                                                ");
                                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                        $IdMvb_MVB2 = $data_q3['IdMvb_MVB2'];
                                        $NmSupplier_MVB2 = $data_q3['NmSupplier_MVB2'];
                                        $Channel = 'MVB';


                                    ?>
                                        <tr>
                                            <td><?php echo $IdMvb_MVB2; ?></td>
                                            <td><?php echo ucwords(strtolower($NmSupplier_MVB2)); ?></td>
                                            <td>
                                                <table class="table-sm " style="width: 100%;">
                                                    <?php
                                                    $q30 = mysqli_query($koneksi, "SELECT
                                                                                        tr_manualbill_dt.NmDetailMvb AS NmBarang_MVB2,
                                                                                        tr_manualbill_dt.KdMsCoaProjectDt AS KdCoa_MVB2,
                                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_MVB2
                                                                                    FROM
                                                                                        tr_manualbill_dt
                                                                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt  = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                    WHERE
                                                                                        tr_manualbill_dt.IdMvb = '$IdMvb_MVB2'
                                                    
                                                    
                                                                                ");
                                                    while ($data_q30 = mysqli_fetch_assoc($q30)) {
                                                        $NmBarang_MVB2 = $data_q30['NmBarang_MVB2'];
                                                        $KdCoa_MVB2 = $data_q30['KdCoa_MVB2'];
                                                        $NmCoa_MVB2 = $data_q30['NmCoa_MVB2'];

                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-8">' . ucwords(strtolower($NmBarang_MVB2)) . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $KdCoa_MVB2 . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $NmCoa_MVB2 . '</td>';
                                                        echo '</tr>';
                                                    }
                                                    ?>
                                                </table>
                                            </td>
                                            <td>
                                                <table class="table-sm border-0" style="width: 100%;">
                                                    <?php
                                                    $TotalPaidQ31 = 0;
                                                    $q31 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.TglBayar AS TglBayar_MVB2,
                                                                                    tr_manualbill.TotalDpp AS TotalDpp_MVB2
                                                                                FROM
                                                                                    tr_ncb_payment
                                                                                    JOIN tr_manualbill ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                                                                WHERE
                                                                                    tr_manualbill.IdMvb  = '$IdMvb_MVB2'
                                                                                ");
                                                    while ($data_q31 = mysqli_fetch_assoc($q31)) {
                                                        $TglBayar_MVB2 = $data_q31['TglBayar_MVB2'];
                                                        $TotalDpp_MVB2 = $data_q31['TotalDpp_MVB2'];

                                                        $TotalPaidQ31 = $TotalPaidQ31 + $TotalDpp_MVB2;

                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_MVB2) . '</td>';
                                                        echo '<td class="border-0 col-sm-6 text-right">' . number_format($TotalDpp_MVB2) . '</td>';
                                                        echo '</tr>';
                                                    }

                                                    ?>
                                                </table>
                                            </td>
                                            <td class="text-center"><?php echo $Channel; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalPaidQ31); ?></td>
                                        </tr>
                                    <?php
                                        $Gt_2000MVB = $Gt_2000MVB + $TotalPaidQ31;
                                    }


                                    //=============> COST
                                    $Gt_2000COST = 0;
                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                        tr_po_hd.IdPoHd AS IdPoHd_COST2,
                                                                        ms_supplier.NmSupplier AS NmSupplier_COST2
                                                                    FROM
                                                                        tr_po_cost_dt
                                                                        JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                                                                        JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                                                        JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                        JOIN ms_supplier ON tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                                    WHERE
                                                                        tr_po_hd.IdProject = '$IdProjectIndex' AND
                                                                        tr_ncb_payment.StatusNcbPayment = 'b' 
                                                                    GROUP BY
                                                                        tr_po_hd.IdPoHd
                                                                ");

                                    while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                        $IdPoHd_COST2 = $data_q4['IdPoHd_COST2'];
                                        $NmSupplier_COST2  = $data_q4['NmSupplier_COST2'];
                                        $Channel = 'COST';

                                    ?>
                                        <tr>
                                            <td><?php echo $IdPoHd_COST2; ?></td>
                                            <td><?php echo $NmSupplier_COST2; ?></td>
                                            <td>
                                                <table class="table-sm" style="width: 100%;">
                                                    <?php
                                                    //Spk Detail
                                                    $q40 = mysqli_query($koneksi, "SELECT
                                                                                    ms_general_cost.NmGeneralCost AS NmBarang_COST2,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_COST2,
                                                                                    tr_po_cost_dt.KdMsCoaProjectDt AS KdCoa_COST2
                                                                                FROM
                                                                                    tr_po_cost_dt
                                                                                    JOIN ms_general_cost ON tr_po_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost
                                                                                    JOIN ms_coa_project_dt ON tr_po_cost_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                WHERE
                                                                                    tr_po_cost_dt.IdPoHd = '$IdPoHd_COST2'
                                                                            ");
                                                    while ($data_q40 = mysqli_fetch_assoc($q40)) {
                                                        $NmBarang_COST2 = $data_q40['NmBarang_COST2'];
                                                        $KdCoa_COST2 = $data_q40['KdCoa_COST2'];
                                                        $NmCoa_COST2 = $data_q40['NmCoa_COST2'];


                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-8">' . $NmBarang_COST2 . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $KdCoa_COST2 . '</td>';
                                                        echo '<td class="border-0 col-sm-2">' . $NmCoa_COST2 . '</td>';
                                                        echo '</tr>';
                                                    }
                                                    ?>
                                                </table>
                                            </td>
                                            <td>
                                                <table class="table-sm border-0" style="width: 100%;">
                                                    <?php
                                                    $TotalPaidQ41 = 0;
                                                    $q41 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.TglBayar AS TglBayar_COST2,
                                                                                    tr_po_cost_dt.JumlahKotor AS DppCost_COST2
                                                                                FROM
                                                                                    tr_po_cost_dt
                                                                                    JOIN tr_material_payment ON tr_po_cost_dt.IdPoHd = tr_material_payment.IdPoHd
                                                                                    JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                                WHERE
                                                                                    tr_po_cost_dt.IdPoHd = '$IdPoHd_COST2' AND
                                                                                    tr_ncb_payment.StatusNcbPayment = 'b' 
                                                                                ");
                                                    while ($data_q41 = mysqli_fetch_assoc($q41)) {
                                                        $TglBayar_COST2 = $data_q41['TglBayar_COST2'];
                                                        $DppCost_COST2 = $data_q41['DppCost_COST2'];

                                                        $TotalPaidQ41 = $TotalPaidQ41 + $DppCost_COST2;

                                                        echo '<tr class="border-0">';
                                                        echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_COST2) . '</td>';
                                                        echo '<td class="border-0 col-sm-6 text-right">' . number_format($DppCost_COST2) . '</td>';
                                                        echo '</tr>';
                                                    }

                                                    ?>
                                                </table>
                                            </td>
                                            <td class="text-center"><?php echo $Channel; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalPaidQ41); ?></td>
                                        </tr>
                                    <?php
                                        $Gt_2000COST = $Gt_2000COST + $TotalPaidQ41;
                                    }

                                    $Gt_2000_All = $Gt_2000MPO + $Gt_2000DPO + $Gt_2000MVB + $Gt_2000COST;

                                    ?>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5">TOTAL</th>
                                        <th class="text-right"><?php echo number_format($Gt_2000_All, 2); ?></th>
                                    </tr>
                                </tfoot>
                            </table>

                            <script>
                                $(function() {
                                    $('#TableId2000').DataTable({
                                        "paging": false,
                                        "lengthChange": true,
                                        "searching": true,
                                        "ordering": true,
                                        "info": true,
                                        "autoWidth": true,
                                        "responsive": true,
                                        "order": [
                                            [0, "asc"]
                                        ],
                                        "language": {
                                            "decimal": ",",
                                            "thousands": "."
                                        },
                                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                                    }).buttons().container().appendTo('#TableId2000_wrapper .col-md-6:eq(0)');
                                });
                            </script>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>