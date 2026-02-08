<?php 
    if($StatusSpkUpahHd == 'c'){
        echo '<div class="card card-warning card-outline collapsed-card">';
    }
    else {
        echo '<div class="card card-warning ">';
    }
    ?>

    <div class="card-header">
        <h3 class="card-title text-sm">Detail Pekerjaan Draft</h3>
        
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <?php
                if($StatusSpkUpahHd == 'c'){
                    ?>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                    <?php
                }
                else {
                    ?>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                    <?php
                }
            ?>
            
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                    $GrandTotalSpk = 0;;
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    KdPekerjaan,
                                                    NmGroup,
                                                    Urutan
                                                FROM
                                                    tr_spk_upah_group_dt
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd."'
                                                ORDER BY
                                                    Urutan ASC
                                                ");
                    while($data_q1 = mysqli_fetch_assoc($q1)){
                        $KdPekerjaan = $data_q1['KdPekerjaan'];
                        $NmGroup = $data_q1['NmGroup'];
                        $Urutan = $data_q1['Urutan'];

                        ?>  


                            <div class="callout callout-warning">
                                <?php
                                    if($StatusSpkUpahHd == 'a'){
                                        ?>
                                            <div class="col-sm">
                                                <a data-toggle="modal" data-target="#Form_AddPekerjaan" onclick="AddPekerjaan(<?php echo $KdPekerjaan; ?>);" class="btn btn-success btn-xs float-right text-decoration-none">Add Detail</a>
                                            </div>
                                            <div class="col-sm">
                                                <a data-toggle="modal" data-target="#Form_DelGroup" onclick="DelGroup(<?php echo $KdPekerjaan; ?>);" class="btn btn-danger btn-xs float-right text-decoration-none">Del Group</a>
                                            </div>
                                            <div class="col-sm">
                                                <a data-toggle="modal" data-target="#Form_EditGroup" onclick="EditGroup(<?php echo $KdPekerjaan; ?>);" class="btn btn-warning btn-xs float-right text-decoration-none">Edit Group</a>
                                            </div>
                                        <?php
                                    }
                                    
                                ?>
                                

                                <h5><?php echo $Urutan.' - '.strtoupper($NmGroup); ?></h5>


                                <p>
                                    <?php
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                                tr_spk_upah_dt.NmPekerjaan,
                                                                                ms_item_satuan.NmMsItemSat,
                                                                                tr_spk_upah_dt.Volume,
                                                                                tr_spk_upah_dt.HargaSatuan,
                                                                                tr_spk_upah_dt.Subtotal,
                                                                                tr_spk_upah_dt.UraianPekerjaan,
                                                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                tr_spk_upah_dt.KdMsCoaProjectDt,
                                                                                tr_spk_upah_hd.StatusSpkUpahHd,
                                                                                tr_spk_upah_dt.IdSpkUpahDt,
                                                                                tr_spk_upah_dt.UrutanDalamGroup,
                                                                                tr_spk_upah_dt.IdMsItemSat
                                                                            FROM
                                                                                tr_spk_upah_dt,
                                                                                ms_item_satuan,
                                                                                ms_coa_project_dt,
                                                                                tr_spk_upah_hd
                                                                            WHERE
                                                                                tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                                tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."' AND
                                                                                tr_spk_upah_dt.IdMsItemSat  = ms_item_satuan.IdMsItemSat AND
                                                                                tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                                tr_spk_upah_dt.StatusSpkUpahDt = 'a'
                                                                            ORDER BY
                                                                            tr_spk_upah_dt.UrutanDalamGroup
                                                                            ");

                                        $ada_q2 = mysqli_num_rows($q2);

                                        $q3 = mysqli_query($koneksi,"SELECT
                                                                            MAX(tr_spk_upah_dt.UrutanDalamGroup) as MaxUrutan
                                                                        FROM
                                                                            tr_spk_upah_dt
                                                                        WHERE
                                                                            tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                            tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."'
                                                                        ");
                                        $data_q3 = mysqli_fetch_assoc($q3);
                                            $MaxUrutan = $data_q3['MaxUrutan'];
                                            if ($MaxUrutan == "") {
                                                $NewUrutan = 1;
                                            } else {
                                                $NewUrutan = $MaxUrutan + 1;
                                            }

                                            

                                        if($ada_q2 == 0){
                                            echo '<quote class="text-danger">No Detail Recorded</quote>';
                                        }
                                        else {
                                            ?>

                                                <table class="table table-sm table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 5%;">No</th>
                                                            <th >Nama Pekerjaan</th>
                                                            <th>Budget</th>
                                                            <th class="text-right">Volume</th>
                                                            <th class="text-right">Unit Price</th>
                                                            <th class="text-right">Subtotal</th>
                                                            <th class="text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $noDetail = 1;
                                                            $RowTotal = 0;
                                                            while($data_q2 = mysqli_fetch_assoc($q2)){
                                                                $NmPekerjaan = $data_q2['NmPekerjaan'];
                                                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                                $Volume = $data_q2['Volume'];
                                                                $HargaSatuan = $data_q2['HargaSatuan'];
                                                                $Subtotal = $data_q2['Subtotal'];
                                                                $UraianPekerjaan = $data_q2['UraianPekerjaan'];

                                                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                                                $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];
                                                                $IdSpkUpahDt = $data_q2['IdSpkUpahDt'];

                                                                $IdMsItemSat = $data_q2['IdMsItemSat'];

                                                                $UrutanRealDalamGroup  = $data_q2['UrutanDalamGroup'];
                                                                $RowTotal = $RowTotal + $Subtotal; 

                                                                
                                                                echo '';
                                                                
                                                                ?>

                                                                    <tr>
                                                                        <td><?php echo $UrutanRealDalamGroup; ?></td>
                                                                        <td>
                                                                            <?php echo $NmPekerjaan; ?><br>
                                                                            <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                                                        </td>
                                                                        <td><?php echo $KdMsCoaProjectDt.' <br> '.$NmMsCoaProjectDt; ?></td>
                                                                        <td class="text-right"><?php echo number_format($Volume,2,',','.'); ?><br><quote class="text-muted"><?php echo $NmMsItemSat; ?></quote></td>
                                                                        <td class="text-right"><?php echo number_format($HargaSatuan,2,',','.'); ?></td>
                                                                        <td class="text-right"><?php echo number_format($Subtotal,2,',','.'); ?></td>
                                                                        <td class="text-right">
                                                                            <?php
                                                                                if($StatusSpkUpahHd == 'a' ){
                                                                                    ?>
                                                                                        <a data-toggle="modal" data-target="#Form_EditPekerjaan" onclick="EditPekerjaan(<?php echo $IdSpkUpahDt; ?>);" class="btn btn-warning btn-xs text-decoration-none">Edit</a>
                                                                                        <a data-toggle="modal" data-target="#Form_DelPekerjaan" onclick="DelPekerjaan(<?php echo $IdSpkUpahDt; ?>);" class="btn btn-danger btn-xs text-decoration-none">Del</a>
                                                                                    <?php
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                    </tr>

                                                                    <input type="text" id="IdSpkUpahDtDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $IdSpkUpahDt; ?>" readonly hidden>
                                                                    <input type="text" id="KdPekerjaanDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $KdPekerjaan; ?>" readonly hidden> 
                                                                    <input type="text" id="NmGroupDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmGroup; ?>" readonly hidden> 
                                                                    <input type="text" id="NmPekerjaanDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmPekerjaan; ?>" readonly hidden> 
                                                                    <input type="text" id="NmMsItemSat_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmMsItemSat; ?>" readonly hidden>
                                                                    <input type="text" id="Volume_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $Volume; ?>" readonly hidden>
                                                                    <input type="text" id="HargaSatuan_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $HargaSatuan; ?>" readonly hidden>
                                                                    <input type="text" id="Subtotal_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $Subtotal; ?>" readonly hidden>
                                                                    <input type="number" id="UrutanRealDalamGroup_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $UrutanRealDalamGroup; ?>" readonly hidden>
                                                                    <input type="text" id="UraianPekerjaan_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $UraianPekerjaan; ?>" readonly hidden>
                                                                    <input type="text" id="IdMsItemSat_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $IdMsItemSat; ?>" readonly hidden>

                                                                <?php
                                                                $noDetail++;
                                                            }   
                                                        ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="5">Group Total</th>
                                                            <th class="text-right"><?php echo number_format($RowTotal,2,',','.'); ?></th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>


                                                </table>

                                            <?php
                                            $GrandTotalSpk = $GrandTotalSpk+$RowTotal;
                                        }
                                    ?>
                                
                                </p>

        
                            </div>

                            <input type="text" id="KdPekerjaan_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $KdPekerjaan; ?>" readonly hidden>
                            <input type="text" id="KdPekerjaan2_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $Urutan.' - '.strtoupper($NmGroup); ?>" readonly hidden>          
                            <input type="text" id="UrutanDalamGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $NewUrutan; ?>" readonly hidden >   
                            
                            <input type="text" id="NmGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $NmGroup; ?>" readonly hidden> 
                            <input type="text" id="UrutanGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $Urutan; ?>" readonly hidden> 
                            
                        <?php                        
                    }
                ?>
                <input type="number" value="<?php echo number_format($GrandTotalSpk, 2, '.', ''); ?>" name="GrandTotalSpk" required readonly hidden>
            </div>           
        </div>

        <?php
            if($StatusSpkUpahHd != 'c'){
                ?>
                    <div class="row">
                        <div class="col-sm text-center text-lg text-bold">
                            <?php
                                if($GrandTotalSpk > 0){
                                    ?>
                                        GRAND TOTAL : <?php echo number_format($GrandTotalSpk,2,',','.'); ?>
                                    <?php
                                }
                            ?>  
                        </div>           
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-sm">
                            <quote class="text-warning"><i>Seluruh harga diatas adalah harga bruto, belum termasuk gross up dan pemotongan pajak.<br>Nilai gross DPP dan komponen pajak akan ditampilkan pada Final SPK</i></quote>
                        </div>
                    </div>
                <?php
            }
        ?>


    </div>
</div>


<!-- table properties -->
    <script>
        $(function() {
            $('#Table-DetailPekerjaanFinal').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>

