<div class="row">
    <div class="col-sm">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">Summary</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive p-0">
                    <table class="table table-sm table-hover text-nowrap" style="width: 100%;" id='example1'>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Tier</th>
                                <th class="text-right">Basic</th>
                                <th class="text-right">Meal allowance</th>
                                <th class="text-right">Overtime</th>
                                <th class="text-right">THR</th>
                                <th class="text-right">Late Penalty</th>
                                <th class="text-right">Force Majeure</th>
                                <th class="text-right">Attendance Allowance</th>
                                <th class="text-right">Adjustment</th>

                                <th class="text-right">Premi(Emp)</th>
                                <th class="text-right">Premi(Comp)</th>

                                <th class="text-right">Tax allowance</th>
                                <th class="text-right">Tax Base</th>
                                <th class="text-right">Tax Amount</th>
                                <th class="text-right">Take home pay</th>
                                <th class="text-right">Loan Deduction</th>
                                <th class="text-right">Transfer Amount</th>
                                <th class="text-right"></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $NoUrutResult = 1;

                            //GT
                            $Gt_BasicSalary = 0;
                            $Gt_MealAlo = 0;
                            $Gt_OvertimePay = 0;
                            $Gt_Thr = 0;
                            $Gt_LatePinalty = 0;
                            $Gt_TunjAbsen = 0;
                            $Gt_AllAdjustment = 0;
                            $Gt_TaxAlo = 0;
                            $Gt_TaxBase = 0;
                            $Gt_TaxAmount = 0;
                            $Gt_TakeHomePay = 0;

                            $Gt_BpjsDitangungPegawai_result = 0;
                            $Gt_BpjsDitangungPt_result = 0;

                            $Gt_LocalAdj = 0;

                            $Gt_PotonganKasbon = 0;
                            $Gt_TransferAmount = 0;

                            $q1001 = mysqli_query($koneksi, "SELECT
                                                                tr_payroll_result.IdEmployee AS IdEmp_Rslt,
                                                                payroll_ms_employee.NmEmployee AS NmEmp_Rslt,
                                                                tr_payroll_result.IdResult  AS IdResult_Rslt,
                                                                tr_payroll_result.BasicSalary AS BasicSalary_Rslt,
                                                                tr_payroll_result.MealAlo AS MealAlo_Rslt,
                                                                tr_payroll_result.OvertimePay AS OvertimePay_result,
                                                                tr_payroll_result.Thr AS Thr_result,
                                                                tr_payroll_result.LatePinalty AS LatePinalty_result,
                                                                tr_payroll_result.TunjAbsen AS TunjAbsen_result,
                                                                tr_payroll_result.AllAdjustment AS AllAdjustment_result,
                                                                tr_payroll_result.TaxAlo AS TaxAlo_result,
                                                                tr_payroll_result.TaxBase AS TaxBase_result,
                                                                tr_payroll_result.TaxAmount AS TaxAmount_result,
                                                                tr_payroll_result.TakeHomePay AS TakeHomePay_result,
                                                                ms_ter_dt.IdTerHd AS IdTerHd_result,
                                                                ms_ter_dt.PersenTer AS PersenTer_result,
                                                                tr_payroll_result.BpjsDitangungPegawai as BpjsDitangungPegawai_result,
                                                                tr_payroll_result.BpjsDitangungPt AS BpjsDitangungPt_result,
                                                                tr_payroll_result.Split AS Split_result,
                                                                tr_payroll_result.StatusSplit AS StatusSplit_result,
                                                                tr_payroll_result.IdMsEmpDt AS IdMsEmpDt_result,
                                                                tr_payroll_result.LocalAdjustment AS LocalAdjustment_result,
                                                                tr_payroll_result.PotonganKasbon AS PotonganKasbon_result,
                                                                tr_payroll_result.JumlahTransfer AS JumlahTransfer_result
                                                            FROM
                                                                tr_payroll_result
                                                                JOIN payroll_ms_employee ON tr_payroll_result.IdEmployee = payroll_ms_employee.IdEmployee
                                                                JOIN ms_ter_dt ON tr_payroll_result.IdTerDt = ms_ter_dt.IdTerDt
                                                            WHERE
                                                                tr_payroll_result.IdPayroll = '$LastIdPay'
                                                        ");

                            while ($data_q1001 = mysqli_fetch_assoc($q1001)) {
                                $IdResult_Rslt  = $data_q1001['IdResult_Rslt'];

                                $IdEmp_Rslt = $data_q1001['IdEmp_Rslt'];
                                $NmEmp_Rslt = $data_q1001['NmEmp_Rslt'];

                                $BasicSalary_Rslt = $data_q1001['BasicSalary_Rslt'];
                                $MealAlo_Rslt = $data_q1001['MealAlo_Rslt'];
                                $OvertimePay_result = $data_q1001['OvertimePay_result'];
                                $Thr_result = $data_q1001['Thr_result'];
                                $LatePinalty_result = $data_q1001['LatePinalty_result'];
                                $TunjAbsen_result = $data_q1001['TunjAbsen_result'];
                                $AllAdjustment_result = $data_q1001['AllAdjustment_result'];
                                $TaxAlo_result = $data_q1001['TaxAlo_result'];
                                $TaxBase_result = $data_q1001['TaxBase_result'];
                                $TaxAmount_result = $data_q1001['TaxAmount_result'];
                                $TakeHomePay_result = $data_q1001['TakeHomePay_result'];
                                $LocalAdjustment_result = $data_q1001['LocalAdjustment_result'];

                                $IdTerHd_result = $data_q1001['IdTerHd_result'];
                                $PersenTer_result = $data_q1001['PersenTer_result'];

                                //GT
                                $Gt_BasicSalary = $Gt_BasicSalary + $BasicSalary_Rslt;
                                $Gt_MealAlo = $Gt_MealAlo + $MealAlo_Rslt;
                                $Gt_OvertimePay = $Gt_OvertimePay + $OvertimePay_result;
                                $Gt_LatePinalty = $Gt_LatePinalty + $LatePinalty_result;
                                $Gt_Thr = $Gt_Thr + $Thr_result;
                                $Gt_TunjAbsen = $Gt_TunjAbsen + $TunjAbsen_result;
                                $Gt_AllAdjustment = $Gt_AllAdjustment + $AllAdjustment_result;
                                $Gt_TaxAlo = $Gt_TaxAlo + $TaxAlo_result;
                                $Gt_TaxBase = $Gt_TaxBase + $TaxBase_result;
                                $Gt_TaxAmount =  $Gt_TaxAmount + $TaxAmount_result;
                                $Gt_TakeHomePay = $Gt_TakeHomePay + $TakeHomePay_result;
                                $Gt_LocalAdj = $Gt_LocalAdj + $LocalAdjustment_result;

                                //BPJS
                                $BpjsDitangungPegawai_result = $data_q1001['BpjsDitangungPegawai_result'];
                                $BpjsDitangungPt_result = $data_q1001['BpjsDitangungPt_result'];


                                $Gt_BpjsDitangungPegawai_result = $Gt_BpjsDitangungPegawai_result + $BpjsDitangungPegawai_result;
                                $Gt_BpjsDitangungPt_result = $Gt_BpjsDitangungPt_result + $BpjsDitangungPt_result;

                                $Split_result = $data_q1001['Split_result'];
                                $StatusSplit_result = $data_q1001['StatusSplit_result'];
                                $IdMsEmpDt_result = $data_q1001['IdMsEmpDt_result'];

                                if ($Split_result == 'Y' and $StatusSplit_result == 'C') {
                                    //ambil nama
                                    $q1002 = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee_dt.NmEmpDummy,
                                                                        payroll_ms_employee_dt.IdNumber AS NoKtpDummy
                                                                    FROM
                                                                        payroll_ms_employee_dt
                                                                    WHERE
                                                                        payroll_ms_employee_dt.IdMsEmpDt = '$IdMsEmpDt_result' AND 
                                                                        StatusEmpDt = 'Y'
                                                                    ");
                                    $data_q1002 = mysqli_fetch_assoc($q1002);
                                    $NmEmpDummy = $data_q1002['NmEmpDummy'];
                                    $NoKtpDummy = $data_q1002['NoKtpDummy'];

                                    $NmEmpDummyTampil = "<quote class='text-muted'>$NmEmpDummy</quote>";
                                    $NoKtpDummyTampil = "<quote class='text-muted'>$NoKtpDummy</quote>";
                                } else {
                                    $NmEmpDummyTampil = '';
                                    $NoKtpDummyTampil = '';
                                }


                                $PotonganKasbon_result = $data_q1001['PotonganKasbon_result'];
                                $JumlahTransfer_result = $data_q1001['JumlahTransfer_result'];

                                $Gt_PotonganKasbon = $Gt_PotonganKasbon + $PotonganKasbon_result;
                                $Gt_TransferAmount = $Gt_TransferAmount + $JumlahTransfer_result;


                            ?>
                                <tr>
                                    <td><?php echo $NoUrutResult; ?></td>
                                    <td>
                                        <?php echo $IdEmp_Rslt; ?><br>
                                        <?php echo $NoKtpDummyTampil; ?>
                                    </td>
                                    <td>
                                        <?php echo $NmEmp_Rslt; ?><br>
                                        <?php echo $NmEmpDummyTampil; ?>
                                    </td>
                                    <td><?php echo $IdTerHd_result . ' || Tarif ' . $PersenTer_result . ' %'; ?></td>
                                    <td class="text-right"><?php echo number_format($BasicSalary_Rslt); ?></td>
                                    <td class="text-right"><?php echo number_format($MealAlo_Rslt); ?></td>
                                    <td class="text-right"><?php echo number_format($OvertimePay_result); ?></td>
                                    <td class="text-right"><?php echo number_format($Thr_result); ?></td>
                                    <td class="text-right"><?php echo number_format($LatePinalty_result); ?></td>
                                    <td class="text-right"><?php echo number_format($LocalAdjustment_result); ?></td>
                                    <td class="text-right"><?php echo number_format($TunjAbsen_result); ?></td>
                                    <td class="text-right"><?php echo number_format($AllAdjustment_result); ?></td>

                                    <td class="text-right"><?php echo number_format($BpjsDitangungPegawai_result); ?></td>
                                    <td class="text-right"><?php echo number_format($BpjsDitangungPt_result); ?></td>

                                    <td class="text-right"><?php echo number_format($TaxAlo_result); ?></td>
                                    <td class="text-right"><?php echo number_format($TaxBase_result); ?></td>
                                    <td class="text-right"><?php echo number_format($TaxAmount_result); ?></td>
                                    <td class="text-right"><?php echo number_format($TakeHomePay_result); ?></td>
                                    <td class="text-right"><?php echo number_format($PotonganKasbon_result); ?></td>
                                    <td class="text-right"><?php echo number_format($JumlahTransfer_result); ?></td>
                                    <td class="text-right">
                                        <?php
                                        if ($StatusHd_Hd == 'a' or $StatusHd_Hd == 'b') {
                                            echo '<a data-toggle="modal" data-target="#Form_DelResult" onclick="DelResult(' . $NoUrutResult . ');" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-trash"></i></a>';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="text" id="IdEmp_Rslt_view-<?php echo $NoUrutResult; ?>" value="<?php echo $IdEmp_Rslt; ?>" hidden readonly>
                                <input type="text" id="NmEmp_Rslt_view-<?php echo $NoUrutResult; ?>" value="<?php echo $NmEmp_Rslt; ?>" hidden readonly>
                                <input type="text" id="IdResult_Rslt_view-<?php echo $NoUrutResult; ?>" value="<?php echo $IdResult_Rslt; ?>" hidden readonly>
                            <?php
                                $NoUrutResult++;
                            }
                            ?>
                            
                            
                        </tbody>
                        
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>TOTAL</th>
                                <th></th>
                                <th></th>
                                <th class="text-right"><?php echo number_format($Gt_BasicSalary); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_MealAlo); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_OvertimePay); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_Thr); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_LatePinalty); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_LocalAdj); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TunjAbsen); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_AllAdjustment); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_BpjsDitangungPegawai_result); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_BpjsDitangungPt_result); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TaxAlo); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TaxBase); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TaxAmount); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TakeHomePay); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_PotonganKasbon); ?></th>
                                <th class="text-right"><?php echo number_format($Gt_TransferAmount); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>

                        

                    </table>
                    
                     <!--
                    <script>
                        $(function() {
                            $("#example1").DataTable({
                                "responsive": false,
                                "lengthChange": false,
                                "autoWidth": false,
                                "buttons": ["copy", "csv", "excel", "pdf", "print"]
                            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                   
                    <script>
                        $(function() {
                            $("#example1").DataTable({
                                responsive: false,
                                lengthChange: false,
                                autoWidth: false,
                                buttons: [
                                    {
                                        extend: 'copy',
                                        footer: true
                                    },
                                    {
                                        extend: 'csv',
                                        footer: true
                                    },
                                    {
                                        extend: 'excel',
                                        footer: true
                                    },
                                    {
                                        extend: 'pdf',
                                        footer: true
                                    },
                                    {
                                        extend: 'print',
                                        footer: true
                                    }
                                ]
                            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                   -->
                   
                   <!---->
                   <script>
                        $(function() {
                            $("#example1").DataTable({
                                responsive: false,
                                lengthChange: false,
                                autoWidth: false,
                                buttons: [
                                    {
                                        extend: 'copy',
                                        footer: true
                                    },
                                    {
                                        extend: 'csv',
                                        footer: true
                                    },
                                    {
                                        extend: 'excel',
                                        footer: true
                                    },
                                    {
                                        extend: 'pdf',
                                        footer: true
                                    },
                                    {
                                        extend: 'print',
                                        footer: true,
                                        customize: function (win) {
                                            $(win.document.head).append(`
                                                <style>
                                                     @page {
                                                        size: auto;   /* wajib, supaya orientasi muncul kembali */
                                                    }
            
                                                    @media print {
                                                        tfoot {
                                                            display: table-row-group;
                                                        }
                                                        thead {
                                                            display: table-header-group;
                                                        }
                                                    }
                                                </style>
                                            `);
                                        }
                                    }

                                ]
                            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                    
                   


                </div>
            </div>
        </div>
    </div>
</div>

<!-- Proses Data -->
<script>
    function DelResult(Id) {
        $("#PesanError_DelResult, #Loading_DelResult, #BtnReset_DelResult").hide();
        $("#ModalTitle_DelResult").html("Delete");
        $('#Form_DelResult').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDelResult").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDelResult").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormDelResult").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelResult").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormDelResult").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormDelResult").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        //content
        var IdEmp_Rslt_view = $("#IdEmp_Rslt_view-" + Id).val();
        $("#IdEmpRslt_FormDelResult").val(IdEmp_Rslt_view).attr("readonly", "readonly");

        var NmEmp_Rslt_view = $("#NmEmp_Rslt_view-" + Id).val();
        $("#NmEmpRslt_FormDelResult").val(NmEmp_Rslt_view).attr("readonly", "readonly");

        var IdResult_Rslt_view = $("#IdResult_Rslt_view-" + Id).val();
        $("#IdResultRslt_FormDelResult").val(IdResult_Rslt_view).attr("readonly", "readonly");





    }
</script>