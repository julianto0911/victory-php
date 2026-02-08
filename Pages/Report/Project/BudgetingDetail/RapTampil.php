<?php
if (isset($_POST['BttnSearchRap'])) {
    
    include('Function/TglMysql_Vuk.php');

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd']));
    $KdMsCoaProjectHd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd']));

    //setting


    //mengambil nama project
    $q1 = mysqli_query($koneksi, "SELECT
                                            tr_project.NmProject 
                                        FROM
                                            tr_project
                                        WHERE
                                            tr_project.IdProject = '" . $IdProject . "' 
                                        ");
    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];

    //mengambil coa
    if ($KdMsCoaProjectHd == '%') {
        $FilterAccount_Kata = 'All Account';
    } else {
        $q2 = mysqli_query($koneksi, "SELECT
                                                ms_coa_project_hd.NmMsCoaProjectHd
                                            FROM
                                                ms_coa_project_hd
                                            WHERE
                                                ms_coa_project_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'       
                                            ");
        $data_q2 = mysqli_fetch_array($q2);
        $NmMsCoaProjectHd = $data_q2['NmMsCoaProjectHd'];

        $FilterAccount_Kata = $KdMsCoaProjectHd . ' - ' . $NmMsCoaProjectHd;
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
                            : <?php echo '#' . $IdProject . ' - ' . $NmProject; ?></li>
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
                            : <?php echo 'From first record date until ' . datetoindo(date("Y-m-d")); ?></li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- RESULT -->
    <?php
    $q3 = mysqli_query($koneksi, "SELECT
                                    ms_coa_project_hd.NmMsCoaProjectHd,
                                    ms_coa_project_hd.KdMsCoaProjectHd
                                FROM
                                    ms_coa_project_hd
                                WHERE
                                    ms_coa_project_hd.KdMsCoaProjectHd like '" . $KdMsCoaProjectHd . "'       
                            ");

    while ($data_q3 = mysqli_fetch_array($q3)) {
        $KdMsCoaProjectHd_detail = $data_q3['KdMsCoaProjectHd'];
        $NmMsCoaProjectHd = $data_q3['NmMsCoaProjectHd'];

    ?>
        <div class="card card-primary collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><?php echo $KdMsCoaProjectHd_detail . ' - ' . strtoupper($NmMsCoaProjectHd); ?></h3>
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
                        if ($KdMsCoaProjectHd_detail == '1') {
                            include '1000/index.php';
                        } else if ($KdMsCoaProjectHd_detail == '2') {
                            include '2000/index.php';
                        } else if ($KdMsCoaProjectHd_detail == '3') {
                            include '3000/index.php';
                        } else if ($KdMsCoaProjectHd_detail == '4') {
                            include '4000/index.php';
                        } else if ($KdMsCoaProjectHd_detail == '5') {
                            include '5000/index.php';
                        } else if ($KdMsCoaProjectHd_detail == '6') {
                            include '6000/index.php';
                        } 










                        ?>


                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>

<!--
    <div class="card card-danger card-outline">
        <div class="card-header">
            <h3 class="card-title">SUMMARY</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>

                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <table class="table table-hover table-borderd">
                        <thead>
                            <tr>
                                <th class="align-middle">Account Name</th>
                                <th class="text-right">Budget(RAP) <br>
                                    <quote class="text-muted text-sm"><i>Base on rap approved</i></quote>
                                </th>
                                <th class="text-right">Used Budget <br>
                                    <quote class="text-muted text-sm"><i>Base on spk/po approved</i></quote>
                                </th>
                                <th class="text-right">Opname/Good Receiving <br>
                                    <quote class="text-muted text-sm"><i>Base on opname/GR approved</i></quote>
                                </th>
                                <th class="text-right">Payment Progress <br>
                                    <quote class="text-muted text-sm"><i>Base on payment approved</i></quote>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                //4000
                                    $Persen_Gt_TotalOpname_4000_summary_cek = round((($gt_TotalOpname_4000/$Gt_Budget_4000)*100),2);
                                        if($Persen_Gt_TotalOpname_4000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalOpname_4000_summary = $Persen_Gt_TotalOpname_4000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalOpname_4000_summary = 0;
                                        }
                                        $Persen_Gt_TotalOpname_4000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalOpname_4000_summary.' % from used budget</quote></i>';

                                    $Persen_Gt_TotalPayment_4000_summary_cek = round((($gt_TotalPayment_4000/$Gt_Budget_4000)*100),2);
                                        if($Persen_Gt_TotalPayment_4000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalPayment_4000_summary = $Persen_Gt_TotalPayment_4000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalPayment_4000_summary = 0;
                                        }
                                        $Persen_Gt_TotalPayment_4000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalPayment_4000_summary.' % from used budget</quote></i>';

                                //3000
                                    $Persen_Gt_TotalOpname_3000_summary_cek = round((($gt_TotalOpname_3000/$Gt_Budget_3000)*100),2);
                                        if($Persen_Gt_TotalOpname_3000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalOpname_3000_summary = $Persen_Gt_TotalOpname_3000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalOpname_3000_summary = 0;
                                        }
                                        $Persen_Gt_TotalOpname_3000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalOpname_3000_summary.' % from used budget</quote></i>';

                                    $Persen_Gt_TotalPayment_3000_summary_cek = round((($gt_TotalPayment_3000/$Gt_Budget_3000)*100),2);
                                        if($Persen_Gt_TotalPayment_3000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalPayment_3000_summary = $Persen_Gt_TotalPayment_3000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalPayment_3000_summary = 0;
                                        }
                                        $Persen_Gt_TotalPayment_3000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalPayment_3000_summary.' % from used budget</quote></i>';

                                //2000
                                    $Persen_Gt_TotalUsed_2000_summary_cek = round(((($Gt_Used_2000+$Gt_BudgetCost_2000)/$Gt_Budget_2000)*100),2);
                                        if($Persen_Gt_TotalUsed_2000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalUsed_2000_summary = $Persen_Gt_TotalUsed_2000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalUsed_2000_summary = 0;
                                        }
                                        $Persen_Gt_TotalUsed_2000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalUsed_2000_summary.' % from used budget</quote></i>';


                                    $Persen_Gt_TotalPayment_2000_summary_cek = round((($gt_TotalPayment_2000/($Gt_Used_2000+$Gt_BudgetCost_2000))*100),2);
                                        if($Persen_Gt_TotalPayment_2000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalPayment_2000_summary = $Persen_Gt_TotalPayment_2000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalPayment_2000_summary = 0;
                                        }
                                        $Persen_Gt_TotalPayment_2000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalPayment_2000_summary.' % from used budget</quote></i>';

                                //2000
                                    $Persen_Gt_TotalUsed_1000_summary_cek = round(((($Gt_Used_1000+$Gt_BudgetCost_1000)/$Gt_Budget_1000)*100),2);
                                        if($Persen_Gt_TotalUsed_1000_summary_cek >= 0 ){
                                            $Persen_Gt_TotalUsed_1000_summary = $Persen_Gt_TotalUsed_1000_summary_cek;
                                            
                                        }
                                        else {
                                            $Persen_Gt_TotalUsed_1000_summary = 0;
                                        }
                                        $Persen_Gt_TotalUsed_1000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalUsed_1000_summary.' % from used budget</quote></i>';

                                //5000
                                    $Persen_Gt_TotalUsed_5000_summary_cek = round(((($Gt_Used_5000)/$Gt_Budget_5000)*100),2);
                                    if($Persen_Gt_TotalUsed_5000_summary_cek >= 0 ){
                                        $Persen_Gt_TotalUsed_5000_summary = $Persen_Gt_TotalUsed_5000_summary_cek;
                                        
                                    }
                                    else {
                                        $Persen_Gt_TotalUsed_5000_summary = 0;
                                    }
                                    $Persen_Gt_TotalUsed_5000_summary_Kata = '<i><quote class="text-warning">'.$Persen_Gt_TotalUsed_5000_summary.' % from used budget</quote></i>';

                                    
                                    
                            ?>
                            <tr>
                                <td>1000 - PRELIMINARIES</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_1000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_1000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalUsed_1000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_1000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_1000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                            </tr>
                            <tr>
                                <td>2000 - MATERIAL</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_2000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_2000+$Gt_BudgetCost_2000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalUsed_2000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_2000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_2000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalPayment_2000_summary_Kata; ?></td>
                            </tr>
                            <tr>
                                <td>3000 - SUBKONTRAKTOR</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_3000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_3000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_3000; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_3000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalOpname_3000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_3000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalPayment_3000_summary_Kata; ?></td>
                            </tr>
                            <tr>
                                <td>4000 - MANDOR BORONG</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_4000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_4000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_4000; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_4000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalOpname_4000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_4000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalPayment_4000_summary_Kata; ?></td>
                            </tr>
                            <tr>
                                <td>5000 - ALAT</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_5000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_5000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalUsed_5000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_5000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_5000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                            </tr>
                            <tr>
                                <td>6000 - SFAFF PROJECT</td>
                                <td class="text-right"><?php echo number_format($Gt_Budget_6000, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Gt_Used_6000, 2, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_TotalUsed_6000_summary_Kata; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalOpname_6000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                                <td class="text-right"><?php echo number_format($gt_TotalPayment_6000, 2, ',', '.'); ?><br>
                                    <?php echo '<quote class="text-danger"> Not count</quote>'; ?></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    -->
<?php
}
?>