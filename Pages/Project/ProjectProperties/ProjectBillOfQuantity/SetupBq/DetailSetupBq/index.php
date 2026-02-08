<div class="row">
    <div class="col-sm ">
        <h5><b><?php echo strtoupper($NmSetupHd_Bawah); ?></b></h5>
    </div>
    <div class="col-sm-3 text-right">
        <?php
            if($StatusProjectBqHd == 'a'){
                if(in_array('34_y',$ValidasiInput)){
                    ?>
                        <a data-toggle="modal" data-target="#Form_ImportDt" onclick="ImportDt(<?php echo $ActiveTabBawah; ?>)" class="btn bg-gradient-success btn-xs">Import Excel</a>
                        <a data-toggle="modal" data-target="#Form_AddSetupDt" onclick="AddSetupDt(<?php echo $ActiveTabBawah; ?>);" class="btn bg-gradient-warning btn-xs ">Add Manual</a>
                    <?php
                }
                else{
                    ?>
                        <span class="btn bg-gradient-success btn-xs disabled">Import Excel</span>
                        <span class="btn bg-gradient-warning btn-xs disabled">Add Manual</span>
                    <?php
                }
            }
            else{
                ?>
                    <span class="btn bg-gradient-success btn-xs disabled">Import Excel</span>
                    <span class="btn bg-gradient-warning btn-xs disabled">Add Manual</span>
                <?php
            }
        ?>
    </div>
