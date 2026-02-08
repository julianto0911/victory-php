<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">
            <?php 
                if($KeluarMasuk == 'o'){
                    echo 'Keluar Untuk';
                }
                else{
                    echo 'Penerimaan Dari';
                }

            ?>
        </h3>
        <div class="card-tools">                     
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <table id='TableDetail1' class="table table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Desctiption</th>
                            <th>No Referensi</th>
                            <th>Keterangan</th>
                            <th class="text-right">Amount</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $no = 1;
                            $GrandTotal = 0;
                            $q1 = mysqli_query($koneksi,"SELECT
                                                            tr_cashbank_dt.IdTrCashBankDt,
                                                            ms_cashbank.NmMsCashBank,
                                                            tr_cashbank_dt.TotalDt,
                                                            tr_cashbank_dt.NoRefDt,
                                                            tr_cashbank_dt.KetDt
                                                        FROM
                                                            tr_cashbank_dt,
                                                            ms_cashbank
                                                        WHERE
                                                            tr_cashbank_dt.IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                            tr_cashbank_dt.IdMsCashBank = ms_cashbank.IdMsCashBank 

                            
                                                        ");
                            while($data_q1 = mysqli_fetch_array($q1)){
                                $NmMsCashBank = $data_q1['NmMsCashBank'];
                                $TotalDt = $data_q1['TotalDt'];
                                $NoRefDt = $data_q1['NoRefDt'];
                                $KetDt = $data_q1['KetDt'];
                                $IdTrCashBankDt = $data_q1['IdTrCashBankDt'];

                                $GrandTotal = $GrandTotal + $TotalDt;

                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $NmMsCashBank; ?></td>
                                        <td><?php echo $NoRefDt; ?></td>
                                        <td><?php echo $KetDt; ?></td>
                                        <td  class="text-right"><?php echo number_format($TotalDt,2,',','.'); ?></td>
                                        <td class="text-right">
                                            <a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#Form_DelDetail" onclick="DelDetail(<?php echo $no; ?>);">Del</a>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdTrCashBankDt_view-<?php echo $no; ?>" value="<?php echo $IdTrCashBankDt; ?>" hidden>
                                    <input type="text" id="NmMsCashBank_view-<?php echo $no; ?>" value="<?php echo $NmMsCashBank; ?>" hidden>
                                    <input type="text" id="NoRefDt_view-<?php echo $no; ?>" value="<?php echo $NoRefDt; ?>" hidden>
                                    <input type="text" id="TotalDt_view-<?php echo $no; ?>" value="<?php echo 'Rp. '.number_format($TotalDt,0,',','.'); ?>" hidden>

                                <?php
                                $no++;
                            }

                        ?>
                        
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Grand Total</th>
                            <th class="text-right"><?php echo number_format($GrandTotal,2,',','.'); ?></th>
                            <th></th>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>

        <input type="number" value="<?php echo $GrandTotal; ?>" id="TotalCashBank_FormAddDetail" name="TotalCashBank_FormAddDetail" readonly hidden>

    </div>
</div>

<!-- table propertoies -->
    <script>
        $(function() {
            $('#TableDetail1').DataTable({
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

<!-- Delete -->
    <script>
        function DelDetail(no) {
            $("#PesanError_DelDetail, #Loading_DelDetail, #BtnReset_DelDetail").hide();
            $("#ModalTitle_DelDetail").html("Delete Detail Transaction");

             //default
            var IdTrCashBankHd_view = $("#IdTrCashBankHd_view").val();
            $("#IdTrCashBankHd_FormDelDetail").val(IdTrCashBankHd_view).attr("readonly","readonly");

            var KeluarMasuk_view = $("#KeluarMasuk_view").val();
            $("#KeluarMasuk_FormDelDetail").val(KeluarMasuk_view).attr("readonly","readonly");

            //konten
            var IdTrCashBankDt_view = $("#IdTrCashBankDt_view-" + no).val();
            $("#IdTrCashBankDt_FormDelDetail").val(IdTrCashBankDt_view).attr("readonly","readonly");

            var NmMsCashBank_view = $("#NmMsCashBank_view-" + no).val();
            $("#NmMsCashBank_FormDelDetail").val(NmMsCashBank_view).attr("readonly","readonly");

            var NoRefDt_view = $("#NoRefDt_view-" + no).val();
            $("#NoRefDt_FormDelDetail").val(NoRefDt_view).attr("readonly","readonly");

            var TotalDt_view = $("#TotalDt_view-" + no).val();
            $("#TotalDt_FormDelDetail").val(TotalDt_view).attr("readonly","readonly");

                                
        }
    </script>

