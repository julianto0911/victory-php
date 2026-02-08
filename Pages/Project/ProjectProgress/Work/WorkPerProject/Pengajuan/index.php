<table id="TablePengajuan" class="table table-bordered table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>Progress Ke</th>
            <th>Document</th> 
            <th>Periode</th> 
            <th>Progress</th> 
            <th>Keterangan</th> 
            <th>Status</th> 
            <th>Action</th> 
        </tr>
    </thead>
    <tbody>
        <?php
            $no=1;
            $q1 = mysqli_query($koneksi,"SELECT
                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd,
                                            tr_project_progress_pengajuan_hd.TglPengajuanHd,
                                            tr_project_progress_pengajuan_hd.TglAwalPengajuanHd,
                                            tr_project_progress_pengajuan_hd.TglAkhirPengajuanHd,
                                            tr_project_progress_pengajuan_hd.KetPengajuanHd,
                                            tr_project_progress_pengajuan_hd.StatusPengajuanHd,
                                            tr_project_bq_hd.IdProjectBqHd,
                                            tr_project_progress_pengajuan_hd.PersenStart,
                                            tr_project_progress_pengajuan_hd.PersenCurrent,
                                            tr_project_progress_pengajuan_hd.PersenEnd
                                        FROM
                                            tr_project_progress_pengajuan_hd,
                                            tr_project_bq_hd
                                        WHERE
                                            tr_project_progress_pengajuan_hd.IdProject = '".$IdProjectDefault."' AND
                                            tr_project_progress_pengajuan_hd.IdProject = tr_project_bq_hd.IdProject AND
                                            tr_project_progress_pengajuan_hd.StatusPengajuanHd in ('a','b','c')
                                        ");

            while($data_q1 = mysqli_fetch_array($q1)){
                    $IdTrPengajuanHd = $data_q1['IdTrPengajuanHd'];
                    $TglPengajuanHd = $data_q1['TglPengajuanHd'];
                    $TglAwalPengajuanHd = $data_q1['TglAwalPengajuanHd'];
                    $TglAkhirPengajuanHd = $data_q1['TglAkhirPengajuanHd'];
                    $KetPengajuanHd = $data_q1['KetPengajuanHd'];
                    $StatusPengajuanHd = $data_q1['StatusPengajuanHd'];
                    $IdProjectBqHd = $data_q1['IdProjectBqHd'];

                    $PersenStart  = $data_q1['PersenStart'];
                    $PersenCurrent  = $data_q1['PersenCurrent'];
                    $PersenEnd  = $data_q1['PersenEnd'];

                    if($StatusPengajuanHd == 'a'){
                        $StatusPengajuanHd_kata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                    }
                    else if($StatusPengajuanHd == 'b'){
                        $StatusPengajuanHd_kata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                    }
                    else if($StatusPengajuanHd == 'c'){
                        $StatusPengajuanHd_kata = '<i class="fa-solid fa-lock text-danger"></i> Progress Locked';
                    }
                    


            
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <quote class="text-muted"><?php echo DateToIndo($TglPengajuanHd); ?></quote><br>
                            <?php echo $IdTrPengajuanHd; ?><br>
                            <?php echo $IdProjectBqHd; ?>
                        </td>
                        <td>
                            <?php echo DateToIndo($TglAwalPengajuanHd); ?><br>
                            to<br>
                            <?php echo DateToIndo($TglAkhirPengajuanHd); ?><br>
                        </td>
                        <td>
                            <div class="row">
                                <div class="col-sm">
                                    Start 
                                </div>
                                <div class="col-sm">
                                    : <?php echo number_format($PersenStart,4,',','.'); ?> %
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Current 
                                </div>
                                <div class="col-sm">
                                    : <?php echo number_format($PersenCurrent,4,',','.'); ?> %
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    End 
                                </div>
                                <div class="col-sm">
                                    : <?php echo number_format($PersenEnd,4,',','.'); ?> %
                                </div>
                            </div>
                        </td>
                        <td><?php echo $KetPengajuanHd; ?></td>
                        <td><?php echo $StatusPengajuanHd_kata; ?></td>
                        <td>
                            <a href="media?page=c312&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanHd.'&detail_3=1&detail_4='.$IdProjectBqHd); ?>" class="btn btn-info btn-xs">Setup</a>
                        </td>
                    </tr>
                <?php
                $no++;
            }
        ?>
    </tbody>
</table>

<!-- table properties -->
    <script>
        $(function() {
            $('#TablePengajuan').DataTable({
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