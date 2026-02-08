<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <table id="InvTable" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Doc No</th>
                                <th>Inv Date</th>
                                <td>Inv To</td>
                                <th>Type</th>
                                <th>Status</th>
                                <td class="text-right">Amount</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $no = 1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_finance_invoicing.IdInv,
                                                                tr_finance_invoicing.DateInv,
                                                                tr_finance_invoicing.NoReferensi,
                                                                tr_finance_invoicing.TotalInv,
                                                                tr_project.NmProject AS NmProject1,
                                                                tr_finance_invoicing.KetInv,
                                                                tr_finance_invoicing.StatusInv,
                                                                tr_project_realisasi_hd.IdTrPengajuanOwnerHd,
                                                                tr_project_realisasi_hd.IdProjectBqHd
                                                            FROM
                                                                tr_finance_invoicing,
                                                                tr_project,
                                                                tr_project_realisasi_hd
                                                            WHERE
                                                                tr_finance_invoicing.IdProject = '".$IdProjectDefault."' AND
                                                                tr_finance_invoicing.IdProject = tr_project.IdProject AND
                                                                tr_finance_invoicing.NoReferensi = tr_project_realisasi_hd.IdTrRealisasiHd AND
                                                                tr_finance_invoicing.StatusInv != 'd'

                                                                
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdInv = $data_q1['IdInv'];
                                    $DateInv = $data_q1['DateInv'];
                                    $TotalInv = $data_q1['TotalInv'];

                                    $NmProject1 = $data_q1['NmProject1'];
                                    $KetInv = $data_q1['KetInv'];

                                    $NoReferensi = $data_q1['NoReferensi'];
                                    
                                    $TypeTransaksi = substr($NoReferensi,4,3);
                                    if($TypeTransaksi == 'WIR'){
                                        //type progress claim 
                                        $NmTypeTransaksi = 'Progress Pekerjaan';

                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        ms_customer.NmCustomer AS InvoiceTo
                                                                    from
                                                                        tr_project,
                                                                        ms_customer
                                                                    WHERE
                                                                        tr_project.IdProject = '".$IdProjectDefault."'  AND
                                                                        tr_project.IdCustomer = ms_customer.IdCustomer
                                                                    ");
                                        
                                    }

                                    $data_q2 = mysqli_fetch_array($q2);
                                    $InvoiceTo = $data_q2['InvoiceTo'];

                                    //status
                                    $StatusInv = $data_q1['StatusInv'];
                                    if($StatusInv == 'a'){
                                        $StatusInvKata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                                    }
                                    else if($StatusInv == 'b'){
                                        $StatusInvKata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                                    }
                                    else if($StatusInv == 'c'){
                                        $StatusInvKata = '<i class="fa-solid fa-lock text-danger"></i> Invoice Issued';
                                    }

                                    $IdTrPengajuanOwnerHd = $data_q1['IdTrPengajuanOwnerHd'];
                                    $IdProjectBqHd = $data_q1['IdProjectBqHd'];

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdInv; ?></td>
                                            <td><?php echo datetoindo($DateInv); ?></td>
                                            <td><?php echo ucfirst(strtolower($InvoiceTo)); ?></td>
                                            <td>
                                                <quote class="text-muted"><?php echo $NmTypeTransaksi; ?></quote><br>
                                                <?php echo $NoReferensi; ?>
                                            </td>
                                            <td><?php echo $StatusInvKata; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalInv,0,',','.'); ?></td>
                                            <td>
                                                <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportSummary?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanOwnerHd.'&detail_3='.$IdProjectBqHd.'&detail_4=0&detail_5=0&detail_6='.$NoReferensi); ?>' class="btn btn-xs bg-gradient-secondary" target="_blank">Progress</a>
                                                <?php
                                                    if($StatusInv == 'a'){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_PostInv" onclick="PostInv(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs">Posting</a>
                                                        <?php
                                                    }
                                                    if($StatusInv == 'b'){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_ApproveInv" onclick="ApproveInv(<?php echo $no; ?>);" class="btn btn-success btn-xs">Approve</a>
                                                        <?php
                                                    }
                                                    if($StatusInv == 'c'){
                                                        ?>
                                                            <a href='Pages\Finance\Invoicing\Project\Report\index?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$NoReferensi.'&detail_3='.$IdInv.'&detail_4='.$TypeTransaksi); ?>' class="btn btn-xs bg-gradient-secondary" target="_blank">Invoice</a>
                                                        <?php
                                                    }
                                                    
                                                ?>
                                            </td>
                                        </tr>

                                        <input type="text" id="IdInv_view-<?php echo $no; ?>" value="<?php echo $IdInv; ?>" hidden>
                                        <input type="text" id="DateInv_view-<?php echo $no; ?>" value="<?php echo datetoindo($DateInv); ?>" hidden>
                                        <input type="text" id="InvoiceTo_view-<?php echo $no; ?>" value="<?php echo ucfirst(strtolower($InvoiceTo)); ?>" hidden>
                                        <input type="text" id="TypeTransaksi_view-<?php echo $no; ?>" value="<?php echo $TypeTransaksi; ?>" hidden>
                                        <input type="text" id="NoReferensi_view-<?php echo $no; ?>" value="<?php echo $NoReferensi; ?>" hidden>
                                        <input type="text" id="KetInv_view-<?php echo $no; ?>" value="<?php echo $KetInv; ?>" hidden>

                                    <?php
                                    $no++;
                                }
                            ?>

                            <input type="number" id="IdProject_view" value="<?php echo $IdProjectDefault; ?>" hidden>
                            <input type="text" id="NmProject_view" value="<?php echo $NmProject1; ?>" hidden>
                        </tbody>
                    </table>
                </div>
            </div>
        
        </div>
    </div>
    
