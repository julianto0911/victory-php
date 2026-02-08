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
                    <table id="TableBank" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Type</th>
                                <th>Document No</th>
                                <th>To / From</th>
                                <th>Tanggal</th>
                                <th>No Referensi</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="text-right">Amount</th>
                                <th style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_cashbank_hd.IdTrCashBankHd,
                                                                tr_cashbank_hd.KeluarMasuk,
                                                                tr_cashbank_hd.TglCashBank,
                                                                tr_cashbank_hd.IdReferensi,
                                                                tr_cashbank_hd.IdProject,
                                                                tr_cashbank_hd.KetHd,
                                                                tr_cashbank_hd.StatusCashBank,
                                                                tr_cashbank_hd.TotalCashBank,
                                                                tr_cashbank_hd.ApproveDate,
                                                                tr_cashbank_hd.ApproveBy,
                                                                tr_cashbank_hd.IdLawanTransaksi,
                                                                tr_cashbank_hd.TypeTransaksi,
                                                                tr_cashbank_hd.NoReferensi AS ReferensiKasBank,
                                                                tr_project.NmProject
                                                            FROM
                                                                tr_cashbank_hd,
                                                                tr_project
                                                            WHERE
                                                                tr_cashbank_hd.IdProject = tr_project.IdProject AND
                                                                tr_cashbank_hd.TypeCashBank = '".$TypeCashBank."' AND
                                                                tr_cashbank_hd.IdMasukDana = '".$IdMsBank."' 
                                                            ORDER BY
                                                                tr_cashbank_hd.StatusCashBank
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdTrCashBankHd = $data_q1['IdTrCashBankHd'];
                                    $TglCashBank = $data_q1['TglCashBank'];
                                    $IdReferensi = $data_q1['IdReferensi'];
                                    $IdProject = $data_q1['IdProject'];
                                    $NmProject = $data_q1['NmProject'];
                                    $KetHd  = $data_q1['KetHd'];
                                    $TotalCashBank = $data_q1['TotalCashBank'];
                                    $ReferensiKasBank = $data_q1['ReferensiKasBank'];

                                    //$Cek_IdReferensi = substr($IdReferensi,4,3);
                                    $TypeTransaksi = $data_q1['TypeTransaksi'];
                                    $IdLawanTransaksi = $data_q1['IdLawanTransaksi'];

                                    if($TypeTransaksi != 'MCB'){
                                        $IdReferensi = $data_q1['IdReferensi'];
                                    }
                                    else{
                                        //manual input
                                        $IdReferensi = 'ManualInput';
                                    }

                                    //MENCARI LAWAN TRANSAKSI
                                    //dari transaksi material po
                                    if($TypeTransaksi == 'MPO'){
                                        
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmSupplier AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '".$IdLawanTransaksi."'
                                                                    ");
                                        
                                    }

                                    //dari transaksi material po
                                    else if($TypeTransaksi == 'INV'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmCustomer AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_customer
                                                                    WHERE
                                                                        IdCustomer  = '".$IdLawanTransaksi."'
                                                                    ");

                                        //mengambil WIR invoicing tr_finance_invoicing
                                        $q3 =  mysqli_query($koneksi,"SELECT
                                                                            tr_finance_invoicing.NoReferensi AS NoRefAsal
                                                                        FROM
                                                                            tr_finance_invoicing
                                                                        WHERE
                                                                            tr_finance_invoicing.IdInv = '".$IdReferensi."'
                                                                        ");
                                        $data_q3 = mysqli_fetch_array($q3);

                                        $NoRefAsal = $data_q3['NoRefAsal'];
                                        $TypeTransaksiAsal = substr($NoRefAsal,4,3);
                                        
                                    }
                                    //dari manual Cash bank
                                    else if($TypeTransaksi == 'MCB' or $TypeTransaksi == 'PPO'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmManualCashbank AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_cashbank_manual_lawantransaksi
                                                                    WHERE
                                                                        IdManualCashbank = '".$IdLawanTransaksi."'
                                                                    ");

                                    }

                                    //dari po alat
                                    else if($TypeTransaksi == 'SPA'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmSupplier AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '".$IdLawanTransaksi."'
                                                                    ");

                                    }

                                    //dari opname upah
                                    else if($TypeTransaksi == 'SPU'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmMandor AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_mandor
                                                                    WHERE
                                                                        IdMandor  = '".$IdLawanTransaksi."'
                                                                    ");

                                    }

                                    

                                    //dari PO subkon
                                    else if($TypeTransaksi == 'SPS'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmSupplier AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '".$IdLawanTransaksi."'
                                                                    ");

                                    }

                                    //dari sewa alat
                                    else if($TypeTransaksi == 'SSA'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmSupplier AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '".$IdLawanTransaksi."'
                                                                    ");

                                    }
                                    
                                    //dari beli alat
                                    else if($TypeTransaksi == 'SBA'){
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        NmSupplier AS NmLawanTransaksi
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '".$IdLawanTransaksi."'
                                                                    ");

                                    }


                                    $data_q2 = mysqli_fetch_array($q2);
                                    $NmLawanTransaksi = $data_q2['NmLawanTransaksi'];


                                    $StatusCashBank = $data_q1['StatusCashBank']; 
                                    if($StatusCashBank == 'a'){
                                        $StatusCashBankKata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                                    }
                                    else if($StatusCashBank == 'b'){
                                        $StatusCashBankKata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                                    }
                                    else if($StatusCashBank == 'c'){
                                        $StatusCashBankKata = '<i class="fa-solid fa-lock text-danger"></i> Receipt Issued';
                                    }
                                    else if($StatusCashBank == 'm'){
                                        $StatusCashBankKata = '<i class="fa-solid fa-lock text-info"></i> New Manual Input';
                                    }

                                    $KeluarMasuk = $data_q1['KeluarMasuk'];
                                    if($KeluarMasuk == 'i' AND $TypeCashBank == 'bank'){
                                        $KeluarMasukKata = '<span class="badge badge-success text-sm col-12">IN</span>';
                                        $KeluarMasukKata1 = 'Bank Inflow';
                                    }
                                    else if($KeluarMasuk == 'i' AND $TypeCashBank == 'kas'){
                                        $KeluarMasukKata = '<span class="badge badge-success text-sm col-12">IN</span>';
                                        $KeluarMasukKata1 = 'Cash Inflow';
                                    }
                                    else if($KeluarMasuk == 'o' AND $TypeCashBank == 'bank'){
                                        $KeluarMasukKata = '<span class="badge badge-danger text-sm col-12">OUT</span>';
                                        $KeluarMasukKata1 = 'Bank Outflow';
                                    }
                                    else if($KeluarMasuk == 'o' AND $TypeCashBank == 'kas'){
                                        $KeluarMasukKata = '<span class="badge badge-danger text-sm col-12">OUT</span>';
                                        $KeluarMasukKata1 = 'Cash Outflow';
                                    }


                                    //mengamambil detail lawan transaksi
                                    if($TypeCashBank == 'bank'){
                                        $q10 = mysqli_query($koneksi,"SELECT
                                                                        NmMsBank AS NmLawanTransaksi,
                                                                        NoRekening AS NoRekLawanTransaksi,
                                                                        KetMsBank AS KetLawanTransaksi,
                                                                        KdCoaDetail AS KdCoaDetail_Header
                                                                    FROM
                                                                        ms_bank
                                                                    WHERE
                                                                        IdMsBank = '".$IdMsBank."'
                                                                    ");
                                    }
                                    else if($TypeCashBank == 'kas'){
                                        $q10 = mysqli_query($koneksi,"SELECT
                                                                        NmMsKas AS NmLawanTransaksi,
                                                                        PosisiKas AS NoRekLawanTransaksi,
                                                                        KetMsKas AS KetLawanTransaksi,
                                                                        KdCoaDetail AS KdCoaDetail_Header
                                                                    FROM
                                                                        ms_kas
                                                                    WHERE
                                                                        IdMsKas = '".$IdMsBank."'
                                                                    ");
                                    }

                                    $data_q10 = mysqli_fetch_array($q10);

                                    $KdCoaDetail_Header = $data_q10['KdCoaDetail_Header']; 

                                    $KetMsBank = $data_q10['KetLawanTransaksi']; 
                                    $NoRekening = $data_q10['NoRekLawanTransaksi'];
                                    $BankDetail = $KetMsBank.' #'.$NoRekening;

                                    $ApproveDate = $data_q1['ApproveDate'];
                                    $ApproveBy = $data_q1['ApproveBy'];

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td>
                                                <?php echo $KeluarMasukKata; ?>
                                            </td>
                                            <td><?php echo $IdTrCashBankHd; ?></td>
                                            <td>
                                                <?php echo $NmLawanTransaksi; ?><br>
                                                <quote class="text-muted">Project : <?php echo $NmProject; ?></quote>
                                            </td>
                                            <td><?php echo datetoindo($TglCashBank); ?></td>
                                            <td> 
                                                <?php
                                                    if($TypeTransaksi == 'INV'){
                                                        ?>
                                                            <a href='Pages\Finance\Invoicing\Project\Report\index?<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoRefAsal.'&detail_3='.$IdReferensi.'&detail_4='.$TypeTransaksiAsal); ?>' target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'MPO'){
                                                        ?>
                                                            <!--<a href='Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/PoReportPrint?<?php echo ('detail_1=' . $IdProject . '&detail_2=2&detail_3=' . $IdReferensi); ?>' target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>-->
                                                            <a href="media?page=c215&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdReferensi.'&detail_3=Finance&detail_4=0'); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'MCB'){
                                                        echo 'Manual Input';
                                                    }
                                                    else if($TypeTransaksi == 'PPO'){
                                                        ?>
                                                            <a href="media?page=c244&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdReferensi.'&detail_3=Finance&detail_4=0'); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'SPA'){
                                                        ?>
                                                            <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoALat/ReportPoAlat/PrintPoAlat?<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdReferensi); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'SPU'){
                                                        ?>
                                                            <a href="media?page=c268&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdReferensi.'&detail_3=Finance&detail_4=0'); ?>" target="_blank" class="text-white" class="btn btn-info btn-xs"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>                                    
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'SPS'){
                                                        ?>
                                                            <a href="media?page=c281&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdReferensi.'&detail_3=Finance&detail_4=0'); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'SSA'){
                                                        ?>
                                                            <a href="media?page=C287&<?php echo ('detail_2='.$IdProject.'&detail_1='.$IdReferensi.'&detail_3=Finance&detail_4=0'); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                    else if($TypeTransaksi == 'SBA'){
                                                        ?>
                                                            <a href="media?page=c297&<?php echo ('detail_1='.$IdReferensi.'&detail_2='.$IdProject.'&detail_3=Financ&detail_4=0'); ?>" target="_blank" class="text-white"><?php echo $IdReferensi; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                                        <?php
                                                    }
                                                
                                                ?>
                                                <br>
                                                <quote class="text-muted"><?php echo $ReferensiKasBank; ?></quote>
                                            </td>
                                            <td><?php echo ucwords($KetHd); ?></td>
                                            <td><?php echo $StatusCashBankKata; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalCashBank,0,',','.'); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-default">Action</button>
                                                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                                                    <div class="dropdown-menu" role="menu">
                                                        <?php
                                                            //dari manual input
                                                            if($StatusCashBank == 'm'){
                                                                ?>
                                                                    <a class="dropdown-item text-info text-bold" href="media?page=d122&<?php echo ('detail_1='.$IdTrCashBankHd); ?>">View & Setup</a>
                                                                <?php
                                                            }


                                                            
                                                            if($StatusCashBank == 'a'){
                                                                ?>
                                                                    <a class="dropdown-item text-fuchsia text-bold" data-toggle="modal" data-target="#Form_PostBank" onclick="PostBank(<?php echo $no; ?>);">Posting</a>
                                                                <?php
                                                            }
                                                            if($StatusCashBank == 'b'){
                                                                ?>
                                                                    <a class="dropdown-item text-success text-bold" data-toggle="modal" data-target="#Form_ApproveBank" onclick="ApproveBank(<?php echo $no; ?>);">Approve</a>
                                                                <?php
                                                            }
                                                            if($StatusCashBank == 'c'){
                                                                if($KeluarMasuk == 'i'){
                                                                    ?>
                                                                        <a class="dropdown-item  text-bold" href='Pages/Finance/CashBankTask/Bank/Report/Kwitansi?<?php echo ('detail_1='.$IdTrCashBankHd.'&detail_2='.$IdReferensi.'&detail_3='.$TypeTransaksi.'&detail_4='.$TotalCashBank.'&detail_5='.$ApproveDate.'&detail_6='.$ApproveBy); ?>'  target="_blank">Receipt</a>
                                                                    <?php
                                                                }
                                                                else {
                                                                    ?>
                                                                        <a class="dropdown-item  text-bold" href='Pages/Finance/CashBankTask/Bank/Report/Voucher?<?php echo ('detail_1='.$IdTrCashBankHd.'&detail_2='.$IdReferensi.'&detail_3='.$Cek_IdReferensi.'&detail_4='.$TotalCashBank.'&detail_5='.$ApproveDate.'&detail_6='.$ApproveBy); ?>'  target="_blank">Voucher</a>
                                                                    <?php
                                                                }
                                                            
                                                            }
                                                        ?>
                                                    </div>
                                                </div>


                                                
                                            </td>
                                        </tr>

                                        <input type="text" id="IdTrCashBankHd_view-<?php echo $no; ?>" value="<?php echo $IdTrCashBankHd; ?>" hidden>
                                        <input type="text" id="KeluarMasukKata1_view-<?php echo $no; ?>" value="<?php echo $KeluarMasukKata1; ?>" hidden>
                                        <input type="text" id="TglCashBank_view-<?php echo $no; ?>" value="<?php echo datetoindo($TglCashBank); ?>" hidden>
                                        <input type="text" id="BankDetail_view-<?php echo $no; ?>" value="<?php echo $BankDetail; ?>" hidden>
                                        <input type="text" id="IdReferensi_view-<?php echo $no; ?>" value="<?php echo $IdReferensi; ?>" hidden>
                                        <input type="text" id="KetHd_view-<?php echo $no; ?>" value="<?php echo $KetHd; ?>" hidden>
                                        <input type="text" id="IdProject_view-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden>
                                        <input type="text" id="TypeTransaksi_view-<?php echo $no; ?>" value="<?php echo $TypeTransaksi; ?>" hidden>
                                        <input type="text" id="IdLawanTransaksi_view-<?php echo $no; ?>" value="<?php echo $IdLawanTransaksi; ?>" hidden>
                                        <input type="text" id="ReferensiKasBank_view-<?php echo $no; ?>" value="<?php echo $ReferensiKasBank; ?>" hidden>
                                        <input type="text" id="TypeCashBank_view-<?php echo $no; ?>" value="<?php echo $TypeCashBank; ?>" hidden>
                                        <input type="text" id="KeluarMasuk_view-<?php echo $no; ?>" value="<?php echo $KeluarMasuk; ?>" hidden>
                                        <input type="text" id="KdCoaDetail_Header_view-<?php echo $no; ?>" value="<?php echo $KdCoaDetail_Header; ?>" hidden>
                                        <input type="text" id="TotalCashBank_view-<?php echo $no; ?>" value="<?php echo $TotalCashBank; ?>" hidden>
                                        <input type="text" id="TglCashBankAsli_view-<?php echo $no; ?>" value="<?php echo $TglCashBank; ?>" hidden>
                                        
                                    <?php
                                    $no++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- table propertoies -->
        <script>
            $(function() {
                $('#TableBank').DataTable({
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

    <!-- PostBank -->
        <script>
            function PostBank(no) {
                $("#PesanError_PostBank, #BtnReset_PostBank, #Loading_PostBank, #DetailBankDiv").hide();
                $("#ModalTitle_PostBank").html("Posting Bank");

                //default
                var IdMsBank_view = $("#IdMsBank_view").val();
                $("#IdMsBank_FormPostBank").val(IdMsBank_view).attr("readonly","readonly"); 

                //kontent
                var IdTrCashBankHd_view = $("#IdTrCashBankHd_view-" + no).val();
                $("#IdTrCashBankHd_FormPostBank").val(IdTrCashBankHd_view).attr("readonly","readonly"); 

                var KeluarMasukKata1_view = $("#KeluarMasukKata1_view-" + no).val();
                $("#KeluarMasukKata1_FormPostBank").val(KeluarMasukKata1_view).attr("readonly","readonly"); 

                var TglCashBank_view = $("#TglCashBank_view-" + no).val();
                $("#TglCashBank_FormPostBank").val(TglCashBank_view).attr("readonly","readonly"); 

                var BankDetail_view = $("#BankDetail_view-" + no).val();
                $("#BankDetail_FormPostBank").val(BankDetail_view).attr("readonly","readonly"); 

                var ReferensiKasBank_view = $("#ReferensiKasBank_view-" + no).val();
                $("#ReferensiKasBank_FormPostBank").val(ReferensiKasBank_view).attr("readonly","readonly"); 

                var IdReferensi_view = $("#IdReferensi_view-" + no).val();
                $("#IdReferensi_FormPostBank").val(IdReferensi_view).attr("readonly","readonly"); 

                var KetHd_view = $("#KetHd_view-" + no).val();
                $("#KetHd_FormPostBank").val(KetHd_view).attr("readonly","readonly"); 

                var IdProject_view = $("#IdProject_view-" + no).val();
                $("#IdProject_FormPostBank").val(IdProject_view).attr("readonly","readonly"); 

                var TypeTransaksi_view = $("#TypeTransaksi_view-" + no).val();
                $("#TypeTransaksi_FormPostBank").val(TypeTransaksi_view).attr("readonly","readonly"); 

                var IdLawanTransaksi_view = $("#IdLawanTransaksi_view-" + no).val();
                $("#IdLawanTransaksi_FormPostBank").val(IdLawanTransaksi_view).attr("readonly","readonly"); 

                var TypeCashBank_view = $("#TypeCashBank_view-" + no).val();
                $("#TypeCashBank_FormPostBank").val(TypeCashBank_view).attr("readonly","readonly"); 
                

            }
        </script>

    <!-- ApprovalBank -->
        <script>
            function ApproveBank(no) {
                $("#PesanError_ApproveBank, #BtnReset_ApproveBank, #Loading_ApproveBank, #DetailBankApproveDiv").hide();
                $("#ModalTitle_ApproveBank").html("Approval Bank");

                //default
                var IdMsBank_view = $("#IdMsBank_view").val();
                $("#IdMsBank_FormApproveBank").val(IdMsBank_view).attr("readonly","readonly"); 

                //kontent
                var IdTrCashBankHd_view = $("#IdTrCashBankHd_view-" + no).val();
                $("#IdTrCashBankHd_FormApproveBank").val(IdTrCashBankHd_view).attr("readonly","readonly"); 

                var KeluarMasukKata1_view = $("#KeluarMasukKata1_view-" + no).val();
                $("#KeluarMasukKata1_FormApproveBank").val(KeluarMasukKata1_view).attr("readonly","readonly"); 

                var TglCashBank_view = $("#TglCashBank_view-" + no).val();
                $("#TglCashBank_FormApproveBank").val(TglCashBank_view).attr("readonly","readonly"); 

                var BankDetail_view = $("#BankDetail_view-" + no).val();
                $("#BankDetail_FormApproveBank").val(BankDetail_view).attr("readonly","readonly"); 

                var ReferensiKasBank_view = $("#ReferensiKasBank_view-" + no).val();
                $("#ReferensiKasBank_FormApproveBank").val(ReferensiKasBank_view).attr("readonly","readonly"); 

                var IdReferensi_view = $("#IdReferensi_view-" + no).val();
                $("#IdReferensi_FormApproveBank").val(IdReferensi_view).attr("readonly","readonly"); 

                var KetHd_view = $("#KetHd_view-" + no).val();
                $("#KetHd_FormApproveBank").val(KetHd_view).attr("readonly","readonly"); 

                var IdProject_view = $("#IdProject_view-" + no).val();
                $("#IdProject_FormApproveBank").val(IdProject_view).attr("readonly","readonly"); 

                var TypeTransaksi_view = $("#TypeTransaksi_view-" + no).val();
                $("#TypeTransaksi_FormApproveBank").val(TypeTransaksi_view).attr("readonly","readonly"); 

                var IdLawanTransaksi_view = $("#IdLawanTransaksi_view-" + no).val();
                $("#IdLawanTransaksi_FormApproveBank").val(IdLawanTransaksi_view).attr("readonly","readonly"); 

                var TypeCashBank_view = $("#TypeCashBank_view-" + no).val();
                $("#TypeCashBank_FormApproveBank").val(TypeCashBank_view).attr("readonly","readonly"); 

                var KeluarMasuk_view = $("#KeluarMasuk_view-" + no).val();
                $("#KeluarMasuk_FormApproveBank").val(KeluarMasuk_view).attr("readonly","readonly"); 

                var KdCoaDetail_Header_view = $("#KdCoaDetail_Header_view-" + no).val();
                $("#KdCoaDetail_Header_FormApproveBank").val(KdCoaDetail_Header_view).attr("readonly","readonly"); 

                var TotalCashBank_view = $("#TotalCashBank_view-" + no).val();
                $("#TotalCashBank_FormApproveBank").val(TotalCashBank_view).attr("readonly","readonly"); 
                
                var TglCashBankAsli_view = $("#TglCashBankAsli_view-" + no).val();
                $("#TglCashBankAsli_FormApproveBank").val(TglCashBankAsli_view).attr("readonly","readonly"); 
                
            }
        </script>

</body>
</html>