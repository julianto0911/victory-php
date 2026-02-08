<div class="row">
    <div class="col-sm ">
        <h5><b><?php echo strtoupper($NmSetupHd_Bawah); ?></b></h5>
    </div>
    <div class="col-sm-3 text-right">
    </div>
</div>
<div class="row">
    <div class="col-sm ">
        <table id="Table-<?php echo $ActiveTabBawah; ?>" class="table table-bordered table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pekerjaan</th>
                    <th class="text-right">
                        <div class="row">
                            <div class="col-sm text-center bg-info">
                                Bill of Quantity
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                Satuan
                            </div>
                            <div class="col-sm">
                                Qty
                            </div>
                            <div class="col-sm">
                                Bobot
                            </div>                           
                        </div>
                    </th>
                    <th class="text-right">
                        <div class="row">
                            <div class="col-sm text-center bg-secondary">
                               START
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                Bobot
                            </div>
                            <div class="col-sm">
                                %
                            </div>                           
                        </div>
                    </th>
                    <th class="text-right">
                        <div class="row">
                            <div class="col-sm text-center bg-success">
                                CURRENT
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                Bobot
                            </div>
                            <div class="col-sm">
                                %
                            </div>                           
                        </div>
                    </th>
                    <th class="text-right">
                        <div class="row">
                            <div class="col-sm text-center bg-warning">
                                END
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                Bobot
                            </div>
                            <div class="col-sm">
                                %
                            </div>                           
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $JumlahQty = 0;
                    $JumlahBobot = 0;
                    $Jumlah_BobotTerakhir_Start = 0;
                    $Jumlah_PersenBobotTerakhir_Start = 0;
                    $Jumlah_BobotTerakhir_Curent= 0;
                    $Jumlah_PersenBobotTerakhir_Curent = 0;
                    $Jumlah_BobotTerakhir_End= 0;
                    $Jumlah_PersenBobotTerakhir_End = 0;


                    $NoDetail=1;
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    tr_project_bq_setup_dt.IdSetupDt,
                                                    tr_project_bq_setup_dt.NmSetupDt,
                                                    tr_project_bq_setup_dt.KetSetupDt,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_project_bq_setup_dt.QtySetupDt,
                                                    tr_project_bq_setup_dt.BobotSetupDt, 
                                                    tr_project_bq_setup_dt.IdSetupHd AS IdSetupHd_del,
                                                    tr_project_bq_setup_hd.NmSetupHd AS NmSetupHd_del,
                                                    tr_project_bq_setup_dt.IdMsItemSat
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

                        //mengganti string untuk keterangan rubah
                        $find = array("<div>","</div>");
                        $replace = array("");

                        $KetSetupDtRubah = str_replace($find,$replace,$KetSetupDt);


                        //START
                        $q101_1 = mysqli_query($koneksi,"SELECT
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_Start
                                                        FROM
                                                            tr_project_progress_pengajuan_hd
                                                        WHERE
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd < '".$IdTrPengajuanHd."' 
                                                        ORDER BY 
                                                            tr_project_progress_pengajuan_hd.TglAwalPengajuanHd desc
                                                        LIMIT 1
                                                    ");
                        
                        $data_q101_1 = mysqli_fetch_array($q101_1);
                        $IdTrPengajuanIntern_Start = $data_q101_1['IdTrPengajuanIntern_Start'];


                        $q101 = mysqli_query($koneksi,"SELECT
                                                            PersenBobotTerakhir AS PersenBobotTerakhir_Start
                                                        FROM
                                                            tr_project_progress_pengajuan_dt
                                                        WHERE
                                                            IdSetupDt = '".$IdSetupDt."' AND
                                                            IdTrPengajuanHd = '".$IdTrPengajuanIntern_Start."' 
                                                        ");

                        $data_q101 = mysqli_fetch_array($q101);
                        $PersenBobotTerakhir_Start_cek = $data_q101['PersenBobotTerakhir_Start'];
                        

                        if($PersenBobotTerakhir_Start_cek ==''){
                            $PersenBobotTerakhir_Start = 0;
                        }
                        else {
                            $PersenBobotTerakhir_Start = $PersenBobotTerakhir_Start_cek;
                        }

                        $BobotTerakhir_Start = ($PersenBobotTerakhir_Start*$BobotSetupDt)/100;

                        $Jumlah_PersenBobotTerakhir_Start = $Jumlah_PersenBobotTerakhir_Start + $PersenBobotTerakhir_Start;
                        $Jumlah_BobotTerakhir_Start = $Jumlah_BobotTerakhir_Start + $BobotTerakhir_Start;
                       

                        //END
                        $q100_1 = mysqli_query($koneksi,"SELECT
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_End
                                                        FROM
                                                            tr_project_progress_pengajuan_hd
                                                        WHERE
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd = '".$IdTrPengajuanHd."' 
                                                        ORDER BY 
                                                            tr_project_progress_pengajuan_hd.TglAkhirPengajuanHd DESC
                                                        LIMIT 1
                                                    ");
                        
                        $data_q100_1 = mysqli_fetch_array($q100_1);
                        $IdTrPengajuanIntern_End = $data_q100_1['IdTrPengajuanIntern_End'];


                        $q100 = mysqli_query($koneksi,"SELECT
                                                            PersenBobotTerakhir AS PersenBobotTerakhir_End
                                                        FROM
                                                            tr_project_progress_pengajuan_dt
                                                        WHERE
                                                            IdSetupDt = '".$IdSetupDt."' AND
                                                            IdTrPengajuanHd = '".$IdTrPengajuanIntern_End."' 
                                                    ");
                        $data_q100 = mysqli_fetch_array($q100);
                        $PersenBobotTerakhir_End = $data_q100['PersenBobotTerakhir_End'];
                        $BobotTerakhir_End = ($PersenBobotTerakhir_End*$BobotSetupDt)/100;
                        $Jumlah_PersenBobotTerakhir_End = $Jumlah_PersenBobotTerakhir_End + $PersenBobotTerakhir_End;
                        $Jumlah_BobotTerakhir_End = $Jumlah_BobotTerakhir_End + $BobotTerakhir_End;


                        //CURENT 
                        $PersenBobotTerakhir_Curent_cek = $PersenBobotTerakhir_End - $PersenBobotTerakhir_Start;

                        if($PersenBobotTerakhir_Curent_cek < 0){
                            $PersenBobotTerakhir_Curent = 0;
                        }
                        else{
                            $PersenBobotTerakhir_Curent = $PersenBobotTerakhir_Curent_cek;
                        }

                        $BobotTerakhir_Curent = ($PersenBobotTerakhir_Curent*$BobotSetupDt)/100;
                        
                        
                        $Jumlah_PersenBobotTerakhir_Curent = $Jumlah_PersenBobotTerakhir_Curent + $PersenBobotTerakhir_Curent;
                        $Jumlah_BobotTerakhir_Curent = $Jumlah_BobotTerakhir_Curent + $BobotTerakhir_Curent;

                        

     
                        ?>
                            <tr>
                                <td><?php echo $IdSetupDt; ?></td>
                                <td style="width: 30%;">
                                    <b><?php echo $NmSetupDt; ?></b><br>
                                    <quote class="text-muted"><?php echo $KetSetupDt; ?></quote>
                                </td>
                                <td class="text-right" style="width: 16.25%;">
                                    <div class="row">
                                        <div class="col-sm">
                                            <?php echo $NmMsItemSat; ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $QtySetupDt; ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $BobotSetupDt; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right"  style="width: 16.25%;">
                                    <div class="row">
                                        <div class="col-sm">
                                            <?php echo $BobotTerakhir_Start; ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $PersenBobotTerakhir_Start; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right"  style="width: 16.25%;">
                                    <div class="row">
                                        <div class="col-sm">
                                            <?php echo $BobotTerakhir_Curent; ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $PersenBobotTerakhir_Curent; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right"  style="width: 16.25%;">
                                    <div class="row">
                                        <div class="col-sm">
                                            <?php echo $BobotTerakhir_End; ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php
                                                echo $PersenBobotTerakhir_End;
                                            ?>
                                        </div>
                                    </div>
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

                            <input type="text" value="<?php echo $KetSetupDtRubah; ?>" id="KetSetupDtRubah_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $PersenBobotTerakhir_End; ?>" id="PersenBobotTerakhir_End_view-<?php echo $IdSetupDt; ?>" hidden>
                            <input type="text" value="<?php echo $PersenBobotTerakhir_Start; ?>" id="PersenBobotTerakhir_Start_view-<?php echo $IdSetupDt; ?>" hidden>



                            
                        <?php
                        $NoDetail++;
                    }
                ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2">Progress</th>
                    <th>
                        <div class="row text-right">
                            <div class="col-sm">

                            </div>
                            <div class="col-sm">
                                <?php //echo $JumlahQty; ?>
                            </div>
                            <div class="col-sm">
                                <?php echo $JumlahBobot; ?>
                            </div>
                        </div>
                    </th>
                    <th>
                        <div class="row text-right">
                            <div class="col-sm">
                                <?php echo $Jumlah_BobotTerakhir_Start; ?>
                            </div>
                            <div class="col-sm">
                                <?php //echo $Jumlah_PersenBobotTerakhir_Start; ?>
                            </div>
                        </div>
                    </th>
                    <th>
                        <div class="row text-right">
                            <div class="col-sm">
                                <?php echo $Jumlah_BobotTerakhir_Curent; ?>
                            </div>
                            <div class="col-sm">
                                <?php //echo $Jumlah_PersenBobotTerakhir_Curent; ?>
                            </div>
                        </div>
                    </th>
                    <th>
                        <div class="row text-right">
                            <div class="col-sm">
                                <?php echo $Jumlah_BobotTerakhir_End; ?>
                            </div>
                            <div class="col-sm">
                                <?php //echo $Jumlah_PersenBobotTerakhir_End; ?>
                            </div>
                        </div>
                    </th>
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
                "ordering": false,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script> 

<!-- RUBAH BOBOT-->
    <script>
        function RubahPersen(IdSetupDt) {
            $("#PesanError_RubahPersen, #BtnReset_RubahPersen, #Loading_RubahPersen").hide();
            $("#ModalTitle_RubahPersen").html("Progress sampai dengan periode ini");

            //default
                var IdProject_View = $("#IdProject_View").val();
                $("#IdProject_FormRubah").val(IdProject_View).attr("readonly","readonly");

                var IdTrPengajuanHd_View = $("#IdTrPengajuanHd_View").val();
                $("#IdTrPengajuanHd_FormRubah").val(IdTrPengajuanHd_View).attr("readonly","readonly");

                var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                $("#IdProjectBqHd_FormRubah").val(IdProjectBqHd_View).attr("readonly","readonly");

                var IdSetupHd_del_view = $("#IdSetupHd_del_view-" + IdSetupDt).val(); //tabwindow
                $("#IdSetupHd_FormRubah").val(IdSetupHd_del_view).attr("readonly","readonly");

            //kontent
                var NmSetupHd_del_view = $("#NmSetupHd_del_view-" + IdSetupDt).val(); 
                $("#NmSetupHd_FormRubah").val(NmSetupHd_del_view).attr("readonly","readonly");

                var IdSetupDt_View = $("#IdSetupDt_View-" + IdSetupDt).val();
                $("#IdSetupDt_FormRubah").val(IdSetupDt_View).attr("readonly","readonly");

                var NmSetupDt_View = $("#NmSetupDt_View-" + IdSetupDt).val();
                $("#NmSetupDt_FormRubah").val(NmSetupDt_View).attr("readonly","readonly");

                var KetSetupDtRubah_view = $("#KetSetupDtRubah_view-" + IdSetupDt).val();
                $("#KetSetupDtRubah_FormRubah").val(KetSetupDtRubah_view).attr("readonly","readonly");

                var PersenBobotTerakhir_End_view = $("#PersenBobotTerakhir_End_view-" + IdSetupDt).val();
                $("#PersenBobotTerakhir_FormRubah").val(PersenBobotTerakhir_End_view);
                
                var PersenBobotTerakhir_Start_view = $("#PersenBobotTerakhir_Start_view-" + IdSetupDt).val();
                $("#PersenBobotTerakhir_Start_FormRubah").val(PersenBobotTerakhir_Start_view);

                var BobotSetupDt_view = $("#BobotSetupDt_view-" + IdSetupDt).val();
                $("#BobotSetupDt_FormRubah").val(BobotSetupDt_view);

                

        }
    </script>