</body>

<!-- table properties -->
    <script>
        $(function() {
            $('#InvTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script> 
    
    
<!-- Posting -->
    <script>
        function PostInv(no) {
            $("#PesanError_PostInv, #BtnReset_PostInv, #Loading_PostInv, #DetailControllerDiv").hide();
            $("#ModalTitle_PostInv").html("Posting Invoice");

            var IdProject_view = $("#IdProject_view").val();
            $("#IdProject_FormAddInv").val(IdProject_view).attr("readonly","readonly");

            var NmProject_view = $("#NmProject_view").val();
            $("#NmProject_FormAddInv").val(NmProject_view).attr("readonly","readonly");

            var IdInv_view = $("#IdInv_view-" + no).val();
            $("#IdInv_FormAddInv").val(IdInv_view).attr("readonly","readonly");

            var DateInv_view = $("#DateInv_view-" + no).val();
            $("#DateInv_FormAddInv").val(DateInv_view).attr("readonly","readonly");

            var InvoiceTo_view = $("#InvoiceTo_view-" + no).val();
            $("#InvoiceTo_FormAddInv").val(InvoiceTo_view).attr("readonly","readonly");

            var TypeTransaksi_view = $("#TypeTransaksi_view-" + no).val();
            $("#TypeTransaksi_FormAddInv").val(TypeTransaksi_view).attr("readonly","readonly");

            var NoReferensi_view = $("#NoReferensi_view-" + no).val();
            $("#NoReferensi_FormAddInv").val(NoReferensi_view).attr("readonly","readonly");

            var KetInv_view = $("#KetInv_view-" + no).val();
            $("#KetInv_FormAddInv").val(KetInv_view).attr("readonly","readonly");
            

        }
    </script>

<!-- Approve -->
    <script>
        function ApproveInv(no) {
            $("#PesanError_ApproveInv, #BtnReset_ApproveInv, #Loading_ApproveInv, #DetailControllerDiv").hide();
            $("#ModalTitle_ApproveInv").html("Approval Invoice");

            var IdProject_view = $("#IdProject_view").val();
            $("#IdProject_FormApproveInv").val(IdProject_view).attr("readonly","readonly");

            var NmProject_view = $("#NmProject_view").val();
            $("#NmProject_FormApproveInv").val(NmProject_view).attr("readonly","readonly");

            var IdInv_view = $("#IdInv_view-" + no).val();
            $("#IdInv_FormApproveInv").val(IdInv_view).attr("readonly","readonly");

            var DateInv_view = $("#DateInv_view-" + no).val();
            $("#DateInv_FormApproveInv").val(DateInv_view).attr("readonly","readonly");

            var InvoiceTo_view = $("#InvoiceTo_view-" + no).val();
            $("#InvoiceTo_FormApproveInv").val(InvoiceTo_view).attr("readonly","readonly");

            var TypeTransaksi_view = $("#TypeTransaksi_view-" + no).val();
            $("#TypeTransaksi_FormApproveInv").val(TypeTransaksi_view).attr("readonly","readonly");

            var NoReferensi_view = $("#NoReferensi_view-" + no).val();
            $("#NoReferensi_FormApproveInv").val(NoReferensi_view).attr("readonly","readonly");

            var KetInv_view = $("#KetInv_view-" + no).val();
            $("#KetInv_FormApproveInv").val(KetInv_view).attr("readonly","readonly");
            

        }
    </script>




</html>

