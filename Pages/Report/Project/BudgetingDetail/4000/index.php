<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Work Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade show active" id="custom-tabs-two-home" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">
                    <p class="text-warning">* Hanya menampilkan SPK yang sudah di approve dan pembayaran yang sudah diapprove</p>

                    <table class="table table-hover table-sm" id='Table4000Spk' style='width:100%'>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Spk No</th>
                                <th>Mandor</th>
                                <th>Pekerjaan</th>
                                <th class="text-right">Total Spk</th>
                                <th class="text-right">Total Opname</th>
                                <th class="text-right">Total Payment</th>
                                <th class="text-right">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUpah = 1;

                            $gt_TotalSpk_4000 = 0;
                            $gt_TotalOpname_4000 = 0;
                            $gt_TotalPayment_4000 = 0;

                            $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_upah_hd.IdSpkUpahHd,
                                                                tr_spk_upah_hd.TglCreateSpkUpahHd,
                                                                tr_spk_upah_hd.NmPekerjaan,
                                                                tr_spk_upah_hd.IdMandor,
                                                                tr_spk_upah_hd.DppSpk AS TotalSpk,
                                                                ms_mandor.NmMandor,
                                                                tr_spk_upah_hd.IdPph
                                                            FROM
                                                                tr_spk_upah_hd,
                                                                ms_mandor
                                                            WHERE
                                                                tr_spk_upah_hd.IdProject = '" . $IdProject . "' AND
                                                                tr_spk_upah_hd.StatusSpkUpahHd not in('a','b') AND
                                                                tr_spk_upah_hd.IdMandor  = ms_mandor.IdMandor
                                                            ");
                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdSpkUpahHd = $data_q1['IdSpkUpahHd'];
                                $TglCreateSpkUpahHd = $data_q1['TglCreateSpkUpahHd'];
                                $NmPekerjaan = $data_q1['NmPekerjaan'];
                                $IdMandor = $data_q1['IdMandor'];
                                $TotalSpk_4000 = $data_q1['TotalSpk'];
                                $NmMandor = $data_q1['NmMandor'];
                                
                                //pph
                                $IdPph = $data_q1['IdPph'];
                                $qPph = mysqli_query($koneksi,"SELECT
                                                                    KetTax AS KetPph,
                                                                    NilaiTax AS PersenPph
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '".$IdPph."'
                                                                ");
                                $data_qPph = mysqli_fetch_array($qPph);
                                    $PersenPph = $data_qPph['PersenPph'];
                                

                                //mengambil total opname
                                $q1_op = mysqli_query($koneksi, "SELECT
                                                                            SUM(TotalOpname) AS TotalOpname
                                                                        FROM
                                                                            tr_opname_upah_hd
                                                                        WHERE
                                                                            tr_opname_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            tr_opname_upah_hd.StatusOpnameUpahHd not in('a','b')
                                                                        ");
                                $data_q1_op = mysqli_fetch_assoc($q1_op);
                                
                                $TotalOpname_4000 = $data_q1_op['TotalOpname'];
                               
                               
                                
                                
                                
                                

                                //mengambil total opname
                                $q1_pay = mysqli_query($koneksi, "SELECT
                                                                            SUM(DppTagihan) AS TotalPayment,
                                                                            SUM(DppAdvPayment) AS DppAdvPayment,
                                                                            SUM(TotalPotonganCn) AS TotalPotonganCn,
                                                                            SUM(DppRetensi) AS DppRetensi
                                                                            
                                                                        FROM
                                                                            tr_upah_payment
                                                                        WHERE
                                                                            tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            tr_upah_payment.StatusUpahPay = 'd' 
                                                                        ");
                                $data_q1_pay = mysqli_fetch_assoc($q1_pay);
                                $TotalPayment_4000_Kotor = $data_q1_pay['TotalPayment'];
                                $DppAdvPayment_4000 = $data_q1_pay['DppAdvPayment'];
                                $TotalPotonganCn_4000 = $data_q1_pay['TotalPotonganCn'];
                                $DppRetensi_4000 = $data_q1_pay['DppRetensi'];
                                
                                
                                $TotalPayment_4000 = $TotalPayment_4000_Kotor + $DppAdvPayment_4000+ $TotalPotonganCn_4000+$DppRetensi_4000;
                                
   

                                //total
                                $gt_TotalSpk_4000 = $gt_TotalSpk_4000 + $TotalSpk_4000;
                                $gt_TotalOpname_4000 = $gt_TotalOpname_4000 + $TotalOpname_4000;
                                $gt_TotalPayment_4000 = $gt_TotalPayment_4000 + $TotalPayment_4000;

                                //persen
                                $PersenOpname_4000 = ($TotalOpname_4000 / $TotalSpk_4000) * 100;
                                $PersenPayment_4000 = ($TotalPayment_4000 / $TotalSpk_4000) * 100;
                                
                               
                                
                                
                               
                                



                            ?>
                                <tr>
                                    <td class='align-middle'><?php echo $NoUpah; ?></td>
                                    <td class='align-middle'><?php echo datetoindo($TglCreateSpkUpahHd); ?></td>
                                    <td class='align-middle'><?php echo $IdSpkUpahHd; ?></td>
                                    <td><?php echo $IdMandor . ' <br> ' . $NmMandor; ?></td>
                                    <td class='align-middle'><?php echo $NmPekerjaan; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalSpk_4000, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalOpname_4000, 0, ',', '.'); ?><br>
                                        <quote class="text-warning"><i><?php echo number_format($PersenOpname_4000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalPayment_4000, 0, ',', '.'); ?><br>
                                        <quote class="text-warning"><i><?php echo number_format($PersenPayment_4000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                    </td>
                                    <td class="text-right align-middle">
                                        <a target="_blank" href="media?page=c268&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $IdSpkUpahHd . '&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-outline-info btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                    </td>
                                </tr>
                            <?php
                                $NoUpah++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <?php
                            $PersenGt_Opname_4000 = ($gt_TotalOpname_4000 / $gt_TotalSpk_4000) * 100;
                            $PersenGt_Payment_4000 = ($gt_TotalPayment_4000 / $gt_TotalSpk_4000) * 100;
                            ?>
                            <tr>
                                <th colspan='5'>TOTAL</th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_TotalSpk_4000, 0, ',', '.'); ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($gt_TotalOpname_4000, 0, ',', '.'); ?><br>
                                    <quote class="text-warning"><i><?php echo number_format($PersenGt_Opname_4000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($gt_TotalPayment_4000, 0, ',', '.'); ?><br>
                                    <quote class="text-warning"><i><?php echo number_format($PersenGt_Payment_4000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <script>
                        $(function() {
                            $('#Table4000Spk').DataTable({
                                "paging": false,
                                "lengthChange": true,
                                "searching": true,
                                "ordering": false,
                                "info": false,
                                "autoWidth": true,
                                "responsive": true,
                                "order": [1, "asc"],
                                "language": {
                                    "decimal": ",",
                                    "thousands": "."
                                },
                                "buttons": ["copy", "csv", "excel", "pdf", "print"]
                            }).buttons().container().appendTo('#Table4000Spk_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade" id="custom-tabs-two-profile" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
                    <table class="table table-bordered table-hover table-sm" style="width: 100%;" id='Table4000Budget'>
                        <thead>
                            <tr>
                                <th class="col-1">No</th>
                                <th >Account Code</th>
                                <th >Account Name</th>
                                <th class='text-right'>Budget</th>
                                <th class='text-right'>Terpakai Di SPK</th>
                                <th class='text-right'>Sisa Budget Terhadap SPK</th>
                                <th class='text-right'>SPK Terbayar</th>
                                <th class='text-right'>Sisa Budget Terhadap SPK Terbayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_Budget_4000 = 0;
                            $Gt_Used_4000 = 0;
                            $Gt_Avail = 0;
                            
                            $Gt_SpkTerbayar = 0;
                            $Gt_SisaSpkTerbayarVsBudget = 0;

                            $q4 = mysqli_query($koneksi, "SELECT
                                                                tr_project_rap_dt.KdMsCoaProjectDt,
                                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                                SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget
                                                            FROM
                                                                tr_project_rap_dt,
                                                                ms_coa_project_dt
                                                            WHERE
                                                                tr_project_rap_dt.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                ms_coa_project_dt.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_detail . "'
                                                            GROUP BY
                                                                tr_project_rap_dt.KdMsCoaProjectDt
                                                            ORDER BY
                                                                tr_project_rap_dt.KdMsCoaProjectDt
                                                        ");
                            while ($data_q4 = mysqli_fetch_array($q4)) {
                                $KdMsCoaProjectDt = $data_q4['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q4['NmMsCoaProjectDt'];

                                $TotalBudget = $data_q4['TotalBudget'];
                                $Gt_Budget_4000 = $Gt_Budget_4000 + $TotalBudget;

                                //ABIL BIDTET TEPAKAI DI SPK
                                $q5 = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_spk_upah_dt.Subtotal) AS TotalCredit
                                                                        FROM
                                                                            tr_spk_upah_dt,
                                                                            tr_spk_upah_hd
                                                                         WHERE
                                                                            tr_spk_upah_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                            tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                                                            tr_spk_upah_hd.IdProject = '" . $IdProject . "' AND
                                                                            tr_spk_upah_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_detail . "' AND
                                                                            tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                                    ");
                                $data_q5 = mysqli_fetch_array($q5);
                                $TotalCredit = $data_q5['TotalCredit'];
                                $AvaiBudget = $TotalBudget - $TotalCredit;

                                $Gt_Used_4000 = $Gt_Used_4000 + $TotalCredit;
                                $Gt_Avail = $Gt_Avail + $AvaiBudget;

                                //persen
                                $PersenUsed_Cek = round((($TotalCredit / $TotalBudget) * 100), 2);
                                if ($PersenUsed_Cek >= 0) {
                                    $PersenUsed = $PersenUsed_Cek;
                                } else {
                                    $PersenUsed = 0;
                                }
                                $PersenUsed_Kata = '<i><quote class="text-warning">' . $PersenUsed . ' % from budget</quote></i>';

                                $PersenAvail_Cek = round((($AvaiBudget / $TotalBudget) * 100), 2);
                                if ($PersenAvail_Cek >= 0) {
                                    $PersenAvail = $PersenAvail_Cek;
                                } else {
                                    $PersenAvail = 0;
                                }
                                $PersenAvail_Kata = '<i><quote class="text-warning">' . $PersenAvail . ' % from budget</quote></i>';
                                
                                
                                
                                //CEK BUDGET YAANG SUDAH DIBAYAR
                                $Gt_DppTerbayar = 0;
                                $Gt_DppAdvPayment = 0;
                                $Gt_TotalPotonganCn = 0;
                                $Gt_DppRetensi = 0;
                                   
                                //echo '<br>';
                                //echo 'KdMsCoaProjectDt = '.$KdMsCoaProjectDt.'<br>';
                                   
                                $q6 = mysqli_query($koneksi, " SELECT
                                                                    tr_upah_payment.IdUpahPayment,
                                                                    tr_upah_payment.DppTagihan AS DppTagihanTerbayar,
                                                                    tr_upah_payment.DppAdvPayment AS DppAdvPaymentTerbayar,
                                                                    tr_upah_payment.TotalPotonganCn AS TotalPotonganCnTerbayar,
                                                                    tr_upah_payment.DppRetensi AS DppRetensiTerbayar
                                                                FROM
                                                                    tr_upah_payment,
                                                                    tr_spk_upah_dt,
                                                                    tr_spk_upah_hd
                                                                WHERE
                                                                    tr_upah_payment.StatusUpahPay = 'd' AND
                                                                    tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                    tr_upah_payment.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                    tr_spk_upah_hd.IdProject = '$IdProject' AND         
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '$KdMsCoaProjectDt' and
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b' and
                                                                    tr_spk_upah_dt.IdTrRapHd = '$IdTrRapHd'  
                                                                group BY
                                                                	tr_upah_payment.IdUpahPayment;
                                                            ");
                                                            
                                $ada123 = mysqli_num_rows($q6);
                                
                                //echo 'ada123 = '.$ada123.'<br>';
                                                            
                                                            
                                while($data_q6 = mysqli_fetch_assoc($q6)){
                                    $DppTagihanTerbayar = $data_q6['DppTagihanTerbayar'];
                                    $DppAdvPaymentTerbayar = $data_q6['DppAdvPaymentTerbayar'];
                                    $TotalPotonganCnTerbayar = $data_q6['TotalPotonganCnTerbayar'];
                                    $DppRetensiTerbayar = $data_q6['DppRetensiTerbayar'];
                                    $IdUpahPayment  = $data_q6['IdUpahPayment'];
                                    
                                  
                                        $Gt_DppTerbayar = $Gt_DppTerbayar+$DppTagihanTerbayar;
                                        $Gt_DppAdvPayment  = $Gt_DppAdvPayment+$DppAdvPaymentTerbayar;
                                        $Gt_TotalPotonganCn  = $Gt_TotalPotonganCn+$TotalPotonganCnTerbayar;
                                        $Gt_DppRetensi  = $Gt_DppRetensi+$DppRetensiTerbayar;
                                        
                                       
                                        $GtDppAllTerbayarcek = $Gt_DppTerbayar + $Gt_DppAdvPayment+$Gt_TotalPotonganCn+$Gt_DppRetensi;
                                }
                                
                                if($ada123 != 0){
                                    $GtDppAllTerbayar = $GtDppAllTerbayarcek;
                                }
                                else {
                                    $GtDppAllTerbayar = 0;
                                }
                                   
                                
                                
                                $PersenTerbayar_Cek = round((($GtDppAllTerbayar / $TotalBudget) * 100), 2);
                                if ($PersenTerbayar_Cek >= 0) {
                                    $PersenTerbayar = $PersenTerbayar_Cek;
                                } else {
                                    $PersenTerbayar = 0;
                                }
                                $PersenTerbayar_Kata = '<i><quote class="text-warning">' . $PersenTerbayar . ' % from budget</quote></i>';
                                
                                
                                
                                $SisaBudgetVsSpkTerbayar = $TotalBudget - $GtDppAllTerbayar;
                                $PersenSisaBudgetVsSpkTerbayar_Cek = round((($SisaBudgetVsSpkTerbayar / $TotalBudget) * 100), 2);
                                if ($PersenSisaBudgetVsSpkTerbayar_Cek >= 0) {
                                    $PersenSisaBudgetVsSpkTerbayar = $PersenSisaBudgetVsSpkTerbayar_Cek;
                                } else {
                                    $PersenSisaBudgetVsSpkTerbayar = 0;
                                }
                                $PersenSisaBudgetVsSpkTerbayar_Cek_Kata = '<i><quote class="text-warning">' . $PersenSisaBudgetVsSpkTerbayar . ' % from budget</quote></i>';
                                
                               
                                
                                $PersenTerbayar_Cek = round((($GtDppAllTerbayar / $TotalBudget) * 100), 2);
                                if ($PersenTerbayar_Cek >= 0) {
                                    $PersenTerbayar = $PersenTerbayar_Cek;
                                } else {
                                    $PersenTerbayar = 0;
                                }
                                $PersenTerbayar_Kata = '<i><quote class="text-warning">' . $PersenTerbayar . ' % from budget</quote></i>';
                                

                            ?>
                                <tr>
                                    <td class="align-middle"><?php echo $no; ?></td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt; ?></td>
                                    <td class="align-middle"><?php echo $NmMsCoaProjectDt; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget, 0, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalCredit, 0, ',', '.'); ?><br>
                                        <?php echo $PersenUsed_Kata; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget, 0, ',', '.'); ?><br>
                                        <?php echo $PersenAvail_Kata; ?>
                                    </td>
                                    <td class="text-right">
                                         <?php echo number_format($GtDppAllTerbayar, 0, ',', '.'); ?><br>
                                         <?php echo $PersenTerbayar_Kata; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($SisaBudgetVsSpkTerbayar, 0, ',', '.'); ?><br>
                                         <?php echo $PersenSisaBudgetVsSpkTerbayar_Cek_Kata; ?>
                                    </td>
                                    
                                </tr>
                            <?php
                                $no++;
                                 $Gt_SpkTerbayar = $Gt_SpkTerbayar + $GtDppAllTerbayar;
                                 $Gt_SisaSpkTerbayarVsBudget = $Gt_SisaSpkTerbayarVsBudget + $SisaBudgetVsSpkTerbayar;
                            }
                           
                            ?>
                        </tbody>

                        <tfoot>
                            <?php
                                $Persen_Gt_Avail_cek = round((($Gt_Avail/$Gt_Budget_4000)*100),2);
                                    if($Persen_Gt_Avail_cek >= 0 ){
                                        $Persen_Gt_Avail = $Persen_Gt_Avail_cek;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Avail = 0;
                                    }
                                    $Persen_Gt_Avail_Kata = '<i><quote class="text-warning">'.$Persen_Gt_Avail.' % from budget</quote></i>';

                                $Persen_Gt_Used_cek = round((($Gt_Used_4000/$Gt_Budget_4000)*100),2);
                                    if($Persen_Gt_Used_cek >= 0 ){
                                        $Persen_Gt_Used = $Persen_Gt_Used_cek;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Used = 0;
                                    }
                                    $Persen_Gt_Used_Kata_4000 = '<i><quote class="text-warning">'.$Persen_Gt_Used.' % from budget</quote></i>';
                                    
                                    
                                $Persen_Gt_Terbayar_cek = round((($Gt_SpkTerbayar/$Gt_Budget_4000)*100),2);
                                    if($Persen_Gt_Terbayar_cek >= 0 ){
                                        $Persen_Gt_Terbayar = $Persen_Gt_Terbayar_cek;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Terbayar = 0;
                                    }
                                    $Persen_Gt_Terbayar_Kata = '<i><quote class="text-warning">'.$Persen_Gt_Terbayar.' % from budget</quote></i>';
                                    
                                $Gt_SisaSpkTerbayarVsBudget_cek = round((($Gt_SisaSpkTerbayarVsBudget/$Gt_Budget_4000)*100),2);
                                    if($Persen_Gt_SisaSpkTerbayarVsBudget_cek >= 0 ){
                                        $Persen_Gt_SisaSpkTerbayarVsBudget = $Gt_SisaSpkTerbayarVsBudget_cek;
                                        
                                    }
                                    else {
                                        $Persen_Gt_SisaSpkTerbayarVsBudget = 0;
                                    }
                                    $Persen_Gt_SisaSpkTerbayarVsBudget_Kata = '<i><quote class="text-warning">'.$Persen_Gt_SisaSpkTerbayarVsBudget.' % from budget</quote></i>';

                            ?>
                            <tr>
                                <th colspan="3" class="align-middle">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_4000, 2, ',', '.'); ?></th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Used_4000,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_4000; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_Avail_Kata; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_SpkTerbayar,0,',','.'); ?><br>
                                     <?php echo $Persen_Gt_Terbayar_Kata; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_SisaSpkTerbayarVsBudget,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_SisaSpkTerbayarVsBudget_Kata; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>


                    <script>
                        $(function() {
                            $('#Table4000Budget').DataTable({
                                "paging": false,
                                "lengthChange": true,
                                "searching": true,
                                "ordering": false,
                                "info": false,
                                "autoWidth": true,
                                "responsive": true,
                                "order": [1, "asc"],
                                "language": {
                                    "decimal": ",",
                                    "thousands": "."
                                },
                                "buttons": ["copy", "csv", "excel", "pdf", "print"]
                            }).buttons().container().appendTo('#Table4000Budget_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>