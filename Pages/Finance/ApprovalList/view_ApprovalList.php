<?php 
    $BackFromTask = $_GET['BackFromTask'];
    if($BackFromTask){
        
        include 'Function/DatePendek.php';
        

        $IdTaskHd = $_GET['detail_1'];
        $IdPoHd_cek = $_GET['detail_3'];
        $IdPoHd = substr($IdPoHd_cek,0,18);
        $JenisTransaksi = $_GET['detail_2'];

        ?>
            <div class="callout callout-warning">
                <p>
                    <i class="fa-solid fa-circle-info fa-beat text-warning"></i>  Your last view : <br>
                    Task #<?php echo $IdTaskHd; ?> | Transaction No : <?php echo $IdPoHd; ?> | Transaksi <?php echo $JenisTransaksi; ?>
                </p>
            </div>
        <?php
    }

    $q1 = mysqli_query($koneksi,"SELECT
                                        tr_task_hd.IdTaskHd,
                                        tr_task_hd.InputBy,
                                        tr_task_hd.InputDate,
                                        sys_division.NmDivision AS NmDivPengirim,
                                        tr_task_hd.KetTaskHd,
                                        tr_task_hd.IdProject AS IdProjectPengirim,
                                        tr_project.NmProject AS NmProjectPengirim,
                                        tr_task_hd.TypeTransaksi,
                                        tr_task_hd.NoTransaksi,
                                        tr_task_hd.StatustaskHd,
                                        tr_task_hd.IdJabatan_Tujuan,
                                        tr_task_hd.Keywords
                                    FROM
                                        tr_task_hd,
                                        sys_division,
                                        tr_project,
                                        tr_project_team_new
                                    WHERE
                                        tr_task_hd.IdDiv_Tujuan = '".$MyIdDivision."' AND
                                        tr_task_hd.StatusTaskHd = 'b' AND
                                        tr_task_hd.IdDiv_Asal = sys_division.IdDivison AND
                                        tr_task_hd.IdProject = tr_project.IdProject AND
                                        tr_task_hd.IdProject = tr_project_team_new.IdProject AND
                                        tr_project_team_new.UserId = '".$UserId."' AND
                                        tr_task_hd.TypeTransaksi in ('SP1','SOS','SPS')
                                    ");
    
    $AdaTask = mysqli_num_rows($q1);

    if($AdaTask == 0){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fa-solid fa-circle-info text-info"></i> You do not have task to approve</h3>            
            </div>  
        <?php
    }
    else {
        ?>
            <form method="post" action="Pages/Finance/ApprovalList/SaveApprovalList.php"> 
                <div class="row">
                    <div class="col-sm">
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-hover" style="width: 100%;" id="TableApproveId">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Choosee</th>
                                            <th>Task ID</th>
                                            <th>Pay ID</th>
                                            <th>Branch</th>
                                            <th>Payee</th>
                                            <th>Document</th>
                                            <th class="text-center">Group</th>
                                            <th class="text-right">Amount</th>
                                            <th class="text-center"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $NoUrut = 1;
                                            while($data_q1 = mysqli_fetch_assoc($q1)){
                                                $IdTaskHd  = $data_q1['IdTaskHd'];
                                                $IdProjectPengirim = $data_q1['IdProjectPengirim'];
                                                $NmProjectPengirim = $data_q1['NmProjectPengirim'];
                                                
                                                $TypeTransaksi = $data_q1['TypeTransaksi'];
                                                $NoTransaksi = $data_q1['NoTransaksi'];
                                                $Keywords = $data_q1['Keywords'];

                                                //TRANSAKSI SUBKON 3000
                                                    if($TypeTransaksi == 'SP1'){
                                                        //cek status tr_subkon_payment yang status == b
                                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                                        IdSubkonPayment AS IdPayment,
                                                                                        TotalTagihan,
                                                                                        IdOpnameSubkonHd AS IdOpnameHd,
                                                                                        TipePembayaran,
                                                                                        TagihanPpn
                                                                                    FROM
                                                                                        tr_subkon_payment
                                                                                    WHERE
                                                                                        IdSpkSubkonHd = '".$NoTransaksi."' AND
                                                                                        IdTaskHd = '".$IdTaskHd."' AND
                                                                                        StatusSubPay = 'b'
                                                                                    ");

                                                        $adaPayment = mysqli_num_rows($q2);

                                                        if($adaPayment == 1){
                                                            $CekAdaPayment = true;

                                                            //cek vendor
                                                            $q3 = mysqli_query($koneksi,"SELECT
                                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                                tr_spk_subkon_hd.IdSupplier AS IdVendorss
                                                                                            FROM
                                                                                                tr_spk_subkon_hd,
                                                                                                ms_supplier
                                                                                            WHERE
                                                                                                tr_spk_subkon_hd.IdSpkSubkonHd = '".$NoTransaksi."' AND
                                                                                                tr_spk_subkon_hd.IdProject = '".$IdProjectPengirim."' AND
                                                                                                ms_supplier.IdSupplier = tr_spk_subkon_hd.IdSupplier
                                                                                            ");

                                                            $TypeTransaksiKata = '<quote class="">3000</quote>';

                                                            $aLink = ('detail_1='.$IdProjectPengirim.'&detail_2='.$NoTransaksi.'&detail_3=FinanceApproval&detail_4='.$IdTaskHd.'&detail_5=2');
                                                            $LinkDetail = '<a href="media?page=s301&'.$aLink.'" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';

                                                        }
                                                        else {
                                                            $CekAdaPayment = false;
                                                        }

                                                        
                                                    }

                                                //AFTER CHECK ASAL TRANSAKSI
                                                    if($CekAdaPayment){
                                                        //from table payment
                                                        $data_q2 = mysqli_fetch_array($q2);
                                                        $IdPayment = $data_q2['IdPayment'];
                                                        $TotalTagihan = $data_q2['TotalTagihan'];
                                                        $IdOpnameHd  = $data_q2['IdOpnameHd'];
                                                        $TipePembayaran = $data_q2['TipePembayaran'];
                                                        $TagihanPpn = $data_q2['TagihanPpn'];

                                                        //from table supplier or mandir
                                                        $data_q3 = mysqli_fetch_assoc($q3);
                                                        if($TypeTransaksi == 'SPS'){
                                                            //DRAFT SUBKJON
                                                            $NmVendorss = 00;
                                                            $IdVendorss = 'Internal Process';
                                                        }
                                                        else {
                                                            $NmVendorss = $data_q3['NmVendorss'];
                                                            $IdVendorss = $data_q3['IdVendorss'];
                                                        }

                                                        ?>
                                                            <tr>
                                                                <td><?php echo $NoUrut; ?></td>
                                                                <td>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input custom-control-input-info" type="checkbox" id="IdTaskHd_FormAdd-<?php echo $NoUrut; ?>" name="IdTaskHd_FormAdd-<?php echo $NoUrut; ?>" checked value="<?php echo $IdTaskHd; ?>">
                                                                        <label for="IdTaskHd_FormAdd-<?php echo $NoUrut; ?>" class="custom-control-label"></label>
                                                                    </div>
                                                                </td>
                                                                <td><?php echo $IdTaskHd; ?></td>
                                                                <td>
                                                                    <?php echo $IdPayment; ?>
                                                                    <input type="number" name="IdPayment_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $IdPayment; ?>" readonly hidden>
                                                                </td>
                                                                <td><?php echo $IdProjectPengirim.' - '.$NmProjectPengirim; ?></td>
                                                                <td><?php echo $NmVendorss; ?></td>
                                                                <td>
                                                                    <?php echo $NoTransaksi; ?><br>
                                                                    <?php echo $IdOpnameHd; ?>
                                                                    <input type="text" name="NoTransaksi_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $NoTransaksi; ?>" readonly hidden>
                                                                    <input type="text" name="IdOpnameHd_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $IdOpnameHd; ?>" readonly hidden>
                                                                    <input type="number" name="TipePembayaran_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $TipePembayaran; ?>" readonly hidden>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $TypeTransaksiKata; ?>
                                                                    <input type="text" name="TypeTransaksi_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $TypeTransaksi; ?>" readonly hidden>
                                                                </td>
                                                                <td  class="text-right">
                                                                    <?php echo number_format($TotalTagihan,2,',','.'); ?>
                                                                    <input type="number" name="TotalTagihan_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $TotalTagihan; ?>" readonly hidden>
                                                                </td>
                                                                <td  class="text-right"><?php echo $LinkDetail; ?></td>
                                                            </tr>


                                                            <input type="number" name="TagihanPpn_FormAdd-<?php echo $NoUrut; ?>" value="<?php echo $TagihanPpn; ?>" readonly hidden>
                                                        <?php
                                                    }
                                                $NoUrut++;
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <br>

                <!-- ACTION BUTTON -->
                <div class="row">
                    <div class="col-sm text-right">
                        
                        <!-- untuk data form -->
                        <input type="text" value="<?php echo $NoUrut-1; ?>" name="JumlahDataApprove_FormAdd" readonly hidden>


                        <input type="submit" value="APPROVE NOW" class="btn btn-solid btn-success col-2"  onclick="return confirm('Are you sure want to approve all checked data. This transaction can not be undo ?');" name="Btn_ApproveAll"/>
                    </div>
                </div>
            </form>
        <?php
    }
?>

<!-- table property -->
<script>
    $(function() {
        $('#TableApproveId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [[ 2, "asc" ]],
        });
    });
</script>