</div>
<br>
<div class="row">
    <div class="col-sm ">
        <table id="Table-<?php echo $ActiveTabBawah; ?>" class="table table-bordered table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pekerjaan</th>
                    <th class="text-right">Satuan</th>
                    <th class="text-right">Qty/Harga</th>
                    <th class="text-right">Bobot</th>
                    <th>#</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $JumlahQty = 0;
                    $JumlahBobot = 0;
                    $Gt_harga = 0;
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    tr_project_bq_setup_dt.IdSetupDt,
                                                    tr_project_bq_setup_dt.NmSetupDt,
                                                    tr_project_bq_setup_dt.KetSetupDt,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_project_bq_setup_dt.QtySetupDt,
                                                    tr_project_bq_setup_dt.BobotSetupDt, 
                                                    tr_project_bq_setup_dt.IdSetupHd AS IdSetupHd_del,
                                                    tr_project_bq_setup_hd.NmSetupHd AS NmSetupHd_del,
                                                    tr_project_bq_setup_dt.IdMsItemSat,
                                                    tr_project_bq_setup_dt.HargaSatuanDt
                                                FROM
                                                    tr_project_bq_setup_dt,
                                                    ms_item_satuan,
                                                    tr_project_bq_setup_hd
                                                WHERE
                                                    tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd_Bawah."' AND
                                                    tr_project_bq_setup_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                    tr_project_bq_setup_dt.IdSetupHd = tr_project_bq_setup_hd.IdSetupHd
                                                    


                                                ORDER BY
                                                    IdSetupDt
                                                ");
                    while($data_q1 = mysqli_fetch_array($q1)){
                        $IdSetupDt = $data_q1['IdSetupDt'];
                        $NmSetupDt = $data_q1['NmSetupDt'];
                        $KetSetupDt = $data_q1['KetSetupDt'];
                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                        $QtySetupDt = $data_q1['QtySetupDt'];
                        $BobotSetupDt = $data_q1['BobotSetupDt'];

                        $IdSetupHd_del = $data_q1['IdSetupHd_del'];
                        $NmSetupHd_del = $data_q1['NmSetupHd_del'];

                        $JumlahQty = $JumlahQty+$QtySetupDt;
                        $JumlahBobot = $JumlahBobot + $BobotSetupDt;

                        $IdMsItemSat = $data_q1['IdMsItemSat'];
                        $HargaSatuanDt = $data_q1['HargaSatuanDt'];
                        $Subtotal = $HargaSatuanDt * $QtySetupDt;

                        $Gt_harga = $Gt_harga + $Subtotal;



                    

                        ?>
                            <tr>
                                <td style="width:5%;"><?php echo $no; ?></td>
                                <td>
                                    <?php echo $NmSetupDt; ?><br>
                                    <quote class="text-muted"><?php echo $KetSetupDt; ?></quote>
                                </td>
                                <td style="width:5%;" class="text-right"><?php echo $NmMsItemSat; ?></td>
                                <td style="width:15%;" class="text-right">
                                    <?php echo number_format($QtySetupDt,2,',','.'); ?><br>
                                    <quote class="text-muted"><?php echo number_format($HargaSatuanDt,2,',','.'); ?></quote><br>
                                    <?php echo number_format($Subtotal,2,',','.'); ?>
                                </td>
                                <td style="width:12%;" class="text-right align-middle"><?php echo $BobotSetupDt; ?></td>
                                <td style="width:5%;">
                                    <?php
                                        if($StatusProjectBqHd == 'a'){
                                            if(in_array('34_y',$ValidasiInput)){
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_EditSetupDt" onclick="EditSetupDt(<?php echo $IdSetupDt; ?>);" class="btn btn-warning btn-xs col-12 ">Edit</a><br><br>
                                                    <a data-toggle="modal" data-target="#Form_DelSetupDt" onclick="DelSetupDt(<?php echo $IdSetupDt; ?>);" class="btn btn-danger btn-xs col-12 ">Del</a>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                    <span class="btn btn-danger btn-xs disabled">Del</span>
                                                <?php
                                            }
                                        }
                                        else {
                                            ?>
                                                <span class="btn btn-danger btn-xs disabled">Del</span>
                                            <?php
                                        }

                                    ?>
                                    
                                </td>
                            </tr>

                            <input type="text" value="<?php echo $IdSetupDt; ?>" id="IdSetupDt_View-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $NmSetupDt; ?>" id="NmSetupDt_View-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $IdSetupHd_del; ?>" id="IdSetupHd_del_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $NmSetupHd_del; ?>" id="NmSetupHd_del_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $IdMsItemSat; ?>" id="IdMsItemSat_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $QtySetupDt; ?>" id="QtySetupDt_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $BobotSetupDt; ?>" id="BobotSetupDt_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $KetSetupDt; ?>" id="KetSetupDt_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $HargaSatuanDt; ?>" id="HargaSatuanDt_view-<?php echo $IdSetupDt; ?>" hidden>

                            
                        <?php
                        $no++;
                    }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="align-middle">TOTAL <?php echo strtoupper($NmSetupHd); ?></th>
                    <th class="text-right">
                        <?php echo number_format($JumlahQty,2,',','.'); ?><br>
                        <?php echo number_format($Gt_harga,2,',','.'); ?>
                        
                    </th>
                    <th class="text-right align-middle"><?php echo $JumlahBobot; ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- table properties -->
    <script>
        $(function() {
            $('#Table-<?php echo $ActiveTabBawah; ?>').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script> 

<!-- delete dt -->
    <script>
        function DelSetupDt(IdSetupDt) {
            $("#PesanError_DelSetupDt, #BtnReset_DelSetupDt, #Loading_DelSetupDt").hide();
            $("#ModalTitle_DelSetupDt").html("Hapus data detail pekerjaan");

            var IdSetupDt_View = $("#IdSetupDt_View-" + IdSetupDt).val();
            $("#IdSetupDt_FormDelSetupDt").val(IdSetupDt_View).attr("readonly","readonly");

            var NmSetupDt_View = $("#NmSetupDt_View-" + IdSetupDt).val();
            $("#NmSetupDt_FormDelSetupDt").val(NmSetupDt_View).attr("readonly","readonly");


            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormDelSetupDt").val(IdProject_View).attr("readonly","readonly");

            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
            $("#IdProjectBqHd_FormDelSetupDt").val(IdProjectBqHd_View).attr("readonly","readonly");

            var IdSetupHd_del_view = $("#IdSetupHd_del_view-" + IdSetupDt).val(); //tabwindow
            $("#IdSetupHd_del_FormAddDt").val(IdSetupHd_del_view).attr("readonly","readonly");

        }
    </script>

<!-- edit dt -->
    <script>
        function EditSetupDt(IdSetupDt) {
            $("#PesanError_EditSetupDt, #BtnReset_EditSetupDt, #Loading_EditSetupDt").hide();
            $("#ModalTitle_EditSetupDt").html("Edit data detail pekerjaan");

            var IdSetupDt_View = $("#IdSetupDt_View-" + IdSetupDt).val();
            $("#IdSetupDt_FormEditSetupDt").val(IdSetupDt_View).attr("readonly","readonly");

            var NmSetupDt_View = $("#NmSetupDt_View-" + IdSetupDt).val();
            $("#NmSetupDt_FormEditSetupDt").val(NmSetupDt_View);


            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormEditSetupDt").val(IdProject_View).attr("readonly","readonly");

            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormEditSetupDt").val(NmProject_View).attr("readonly","readonly");

            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
            $("#IdProjectBqHd_FormEditSetupDt").val(IdProjectBqHd_View).attr("readonly","readonly");

            var IdSetupHd_del_view = $("#IdSetupHd_del_view-" + IdSetupDt).val(); //tabwindow
            $("#IdSetupHd_FormEditSetupDt").val(IdSetupHd_del_view).attr("readonly","readonly");

            var NmSetupHd_del_view = $("#NmSetupHd_del_view-" + IdSetupDt).val();
            $("#NmSetupHd_FormEditSetupDt").val(NmSetupHd_del_view).attr("readonly","readonly");

            var IdMsItemSat_view = $("#IdMsItemSat_view-" + IdSetupDt).val();
            $("#IdMsItemSat_FormEditSetupDt").val(IdMsItemSat_view).select2();

            var QtySetupDt_view = $("#QtySetupDt_view-" + IdSetupDt).val();
            $("#QtySetupDt_FormEditSetupDt").val(QtySetupDt_view);

            var BobotSetupDt_view = $("#BobotSetupDt_view-" + IdSetupDt).val();
            $("#BobotSetupDt_FormEditSetupDt").val(BobotSetupDt_view);

            var KetSetupDt_view = $("#KetSetupDt_view-" + IdSetupDt).val();
            $("#KetSetupDt_FormEditSetupDt").summernote("code", KetSetupDt_view);

            var HargaSatuanDt_view = $("#HargaSatuanDt_view-" + IdSetupDt).val();
            $("#HargaSatuanDt_FormEditSetupDt").val(HargaSatuanDt_view);

        }
    </script>






