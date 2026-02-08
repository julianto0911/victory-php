<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>ACWP 1000</title>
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
                            <h6> 1000 - PRELIMINARIS Series</h6>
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
                            <?php include 'DetailAcwp1000Chart.php'; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- detail transaksi --->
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
                            <table class="table table-sm table-hover" id="TableId1000" width="100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Paid Date</th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Request Description</th>
                                        <th>Account Code</th>
                                        <th>Account Name</th>
                                        <th>Order By</th>
                                        <th>Order Date</th>
                                        <th>Channel</th>
                                        <th class="text-right">Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //=========> BANTU
                                    $Gt_NilaiBantu1000 = 0;
                                    $q0 = mysqli_query($koneksi,"SELECT
                                                                    tr_budget_bantu.IdBudgetBantu AS IdBudgetBantu_1000,
                                                                    tr_budget_bantu.KdMsCoaProjectDt AS KdCoaBantu_1000,
                                                                    tr_budget_bantu.Keterangan AS KetBantu_1000,
                                                                    ms_coa_project_dt.nMMsCoaProjectDt AS NmCoaBantu_1000,
                                                                    tr_budget_bantu.Amount AS AmountBantu_1000
                                                                FROM
                                                                    tr_budget_bantu
                                                                    JOIN ms_coa_project_dt ON tr_budget_bantu.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                WHERE
                                                                    tr_budget_bantu.IdProject = '$IdProjectIndex' AND
                                                                    tr_budget_bantu.KdMsCoaProjectHd = '1' 
                                                                ");
                                    while($data_q0 = mysqli_fetch_assoc($q0)){
                                        $IdBudgetBantu_1000 = $data_q0['IdBudgetBantu_1000'];
                                        $KdCoaBantu_1000 = $data_q0['KdCoaBantu_1000'];
                                        $NmCoaBantu_1000 = $data_q0['NmCoaBantu_1000'];
                                        $KetBantu_1000= $data_q0['KetBantu_1000'];
                                        $TranType = 'SYS';
                                        $AmountBantu_1000 = $data_q0['AmountBantu_1000'];
                                        
                                        ?>
                                        <tr>
                                            <td><?php echo $IdBudgetBantu_1000; ?></td>
                                            <td><?php echo datetoindo('2024-01-01'); ?></td>
                                            <td>Unsystem</td>
                                            <td>-</td>
                                            <td><?php echo $KetBantu_1000; ?></td>
                                            <td><?php echo $KdCoaBantu_1000; ?></td>
                                            <td><?php echo $NmCoaBantu_1000; ?></td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td><?php echo $TranType; ?></td>
                                            <td class="text-right"><?php echo number_format($AmountBantu_1000, 2); ?></td>
                                            <td></td>
                                        </tr>
                                        <?php
                                        $Gt_NilaiBantu1000 = $Gt_NilaiBantu1000 + $AmountBantu_1000;
                                    }
                                    
                                    
                                    
                                    //=========> PPO
                                    $Gt_NilaiPPO = 0;
                                    $q1 = mysqli_query($koneksi, "SELECT 
                                                                        tr_prelim_request_dt.IdMsPrelim AS IdMsPrelim_PPO,
                                                                        tr_prelim.TglDoc AS TglInput_PPO,
                                                                        tr_prelim_request_dt.IdPrelimReqDt AS IdPrelimReqDt_PPO,
                                                                        tr_ncb_payment.TglBayar AS TglBayar_PPO,
                                                                        ms_project_prelim.NmMsPrelim AS NmMsPrelim_PPO,
                                                                        tr_prelim_request_dt.KetPrelimReq AS KetPrelimReq_PPO,
                                                                        tr_prelim_request_dt.LastUpdateBy AS InputBy_PPO,
                                                                        tr_prelim_request_dt.NilaiDpp AS NilaiDpp_PPO,
                                                                        ms_project_prelim.KdMsCoaProjectDt AS KdCoa_PPO,
                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_PPO
                                                                    FROM tr_prelim_request_dt
                                                                        JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                                                        JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                                                                        JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                                                                        JOIN tr_prelim_payment ON tr_prelim.IdPrelimReqHd = tr_prelim_payment.IdPrelimHd
                                                                        JOIN tr_ncb_payment ON tr_prelim_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                                                        JOIN ms_coa_project_dt ON ms_coa_project_dt.KdMsCoaProjectDt = ms_project_prelim.KdMsCoaProjectDt
                                                                    WHERE 
                                                                        tr_prelim_request_dt.IdProject = '$IdProjectIndex' 
                                                                        AND tr_prelim.StatusTrPrelim = 'h' 
                                                                        AND tr_ncb_payment.StatusNcbPayment = 'b' 
                                                                ");

                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdPrelimReqDt_PPO = $data_q1['IdPrelimReqDt_PPO'];
                                        $TglBayar_PPO = $data_q1['TglBayar_PPO'];
                                        $IdMsPrelim_PPO = $data_q1['IdMsPrelim_PPO'];
                                        $KetPrelimReq_PPO = $data_q1['KetPrelimReq_PPO'];
                                        $InputBy_PPO  = $data_q1['InputBy_PPO'];
                                        $TglInput_PPO = $data_q1['TglInput_PPO'];
                                        $NmMsPrelim_PPO = $data_q1['NmMsPrelim_PPO'];
                                        $NilaiDpp_PPO = $data_q1['NilaiDpp_PPO'];
                                        $TranType = 'PPO';
                                        $KdCoa_PPO = $data_q1['KdCoa_PPO'];
                                        $NmCoa_PPO = $data_q1['NmCoa_PPO'];
                                    ?>

                                        <tr>
                                            <td><?php echo $IdPrelimReqDt_PPO; ?></td>
                                            <td>
                                                <quote hidden><?php echo $TglBayar_PPO; ?></quote>
                                                <?php echo datetoindo($TglBayar_PPO); ?>
                                            </td>
                                            <td><?php echo $IdMsPrelim_PPO; ?></td>
                                            <td><?php echo $NmMsPrelim_PPO; ?></td>
                                            <td><?php echo $KetPrelimReq_PPO; ?></td>
                                            <td><?php echo $KdCoa_PPO; ?></td>
                                            <td><?php echo $NmCoa_PPO; ?></td>
                                            <td><?php echo $InputBy_PPO; ?></td>
                                            <td><?php echo datetoindo($TglInput_PPO); ?></td>
                                            <td><?php echo $TranType; ?></td>
                                            <td class="text-right"><?php echo number_format($NilaiDpp_PPO, 2); ?></td>
                                            <td></td>
                                        </tr>
                                    <?php
                                        $Gt_NilaiPPO = $Gt_NilaiPPO + $NilaiDpp_PPO;
                                    }

                                    //=========> MANUAL BILLS
                                    $Gt_NilaiMVB = 0;

                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        tr_manualbill_dt.IdMvbDt AS IdMvbDt_MVB,
                                                                        tr_manualbill_dt.NilaiDpp AS NilaiDpp_MVB,
                                                                        tr_manualbill_dt.IdMvb AS IdMsPrelim_MVB,
                                                                        tr_manualbill.KetMvb AS NmMsPrelim_MVB,
                                                                        tr_manualbill_dt.NmDetailMvb AS KetPrelimReq_MVB,
                                                                        tr_manualbill_dt.KdMsCoaProjectDt AS KdCoa_MVB,
                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_MVB,
                                                                        tr_manualbill.InputBy AS InputBy_MVB,
                                                                        tr_manualbill.InputDate AS TglInput_MVB,
                                                                        tr_ncb_payment.TglBayar AS TglBayar_MVB
                                                                    FROM
                                                                        tr_manualbill,
                                                                        tr_manualbill_dt,
                                                                        ms_coa_project_dt,
                                                                        tr_ncb_payment
                                                                    WHERE
                                                                        tr_manualbill.IdProject = '$IdProjectIndex' AND
                                                                        tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                                                                        tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = '1' AND
                                                                        tr_ncb_payment.IdNcbHd = tr_manualbill.NoReffBayar AND
                                                                        tr_ncb_payment.StatusNcbPayment = 'b'
                                                                ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdMvbDt_MVB = $data_q2['IdMvbDt_MVB'];
                                        $TranType = 'MVB';
                                        $IdMsPrelim_MVB  = $data_q2['IdMsPrelim_MVB'];
                                        $NmMsPrelim_MVB = $data_q2['NmMsPrelim_MVB'];
                                        $KetPrelimReq_MVB = $data_q2['KetPrelimReq_MVB'];

                                        $KdCoa_MVB = $data_q2['KdCoa_MVB'];
                                        $NmCoa_MVB = $data_q2['NmCoa_MVB'];
                                        $InputBy_MVB = $data_q2['InputBy_MVB'];
                                        $TglInput_MVB = $data_q2['TglInput_MVB'];

                                        $NilaiDpp_MVB = $data_q2['NilaiDpp_MVB'];
                                        $TglBayar_MVB = $data_q2['TglBayar_MVB'];


                                    ?>
                                        <tr>
                                            <td><?php echo $IdMvbDt_MVB; ?></td>
                                            <td>
                                                <quote hidden><?php echo $TglBayar_MVB; ?></quote>
                                                <?php echo datetoindo($TglBayar_MVB); ?>
                                            </td>
                                            <td><?php echo $IdMsPrelim_MVB; ?></td>
                                            <td><?php echo $NmMsPrelim_MVB; ?></td>
                                            <td><?php echo $KetPrelimReq_MVB; ?></td>
                                            <td><?php echo $KdCoa_MVB; ?></td>
                                            <td><?php echo $NmCoa_MVB; ?></td>
                                            <td><?php echo $InputBy_MVB; ?></td>
                                            <td><?php echo datetoindo($TglInput_MVB); ?></td>
                                            <td><?php echo $TranType; ?></td>
                                            <td class="text-right"><?php echo number_format($NilaiDpp_MVB, 2); ?></td>
                                            <td></td>
                                        </tr>

                                    <?php
                                        $Gt_NilaiMVB = $Gt_NilaiMVB + $NilaiDpp_MVB;
                                    }


                                    //=========> RESUME
                                    $Gt_1000_All = $Gt_NilaiPPO + $Gt_NilaiMVB + $Gt_NilaiBantu1000;

                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="10">TOTAL</th>
                                        <th class="text-right"><?php echo number_format($Gt_1000_All, 2); ?></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>

                            <script>
                                $(function() {
                                    $('#TableId1000').DataTable({
                                        "paging": false,
                                        "lengthChange": true,
                                        "searching": true,
                                        "ordering": true,
                                        "info": true,
                                        "autoWidth": true,
                                        "responsive": true,
                                        "order": [
                                            [1, "asc"]
                                        ],
                                        "language": {
                                            "decimal": ",",
                                            "thousands": "."
                                        },
                                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                                    }).buttons().container().appendTo('#TableId1000_wrapper .col-md-6:eq(0)');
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