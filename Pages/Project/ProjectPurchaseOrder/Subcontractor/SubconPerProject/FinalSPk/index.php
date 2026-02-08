<table id="Table-RealFinalSpk" class="table table-bordered table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>No</th>
            <th>Document</th> 
            <th>Sub Kontraktor</th> 
            <th>Description</th> 
            <th class="text-right">Total</th> 
            <th>Catatan</th> 
            <th>Status</th> 
            <th class="text-center col-1">Action</th> 
        </tr>
    </thead>
    <tbody>
        <?php
            $no = 1;
            $q1 = mysqli_query($koneksi,"SELECT
                                            tr_spk_subkon_hd.IdSpkSubkonHd,
                                            tr_spk_subkon_hd.TglSpkSubkonHd,
                                            tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                            tr_spk_subkon_hd.TglMulaiSubkonHd,
                                            tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                            tr_spk_subkon_hd.KetSubkonHd,
                                            tr_spk_subkon_hd.StatusSubkonHd,
                                            tr_spk_subkon_hd.TotalSubkonHd,
                                            ms_supplier.NmSupplier,
                                            tr_spk_subkon_hd.IdSupplier,
                                            tr_spk_subkon_hd.TotalDpp
                                        FROM
                                            tr_spk_subkon_hd,
                                            ms_supplier
                                        WHERE
                                            tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                            tr_spk_subkon_hd.KdMsCoaProjectHd = 3 AND
                                            tr_spk_subkon_hd.StatusSubkonHd in('b','c','f','g','h') AND
                                            tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                        ORDER BY
                                            tr_spk_subkon_hd.StatusSubkonHd asc,
                                            tr_spk_subkon_hd.IdSpkSubkonHd ASC
                                        ");

            while($data_q1 = mysqli_fetch_array($q1)){
                $IdSpkSubkonHd = $data_q1['IdSpkSubkonHd'];
                $TglSpkSubkonHd = $data_q1['TglSpkSubkonHd'];
                $NmPekerjaanSubkonHd = $data_q1['NmPekerjaanSubkonHd'];
                $TglMulaiSubkonHd = $data_q1['TglMulaiSubkonHd'];
                $TglSelesaiSubkonHd = $data_q1['TglSelesaiSubkonHd'];
                $TotalSubkonHd  = $data_q1['TotalSubkonHd'];
                $KetSubkonHd = $data_q1['KetSubkonHd'];
                $NmSupplier = $data_q1['NmSupplier'];
                $IdSupplier = $data_q1['IdSupplier'];

                $TotalDpp = $data_q1['TotalDpp'];
                
                $StatusSubkonHd = $data_q1['StatusSubkonHd'];
                
                if($StatusSubkonHd == 'b'){
                    $StatusSubkonHd_Table = '<i class="fa-solid fa-lock text-danger"></i>   SPK Release';
                }
                else if($StatusSubkonHd == 'c'){
                    $StatusSubkonHd_Table = '<i class="fa-solid fa-lock text-danger"></i>   Opname Running';
                }else if ($StatusSubkonHd == 'f') {
                    $StatusSubkonHd_Table = '<i class="fa-solid fa-lock text-danger"></i>   Dalam Revisi';
                } else if ($StatusSubkonHd == 'g') {
                    $StatusSubkonHd_Table = '<i class="fa-solid fa-lock text-danger"></i>    Revisi Menunggu Posting PM';
                } else if ($StatusSubkonHd == 'h') {
                    $StatusSubkonHd_Table = '<i class="fa-solid fa-lock text-danger"></i>       Revisi Menunggu Approval OD';
                }
                
                

                //mengambil total yang sudah diopname == status c
                $q6 = mysqli_query($koneksi,"SELECT
                                                    SUM(TotalOpname) AS TotalOpnameApproved,
                                                    MAX(TglSelesaiOpname) AS TglSelesaiOpname_Terakhir
                                                FROM
                                                    tr_opname_subkon_hd
                                                where
                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                    StatusOpnameSubkonHd = 'c'
                                            ");
                $data_q6 = mysqli_fetch_array($q6);
                $TotalOpnameApproved  = $data_q6['TotalOpnameApproved'];

                $TglSelesaiOpname_Terakhir = $data_q6['TglSelesaiOpname_Terakhir'];

                $RasioProgress = ($TotalOpnameApproved/$TotalDpp)*100;


                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <?php echo $IdSpkSubkonHd; ?><br>
                            <quote class="text-muted"><?php echo DateToIndo($TglSpkSubkonHd); ?></quote>
                        </td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td>
                            <quote class="text-muted"> <?php echo datetoindo($TglMulaiSubkonHd).' - '.datetoindo($TglSelesaiSubkonHd); ?> </quote> <br>
                            <?php echo $NmPekerjaanSubkonHd; ?>
                        </td>
                        <td class="text-right">
                            <?php echo number_format($TotalSubkonHd,2,',','.'); ?>
                        </td>
                        <td><?php echo $KetSubkonHd; ?></td>
                        <td>
                            <?php echo $StatusSubkonHd_Table; ?>
                            <?php
                                if($StatusSubkonHd == 'c' or $StatusSubkonHd == 'd'){
                                    ?>
                                        <br><br>
                                        <!-- progress -->
                                        
                                        <div class="progress-group">
                                            <quote class='text-xs'>Progress</quote>
                                            <span class="float-right"><b><?php echo number_format($RasioProgress,2,',','.'); ?></b>/100%</span>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar progress-bar-striped bg-success" style="width: <?php echo $RasioProgress; ?>%"></div>
                                            </div>
                                        </div>
                                    <?php
                                }
                            ?>                           
                        </td>
                        <td class="col-1">
                           
                                <div class="row"><a href="media?page=s201&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkSubkonHd.'&detail_5=0'); ?>" class="btn btn-secondary btn-xs col-sm-12" target="_blank">Draft</a></div><br>
                                <div class="row"><a href="media?page=s301&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkSubkonHd.'&detail_4=0&detail_5=2'); ?>" class="btn btn-info btn-xs col-sm-12" target="_blank">Monitoring</a></div><br>
                                <div class="row"><a href="media?page=s401&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkSubkonHd.'&detail_3=2&detail_5=0'); ?>" class="btn btn-warning btn-xs col-sm-12" target="_blank">Opname</a></div><br>
                            
                        </td>
                    </tr>

                    <input type="text" id="IdSpkSubkonHd_view-<?php echo $no; ?>" value="<?php echo $IdSpkSubkonHd; ?>"  hidden readonly>
                    <input type="text" id="TglSpkSubkonHd_view-<?php echo $no; ?>" value="<?php echo datetoindo($TglSpkSubkonHd); ?>" hidden readonly>
                    <input type="number" id="IdSupplier_view-<?php echo $no; ?>" value="<?php echo $IdSupplier; ?>" hidden readonly>
                    <input type="text" id="NmSupplier_view-<?php echo $no; ?>" value="<?php echo $NmSupplier; ?>" hidden readonly>
                    <input type="text" id="NmPekerjaanSubkonHd_view-<?php echo $no; ?>" value="<?php echo $NmPekerjaanSubkonHd; ?>" hidden readonly>
                    <input type="text" id="TglMulaiSubkonHd_view-<?php echo $no; ?>" value="<?php echo datetoindo($TglMulaiSubkonHd); ?>" hidden readonly>
                    <input type="text" id="TglSelesaiSubkonHd_view-<?php echo $no; ?>" value="<?php echo datetoindo($TglSelesaiSubkonHd); ?>" hidden readonly>
                    <input type="text" id="KetSubkonHd_view-<?php echo $no; ?>" value="<?php echo $KetSubkonHd; ?>" hidden readonly>

                <?php
                $no++;
            }
        ?>
    </tbody>
</table>


<!-- table properties -->
    <script>
        $(function() {
            $('#Table-RealFinalSpk').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [[ 7, "desc" ]],
            });
        });
    </script>


